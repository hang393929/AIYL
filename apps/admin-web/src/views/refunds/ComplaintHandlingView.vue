<template>
  <section class="complaint-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">退款与售后 / 客诉处理</p>
        <h1>客诉处理</h1>
        <p>集中处理客户投诉、服务异常、退款协商和补偿方案。页面按受理、分级、指派、处理、复核、回访归档形成闭环，重要节点记录操作日志和处理证据。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开客诉SOP')">处理SOP</el-button>
        <el-button @click="notice('已导出客诉台账')">导出台账</el-button>
        <el-button type="primary" @click="notice('已新建客诉单')">新建客诉</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索客诉单 / 客户 / 手机号 / 订单号" clearable />
      <el-select placeholder="客诉等级" clearable>
        <el-option label="一般" value="normal" />
        <el-option label="重要" value="important" />
        <el-option label="高风险" value="risk" />
        <el-option label="紧急" value="urgent" />
      </el-select>
      <el-select placeholder="处理状态" clearable>
        <el-option label="待受理" value="pending" />
        <el-option label="处理中" value="processing" />
        <el-option label="待复核" value="review" />
        <el-option label="待回访" value="followup" />
        <el-option label="已关闭" value="closed" />
      </el-select>
      <el-select placeholder="客诉类型" clearable>
        <el-option label="服务体验" value="service" />
        <el-option label="退款争议" value="refund" />
        <el-option label="预约排班" value="schedule" />
        <el-option label="沟通态度" value="communication" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="受理开始" end-placeholder="受理结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="complaint-layout">
      <main class="complaint-main">
        <section class="kanban">
          <article v-for="column in columns" :key="column.title" class="column">
            <div class="column-head">
              <strong>{{ column.title }}</strong>
              <span>{{ column.items.length }} 单</span>
            </div>
            <div class="ticket-list">
              <button v-for="item in column.items" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
                <div class="ticket-head">
                  <div>
                    <span>{{ item.no }} · {{ item.source }}</span>
                    <strong>{{ item.customer }} · {{ item.phone }}</strong>
                  </div>
                  <el-tag :type="item.levelType">{{ item.level }}</el-tag>
                </div>
                <p>{{ item.title }}</p>
                <div class="ticket-meta">
                  <span>{{ item.owner }}</span>
                  <span>{{ item.deadline }}</span>
                  <span>{{ item.sla }}</span>
                </div>
              </button>
            </div>
          </article>
        </section>

        <section class="response-board">
          <article v-for="item in responseCards" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前客诉</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.title }}</p>
            </div>
            <el-tag :type="selected.levelType">{{ selected.level }}</el-tag>
          </div>
          <div class="sla-box">
            <strong>{{ selected.sla }}</strong>
            <span>剩余处理时限，超时将升级主管</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>处理方案</strong>
            <span>协商结果</span>
          </div>
          <div class="solution-list">
            <p v-for="solution in selected.solutions" :key="solution.title" :class="{ warn: solution.warn }">
              <strong>{{ solution.title }}</strong>
              <span>{{ solution.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>处理时间线</strong>
            <span>全程留痕</span>
          </div>
          <div class="timeline">
            <p v-for="step in selected.timeline" :key="step.time" :class="{ done: step.done, warn: step.warn }">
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
            <span>操作审计</span>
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
import { computed, ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface ComplaintItem {
  no: string
  customer: string
  phone: string
  title: string
  source: string
  status: string
  level: string
  levelType: TagType
  owner: string
  deadline: string
  sla: string
  solutions: Array<{ title: string; text: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '今日新增', value: '9单', hint: '服务体验 4 单', tone: 'blue' },
  { label: '处理中', value: '16单', hint: '平均响应 18 分钟', tone: 'orange' },
  { label: '高风险客诉', value: '3单', hint: '需主管复核', tone: 'red' },
  { label: '本月关闭', value: '82单', hint: '满意度 93.6%', tone: 'green' },
]

const complaints: ComplaintItem[] = [
  {
    no: 'CP202606240001',
    customer: '周女士',
    phone: '136****6789',
    title: '服务体验争议并申请套餐终止',
    source: '门店客服',
    status: '处理中',
    level: '高风险',
    levelType: 'danger',
    owner: '客服主管 张晓丽',
    deadline: '今日 18:00',
    sla: '3小时12分',
    solutions: [
      { title: '服务暂停', text: '客户套餐账户已暂停，禁止自动预约与核销。', warn: true },
      { title: '退款联动', text: '已关联套餐终止单 PT202606230006。' },
      { title: '补偿方案', text: '主管建议提供一次免费复评和顾问回访。' },
      { title: '风险提示', text: '需专业审核人员确认服务记录表述。', warn: true },
    ],
    timeline: [
      { time: '09:12', text: '客户通过门店客服提交投诉。', done: true },
      { time: '09:20', text: '客服主管受理并标记高风险。', done: true },
      { time: '10:05', text: '已暂停套餐服务并通知门店负责人。', done: true },
      { time: '待处理', text: '等待主管确认退款协商方案。', warn: true },
    ],
  },
  {
    no: 'CP202606240002',
    customer: '李女士',
    phone: '138****5678',
    title: '退款金额计算疑问',
    source: '微信客服',
    status: '待复核',
    level: '重要',
    levelType: 'warning',
    owner: '售后 李佳',
    deadline: '今日 17:30',
    sla: '2小时40分',
    solutions: [
      { title: '金额解释', text: '已说明实收金额与核销收入不同，退款仅针对未使用权益。' },
      { title: '材料补充', text: '需补充客户确认截图。', warn: true },
      { title: '退款申请', text: '已关联 RF202606240001。' },
    ],
    timeline: [
      { time: '10:16', text: '客户咨询可退金额。', done: true },
      { time: '10:25', text: '售后发送金额计算明细。', done: true },
      { time: '待复核', text: '等待主管复核话术与材料。', warn: true },
    ],
  },
  {
    no: 'CP202606230010',
    customer: '王女士',
    phone: '139****5678',
    title: '现金退款凭证待确认',
    source: '财务提交',
    status: '待回访',
    level: '一般',
    levelType: 'success',
    owner: '客服 陈婷婷',
    deadline: '明日 12:00',
    sla: '22小时',
    solutions: [
      { title: '退款完成', text: '微信部分已退款，现金部分等待签收凭证。' },
      { title: '客户回访', text: '需确认客户是否收到现金退款。' },
      { title: '归档材料', text: '上传签收凭证后关闭客诉。' },
    ],
    timeline: [
      { time: '昨日 16:30', text: '财务登记线下退款凭证缺失。', done: true },
      { time: '今日 09:40', text: '客服已电话联系客户。', done: true },
      { time: '待回访', text: '等待客户确认收款。', warn: true },
    ],
  },
  {
    no: 'CP202606220006',
    customer: '陈女士',
    phone: '137****1234',
    title: '预约时间频繁调整',
    source: '小程序',
    status: '已关闭',
    level: '一般',
    levelType: 'success',
    owner: '门店主管 王敏',
    deadline: '已完成',
    sla: '已关闭',
    solutions: [
      { title: '排班优化', text: '已调整调理师排班并补发预约提醒。' },
      { title: '客户确认', text: '客户确认继续服务，不涉及退款。' },
      { title: '关闭归档', text: '满意度回访评分 5 星。' },
    ],
    timeline: [
      { time: '06-22 14:20', text: '客户反馈预约调整频繁。', done: true },
      { time: '06-22 15:00', text: '门店主管重新排班。', done: true },
      { time: '06-23 11:00', text: '客户确认问题解决并关闭。', done: true },
    ],
  },
]

const columns = computed(() => [
  { title: '待受理/处理中', items: complaints.filter((item) => item.status === '处理中') },
  { title: '待复核', items: complaints.filter((item) => item.status === '待复核') },
  { title: '待回访', items: complaints.filter((item) => item.status === '待回访') },
  { title: '已关闭', items: complaints.filter((item) => item.status === '已关闭') },
])

const responseCards = [
  { title: '超时预警', value: '2单', text: '30分钟内需主管介入', warn: true },
  { title: '关联退款', value: '6单', text: '已进入退款审批链路' },
  { title: '关联服务异常', value: '4单', text: '需同步服务记录' },
  { title: '待回访确认', value: '9单', text: '关闭前必须客户确认' },
]

const selected = ref<ComplaintItem>(complaints[0])
const actions = ['指派负责人', '升级主管', '关联退款', '暂停服务', '新增跟进', '关闭客诉']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.complaint-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.column,
.response-board article,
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
    radial-gradient(circle at 90% 18%, rgba(255, 109, 109, 0.14), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #fff7f7 100%);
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
  max-width: 830px;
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

.summary-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.ticket-head span,
.ticket-meta,
.panel-title span,
.solution-list span,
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

.summary-grid .orange {
  border-color: #ffe2b8;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.complaint-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.complaint-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.kanban {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 14px;
}

.column {
  min-height: 540px;
  padding: 14px;
  border-radius: 22px;
  background: #fbfdfc;
}

.column-head,
.ticket-head,
.focus-head,
.panel-title {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  align-items: center;
}

.column-head {
  margin-bottom: 12px;
}

.column-head strong {
  font-size: 18px;
}

.column-head span {
  color: #15966f;
  font-weight: 800;
}

.ticket-list {
  display: grid;
  gap: 12px;
}

.ticket-list button {
  width: 100%;
  padding: 15px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fff;
  text-align: left;
  cursor: pointer;
  transition: 0.18s ease;
}

.ticket-list button:hover,
.ticket-list button.active {
  border-color: #68d2b1;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
  transform: translateY(-2px);
}

.ticket-head strong {
  display: block;
  margin-top: 5px;
  font-size: 16px;
}

.ticket-list p {
  margin: 12px 0;
  color: #536477;
  line-height: 1.6;
}

.ticket-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  font-size: 13px;
}

.ticket-meta span {
  padding: 6px 8px;
  border-radius: 999px;
  background: #f2f6f5;
}

.response-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.response-board article {
  display: grid;
  gap: 6px;
  padding: 16px;
  border-radius: 18px;
}

.response-board article.warn {
  background: #fff7e8;
}

.response-board strong {
  font-size: 24px;
}

.response-board span {
  font-weight: 800;
}

.response-board small {
  color: #718093;
}

.detail-panel {
  position: sticky;
  top: 18px;
}

.detail-card {
  padding: 18px;
  border-radius: 20px;
}

.focus {
  color: #fff;
  background: linear-gradient(150deg, #182633 0%, #b54848 100%);
}

.focus h2 {
  margin: 4px 0 0;
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.sla-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.sla-box strong {
  display: block;
  font-size: 34px;
}

.sla-box span {
  color: rgba(255, 255, 255, 0.76);
}

.solution-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.solution-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.solution-list p {
  display: grid;
  gap: 6px;
}

.solution-list .warn,
.timeline .warn {
  background: #fff7e8;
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
