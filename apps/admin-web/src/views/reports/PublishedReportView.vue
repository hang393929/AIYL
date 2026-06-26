<template>
  <section class="published-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">AI健康报告 / 已发布报告</p>
        <h1>已发布报告</h1>
        <p>管理已发布给客户的报告、分享版、PDF导出、撤回记录和版本追溯。发布后内容变更必须形成新版本或撤回记录。</p>
      </div>
      <div class="head-actions">
        <el-button>批量导出</el-button>
        <el-button type="primary" @click="showMessage('已生成发布统计')">发布统计</el-button>
      </div>
    </header>

    <section class="publish-strip">
      <article v-for="item in publishStats" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="published-shell">
      <main class="published-main">
        <section class="filter-card">
          <el-input placeholder="搜索客户 / 报告编号 / 分享码" clearable />
          <el-select placeholder="发布渠道" clearable>
            <el-option label="客户小程序" value="miniapp" />
            <el-option label="PDF导出" value="pdf" />
            <el-option label="员工解读" value="staff" />
          </el-select>
          <el-select placeholder="报告状态" clearable>
            <el-option label="已发布" value="published" />
            <el-option label="已撤回" value="withdrawn" />
            <el-option label="已过期" value="expired" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="table-card">
          <div class="section-title">
            <div>
              <h2>发布报告列表</h2>
              <p>展示客户可见版本、发布渠道、阅读状态、撤回状态和审核来源。</p>
            </div>
            <el-button>导出发布记录</el-button>
          </div>
          <el-table :data="publishedRows" stripe>
            <el-table-column prop="no" label="报告编号" min-width="150" />
            <el-table-column prop="customer" label="客户" min-width="100" />
            <el-table-column prop="version" label="发布版本" min-width="100" />
            <el-table-column prop="channel" label="渠道" min-width="110" />
            <el-table-column prop="publishedAt" label="发布时间" min-width="130" />
            <el-table-column prop="reader" label="阅读状态" min-width="110" />
            <el-table-column label="状态" min-width="100">
              <template #default="{ row }">
                <el-tag :type="row.statusType">{{ row.status }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="reviewer" label="审核人" min-width="110" />
            <el-table-column label="操作" width="170">
              <template #default="{ row }">
                <el-button link type="primary" @click="selectedReport = row">查看</el-button>
                <el-button link>撤回</el-button>
                <el-button link>分享</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="timeline-card">
          <div class="section-title compact">
            <h2>发布后业务跟进</h2>
            <span>报告发布不等于服务完成</span>
          </div>
          <div class="follow-grid">
            <div v-for="item in followItems" :key="item.title">
              <strong>{{ item.value }}</strong>
              <span>{{ item.title }}</span>
              <small>{{ item.hint }}</small>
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
            <el-tag :type="selectedReport.statusType">{{ selectedReport.status }}</el-tag>
          </div>
          <div class="share-box">
            <span>分享码</span>
            <strong>{{ selectedReport.shareCode }}</strong>
            <small>{{ selectedReport.channel }} · {{ selectedReport.reader }}</small>
          </div>
          <div class="summary-list">
            <p v-for="item in selectedReport.summary" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>发布审计</strong>
            <span>不可物理删除</span>
          </div>
          <div class="audit-list">
            <div v-for="item in publishLogs" :key="item.time">
              <strong>{{ item.time }}</strong>
              <span>{{ item.text }}</span>
            </div>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>可执行动作</strong>
            <span>均需留痕</span>
          </div>
          <div class="action-list">
            <button v-for="item in actions" :key="item" @click="showMessage(`已执行：${item}`)">{{ item }}</button>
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

interface PublishedRow {
  no: string
  customer: string
  version: string
  channel: string
  publishedAt: string
  reader: string
  status: string
  statusType: TagType
  reviewer: string
  shareCode: string
  summary: string[]
}

const publishStats = [
  { label: '已发布报告', value: '196', hint: '本月 +42', tone: 'green' },
  { label: '客户已阅读', value: '142', hint: '阅读率 72.4%', tone: 'blue' },
  { label: '待解读任务', value: '28', hint: '24小时内完成', tone: 'orange' },
  { label: '撤回记录', value: '6', hint: '均已留痕', tone: 'purple' },
]

const publishedRows: PublishedRow[] = [
  {
    no: 'HR202606220016',
    customer: '李女士',
    version: 'v1.3',
    channel: '客户小程序',
    publishedAt: '今日 09:30',
    reader: '已阅读',
    status: '已发布',
    statusType: 'success',
    reviewer: '专业审核人员',
    shareCode: 'SHR-8F21',
    summary: ['客户已阅读报告。', '已生成报告解读任务。', '下一阶段复评计划为14天后。'],
  },
  {
    no: 'HR202606210012',
    customer: '周女士',
    version: 'v1.1',
    channel: 'PDF导出',
    publishedAt: '昨日 16:40',
    reader: '员工解读',
    status: '已发布',
    statusType: 'success',
    reviewer: '李佳',
    shareCode: 'PDF-4429',
    summary: ['PDF带导出水印。', '已记录导出操作日志。', '客户尚未确认复评时间。'],
  },
  {
    no: 'HR202606200009',
    customer: '王女士',
    version: 'v1.0',
    channel: '客户小程序',
    publishedAt: '06-20 14:10',
    reader: '未阅读',
    status: '已过期',
    statusType: 'warning',
    reviewer: '客服主管',
    shareCode: 'SHR-1C82',
    summary: ['分享链接已过期。', '可重新生成分享版。', '报告原版本仍保留发布记录。'],
  },
]

const selectedReport = ref<PublishedRow>(publishedRows[0])

const followItems = [
  { title: '报告解读任务', value: '28', hint: '待健康顾问处理' },
  { title: '已转方案建议', value: '64', hint: '需客户确认' },
  { title: '复评计划生成', value: '86', hint: '按评分规则生成' },
  { title: '客户反馈待处理', value: '12', hint: '含风险疑问 3 条' },
]

const publishLogs = [
  { time: '09:30', text: '审核通过并发布至客户小程序。' },
  { time: '09:32', text: '生成客户分享版和阅读链接。' },
  { time: '10:08', text: '客户首次阅读报告。' },
]

const actions = ['重新生成分享版', '导出带水印PDF', '创建报告解读任务', '撤回并记录原因']

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.published-page {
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

.publish-strip {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.publish-strip article,
.filter-card,
.table-card,
.timeline-card,
.side-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.publish-strip article {
  position: relative;
  overflow: hidden;
  padding: 18px;
}

.publish-strip article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 82px;
  height: 82px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.publish-strip span,
.publish-strip small {
  color: #6d7b88;
}

.publish-strip strong {
  display: block;
  margin: 9px 0 5px;
  color: #152033;
  font-size: 26px;
}

.green { color: #20a36b; }
.blue { color: #4b8fd8; }
.orange { color: #f09a2a; }
.purple { color: #8d5ce6; }

.published-shell {
  display: grid;
  grid-template-columns: minmax(640px, 1fr) 350px;
  gap: 16px;
}

.published-main,
.side-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.filter-card {
  display: grid;
  grid-template-columns: minmax(220px, 1.6fr) repeat(2, minmax(130px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.table-card,
.timeline-card,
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

.follow-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.follow-grid div,
.summary-list p,
.audit-list div,
.action-list button {
  border-radius: 12px;
  background: #f7faf9;
}

.follow-grid div {
  min-height: 112px;
  padding: 15px;
}

.follow-grid strong,
.follow-grid span,
.follow-grid small,
.audit-list strong,
.audit-list span {
  display: block;
}

.follow-grid strong {
  color: #152033;
  font-size: 26px;
}

.follow-grid span,
.follow-grid small,
.audit-list span {
  color: #6d7b88;
}

.share-box {
  display: grid;
  gap: 6px;
  padding: 18px;
  border-radius: 14px;
  background: #eefaf6;
}

.share-box span,
.share-box small {
  color: #6d7b88;
}

.share-box strong {
  color: #0f766e;
  font-size: 28px;
}

.summary-list,
.audit-list,
.action-list {
  display: grid;
  gap: 10px;
  margin-top: 12px;
}

.summary-list p,
.audit-list div,
.action-list button {
  margin: 0;
  padding: 13px;
  color: #51626f;
  line-height: 1.65;
}

.audit-list strong {
  color: #152033;
}

.action-list button {
  border: 0;
  color: #0f766e;
  text-align: left;
  cursor: pointer;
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
