<template>
  <section class="report-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">AI健康报告 / 报告列表</p>
        <h1>报告列表</h1>
        <p>统一管理AI报告草稿、人工审核、版本发布和撤回记录。AI内容只能进入审核流程，不直接修改订单、收款、核销或财务数据。</p>
      </div>
      <div class="head-actions">
        <el-button>批量检测</el-button>
        <el-button type="primary" @click="showMessage('已创建报告生成任务')">新建报告</el-button>
      </div>
    </header>

    <div class="status-strip">
      <button v-for="item in statusTabs" :key="item.label" :class="{ active: item.active }">
        <strong>{{ item.value }}</strong>
        <span>{{ item.label }}</span>
      </button>
    </div>

    <section class="filter-card">
      <el-input placeholder="搜索客户姓名 / 报告编号 / 评估编号" clearable />
      <el-select placeholder="报告状态" clearable>
        <el-option label="待生成" value="pending" />
        <el-option label="待审核" value="review" />
        <el-option label="已发布" value="published" />
        <el-option label="已撤回" value="withdrawn" />
      </el-select>
      <el-select placeholder="风险等级" clearable>
        <el-option label="低风险" value="low" />
        <el-option label="中风险" value="middle" />
        <el-option label="高风险" value="high" />
      </el-select>
      <el-select placeholder="所属门店" clearable>
        <el-option label="上海静安店" value="shanghai" />
        <el-option label="杭州西湖店" value="hangzhou" />
        <el-option label="深圳南山店" value="shenzhen" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <div class="report-shell">
      <main class="report-main">
        <section class="table-card">
          <div class="section-title">
            <div>
              <h2>报告记录</h2>
              <p>关注生成状态、审核状态、风险检测、敏感表达和发布版本。</p>
            </div>
            <el-button>导出审核清单</el-button>
          </div>
          <el-table :data="reportRows" stripe>
            <el-table-column prop="no" label="报告编号" min-width="150" />
            <el-table-column prop="customer" label="客户" min-width="100" />
            <el-table-column prop="assessment" label="关联评估" min-width="150" />
            <el-table-column prop="template" label="报告模板" min-width="130" />
            <el-table-column label="状态" min-width="100">
              <template #default="{ row }">
                <el-tag :type="row.statusType">{{ row.status }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column label="风险" min-width="100">
              <template #default="{ row }">
                <el-tag :type="row.riskType">{{ row.risk }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="version" label="版本" min-width="80" />
            <el-table-column prop="owner" label="审核人" min-width="100" />
            <el-table-column prop="updatedAt" label="更新时间" min-width="130" />
            <el-table-column label="操作" width="150">
              <template #default="{ row }">
                <el-button link type="primary" @click="selectedReport = row">查看</el-button>
                <el-button link>审核</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="flow-card">
          <div class="section-title compact">
            <h2>报告流程</h2>
            <span>生成到发布必须留痕</span>
          </div>
          <div class="flow-steps">
            <div v-for="item in reportFlow" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </div>
          </div>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedReport.customer }}</h2>
              <p>{{ selectedReport.no }} · {{ selectedReport.version }}</p>
            </div>
            <el-tag :type="selectedReport.statusType">{{ selectedReport.status }}</el-tag>
          </div>
          <div class="report-score">
            <strong>{{ selectedReport.score }}</strong>
            <span>健康评分</span>
          </div>
          <div class="summary-list">
            <p v-for="item in selectedReport.summary" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>审核与合规</strong>
            <span>发布前必检</span>
          </div>
          <div class="check-list">
            <p v-for="item in selectedReport.checks" :key="item.title" :class="item.tone">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>版本记录</strong>
            <span>AI生成内容必须保存版本</span>
          </div>
          <div class="version-list">
            <div v-for="item in versionLogs" :key="item.time">
              <strong>{{ item.version }}</strong>
              <span>{{ item.time }} · {{ item.action }}</span>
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

interface ReportRow {
  no: string
  customer: string
  assessment: string
  template: string
  status: string
  statusType: TagType
  risk: string
  riskType: TagType
  version: string
  owner: string
  updatedAt: string
  score: string
  summary: string[]
  checks: Array<{ title: string; desc: string; tone: string }>
}

const statusTabs = [
  { label: '全部报告', value: '286', active: true },
  { label: '待生成', value: '28', active: false },
  { label: '待审核', value: '43', active: false },
  { label: '已发布', value: '196', active: false },
  { label: '高风险拦截', value: '9', active: false },
]

