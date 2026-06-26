<template>
  <section class="refund-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">退款与售后 / 退款申请</p>
        <h1>退款申请</h1>
        <p>统一受理客户退款，清晰展示实收、已核销、未核销余额、可退金额、冻结范围、提成冲销与渠道分成冲销，确保退款流程可审批、可追踪、可对账。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开退款规则')">退款规则</el-button>
        <el-button @click="notice('已导出退款申请台账')">导出</el-button>
        <el-button type="primary" @click="notice('已创建退款申请')">新建退款申请</el-button>
      </div>
    </header>

    <section class="filter-card">
      <el-input placeholder="搜索退款单 / 订单号 / 客户姓名 / 手机号" clearable />
      <el-select placeholder="申请状态" clearable>
        <el-option label="待业务审批" value="biz" />
        <el-option label="待财务审批" value="finance" />
        <el-option label="冻结处理中" value="frozen" />
        <el-option label="退款中" value="paying" />
        <el-option label="已完成" value="done" />
      </el-select>
      <el-select placeholder="退款类型" clearable>
        <el-option label="部分退款" value="partial" />
        <el-option label="全额退款" value="full" />
        <el-option label="套餐终止" value="terminate" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="申请开始" end-placeholder="申请结束" />
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="refund-layout">
      <main class="request-list">
        <article v-for="item in requests" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
          <div class="request-head">
            <div class="customer">
              <img :src="item.avatar" :alt="item.customer" />
              <div>
                <span>{{ item.no }} · {{ item.orderNo }}</span>
                <h2>{{ item.customer }} · {{ item.phone }}</h2>
              </div>
            </div>
            <el-tag :type="item.statusType">{{ item.status }}</el-tag>
          </div>
          <p class="reason">{{ item.packageName }}：{{ item.reason }}</p>
          <div class="amount-grid">
            <div>
              <span>订单金额</span>
              <strong>{{ item.orderAmount }}</strong>
            </div>
            <div>
              <span>实际收款</span>
              <strong>{{ item.paidAmount }}</strong>
            </div>
            <div>
              <span>已核销收入</span>
              <strong>{{ item.writeoffAmount }}</strong>
            </div>
            <div class="highlight">
              <span>建议可退</span>
              <strong>{{ item.refundableAmount }}</strong>
            </div>
          </div>
          <div class="flow-line">
            <span v-for="step in item.flow" :key="step" :class="{ done: item.doneSteps.includes(step) }">{{ step }}</span>
          </div>
        </article>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前申请</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.refundType }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="refund-number">
            <strong>{{ selected.refundableAmount }}</strong>
            <span>建议可退金额，需业务与财务审批后执行</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>可退金额计算</strong>
            <span>收款不等于核销收入</span>
          </div>
          <div class="calc-list">
            <p v-for="item in selected.calculations" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>冻结与冲销影响</strong>
            <span>审批前置控制</span>
          </div>
          <div class="impact-list">
            <p v-for="item in selected.impacts" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>处理动作</strong>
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

interface RefundRequest {
  no: string
  orderNo: string
  customer: string
  phone: string
  avatar: string
  packageName: string
  refundType: string
  status: string
  statusType: TagType
  reason: string
  orderAmount: string
  paidAmount: string
  writeoffAmount: string
  refundableAmount: string
  flow: string[]
  doneSteps: string[]
  calculations: Array<{ label: string; value: string }>
  impacts: Array<{ title: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '今日申请', value: '12单', hint: '较昨日 +3', tone: 'blue' },
  { label: '待业务审批', value: '8单', hint: '含高风险客户 1 单', tone: 'orange' },
  { label: '待财务审批', value: '5单', hint: '需核对原支付流水', tone: 'purple' },
  { label: '预计退款', value: '¥46,820', hint: '不含已核销收入', tone: 'red' },
]

const commonFlow = ['发起申请', '业务审批', '财务审批', '冻结冲销', '原路退款']

