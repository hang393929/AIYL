<template>
  <section class="flow-page">
    <header class="flow-hero">
      <div>
        <p class="eyebrow">退款与售后 / 退款流水</p>
        <h1>退款流水</h1>
        <p>跟踪每笔退款从审批通过到原路退回、回调确认、财务对账的全过程。流水不可物理删除，重复回调通过幂等键识别，异常金额进入财务复核。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已刷新支付通道状态')">刷新通道</el-button>
        <el-button @click="notice('已导出退款流水')">导出流水</el-button>
        <el-button type="primary" @click="notice('已进入手工补记流程')">手工补记</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索流水号 / 退款单 / 支付单 / 客户" clearable />
      <el-select placeholder="退款状态" clearable>
        <el-option label="退款中" value="processing" />
        <el-option label="退款成功" value="success" />
        <el-option label="退款失败" value="failed" />
        <el-option label="待人工确认" value="manual" />
      </el-select>
      <el-select placeholder="支付方式" clearable>
        <el-option label="微信" value="wechat" />
        <el-option label="支付宝" value="alipay" />
        <el-option label="银行卡" value="bank" />
        <el-option label="现金" value="cash" />
      </el-select>
      <el-select placeholder="对账状态" clearable>
        <el-option label="已对账" value="matched" />
        <el-option label="待对账" value="pending" />
        <el-option label="差异待处理" value="diff" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="退款开始" end-placeholder="退款结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="flow-layout">
      <main class="flow-main">
        <section class="ledger-card">
          <div class="card-title">
            <div>
              <strong>退款流水台账</strong>
              <span>按退款发起时间倒序，金额统一人民币 decimal 口径</span>
            </div>
            <el-button @click="notice('已下载当前筛选结果')">下载明细</el-button>
          </div>

          <div class="ledger-list">
            <article v-for="item in flows" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="ledger-head">
                <div>
                  <span>{{ item.no }} · {{ item.refundNo }}</span>
                  <h2>{{ item.customer }} · {{ item.orderNo }}</h2>
                </div>
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
              </div>
              <div class="ledger-body">
                <div>
                  <span>退款金额</span>
                  <strong>{{ item.amount }}</strong>
                </div>
                <div>
                  <span>支付方式</span>
                  <strong>{{ item.method }}</strong>
                </div>
                <div>
                  <span>通道流水</span>
                  <strong>{{ item.channelNo }}</strong>
                </div>
                <div>
                  <span>对账状态</span>
                  <strong>{{ item.reconcileStatus }}</strong>
                </div>
              </div>
              <div class="ledger-foot">
                <span>{{ item.createdAt }}</span>
                <span>{{ item.callbackStatus }}</span>
                <span>{{ item.operator }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="exception-card">
          <div class="card-title">
            <div>
              <strong>异常处理队列</strong>
              <span>失败、差异、重复回调需要人工复核</span>
            </div>
          </div>
          <div class="exception-grid">
            <article v-for="item in exceptions" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.value }}</strong>
              <span>{{ item.title }}</span>
              <small>{{ item.note }}</small>
            </article>
          </div>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前流水</span>
              <h2>{{ selected.no }}</h2>
              <p>{{ selected.customer }} · {{ selected.method }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="amount-box">
            <strong>{{ selected.amount }}</strong>
            <span>退款金额，已关联原支付单与退款申请</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>原路退款信息</strong>
            <span>支付关联</span>
          </div>
          <div class="info-list">
            <p v-for="row in selected.paymentRows" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>回调与幂等</strong>
            <span>防重复入账</span>
          </div>
          <div class="timeline">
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
            <strong>快捷操作</strong>
            <span>财务权限</span>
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

interface RefundFlow {
  no: string
  refundNo: string
  orderNo: string
  customer: string
  amount: string
  method: string
  status: string
  statusType: TagType
  channelNo: string
  reconcileStatus: string
  callbackStatus: string
  createdAt: string
  operator: string
  paymentRows: Array<{ label: string; value: string }>
  steps: Array<{ title: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '今日退款', value: '¥28,460', hint: '18笔流水', tone: 'blue' },
  { label: '退款成功', value: '14笔', hint: '成功率 87.5%', tone: 'green' },
  { label: '退款中', value: '3笔', hint: '等待通道回调', tone: 'orange' },
  { label: '差异待处理', value: '2笔', hint: '需财务复核', tone: 'red' },
]

const flows: RefundFlow[] = [
  {
    no: 'RFT202606240001',
    refundNo: 'RF202606240001',
    orderNo: 'OD202606230018',
    customer: '李女士',
    amount: '¥7,840',
    method: '微信原路退款',
    status: '退款中',
    statusType: 'warning',
    channelNo: 'WX20260624008821',
    reconcileStatus: '待对账',
    callbackStatus: '等待支付回调',
    createdAt: '2026-06-24 10:32',
    operator: '财务 张晓丽',
    paymentRows: [
      { label: '原支付单', value: 'PAY202606230021' },
      { label: '原支付金额', value: '¥8,960' },
      { label: '本次退款', value: '¥7,840' },
      { label: '幂等键', value: 'RF202606240001-WX-01' },
    ],
    steps: [
      { title: '退款申请审核通过', text: '业务与财务审批已完成。', done: true },
      { title: '权益冻结与冲销预处理', text: '剩余7次已冻结，提成和渠道分成已生成冻结记录。', done: true },
      { title: '提交支付通道', text: '已提交微信退款，等待通道回调。', done: true },
      { title: '回调确认', text: '尚未收到成功回调。', warn: true },
    ],
  },
  {
    no: 'RFT202606240002',
    refundNo: 'RF202606240002',
    orderNo: 'OD202606220011',
    customer: '王女士',
    amount: '¥1,500',
    method: '微信原路退款',
    status: '退款成功',
    statusType: 'success',
    channelNo: 'WX20260624007418',
    reconcileStatus: '已对账',
    callbackStatus: '成功回调已入账',
    createdAt: '2026-06-24 09:48',
    operator: '财务 李佳',
    paymentRows: [
      { label: '原支付单', value: 'PAY202606220016' },
      { label: '原支付金额', value: '¥1,500' },
      { label: '本次退款', value: '¥1,500' },
      { label: '幂等键', value: 'RF202606240002-WX-01' },
    ],
    steps: [
      { title: '提交通道', text: '退款请求已成功提交。', done: true },
      { title: '支付回调', text: '收到微信成功回调。', done: true },
      { title: '退款流水入账', text: '生成退款流水并更新订单状态。', done: true },
      { title: '财务对账', text: '已进入今日对账批次。', done: true },
    ],
  },
  {
    no: 'RFT202606240003',
    refundNo: 'RF202606240002',
    orderNo: 'OD202606220011',
    customer: '王女士',
    amount: '¥480',
    method: '现金退款',
    status: '待人工确认',
    statusType: 'info',
    channelNo: 'OFFLINE-CASH-240624',
    reconcileStatus: '待对账',
    callbackStatus: '线下凭证待上传',
    createdAt: '2026-06-24 09:52',
    operator: '财务 李佳',
    paymentRows: [
      { label: '原支付单', value: 'PAY202606220017' },
      { label: '原支付金额', value: '¥480' },
      { label: '本次退款', value: '¥480' },
      { label: '幂等键', value: 'RF202606240002-CASH-01' },
    ],
    steps: [
      { title: '线下退款登记', text: '已登记现金退款申请。', done: true },
      { title: '客户签收凭证', text: '等待上传退款签收凭证。', warn: true },
      { title: '财务复核', text: '凭证完整后进入日结。' },
    ],
  },
  {
    no: 'RFT202606230006',
    refundNo: 'RF202606230009',
    orderNo: 'OD202606180006',
    customer: '周女士',
    amount: '¥8,374',
    method: '银行卡退款',
    status: '退款失败',
    statusType: 'danger',
    channelNo: 'BK20260623001902',
    reconcileStatus: '差异待处理',
    callbackStatus: '银行返回账户信息不匹配',
    createdAt: '2026-06-23 17:20',
    operator: '财务 赵敏',
    paymentRows: [
      { label: '原支付单', value: 'PAY202606180008' },
      { label: '原支付金额', value: '¥12,560' },
      { label: '本次退款', value: '¥8,374' },
      { label: '幂等键', value: 'RF202606230009-BANK-01' },
    ],
    steps: [
      { title: '提交银行退款', text: '退款请求已提交。', done: true },
      { title: '失败回调', text: '银行返回账户信息不匹配。', warn: true },
      { title: '人工复核', text: '需核对客户收款账户并重新提交。', warn: true },
    ],
  },
]

const selected = ref<RefundFlow>(flows[0])

const exceptions = [
  { title: '失败回调', value: '1笔', note: '银行卡账户信息不匹配', warn: true },
  { title: '重复回调拦截', value: '6次', note: '幂等键已命中' },
  { title: '线下凭证缺失', value: '1笔', note: '现金退款待上传' },
  { title: '对账差异', value: '2笔', note: '等待财务确认', warn: true },
]

const actions = ['查看原支付单', '重试退款', '上传凭证', '标记对账', '查看操作日志', '生成异常单']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.flow-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.flow-hero,
.toolbar,
.summary-grid article,
.ledger-card,
.exception-card,
.detail-card {
  border: 1px solid #e5edf0;
  background: #fff;
  box-shadow: 0 18px 46px rgba(30, 45, 43, 0.06);
}

.flow-hero {
  display: flex;
  justify-content: space-between;
  gap: 24px;
  padding: 28px;
  border-radius: 22px;
  background:
    radial-gradient(circle at 90% 18%, rgba(72, 155, 255, 0.15), transparent 28%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #f7faff 100%);
}

.eyebrow {
  margin: 0 0 8px;
  color: #15966f;
  font-weight: 800;
}

.flow-hero h1 {
  margin: 0;
  font-size: 34px;
}

.flow-hero p:last-child {
  max-width: 820px;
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
.card-title span,
.ledger-head span,
.ledger-body span,
.ledger-foot,
.panel-title span,
.info-list span,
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

.summary-grid .orange {
  border-color: #ffe2b8;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.flow-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.flow-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.ledger-card,
.exception-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.ledger-head,
.panel-title,
.focus-head,
.info-list p {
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

.ledger-list {
  display: grid;
  gap: 12px;
  margin-top: 16px;
}

.ledger-list article {
  padding: 16px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.ledger-list article:hover,
.ledger-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.ledger-head h2 {
  margin: 5px 0 0;
  font-size: 18px;
}

.ledger-body {
  display: grid;
  grid-template-columns: 1fr 1fr 1.4fr 1fr;
  gap: 10px;
  margin-top: 14px;
}

.ledger-body div,
.info-list p,
.timeline p,
.exception-grid article {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.ledger-body strong {
  display: block;
  margin-top: 6px;
}

.ledger-foot {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-top: 12px;
  font-size: 13px;
}

.exception-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
  margin-top: 14px;
}

.exception-grid article {
  display: grid;
  gap: 5px;
}

.exception-grid article.warn {
  background: #fff7e8;
}

.exception-grid strong {
  font-size: 24px;
}

.exception-grid span {
  font-weight: 700;
}

.exception-grid small {
  color: #718093;
}

.detail-panel {
  position: sticky;
  top: 18px;
}

.focus {
  color: #fff;
  background: linear-gradient(150deg, #182633 0%, #197fb8 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.amount-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.amount-box strong {
  display: block;
  font-size: 36px;
}

.amount-box span {
  color: rgba(255, 255, 255, 0.76);
}

.info-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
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
