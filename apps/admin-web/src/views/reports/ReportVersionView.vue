<template>
  <section class="version-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">AI健康报告 / 报告版本</p>
        <h1>报告版本</h1>
        <p>追踪AI生成、人工修改、局部重写、审核发布和撤回形成的版本链。任何客户可见内容变化都必须留存版本。</p>
      </div>
      <div class="head-actions">
        <el-button>版本对比</el-button>
        <el-button type="primary" @click="showMessage('已导出版本审计记录')">导出审计</el-button>
      </div>
    </header>

    <div class="version-shell">
      <main class="version-main">
        <section class="filter-card">
          <el-input placeholder="搜索报告编号 / 客户 / 版本号" clearable />
          <el-select placeholder="版本动作" clearable>
            <el-option label="AI生成" value="generated" />
            <el-option label="人工修改" value="edited" />
            <el-option label="局部重写" value="rewrite" />
            <el-option label="发布" value="published" />
          </el-select>
          <el-select placeholder="状态" clearable>
            <el-option label="草稿" value="draft" />
            <el-option label="审核中" value="review" />
            <el-option label="已发布" value="published" />
            <el-option label="已撤回" value="withdrawn" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="table-card">
          <div class="section-title">
            <div>
              <h2>版本记录</h2>
              <p>每一次生成、修改、审核和发布都会形成版本或审计节点。</p>
            </div>
            <el-button>导出版本列表</el-button>
          </div>
          <el-table :data="versionRows" stripe>
            <el-table-column prop="reportNo" label="报告编号" min-width="150" />
            <el-table-column prop="customer" label="客户" min-width="100" />
            <el-table-column prop="version" label="版本" min-width="90" />
            <el-table-column prop="action" label="动作" min-width="110" />
            <el-table-column prop="operator" label="操作人" min-width="110" />
            <el-table-column prop="time" label="时间" min-width="130" />
            <el-table-column label="状态" min-width="100">
              <template #default="{ row }">
                <el-tag :type="row.statusType">{{ row.status }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="change" label="变更摘要" min-width="220" />
            <el-table-column label="操作" width="140">
              <template #default="{ row }">
                <el-button link type="primary" @click="selectedVersion = row">查看</el-button>
                <el-button link>对比</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="diff-card">
          <div class="section-title compact">
            <h2>版本差异预览</h2>
            <span>{{ selectedVersion.reportNo }} · {{ selectedVersion.version }}</span>
          </div>
          <div class="diff-grid">
            <article v-for="item in diffRows" :key="item.title">
              <strong>{{ item.title }}</strong>
              <p>{{ item.before }}</p>
              <p class="after">{{ item.after }}</p>
            </article>
          </div>
        </section>
      </main>

      <aside class="side-panel">
        <section class="side-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedVersion.customer }}</h2>
              <p>{{ selectedVersion.reportNo }} · {{ selectedVersion.version }}</p>
            </div>
            <el-tag :type="selectedVersion.statusType">{{ selectedVersion.status }}</el-tag>
          </div>
          <div class="version-summary">
            <span>本次动作</span>
            <strong>{{ selectedVersion.action }}</strong>
            <small>{{ selectedVersion.change }}</small>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>版本链路</strong>
            <span>从AI草稿到客户发布</span>
          </div>
          <div class="timeline-list">
            <div v-for="item in timelineRows" :key="item.version">
              <strong>{{ item.version }}</strong>
              <span>{{ item.text }}</span>
            </div>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>引用追溯</strong>
            <span>版本生成依据</span>
          </div>
          <div class="source-list">
            <p v-for="item in sourceRows" :key="item">{{ item }}</p>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'info'

interface VersionRow {
  reportNo: string
  customer: string
  version: string
  action: string
  operator: string
  time: string
  status: string
  statusType: TagType
  change: string
}

const versionRows: VersionRow[] = [
  { reportNo: 'HR202606230001', customer: '李女士', version: 'v1.3', action: '发布', operator: '专业审核人员', time: '今日 15:20', status: '已发布', statusType: 'success', change: '确认风险提示和复评计划，生成客户可见版本' },
  { reportNo: 'HR202606230001', customer: '李女士', version: 'v1.2', action: '人工修改', operator: '张晓丽', time: '今日 14:40', status: '审核中', statusType: 'warning', change: '优化生活方式建议表达，补充免责声明' },
  { reportNo: 'HR202606230001', customer: '李女士', version: 'v1.1', action: '局部重写', operator: 'AI服务', time: '今日 14:10', status: '草稿', statusType: 'info', change: '重新生成调理优先级章节' },
  { reportNo: 'HR202606230001', customer: '李女士', version: 'v1.0', action: 'AI生成', operator: 'AI服务', time: '今日 13:50', status: '草稿', statusType: 'info', change: '基于评估记录生成初稿' },
]

const selectedVersion = ref<VersionRow>(versionRows[0])

const diffRows = [
  { title: '风险提示', before: '修改前：建议关注肩颈状态。', after: '修改后：建议关注肩颈状态，如有明显不适建议咨询专业医疗机构。' },
  { title: '生活方式建议', before: '修改前：保持规律作息。', after: '修改后：结合当前睡眠评分，建议保持规律作息，并在14天后复评。' },
  { title: '下一阶段计划', before: '修改前：安排复评。', after: '修改后：已生成14天复评计划，并同步客户归属顾问。' },
]

const timelineRows = [
  { version: 'v1.0', text: 'AI生成初稿，保存模型调用记录。' },
  { version: 'v1.1', text: 'AI局部重写调理优先级章节。' },
  { version: 'v1.2', text: '人工修改生活方式建议和免责声明。' },
  { version: 'v1.3', text: '审核通过并发布客户可见版本。' },
]

const sourceRows = [
  '评估记录 AS202606230001',
  '评分规则 SR-POSTPARTUM-001 v1.6',
  '报告模板 RT-POSTPARTUM-001 v2.1',
  '提示词模板 PT-REPORT-WARM v1.4',
  '敏感表达检测记录 SC202606230016',
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.version-page {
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

.version-shell {
  display: grid;
  grid-template-columns: minmax(680px, 1fr) 360px;
  gap: 16px;
}

.version-main,
.side-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.filter-card,
.table-card,
.diff-card,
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
.diff-card,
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

.diff-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12px;
}

.diff-grid article,
.timeline-list div,
.source-list p {
  border-radius: 12px;
  background: #f7faf9;
}

.diff-grid article {
  padding: 14px;
}

.diff-grid strong {
  color: #152033;
}

.diff-grid p {
  margin: 10px 0 0;
  color: #6d7b88;
  line-height: 1.6;
}

.diff-grid p.after {
  color: #0f766e;
  background: #eefaf6;
  padding: 10px;
  border-radius: 10px;
}

.version-summary {
  display: grid;
  gap: 6px;
  padding: 18px;
  border-radius: 14px;
  background: #eefaf6;
}

.version-summary span,
.version-summary small {
  color: #6d7b88;
}

.version-summary strong {
  color: #0f766e;
  font-size: 24px;
}

.timeline-list,
.source-list {
  display: grid;
  gap: 10px;
}

.timeline-list div,
.source-list p {
  margin: 0;
  padding: 13px;
}

.timeline-list strong,
.timeline-list span {
  display: block;
}

.timeline-list strong {
  color: #152033;
}

.timeline-list span,
.source-list p {
  color: #6d7b88;
  line-height: 1.6;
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