const reportRows: ReportRow[] = [
  {
    no: 'HR202606230001',
    customer: '李女士',
    assessment: 'AS202606230001',
    template: '产后阶段报告',
    status: '待审核',
    statusType: 'warning',
    risk: '低风险',
    riskType: 'success',
    version: 'v1.2',
    owner: '专业审核人员',
    updatedAt: '今日 14:20',
    score: '82',
    summary: ['已基于授权评估数据生成报告草稿。', '重点关注睡眠、肩颈状态和复评计划。', '可进入人工审核，发布前需检查表达合规。'],
    checks: [
      { title: '敏感表达', desc: '未发现自动诊断、治疗疾病、保证疗效等表达。', tone: 'ok' },
      { title: '风险检测', desc: '低风险，无自动发布限制。', tone: 'ok' },
      { title: '引用来源', desc: '已关联评估记录和评分规则版本。', tone: 'ok' },
    ],
  },
  {
    no: 'HR202606230002',
    customer: '王女士',
    assessment: 'AS202606230002',
    template: '孕期舒适度报告',
    status: '审核中',
    statusType: 'warning',
    risk: '中风险',
    riskType: 'warning',
    version: 'v1.0',
    owner: '李佳',
    updatedAt: '今日 13:10',
    score: '76',
    summary: ['孕期阶段触发服务前确认。', '报告草稿包含风险提示和生活方式建议。', '发布前需专业审核人员确认。'],
    checks: [
      { title: '敏感表达', desc: '需复核一处表述，建议改为风险提示。', tone: 'warn' },
      { title: '风险检测', desc: '服务建议需人工确认后展示。', tone: 'warn' },
      { title: '引用来源', desc: '评估记录完整。', tone: 'ok' },
    ],
  },
  {
    no: 'HR202606220018',
    customer: '陈女士',
    assessment: 'AS202606230003',
    template: '肩颈腰背报告',
    status: '已拦截',
    statusType: 'danger',
    risk: '高风险',
    riskType: 'danger',
    version: 'v0.9',
    owner: '客服主管',
    updatedAt: '昨日 18:40',
    score: '61',
    summary: ['高风险规则命中，禁止自动发布。', '调理服务建议需暂停展示。', '建议先记录人工处理结果。'],
    checks: [
      { title: '敏感表达', desc: '未发现禁用词，但建议增加免责声明。', tone: 'ok' },
      { title: '风险检测', desc: '高风险状态，自动发布已限制。', tone: 'warn' },
      { title: '引用来源', desc: '缺少人工确认记录。', tone: 'warn' },
    ],
  },
]

const selectedReport = ref<ReportRow>(reportRows[0])

const reportFlow = [
  { title: '选择评估记录', desc: '仅使用客户授权范围内数据。' },
  { title: '结构化脱敏', desc: '手机号和健康敏感信息按权限处理。' },
  { title: 'AI生成草稿', desc: '保存模型调用和Token费用记录。' },
  { title: '敏感词检测', desc: '拦截不合规医疗表达。' },
  { title: '人工审核发布', desc: '通过后生成客户分享版和PDF。' },
]

const versionLogs = [
  { version: 'v1.2', time: '今日 14:20', action: '重新生成生活方式建议章节' },
  { version: 'v1.1', time: '今日 11:30', action: '人工修改风险提示' },
  { version: 'v1.0', time: '今日 10:10', action: 'AI生成初稿' },
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.report-page {
  display: grid;
  gap: 18px;
  min-width: 1080px;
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
  max-width: 800px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.status-strip {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  padding: 8px;
  border: 1px solid #e4eeea;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.9);
}

.status-strip button {
  min-width: 136px;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 11px 14px;
  border: 0;
  border-radius: 10px;
  background: transparent;
  color: #60707c;
  cursor: pointer;
}

.status-strip button.active {
  color: #0f766e;
  background: #eefaf6;
}

.status-strip strong {
  color: inherit;
  font-size: 20px;
}

.filter-card,
.table-card,
.flow-card,
.detail-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.filter-card {
  display: grid;
  grid-template-columns: minmax(240px, 1.6fr) repeat(3, minmax(130px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.report-shell {
  display: grid;
  grid-template-columns: minmax(640px, 1fr) 350px;
  gap: 16px;
}

.report-main,
.detail-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.table-card,
.flow-card,
.detail-card {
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

.section-title.compact {
  align-items: center;
}

.section-title h2,
.detail-head h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.section-title p,
.section-title span,
.detail-head p {
  margin: 6px 0 0;
  color: #6d7b88;
}

.flow-steps {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 10px;
}

.flow-steps div,
.summary-list p,
.check-list p,
.version-list div {
  border-radius: 12px;
  background: #f7faf9;
}

.flow-steps div {
  min-height: 104px;
  padding: 13px;
}

.flow-steps strong,
.flow-steps span,
.check-list strong,
.check-list span,
.version-list strong,
.version-list span {
  display: block;
}

.flow-steps strong,
.check-list strong,
.version-list strong {
  color: #152033;
}

.flow-steps span,
.check-list span,
.version-list span {
  margin-top: 6px;
  color: #6d7b88;
  line-height: 1.6;
}

.report-score {
  width: 154px;
  height: 154px;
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

.report-score strong {
  color: #152033;
  font-size: 40px;
}

.report-score span {
  color: #6d7b88;
}

.summary-list,
.check-list,
.version-list {
  display: grid;
  gap: 10px;
}

.summary-list p,
.check-list p,
.version-list div {
  margin: 0;
  padding: 13px;
  color: #51626f;
  line-height: 1.65;
}

.check-list p.warn {
  background: #fff8ed;
}

.check-list p.ok {
  background: #eefaf6;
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

@media (max-width: 1160px) {
  .filter-card {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .flow-steps {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}
</style>
