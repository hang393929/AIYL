<template>
  <section class="report-task-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 报告解读任务</p>
        <h1>报告解读任务</h1>
        <p>AI健康报告发布后，由健康顾问或专业审核人员进行人工解读，帮助客户理解健康状态分析、生活方式建议、调理建议、风险提示和复评计划。高风险报告必须先完成专业确认。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开解读SOP')">解读SOP</el-button>
        <el-button @click="notice('已导出解读任务')">导出任务</el-button>
        <el-button type="primary" @click="notice('已创建解读任务')">新建任务</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索任务 / 报告编号 / 客户 / 顾问" clearable />
      <el-select placeholder="解读状态" clearable>
        <el-option label="待解读" value="pending" />
        <el-option label="已预约" value="scheduled" />
        <el-option label="解读中" value="doing" />
        <el-option label="已完成" value="done" />
      </el-select>
      <el-select placeholder="风险等级" clearable>
        <el-option label="低风险" value="low" />
        <el-option label="中风险" value="middle" />
        <el-option label="高风险" value="high" />
      </el-select>
      <el-select placeholder="报告类型" clearable>
        <el-option label="产后阶段评估" value="postpartum" />
        <el-option label="经络调理评估" value="meridian" />
        <el-option label="睡眠疲劳评估" value="sleep" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="发布时间开始" end-placeholder="发布时间结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="report-layout">
      <main class="report-main">
        <section class="queue-card">
          <div class="card-title">
            <div>
              <strong>报告解读队列</strong>
              <span>按发布时间、风险等级和客户预约时间排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>待解读</button>
              <button>高风险</button>
              <button>今日预约</button>
            </div>
          </div>

          <div class="task-list">
            <article v-for="task in tasks" :key="task.no" :class="{ active: selected.no === task.no }" @click="selected = task">
              <div class="task-head">
                <div class="customer">
                  <img :src="task.avatar" :alt="task.customer" />
                  <div>
                    <span>{{ task.no }} · {{ task.reportNo }}</span>
                    <h2>{{ task.customer }} · {{ task.phone }}</h2>
                  </div>
                </div>
                <el-tag :type="task.statusType">{{ task.status }}</el-tag>
              </div>

              <p class="task-summary">{{ task.summary }}</p>

              <div class="task-grid">
                <div>
                  <span>报告类型</span>
                  <strong>{{ task.reportType }}</strong>
                </div>
                <div>
                  <span>健康评分</span>
                  <strong>{{ task.score }}</strong>
                </div>
                <div>
                  <span>风险等级</span>
                  <strong>{{ task.risk }}</strong>
                </div>
                <div>
                  <span>计划解读</span>
                  <strong>{{ task.planAt }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in task.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="standard-board">
          <article v-for="item in standards" :key="item.title" :class="{ warn: item.warn }">
            <strong>{{ item.value }}</strong>
            <span>{{ item.title }}</span>
            <small>{{ item.text }}</small>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前解读</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.reportNo }} · {{ selected.reportType }}</p>
            </div>
            <el-tag :type="selected.riskType">{{ selected.risk }}</el-tag>
          </div>
          <div class="score-box">
            <strong>{{ selected.score }}</strong>
            <span>健康评分，仅用于健康状态分析和服务建议参考</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>解读重点</strong>
            <span>先看这里</span>
          </div>
          <div class="focus-list">
            <p v-for="row in selected.focusRows" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>建议话术</strong>
            <span>避免敏感表达</span>
          </div>
          <div class="script-box">
            <p>{{ selected.script }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>解读流程</strong>
            <span>闭环节点</span>
          </div>
          <div class="timeline">
            <p v-for="step in selected.steps" :key="step.time" :class="{ done: step.done, warn: step.warn }">
              <b></b>
              <span>
                <strong>{{ step.time }}</strong>
                <small>{{ step.text }}</small>
              </span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>快捷操作</strong>
            <span>操作留痕</span>
          </div>
          <div class="actions">
            <button v-for="action in actions" :key="action" @click="notice(`已处理：${action}`)">{{ action }}</button>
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

interface ReportTask {
  no: string
  reportNo: string
  customer: string
  phone: string
  avatar: string
  reportType: string
  status: string
  statusType: TagType
  risk: string
  riskType: TagType
  score: string
  planAt: string
  summary: string
  script: string
  tags: string[]
  focusRows: Array<{ label: string; value: string; warn?: boolean }>
  steps: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '待解读报告', value: '32份', hint: '今日需完成 18 份', tone: 'blue' },
  { label: '已预约解读', value: '14份', hint: '电话 9，微信 5', tone: 'green' },
  { label: '高风险待确认', value: '5份', hint: '需专业人员协同', tone: 'red' },
  { label: '今日已完成', value: '21份', hint: '平均时长 8.6 分钟', tone: 'orange' },
]

