<template>
  <section class="points-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 积分管理</p>
        <h1>积分管理</h1>
        <p>统一管理会员积分账户、积分流水、获取规则、消耗兑换、过期提醒和手工调整。积分变动必须可追溯，人工调整需审批并记录调整前后数据。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开积分规则')">积分规则</el-button>
        <el-button @click="notice('已导出积分流水')">导出流水</el-button>
        <el-button type="primary" @click="notice('已创建积分调整')">积分调整</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索会员 / 手机号 / 流水号 / 订单号" clearable />
      <el-select placeholder="积分类型" clearable>
        <el-option label="消费获得" value="earn" />
        <el-option label="服务核销奖励" value="writeoff" />
        <el-option label="兑换消耗" value="redeem" />
        <el-option label="人工调整" value="manual" />
        <el-option label="过期扣减" value="expired" />
      </el-select>
      <el-select placeholder="流水方向" clearable>
        <el-option label="增加" value="in" />
        <el-option label="扣减" value="out" />
      </el-select>
      <el-select placeholder="审批状态" clearable>
        <el-option label="无需审批" value="none" />
        <el-option label="待审批" value="pending" />
        <el-option label="已通过" value="passed" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="发生开始" end-placeholder="发生结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="points-layout">
      <main class="points-main">
        <section class="ledger-card">
          <div class="card-title">
            <div>
              <strong>积分流水</strong>
              <span>按发生时间倒序，记录积分变动前后余额</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>获得</button>
              <button>消耗</button>
              <button>待审批</button>
            </div>
          </div>

          <div class="ledger-list">
            <article v-for="item in ledgers" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="ledger-head">
                <div class="customer">
                  <img :src="item.avatar" :alt="item.customer" />
                  <div>
                    <span>{{ item.no }} · {{ item.customerNo }}</span>
                    <h2>{{ item.customer }} · {{ item.phone }}</h2>
                  </div>
                </div>
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
              </div>

              <p class="ledger-summary">{{ item.summary }}</p>

              <div class="ledger-grid">
                <div>
                  <span>变动类型</span>
                  <strong>{{ item.type }}</strong>
                </div>
                <div>
                  <span>变动积分</span>
                  <strong :class="item.direction">{{ item.points }}</strong>
                </div>
                <div>
                  <span>变动后余额</span>
                  <strong>{{ item.balanceAfter }}</strong>
                </div>
                <div>
                  <span>发生时间</span>
                  <strong>{{ item.happenedAt }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="rule-board">
          <article v-for="item in ruleCards" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前流水</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.type }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="points-box">
            <strong>{{ selected.points }}</strong>
            <span>本次积分变动，已记录调整前后余额</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>积分账户</strong>
            <span>余额快照</span>
          </div>
          <div class="account-list">
            <p v-for="row in selected.accountRows" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>关联业务</strong>
            <span>来源追溯</span>
          </div>
          <div class="link-list">
            <p v-for="link in selected.links" :key="link.title">
              <strong>{{ link.title }}</strong>
              <span>{{ link.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>操作日志</strong>
            <span>审计</span>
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

interface PointsLedger {
  no: string
  customerNo: string
  customer: string
  phone: string
  avatar: string
  type: string
  status: string
  statusType: TagType
  summary: string
  points: string
  direction: string
  balanceAfter: string
  happenedAt: string
  tags: string[]
  accountRows: Array<{ label: string; value: string; warn?: boolean }>
  links: Array<{ title: string; text: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '积分总余额', value: '12,862,400', hint: '覆盖 8,426 名会员', tone: 'blue' },
  { label: '本月新增', value: '+486,200', hint: '消费获得占 72%', tone: 'green' },
  { label: '本月消耗', value: '-214,680', hint: '兑换权益 1,286 次', tone: 'purple' },
  { label: '即将过期', value: '326,800', hint: '30天内到期', tone: 'orange' },
]

const ledgers: PointsLedger[] = [
  {
    no: 'PTX202606240001',
    customerNo: 'KH20240520001',
    customer: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '消费获得',
    status: '已入账',
    statusType: 'success',
    summary: '客户购买睡眠改善套餐，按金卡积分规则获得消费积分。',
    points: '+1,256',
    direction: 'in',
    balanceAfter: '8,620',
    happenedAt: '今日 10:30',
    tags: ['消费积分', '金卡1.2倍', '订单关联'],
    accountRows: [
      { label: '变动前余额', value: '7,364' },
      { label: '变动后余额', value: '8,620' },
      { label: '30天内过期', value: '0' },
      { label: '当前等级', value: '金卡会员' },
    ],
    links: [
      { title: '关联订单', text: 'OD202606240012 · 实收¥6,280。' },
      { title: '积分规则', text: '金卡会员消费积分1.2倍。' },
      { title: '入账方式', text: '支付成功后自动入账。' },
    ],
    timeline: [
      { time: '10:28', text: '订单支付成功。', done: true },
      { time: '10:30', text: '积分按规则自动入账。', done: true },
    ],
  },
  {
    no: 'PTX202606240002',
    customerNo: 'KH20240520002',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '权益兑换',
    status: '已扣减',
    statusType: 'info',
    summary: '客户使用积分兑换生日关怀券，积分已扣减，优惠券已发放。',
    points: '-800',
    direction: 'out',
    balanceAfter: '4,180',
    happenedAt: '今日 09:16',
    tags: ['积分兑换', '生日关怀', '优惠券'],
    accountRows: [
      { label: '变动前余额', value: '4,980' },
      { label: '变动后余额', value: '4,180' },
      { label: '30天内过期', value: '260', warn: true },
      { label: '当前等级', value: '金卡会员' },
    ],
    links: [
      { title: '兑换权益', text: '生日月关怀券 x1。' },
      { title: '优惠券编号', text: 'CP202606240088。' },
      { title: '使用限制', text: '当月有效，不可叠加大额优惠。' },
    ],
    timeline: [
      { time: '09:15', text: '客户兑换生日关怀券。', done: true },
      { time: '09:16', text: '积分扣减并发放优惠券。', done: true },
    ],
  },
  {
    no: 'PTX202606240003',
    customerNo: 'KH20240520008',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '人工调整',
    status: '待审批',
    statusType: 'warning',
    summary: '售后协商中申请冻结部分积分权益，需主管审批后执行。',
    points: '-1,000',
    direction: 'out',
    balanceAfter: '待审批',
    happenedAt: '今日 11:20',
    tags: ['人工调整', '售后关联', '需审批'],
    accountRows: [
      { label: '当前余额', value: '1,260' },
      { label: '拟调整', value: '-1,000', warn: true },
      { label: '调整后余额', value: '260' },
      { label: '风险状态', value: '高风险', warn: true },
    ],
    links: [
      { title: '关联售后', text: 'AS202606240002。' },
      { title: '调整原因', text: '套餐终止协商，冻结积分权益。' },
      { title: '审批要求', text: '主管审批通过后执行扣减。' },
    ],
    timeline: [
      { time: '11:20', text: '客服主管提交积分调整申请。', done: true },
      { time: '待审批', text: '等待运营主管确认。', warn: true },
    ],
  },
]

const selected = ref<PointsLedger>(ledgers[0])

const ruleCards = [
  { title: '消费积分', value: '1元=1分', text: '按实际收款金额计算，不含退款金额。' },
  { title: '等级加速', value: '1.2倍', text: '金卡及以上享受积分加速。' },
  { title: '过期提醒', value: '30天', text: '到期前30天自动提醒。', warn: true },
  { title: '人工调整', value: '审批', text: '调整需记录前后余额和审批人。' },
]

const actions = ['查看账户', '新增调整', '审批通过', '发送提醒', '兑换权益', '导出日志']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.points-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.ledger-card,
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
    radial-gradient(circle at 90% 18%, rgba(255, 171, 64, 0.16), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #fff9ef 100%);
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
.rule-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.rule-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.customer span,
.ledger-grid span,
.panel-title span,
.account-list span,
.link-list span,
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

.summary-grid .purple {
  border-color: #eadcff;
}

.summary-grid .orange {
  border-color: #ffe2b8;
}

.points-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.points-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.ledger-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.ledger-head,
.customer,
.focus-head,
.panel-title,
.account-list p {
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

.ledger-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.ledger-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.ledger-list article:hover,
.ledger-list article.active {
  border-color: #d6ad61;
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

.ledger-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.ledger-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.ledger-grid div,
.account-list p,
.link-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.ledger-grid strong {
  display: block;
  margin-top: 6px;
}

.ledger-grid .in {
  color: #15966f;
}

.ledger-grid .out {
  color: #c44d4d;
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
  color: #9b6b16;
  background: #fff6df;
  font-size: 12px;
  font-weight: 800;
}

.rule-board article {
  display: grid;
  gap: 6px;
}

.rule-board article.warn,
.account-list p.warn {
  background: #fff7e8;
}

.rule-board strong {
  font-size: 24px;
}

.rule-board span {
  font-weight: 800;
}

.rule-board small {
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
  background: linear-gradient(150deg, #182633 0%, #a7772b 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.points-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.points-box strong {
  display: block;
  font-size: 36px;
}

.points-box span {
  color: rgba(255, 255, 255, 0.76);
}

.account-list,
.link-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.link-list p {
  display: grid;
  gap: 6px;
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
  color: #9b6b16;
  background: #fff6df;
  font-weight: 800;
  cursor: pointer;
}
</style>