const requests: RefundRequest[] = [
  {
    no: 'RF202606240001',
    orderNo: 'OD202606230018',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '产后恢复8次标准套餐',
    refundType: '部分退款',
    status: '待业务审批',
    statusType: 'warning',
    reason: '客户因时间安排申请退还未使用权益，已完成1次服务，剩余7次需冻结。',
    orderAmount: '¥8,960',
    paidAmount: '¥8,960',
    writeoffAmount: '¥1,120',
    refundableAmount: '¥7,840',
    flow: commonFlow,
    doneSteps: ['发起申请'],
    calculations: [
      { label: '实际收款', value: '¥8,960' },
      { label: '已核销收入', value: '- ¥1,120' },
      { label: '手续费预估', value: '- ¥0' },
      { label: '建议可退', value: '¥7,840' },
    ],
    impacts: [
      { title: '套餐权益冻结', text: '冻结剩余7次，退款完成前禁止预约和核销。', warn: true },
      { title: '销售提成冲销', text: '待结算提成¥392生成冻结记录。' },
      { title: '渠道分成冲销', text: '医院渠道待结算分成¥235生成负向调整。' },
      { title: '操作日志', text: '记录申请人、审批人、金额计算和冻结前后数据。' },
    ],
  },
  {
    no: 'RF202606240002',
    orderNo: 'OD202606220011',
    customer: '王女士',
    phone: '139****5678',
    avatar: 'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '肩颈调理4次体验套餐',
    refundType: '全额退款',
    status: '待财务审批',
    statusType: 'info',
    reason: '客户未开始服务，已通过业务审批，需财务核对微信与现金组合支付。',
    orderAmount: '¥1,980',
    paidAmount: '¥1,980',
    writeoffAmount: '¥0',
    refundableAmount: '¥1,980',
    flow: commonFlow,
    doneSteps: ['发起申请', '业务审批'],
    calculations: [
      { label: '微信收款', value: '¥1,500' },
      { label: '现金收款', value: '¥480' },
      { label: '已核销收入', value: '- ¥0' },
      { label: '建议可退', value: '¥1,980' },
    ],
    impacts: [
      { title: '原路退款', text: '微信部分原路退回，现金部分走财务线下退款。', warn: true },
      { title: '套餐账户', text: '终止账户并释放未使用权益。' },
      { title: '提成处理', text: '首单获客奖励未结算，生成冲销记录。' },
      { title: '对账更新', text: '退款完成后进入支付对账批次。' },
    ],
  },
  {
    no: 'RF202606230009',
    orderNo: 'OD202606180006',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '经络调理12次改善套餐',
    refundType: '套餐终止',
    status: '冻结处理中',
    statusType: 'danger',
    reason: '客户投诉后申请终止套餐，需同步客诉处理结果和服务异常记录。',
    orderAmount: '¥12,560',
    paidAmount: '¥12,560',
    writeoffAmount: '¥4,186',
    refundableAmount: '¥8,374',
    flow: commonFlow,
    doneSteps: ['发起申请', '业务审批', '财务审批'],
    calculations: [
      { label: '实际收款', value: '¥12,560' },
      { label: '已核销4次', value: '- ¥4,186' },
      { label: '人工调整', value: '¥0' },
      { label: '建议可退', value: '¥8,374' },
    ],
    impacts: [
      { title: '服务暂停', text: '客户账户处于售后冻结，暂停自动预约和核销。', warn: true },
      { title: '服务提成', text: '已结算部分不删除，退款后生成负向调整。' },
      { title: '渠道分成', text: '按核销收入重新计算渠道应结金额。' },
      { title: '客诉联动', text: '退款结果回写客诉处理单。' },
    ],
  },
]

const selected = ref<RefundRequest>(requests[0])

const actions = ['提交业务审批', '退回补充材料', '冻结权益', '查看订单', '生成冲销预览']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.refund-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #152033;
}

.page-hero,
.filter-card,
.request-list,
.detail-card,
.summary-row article {
  border: 1px solid #e6edf0;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.page-hero {
  display: flex;
  justify-content: space-between;
  gap: 24px;
  padding: 28px;
  border-radius: 22px;
  background:
    radial-gradient(circle at 88% 12%, rgba(255, 138, 101, 0.14), transparent 28%),
    linear-gradient(135deg, #f5fffb 0%, #ffffff 58%, #f7f9ff 100%);
}

.eyebrow {
  margin: 0 0 8px;
  color: #1a9b75;
  font-weight: 700;
}

.page-hero h1 {
  margin: 0;
  font-size: 34px;
}

.page-hero p:last-child {
  max-width: 820px;
  margin: 10px 0 0;
  color: #667789;
  line-height: 1.8;
}

.hero-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.filter-card {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1.6fr auto auto;
  gap: 12px;
  padding: 18px;
  border-radius: 18px;
}

.summary-row {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-row article {
  padding: 18px;
  border-radius: 18px;
}

.summary-row span,
.summary-row small,
.amount-grid span,
.calc-list span,
.impact-list span {
  color: #718093;
}

.summary-row strong {
  display: block;
  margin: 8px 0 6px;
  font-size: 28px;
}

.summary-row .blue {
  border-color: #dcecff;
}

.summary-row .orange {
  border-color: #ffe6c7;
}

.summary-row .purple {
  border-color: #eadcff;
}

.summary-row .red {
  border-color: #ffdada;
}

.refund-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.request-list {
  display: grid;
  gap: 14px;
  padding: 18px;
  border-radius: 22px;
}

.request-list article {
  padding: 18px;
  border: 1px solid #edf1f4;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.request-list article:hover,
.request-list article.active {
  border-color: #6ed3b5;
  background: #ffffff;
  box-shadow: 0 14px 34px rgba(31, 45, 43, 0.08);
}

.request-head,
.customer,
.focus-head,
.panel-title {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 14px;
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

.customer span,
.focus-head span,
.panel-title span {
  color: #718093;
  font-size: 13px;
}

.customer h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.reason {
  margin: 14px 0;
  color: #4e5f70;
  line-height: 1.7;
}

.amount-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.amount-grid div,
.calc-list p,
.impact-list p {
  margin: 0;
  padding: 13px;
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

.flow-line {
  display: flex;
  gap: 8px;
  margin-top: 14px;
}

.flow-line span {
  flex: 1;
  padding: 9px 8px;
  border-radius: 999px;
  background: #f0f4f5;
  color: #7a8792;
  text-align: center;
  font-size: 13px;
}

.flow-line span.done {
  background: #e8f7ef;
  color: #159566;
  font-weight: 700;
}

.detail-panel {
  position: sticky;
  top: 18px;
  display: grid;
  gap: 14px;
}

.detail-card {
  padding: 18px;
  border-radius: 20px;
}

.focus {
  background: linear-gradient(150deg, #182633 0%, #1a9b75 100%);
  color: #fff;
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.78);
}

.refund-number {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.refund-number strong {
  display: block;
  font-size: 36px;
}

.refund-number span {
  color: rgba(255, 255, 255, 0.78);
}

.calc-list,
.impact-list,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.calc-list p {
  display: flex;
  justify-content: space-between;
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
  font-weight: 700;
  cursor: pointer;
}
</style>