const tasks: ReportTask[] = [
  {
    no: 'RI202606240001',
    reportNo: 'HR202606240006',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    reportType: '产后阶段评估',
    status: '已预约',
    statusType: 'warning',
    risk: '中风险',
    riskType: 'warning',
    score: '76分',
    planAt: '今日 19:30',
    summary: '客户已查看报告，重点关注睡眠、疲劳和肩颈状态，需顾问今晚电话解读。',
    tags: ['报告已读', '产后恢复', '需复评'],
    script: '您好，我会先和您说明本次健康状态分析的摘要、重点关注问题、生活方式建议和下一阶段复评计划。报告用于健康管理参考，若有明显不适或异常情况，建议及时咨询专业医疗机构。',
    focusRows: [
      { label: '重点关注', value: '睡眠、疲劳、肩颈' },
      { label: '调理优先级', value: '生活作息 + 肩颈放松' },
      { label: '复评时间', value: '14天后' },
      { label: '服务建议', value: '产后恢复基础方案' },
    ],
    steps: [
      { time: '今日 09:10', text: '报告发布后生成解读任务。', done: true },
      { time: '今日 10:35', text: '微信触达，客户预约晚间电话。', done: true },
      { time: '今日 19:30', text: '待电话解读。', warn: true },
    ],
  },
  {
    no: 'RI202606240002',
    reportNo: 'HR202606240009',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    reportType: '经络调理评估',
    status: '待专业确认',
    statusType: 'danger',
    risk: '高风险',
    riskType: 'danger',
    score: '61分',
    planAt: '今日 16:00',
    summary: '报告包含高风险提示，必须先由专业审核人员确认后再向客户解读。',
    tags: ['高风险', '服务暂停', '专业协同'],
    script: '本次报告里有一些需要重点关注的信息，我们会先由专业人员协助确认，再由顾问向您说明风险提示和后续建议。若目前有明显不适或紧急情况，建议优先咨询专业医疗机构。',
    focusRows: [
      { label: '风险标识', value: '高风险', warn: true },
      { label: '自动限制', value: '暂停自动推荐与自动发布', warn: true },
      { label: '服务建议', value: '需人工确认后提供' },
      { label: '复评安排', value: '主管确认后生成' },
    ],
    steps: [
      { time: '今日 08:40', text: '高风险报告发布触发解读任务。', done: true },
      { time: '今日 09:00', text: '已分派专业审核人员协同。', done: true },
      { time: '今日 16:00', text: '等待专业确认后解读。', warn: true },
    ],
  },
  {
    no: 'RI202606240003',
    reportNo: 'HR202606230021',
    customer: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    reportType: '睡眠疲劳评估',
    status: '已完成',
    statusType: 'success',
    risk: '低风险',
    riskType: 'success',
    score: '82分',
    planAt: '昨日 15:20',
    summary: '报告解读已完成，客户同意安排阶段复评并继续跟进睡眠改善。',
    tags: ['已解读', '已预约复评', '复购机会'],
    script: '已完成解读，客户认可睡眠和疲劳改善方向，后续通过复评确认阶段变化。',
    focusRows: [
      { label: '重点关注', value: '睡眠质量、疲劳感' },
      { label: '客户反馈', value: '愿意继续复评' },
      { label: '下次预约', value: '06-25 10:30' },
      { label: '机会阶段', value: '复购机会' },
    ],
    steps: [
      { time: '昨日 09:00', text: '报告解读任务生成。', done: true },
      { time: '昨日 15:20', text: '电话解读完成。', done: true },
      { time: '昨日 15:30', text: '已创建复评预约。', done: true },
    ],
  },
]

const selected = ref<ReportTask>(tasks[0])

const standards = [
  { title: '发布后解读', value: '48h', text: '报告发布后48小时内完成首次解读。' },
  { title: '高风险协同', value: '100%', text: '高风险报告必须专业人员确认。', warn: true },
  { title: '免责声明', value: '必读', text: '解读时强调报告为健康管理参考。' },
  { title: '复评计划', value: '自动回流', text: '解读结果同步复评和客户时间轴。' },
]

