<template>
  <section class="log-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">AI健康报告 / AI生成记录</p>
        <h1>AI生成记录</h1>
        <p>审计每一次报告生成、章节重写、润色和风险识别调用，记录模型、提示词版本、Token、费用、输入脱敏和输出审核状态。</p>
      </div>
      <div class="head-actions">
        <el-button>导出调用明细</el-button>
        <el-button type="primary" @click="showMessage('已刷新AI生成记录')">刷新记录</el-button>
      </div>
    </header>

    <section class="metric-strip">
      <article v-for="item in metrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="log-shell">
      <main class="log-main">
        <section class="filter-card">
          <el-input placeholder="搜索任务编号 / 报告编号 / 客户" clearable />
          <el-select placeholder="调用类型" clearable>
            <el-option label="整篇生成" value="full" />
            <el-option label="章节重写" value="section" />
            <el-option label="AI润色" value="polish" />
            <el-option label="风险识别" value="risk" />
          </el-select>
          <el-select placeholder="任务状态" clearable>
            <el-option label="成功" value="success" />
            <el-option label="失败" value="failed" />
            <el-option label="处理中" value="running" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="table-card">
          <div class="section-title">
            <div>
              <h2>生成任务明细</h2>
              <p>AI生成内容只进入业务系统审核流程，不能直接发布或改动交易、核销、财务数据。</p>
            </div>
            <el-button>导出审计</el-button>
          </div>
          <el-table :data="logRows" stripe>
            <el-table-column prop="taskNo" label="任务编号" min-width="150" />
            <el-table-column prop="reportNo" label="报告编号" min-width="150" />
            <el-table-column prop="customer" label="客户" min-width="100" />
            <el-table-column prop="type" label="调用类型" min-width="100" />
            <el-table-column prop="model" label="模型" min-width="120" />
            <el-table-column prop="tokens" label="Token" min-width="100" />
            <el-table-column prop="cost" label="费用" min-width="90" />
            <el-table-column label="状态" min-width="90">
              <template #default="{ row }">
                <el-tag :type="row.statusType">{{ row.status }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="createdAt" label="时间" min-width="130" />
            <el-table-column label="操作" width="130">
              <template #default="{ row }">
                <el-button link type="primary" @click="selectedLog = row">查看</el-button>
                <el-button link>重试</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="pipeline-card">
          <div class="section-title compact">
            <h2>调用链路</h2>
            <span>输入到审核全程留痕</span>
          </div>
          <div class="pipeline-grid">
            <div v-for="item in pipeline" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </div>
          </div>
        </section>
      </main>

      <aside class="side-panel">
        <section class="side-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedLog.taskNo }}</h2>
              <p>{{ selectedLog.reportNo }} · {{ selectedLog.type }}</p>
            </div>
            <el-tag :type="selectedLog.statusType">{{ selectedLog.status }}</el-tag>
          </div>
          <div class="cost-box">
            <span>本次消耗</span>
            <strong>{{ selectedLog.tokens }}</strong>
            <small>{{ selectedLog.cost }} · {{ selectedLog.model }}</small>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>输入与输出摘要</strong>
            <span>仅展示脱敏摘要</span>
          </div>
          <div class="summary-list">
            <p v-for="item in selectedLog.summary" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>治理检查</strong>
            <span>调用后校验</span>
          </div>
          <div class="check-list">
            <p v-for="item in selectedLog.checks" :key="item.title" :class="item.tone">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </p>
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

interface LogRow {
  taskNo: string
  reportNo: string
  customer: string
  type: string
  model: string
  tokens: string
  cost: string
  status: string
  statusType: TagType
  createdAt: string
  summary: string[]
  checks: Array<{ title: string; desc: string; tone: string }>
}

const metrics = [
  { label: '今日调用', value: '186', hint: '成功率 96.8%', tone: 'green' },
  { label: 'Token消耗', value: '1.28M', hint: '较昨日 +8.4%', tone: 'blue' },
  { label: '预估费用', value: '¥426.80', hint: '报告生成占 72%', tone: 'orange' },
  { label: '失败任务', value: '6', hint: '3个可重试', tone: 'red' },
]

const logRows: LogRow[] = [
  {
    taskNo: 'AIT202606230001',
    reportNo: 'HR202606230001',
    customer: '李女士',
    type: '整篇生成',
    model: 'report-pro',
    tokens: '18,620',
    cost: '¥6.42',
    status: '成功',
    statusType: 'success',
    createdAt: '今日 14:20',
    summary: ['输入数据已完成结构化脱敏。', '输出保存为报告版本 v1.0。', '任务完成后进入敏感表达检测。'],
    checks: [
      { title: '脱敏校验', desc: '手机号和健康敏感字段已按权限处理。', tone: 'ok' },
      { title: '输出留痕', desc: '生成内容已保存版本，不直接发布。', tone: 'ok' },
      { title: '费用统计', desc: 'Token与费用已写入调用记录。', tone: 'ok' },
    ],
  },
  {
    taskNo: 'AIT202606230002',
    reportNo: 'HR202606230002',
    customer: '王女士',
    type: '章节重写',
    model: 'report-pro',
    tokens: '6,420',
    cost: '¥2.18',
    status: '成功',
    statusType: 'success',
    createdAt: '今日 13:40',
    summary: ['重写风险提示章节。', '孕期阶段风险标识已保留。', '输出进入人工复核。'],
    checks: [
      { title: '风险保留', desc: '未移除中风险标识。', tone: 'ok' },
      { title: '表达检查', desc: '建议继续敏感词检测。', tone: 'warn' },
      { title: '审核流向', desc: '已进入待审核队列。', tone: 'ok' },
    ],
  },
  {
    taskNo: 'AIT202606230003',
    reportNo: 'HR202606220018',
    customer: '陈女士',
    type: '风险识别',
    model: 'risk-lite',
    tokens: '3,120',
    cost: '¥0.86',
    status: '失败',
    statusType: 'danger',
    createdAt: '昨日 18:40',
    summary: ['风险识别任务超时。', '未写入客户可见内容。', '可在修正输入后重试。'],
    checks: [
      { title: '失败隔离', desc: '失败任务未影响报告状态。', tone: 'ok' },
      { title: '重试建议', desc: '建议缩小输入范围后重试。', tone: 'warn' },
      { title: '审计记录', desc: '失败原因已记录。', tone: 'ok' },
    ],
  },
]

const selectedLog = ref<LogRow>(logRows[0])

const pipeline = [
  { title: '授权数据读取', desc: '只取客户授权范围内的评估数据。' },
  { title: '结构化脱敏', desc: '输入前处理手机号和健康敏感字段。' },
  { title: '模型调用', desc: '记录模型、提示词版本、Token和费用。' },
  { title: '结果入库', desc: 'AI输出保存为草稿版本。' },
  { title: '审核流转', desc: '敏感检测和人工审核后才可发布。' },
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.log-page {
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

.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-head h1 { margin: 8px 0 10px; color: #132521; font-size: 32px; }
.page-head p { max-width: 820px; margin: 0; color: #5d6d78; line-height: 1.8; }
.head-actions { display: flex; align-items: flex-start; gap: 10px; }

.metric-strip {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.metric-strip article,
.filter-card,
.table-card,
.pipeline-card,
.side-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.metric-strip article {
  position: relative;
  overflow: hidden;
  padding: 18px;
}

.metric-strip article::after {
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

.metric-strip span,
.metric-strip small { color: #6d7b88; }
.metric-strip strong { display: block; margin: 9px 0 5px; color: #152033; font-size: 26px; }
.green { color: #20a36b; }
.blue { color: #4b8fd8; }
.orange { color: #f09a2a; }
.red { color: #e65a5a; }

.log-shell {
  display: grid;
  grid-template-columns: minmax(660px, 1fr) 350px;
  gap: 16px;
}

.log-main,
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
.pipeline-card,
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

.section-title.compact { align-items: center; }
.section-title h2,
.detail-head h2 { margin: 0; color: #152033; font-size: 18px; }
.section-title p,
.section-title span,
.detail-head p { margin: 6px 0 0; color: #6d7b88; }

.pipeline-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 10px;
}

.pipeline-grid div,
.summary-list p,
.check-list p {
  border-radius: 12px;
  background: #f7faf9;
}

.pipeline-grid div { min-height: 104px; padding: 13px; }
.pipeline-grid strong,
.pipeline-grid span,
.check-list strong,
.check-list span { display: block; }
.pipeline-grid strong,
.check-list strong { color: #152033; }
.pipeline-grid span,
.check-list span { margin-top: 6px; color: #6d7b88; line-height: 1.6; }

.cost-box {
  display: grid;
  gap: 6px;
  padding: 18px;
  border-radius: 14px;
  background: #eefaf6;
}
.cost-box span,
.cost-box small { color: #6d7b88; }
.cost-box strong { color: #0f766e; font-size: 28px; }

.summary-list,
.check-list { display: grid; gap: 10px; }
.summary-list p,
.check-list p { margin: 0; padding: 13px; color: #51626f; line-height: 1.65; }
.check-list p.warn { background: #fff8ed; }
.check-list p.ok { background: #eefaf6; }

.panel-head { margin-bottom: 12px; }
.panel-head strong,
.panel-head span { display: block; }
.panel-head strong { color: #152033; }
.panel-head span { margin-top: 4px; color: #6d7b88; }
</style>
