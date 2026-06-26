<template>
  <section class="review-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">AI健康报告 / 待审核报告</p>
        <h1>待审核报告</h1>
        <p>审核AI生成草稿的健康状态分析、调理建议、风险提示、引用来源和敏感表达。审核通过后才允许发布给客户。</p>
      </div>
      <div class="head-actions">
        <el-button>批量分配</el-button>
        <el-button type="primary" @click="showMessage('已进入下一条审核')">开始审核</el-button>
      </div>
    </header>

    <section class="review-tabs">
      <button v-for="item in reviewTabs" :key="item.label" :class="{ active: item.active }">
        <strong>{{ item.value }}</strong>
        <span>{{ item.label }}</span>
      </button>
    </section>

    <div class="review-shell">
      <main class="queue-panel">
        <section class="filter-card">
          <el-input placeholder="搜索客户 / 报告编号 / 审核人" clearable />
          <el-select placeholder="审核类型" clearable>
            <el-option label="初审" value="first" />
            <el-option label="复审" value="second" />
            <el-option label="高风险复核" value="risk" />
          </el-select>
          <el-select placeholder="问题类型" clearable>
            <el-option label="敏感表达" value="sensitive" />
            <el-option label="风险提示" value="risk" />
            <el-option label="引用缺失" value="source" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="table-card">
          <div class="section-title">
            <div>
              <h2>审核队列</h2>
              <p>按风险等级、敏感表达命中和等待时长排序，优先处理高风险报告。</p>
            </div>
            <el-button>导出审核清单</el-button>
          </div>
          <el-table :data="reviewRows" stripe>
            <el-table-column prop="no" label="报告编号" min-width="150" />
            <el-table-column prop="customer" label="客户" min-width="100" />
            <el-table-column prop="template" label="模板" min-width="130" />
            <el-table-column label="风险" min-width="100">
              <template #default="{ row }">
                <el-tag :type="row.riskType">{{ row.risk }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="issues" label="待处理问题" min-width="110" />
            <el-table-column prop="waitTime" label="等待时长" min-width="100" />
            <el-table-column prop="reviewer" label="审核人" min-width="110" />
            <el-table-column label="状态" min-width="100">
              <template #default="{ row }">
                <el-tag :type="row.statusType">{{ row.status }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column label="操作" width="150">
              <template #default="{ row }">
                <el-button link type="primary" @click="selectedReport = row">审阅</el-button>
                <el-button link>分配</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="review-workspace">
          <div class="source-pane">
            <h2>客户与评估数据</h2>
            <p v-for="item in selectedReport.sources" :key="item">{{ item }}</p>
          </div>
          <div class="content-pane">
            <h2>报告草稿节选</h2>
            <article v-for="item in selectedReport.sections" :key="item.title">
              <strong>{{ item.title }}</strong>
              <p>{{ item.content }}</p>
            </article>
          </div>
          <div class="audit-pane">
            <h2>审核处理</h2>
            <div class="check-list">
              <p v-for="item in selectedReport.checks" :key="item.title" :class="item.tone">
                <strong>{{ item.title }}</strong>
                <span>{{ item.desc }}</span>
              </p>
            </div>
            <div class="audit-actions">
              <el-button type="primary" @click="showMessage('审核通过，报告进入待发布')">通过</el-button>
              <el-button @click="showMessage('已驳回并记录修改意见')">驳回</el-button>
              <el-button>局部重写</el-button>
            </div>
          </div>
        </section>
      </main>

      <aside class="side-panel">
        <section class="side-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedReport.customer }}</h2>
              <p>{{ selectedReport.no }} · {{ selectedReport.version }}</p>
            </div>
            <el-tag :type="selectedReport.riskType">{{ selectedReport.risk }}</el-tag>
          </div>
          <div class="score-card">
            <strong>{{ selectedReport.score }}</strong>
            <span>健康评分</span>
          </div>
          <div class="priority-list">
            <p v-for="item in selectedReport.priorities" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>审核规则</strong>
            <span>发布前必须满足</span>
          </div>
          <div class="rule-list">
            <p v-for="item in auditRules" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>操作留痕</strong>
            <span>审核日志</span>
          </div>
          <div class="log-list">
            <div v-for="item in auditLogs" :key="item.time">
              <strong>{{ item.time }}</strong>
              <span>{{ item.text }}</span>
            </div>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface ReviewRow {
  no: string
  customer: string
  template: string
  risk: string
  riskType: TagType
  issues: string
  waitTime: string
  reviewer: string
  status: string
  statusType: TagType
  version: string
  score: string
  sources: string[]
  sections: Array<{ title: string; content: string }>
  checks: Array<{ title: string; desc: string; tone: string }>
  priorities: string[]
}

const reviewTabs = [
  { label: '全部待审', value: '43', active: true },
  { label: '高风险复核', value: '9', active: false },
  { label: '敏感表达', value: '12', active: false },
  { label: '引用待确认', value: '7', active: false },
  { label: '已驳回修改', value: '5', active: false },
]

const reviewRows: ReviewRow[] = [
  {
    no: 'HR202606230001',
    customer: '李女士',
    template: '产后阶段报告',
    risk: '低风险',
    riskType: 'success',
    issues: '0项',
    waitTime: '2小时',
    reviewer: '专业审核人员',
    status: '待初审',
    statusType: 'warning',
    version: 'v1.2',
    score: '82',
    sources: ['评估记录 AS202606230001', '评分规则 SR-POSTPARTUM-001 v1.6', '客户授权：AI报告辅助生成已授权'],
    sections: [
      { title: '本次评估摘要', content: '本次评估显示睡眠质量和肩颈状态需要阶段性关注。' },
      { title: '生活方式建议', content: '建议保持规律作息、适度拉伸和温和活动，并按计划复评。' },
    ],
    checks: [
      { title: '敏感表达', desc: '未发现禁用医疗表达。', tone: 'ok' },
      { title: '风险提示', desc: '风险提示完整，可进入审核。', tone: 'ok' },
      { title: '引用来源', desc: '评估与评分版本均已关联。', tone: 'ok' },
    ],
    priorities: ['优先审核生活方式建议章节。', '确认复评日期是否与评估规则一致。', '发布后生成客户分享版。'],
  },
  {
    no: 'HR202606230002',
    customer: '王女士',
    template: '孕期舒适度报告',
    risk: '中风险',
    riskType: 'warning',
    issues: '2项',
    waitTime: '4小时',
    reviewer: '李佳',
    status: '复核中',
    statusType: 'warning',
    version: 'v1.0',
    score: '76',
    sources: ['评估记录 AS202606230002', '风险规则 RR-PREG-002 命中', '客户授权：已授权'],
    sections: [
      { title: '风险提示', content: '孕期阶段存在服务前确认事项，建议由专业人员审核后继续。' },
      { title: '推荐方向', content: '仅保留温和生活方式建议和低强度服务建议。' },
    ],
    checks: [
      { title: '敏感表达', desc: '1处表述建议改为风险提示。', tone: 'warn' },
      { title: '风险提示', desc: '需确认服务前人工审核说明。', tone: 'warn' },
      { title: '引用来源', desc: '引用完整。', tone: 'ok' },
    ],
    priorities: ['先处理敏感表达。', '确认服务建议展示范围。', '审核通过后仍保留风险标识。'],
  },
]

const selectedReport = ref<ReviewRow>(reviewRows[0])

const auditRules = [
  '不得出现自动诊断、治疗疾病、医疗处方、保证疗效等表达。',
  '高风险客户报告不得自动发布，必须记录人工确认结果。',
  '报告章节引用来源必须可追溯到评估记录、评分规则或知识库版本。',
  '审核动作必须写入报告审核日志和操作日志。',
]

const auditLogs = [
  { time: '14:20', text: 'AI生成报告草稿 v1.2。' },
  { time: '14:35', text: '敏感表达检测通过。' },
  { time: '14:50', text: '进入人工审核队列。' },
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.review-page {
  display: grid;
  gap: 18px;
  min-width: 1120px;
}

.page-head {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 26px 28px;
  border: 1px solid #deebe7;
  border-radius: 18px;
  background: linear-gradient(135deg, #f8fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.eyebrow {
  margin: 0;
  color: #1f9a78;
  font-size: 13px;
  font-weight: 700;
}

.page-head h1 {
  margin: 8px 0 10px;
  color: #132521;
  font-size: 32px;
}

.page-head p {
  max-width: 820px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.review-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  padding: 8px;
  border: 1px solid #e4eeea;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.9);
}

.review-tabs button {
  min-width: 136px;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 11px 14px;
  border: 0;
  border-radius: 10px;
  background: transparent;
  color: #60707c;
}

.review-tabs button.active {
  color: #0f766e;
  background: #eefaf6;
}

.review-tabs strong {
  color: inherit;
  font-size: 20px;
}

.review-shell {
  display: grid;
  grid-template-columns: minmax(720px, 1fr) 350px;
  gap: 16px;
}

.queue-panel,
.side-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.filter-card,
.table-card,
.review-workspace,
.side-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.filter-card {
  display: grid;
  grid-template-columns: minmax(220px, 1.6fr) repeat(2, minmax(130px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.table-card,
.side-card {
  padding: 18px;
  overflow: hidden;
}

.section-title,
.detail-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
}

.section-title h2,
.detail-head h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.section-title p,
.detail-head p {
  margin: 6px 0 0;
  color: #6d7b88;
}

.review-workspace {
  display: grid;
  grid-template-columns: 220px minmax(0, 1fr) 260px;
  gap: 14px;
  padding: 16px;
}

.source-pane,
.content-pane,
.audit-pane {
  min-height: 280px;
  padding: 14px;
  border-radius: 12px;
  background: #f7faf9;
}

.source-pane h2,
.content-pane h2,
.audit-pane h2 {
  margin: 0 0 12px;
  color: #152033;
  font-size: 17px;
}

.source-pane p,
.content-pane p {
  color: #51626f;
  line-height: 1.7;
}

.content-pane article {
  padding: 12px;
  border-radius: 10px;
  background: #fff;
}

.content-pane article + article {
  margin-top: 10px;
}

.content-pane strong {
  color: #152033;
}

.check-list,
.priority-list,
.rule-list,
.log-list {
  display: grid;
  gap: 10px;
}

.check-list p,
.priority-list p,
.rule-list p,
.log-list div {
  margin: 0;
  padding: 12px;
  border-radius: 10px;
  background: #fff;
}

.check-list p.warn {
  background: #fff8ed;
}

.check-list p.ok {
  background: #eefaf6;
}

.check-list strong,
.check-list span,
.log-list strong,
.log-list span {
  display: block;
}

.check-list strong,
.log-list strong {
  color: #152033;
}

.check-list span,
.priority-list p,
.rule-list p,
.log-list span {
  color: #6d7b88;
  line-height: 1.6;
}

.audit-actions {
  display: grid;
  gap: 9px;
  margin-top: 12px;
}

.score-card {
  width: 150px;
  height: 150px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 4px;
  margin: 18px auto;
  border-radius: 50%;
  background:
    radial-gradient(circle at center, #fff 0 54%, transparent 55%),
    conic-gradient(#2fb98f 0 82%, #edf3f1 82% 100%);
}

.score-card strong {
  color: #152033;
  font-size: 40px;
}

.score-card span {
  color: #6d7b88;
}

.panel-head {
  margin-bottom: 12px;
}

.panel-head strong,
.panel-head span {
  display: block;
}

.panel-head strong {
  color: #152033;
}

.panel-head span {
  margin-top: 4px;
  color: #6d7b88;
}
</style>
