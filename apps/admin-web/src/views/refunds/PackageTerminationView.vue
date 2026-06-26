<template>
  <section class="termination-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">退款与售后 / 套餐终止</p>
        <h1>套餐终止</h1>
        <p>处理客户套餐提前终止，联动退款申请、账户冻结、未使用权益冲销、提成与渠道分成冲销、财务对账和回访任务。终止不删除原账户，只记录状态变化和调整明细。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开终止规则')">终止规则</el-button>
        <el-button @click="notice('已导出终止台账')">导出台账</el-button>
        <el-button type="primary" @click="notice('已创建套餐终止申请')">新建终止</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索终止单 / 套餐账户 / 客户 / 订单号" clearable />
      <el-select placeholder="终止状态" clearable>
        <el-option label="待确认" value="pending" />
        <el-option label="权益冻结" value="frozen" />
        <el-option label="退款处理中" value="refund" />
        <el-option label="已终止" value="done" />
      </el-select>
      <el-select placeholder="终止原因" clearable>
        <el-option label="客户主动申请" value="customer" />
        <el-option label="客诉协商" value="complaint" />
        <el-option label="服务禁忌" value="risk" />
        <el-option label="长期未到店" value="inactive" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="申请开始" end-placeholder="申请结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="termination-layout">
      <main class="termination-main">
        <section class="account-list">
          <article v-for="item in terminations" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="account-head">
              <div class="customer">
                <img :src="item.avatar" :alt="item.customer" />
                <div>
                  <span>{{ item.no }} · {{ item.accountNo }}</span>
                  <h2>{{ item.customer }} · {{ item.packageName }}</h2>
                </div>
              </div>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>

            <p class="reason">{{ item.reason }}</p>

            <div class="progress-box">
              <div class="progress-title">
                <span>权益使用进度</span>
                <strong>{{ item.usedTimes }}/{{ item.totalTimes }} 次</strong>
              </div>
              <el-progress :percentage="item.progress" :stroke-width="10" :show-text="false" />
            </div>

            <div class="amount-grid">
              <div>
                <span>实收金额</span>
                <strong>{{ item.paidAmount }}</strong>
              </div>
              <div>
                <span>已核销收入</span>
                <strong>{{ item.writeoffAmount }}</strong>
              </div>
              <div>
                <span>未核销余额</span>
                <strong>{{ item.balanceAmount }}</strong>
              </div>
              <div class="highlight">
                <span>建议可退</span>
                <strong>{{ item.refundAmount }}</strong>
              </div>
            </div>
          </article>
        </section>

        <section class="rule-board">
          <article v-for="rule in rules" :key="rule.title">
            <strong>{{ rule.title }}</strong>
            <span>{{ rule.text }}</span>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前终止</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.orderNo }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="refund-box">
            <strong>{{ selected.refundAmount }}</strong>
            <span>建议可退，需结合审批结果和支付流水执行</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>终止处理链路</strong>
            <span>闭环节点</span>
          </div>
          <div class="step-list">
            <p v-for="step in selected.steps" :key="step.title" :class="{ done: step.done, warn: step.warn }">
              <b></b>
              <span>
                <strong>{{ step.title }}</strong>
                <small>{{ step.text }}</small>
              </span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>冲销与影响</strong>
            <span>不可直接删除</span>
          </div>
          <div class="impact-list">
            <p v-for="impact in selected.impacts" :key="impact.title" :class="{ warn: impact.warn }">
              <strong>{{ impact.title }}</strong>
              <span>{{ impact.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>快捷操作</strong>
            <span>权限控制</span>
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

interface TerminationItem {
  no: string
  accountNo: string
  orderNo: string
  customer: string
  avatar: string
  packageName: string
  status: string
  statusType: TagType
  reason: string
  totalTimes: number
  usedTimes: number
  progress: number
  paidAmount: string
  writeoffAmount: string
  balanceAmount: string
  refundAmount: string
  steps: Array<{ title: string; text: string; done?: boolean; warn?: boolean }>
  impacts: Array<{ title: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '待处理终止', value: '11单', hint: '含客诉协商 3 单', tone: 'orange' },
  { label: '已冻结账户', value: '7个', hint: '禁止预约与核销', tone: 'blue' },
  { label: '预计可退', value: '¥58,214', hint: '扣除已核销收入', tone: 'red' },
  { label: '本月已终止', value: '24单', hint: '均已留痕归档', tone: 'green' },
]

const terminations: TerminationItem[] = [
  {
    no: 'PT202606240001',
    accountNo: 'PA202606120009',
    orderNo: 'OD202606120021',
    customer: '李女士',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '产后恢复8次标准套餐',
    status: '权益冻结',
    statusType: 'warning',
    reason: '客户因时间安排申请终止套餐，剩余权益需冻结后进入退款审批。',
    totalTimes: 8,
    usedTimes: 1,
    progress: 13,
    paidAmount: '¥8,960',
    writeoffAmount: '¥1,120',
    balanceAmount: '¥7,840',
    refundAmount: '¥7,840',
    steps: [
      { title: '客户申请', text: '售后已登记终止原因与客户确认记录。', done: true },
      { title: '账户冻结', text: '剩余7次已冻结，禁止继续预约。', done: true },
      { title: '退款审批', text: '待业务主管确认可退金额。', warn: true },
      { title: '财务退款', text: '审批通过后生成退款流水。' },
    ],
    impacts: [
      { title: '服务权益', text: '剩余7次冲销，不影响已核销1次收入。', warn: true },
      { title: '销售提成', text: '待结算提成¥392冻结，退款完成后冲销。' },
      { title: '渠道分成', text: '医院渠道分成按退款后实收金额重算。' },
      { title: '回访任务', text: '终止完成后生成售后满意度回访。' },
    ],
  },
  {
    no: 'PT202606230006',
    accountNo: 'PA202606050018',
    orderNo: 'OD202606050032',
    customer: '周女士',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '经络调理12次改善套餐',
    status: '退款处理中',
    statusType: 'info',
    reason: '客诉协商后终止套餐，已完成主管复核，等待银行卡退款回调。',
    totalTimes: 12,
    usedTimes: 4,
    progress: 33,
    paidAmount: '¥12,560',
    writeoffAmount: '¥4,186',
    balanceAmount: '¥8,374',
    refundAmount: '¥8,374',
    steps: [
      { title: '客诉处理', text: '客诉结论已归档。', done: true },
      { title: '主管复核', text: '终止方案与退款金额已确认。', done: true },
      { title: '退款执行', text: '银行卡退款已提交，等待回调。', warn: true },
      { title: '终止归档', text: '退款成功后更新账户状态。' },
    ],
    impacts: [
      { title: '服务暂停', text: '账户已暂停，员工端不可发起服务记录。', warn: true },
      { title: '服务提成', text: '已结算部分保留，生成负向调整。' },
      { title: '财务对账', text: '退款流水进入差异复核队列。' },
    ],
  },
  {
    no: 'PT202606220004',
    accountNo: 'PA202605280011',
    orderNo: 'OD202605280018',
    customer: '陈女士',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '睡眠改善6次套餐',
    status: '待确认',
    statusType: 'danger',
    reason: '连续90天未到店，顾问发起终止提醒，需客户二次确认。',
    totalTimes: 6,
    usedTimes: 2,
    progress: 33,
    paidAmount: '¥3,600',
    writeoffAmount: '¥1,200',
    balanceAmount: '¥2,400',
    refundAmount: '¥2,400',
    steps: [
      { title: '顾问发起', text: '已发起长期未到店终止提醒。', done: true },
      { title: '客户确认', text: '待客户确认是否终止或延期。', warn: true },
      { title: '账户冻结', text: '确认终止后冻结剩余4次。' },
    ],
    impacts: [
      { title: '客户确认', text: '未取得确认前不得执行退款。', warn: true },
      { title: '复购影响', text: '终止后客户分层转为沉睡待召回。' },
      { title: '回访任务', text: '需生成顾问电话回访。' },
    ],
  },
]

const selected = ref<TerminationItem>(terminations[0])

const rules = [
  { title: '收入口径', text: '只冲销未使用权益，已完成服务对应核销收入不回滚。' },
  { title: '账户控制', text: '终止处理中必须冻结预约、核销、转赠和延期操作。' },
  { title: '状态留痕', text: '账户从正常到冻结、终止均记录状态日志和操作人。' },
  { title: '财务联动', text: '退款完成后同步订单、账户、退款流水和对账批次。' },
]

const actions = ['冻结账户', '生成退款申请', '冲销预览', '客户确认', '查看订单', '生成回访']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.termination-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.account-list,
.rule-board article,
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
    radial-gradient(circle at 90% 20%, rgba(255, 138, 101, 0.16), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #fff8f6 100%);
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
  max-width: 840px;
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
  grid-template-columns: 2fr 1fr 1fr 1.6fr auto;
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
.customer span,
.amount-grid span,
.panel-title span,
.step-list small,
.impact-list span {
  color: #718093;
}

.summary-grid strong {
  display: block;
  margin: 8px 0 6px;
  font-size: 28px;
}

.summary-grid .orange {
  border-color: #ffe2b8;
}

.summary-grid .blue {
  border-color: #dcecff;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.termination-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.termination-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.account-list {
  display: grid;
  gap: 14px;
  padding: 18px;
  border-radius: 22px;
}

.account-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.account-list article:hover,
.account-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.account-head,
.customer,
.progress-title,
.focus-head,
.panel-title {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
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

.reason {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.progress-box {
  padding: 14px;
  border-radius: 16px;
  background: #f7faf9;
}

.progress-title {
  margin-bottom: 10px;
}

.amount-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
  margin-top: 12px;
}

.amount-grid div,
.step-list p,
.impact-list p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.amount-grid strong {
  display: block;
  margin-top: 6px;
  font-size: 18px;
}

.amount-grid .highlight {
  color: #c93f3f;
  background: #fff4f2;
}

.rule-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.rule-board article {
  display: grid;
  gap: 8px;
  padding: 16px;
  border-radius: 18px;
}

.rule-board span {
  color: #657688;
  line-height: 1.7;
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
  background: linear-gradient(150deg, #182633 0%, #a35836 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.refund-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.refund-box strong {
  display: block;
  font-size: 36px;
}

.refund-box span {
  color: rgba(255, 255, 255, 0.76);
}

.step-list,
.impact-list,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.step-list p {
  display: grid;
  grid-template-columns: 14px 1fr;
  gap: 10px;
}

.step-list b {
  width: 10px;
  height: 10px;
  margin-top: 5px;
  border-radius: 50%;
  background: #cbd5dc;
}

.step-list p.done b {
  background: #18a978;
}

.step-list p.warn {
  background: #fff7e8;
}

.step-list p.warn b {
  background: #f39c12;
}

.step-list strong,
.step-list small {
  display: block;
}

.impact-list p {
  display: grid;
  gap: 6px;
}

.impact-list .warn {
  background: #fff7e8;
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