const actions = ['电话解读', '微信触达', '专业协同', '标记完成', '生成复评', '查看报告']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.report-task-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.queue-card,
.standard-board article,
.detail-card {
  border: 1px solid #e5edf0;
  background: #fff;
  box-shadow: 0 18px 46px rgba(30, 45, 43, 0.06);
}

.page-hero {
  display: flex;
  justify-content: space-between;
  gap: 24px;
  padding: 28px;
  border-radius: 22px;
  background:
    radial-gradient(circle at 90% 18%, rgba(137, 109, 255, 0.14), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #f8f6ff 100%);
}

.eyebrow {
  margin: 0 0 8px;
  color: #15966f;
  font-weight: 800;
}

.page-hero h1 {
  margin: 0;
  font-size: 34px;
}

.page-hero p:last-child {
  max-width: 860px;
  margin: 10px 0 0;
  color: #657688;
  line-height: 1.8;
}

.hero-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.toolbar {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr auto;
  gap: 12px;
  padding: 18px;
  border-radius: 18px;
}

.summary-grid,
.standard-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.standard-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.customer span,
.task-grid span,
.panel-title span,
.focus-list span,
.timeline small {
  color: #718093;
}

.summary-grid strong {
  display: block;
  margin: 8px 0 6px;
  font-size: 28px;
}

.summary-grid .blue {
  border-color: #dcecff;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.summary-grid .orange {
  border-color: #ffe2b8;
}

.report-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.report-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.queue-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.task-head,
.customer,
.focus-head,
.panel-title,
.focus-list p {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
}

.card-title strong {
  display: block;
  margin-bottom: 4px;
  font-size: 18px;
}

.switch-tabs {
  display: flex;
  gap: 8px;
}

.switch-tabs button {
  border: 0;
  border-radius: 999px;
  padding: 8px 13px;
  color: #667789;
  background: #f1f5f4;
  cursor: pointer;
}

.switch-tabs .active {
  color: #fff;
  background: #17a678;
}

.task-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.task-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.task-list article:hover,
.task-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.customer {
  justify-content: flex-start;
}

.customer img {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  object-fit: cover;
}

.customer h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.task-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.task-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.task-grid div,
.focus-list p,
.script-box,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.task-grid strong {
  display: block;
  margin-top: 6px;
}

.tag-row {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 12px;
}

.tag-row span {
  padding: 6px 10px;
  border-radius: 999px;
  color: #177f62;
  background: #edf9f4;
  font-size: 12px;
  font-weight: 800;
}

.standard-board article {
  display: grid;
  gap: 6px;
}

.standard-board article.warn {
  background: #fff7e8;
}

.standard-board strong {
  font-size: 24px;
}

.standard-board span {
  font-weight: 800;
}

.standard-board small {
  color: #718093;
  line-height: 1.6;
}

.detail-panel {
  position: sticky;
  top: 18px;
}

.detail-card {
  border-radius: 20px;
}

.focus {
  color: #fff;
  background: linear-gradient(150deg, #182633 0%, #6d55c6 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.score-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.score-box strong {
  display: block;
  font-size: 36px;
}

.score-box span {
  color: rgba(255, 255, 255, 0.76);
}

.focus-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.focus-list p.warn {
  background: #fff7e8;
}

.script-box {
  margin-top: 14px;
}

.script-box p {
  margin: 0;
  color: #536477;
  line-height: 1.8;
}

.timeline p {
  display: grid;
  grid-template-columns: 14px 1fr;
  gap: 10px;
}

.timeline b {
  width: 10px;
  height: 10px;
  margin-top: 5px;
  border-radius: 50%;
  background: #cbd5dc;
}

.timeline p.done b {
  background: #18a978;
}

.timeline p.warn {
  background: #fff7e8;
}

.timeline p.warn b {
  background: #f39c12;
}

.timeline strong,
.timeline small {
  display: block;
}

.actions {
  grid-template-columns: repeat(2, 1fr);
}

.actions button {
  border: 0;
  border-radius: 12px;
  padding: 12px 10px;
  color: #177f62;
  background: #edf9f4;
  font-weight: 800;
  cursor: pointer;
}
</style>
