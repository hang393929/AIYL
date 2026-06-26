<template>
  <section class="stored-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 储值管理</p>
        <h1>储值管理</h1>
        <p>统一管理客户储值账户、充值、消费扣减、退款冻结、余额调整和财务对账。储值余额属于预收款，不等于核销收入，只有客户完成服务并核销后才进入核销收入统计。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开储值规则')">储值规则</el-button>
        <el-button @click="notice('已导出储值台账')">导出台账</el-button>
        <el-button type="primary" @click="notice('已创建储值充值')">新增充值</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索账户号 / 客户 / 手机号 / 交易流水" clearable />
      <el-select placeholder="账户状态" clearable>
        <el-option label="正常" value="normal" />
        <el-option label="冻结中" value="frozen" />
        <el-option label="退款中" value="refund" />
        <el-option label="已停用" value="disabled" />
      </el-select>
      <el-select placeholder="流水类型" clearable>
        <el-option label="充值" value="recharge" />
        <el-option label="消费扣减" value="consume" />
        <el-option label="退款退回" value="refund" />
        <el-option label="人工调整" value="adjust" />
      </el-select>
      <el-select placeholder="所属门店" clearable>
        <el-option label="全部门店" value="all" />
        <el-option label="滨江调理中心" value="binjiang" />
        <el-option label="城西产康中心" value="west" />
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

    <div class="stored-layout">
      <main class="stored-main">
        <section class="account-card">
          <div class="card-title">
            <div>
              <strong>储值账户</strong>
              <span>按余额规模、冻结状态和最近交易排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>高余额</button>
              <button>冻结中</button>
              <button>退款中</button>
            </div>
          </div>

          <div class="account-list">
            <article v-for="account in accounts" :key="account.no" :class="{ active: selected.no === account.no }" @click="selected = account">
              <div class="account-head">
                <div class="customer">
                  <img :src="account.avatar" :alt="account.customer" />
                  <div>
                    <span>{{ account.no }} · {{ account.phone }}</span>
                    <h2>{{ account.customer }} · {{ account.level }}</h2>
                  </div>
                </div>
                <el-tag :type="account.statusType">{{ account.status }}</el-tag>
              </div>

              <p class="account-summary">{{ account.summary }}</p>

              <div class="account-grid">
                <div>
                  <span>可用余额</span>
                  <strong>{{ account.available }}</strong>
                </div>
                <div>
                  <span>冻结余额</span>
                  <strong>{{ account.frozen }}</strong>
                </div>
                <div>
                  <span>累计充值</span>
                  <strong>{{ account.totalRecharge }}</strong>
                </div>
                <div>
                  <span>累计消费</span>
                  <strong>{{ account.totalConsume }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in account.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="ledger-board">
          <article v-for="item in financeCards" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前储值账户</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.store }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="balance-box">
            <strong>{{ selected.available }}</strong>
            <span>可用储值余额，属于客户预收款余额</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>账户快照</strong>
            <span>金额口径</span>
          </div>
          <div class="snapshot-list">
            <p v-for="row in selected.snapshots" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>最近流水</strong>
            <span>交易追溯</span>
          </div>
          <div class="flow-list">
            <p v-for="flow in selected.flows" :key="flow.no" :class="{ warn: flow.warn }">
              <strong>{{ flow.title }}</strong>
              <span>{{ flow.no }} · {{ flow.amount }} · {{ flow.time }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>风控与审计</strong>
            <span>操作日志</span>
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

interface StoredAccount {
  no: string
  customer: string
  phone: string
  avatar: string
  level: string
  store: string
  status: string
  statusType: TagType
  summary: string
  available: string
  frozen: string
  totalRecharge: string
  totalConsume: string
  tags: string[]
  snapshots: Array<{ label: string; value: string; warn?: boolean }>
  flows: Array<{ no: string; title: string; amount: string; time: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '储值总余额', value: '¥2,386,400', hint: '预收款余额，不等于收入', tone: 'blue' },
  { label: '本月充值', value: '¥486,200', hint: '组合支付 32 笔', tone: 'green' },
  { label: '本月消费扣减', value: '¥214,680', hint: '进入订单支付抵扣', tone: 'purple' },
  { label: '冻结余额', value: '¥38,600', hint: '退款/风控相关', tone: 'orange' },
]

const accounts: StoredAccount[] = [
  {
    no: 'SVA202606240001',
    customer: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    level: '铂金会员',
    store: '滨江调理中心',
    status: '正常',
    statusType: 'success',
    summary: '高价值会员，储值余额稳定，最近用于睡眠改善套餐补差支付。',
    available: '¥3,200',
    frozen: '¥0',
    totalRecharge: '¥18,000',
    totalConsume: '¥14,800',
    tags: ['高价值', '余额稳定', '复购机会'],
    snapshots: [
      { label: '账户币种', value: 'CNY人民币' },
      { label: '可用余额', value: '¥3,200' },
      { label: '冻结余额', value: '¥0' },
      { label: '账户版本', value: 'v18' },
    ],
    flows: [
      { no: 'SVT202606240001', title: '储值消费', amount: '-¥800', time: '今日 10:30' },
      { no: 'SVT202606180012', title: '会员充值', amount: '+¥5,000', time: '06-18 14:20' },
      { no: 'SVT202606120008', title: '服务支付抵扣', amount: '-¥1,200', time: '06-12 16:40' },
    ],
    timeline: [
      { time: '今日 10:30', text: '储值余额抵扣订单尾款。', done: true },
      { time: '今日 10:31', text: '写入财务流水和操作日志。', done: true },
    ],
  },
  {
    no: 'SVA202606240002',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    level: '金卡会员',
    store: '城西产康中心',
    status: '退款中',
    statusType: 'warning',
    summary: '客户提交部分退款，系统冻结争议金额，退款完成后释放或冲销余额。',
    available: '¥1,000',
    frozen: '¥600',
    totalRecharge: '¥6,000',
    totalConsume: '¥4,400',
    tags: ['退款中', '余额冻结', '需财务复核'],
    snapshots: [
      { label: '账户币种', value: 'CNY人民币' },
      { label: '可用余额', value: '¥1,000' },
      { label: '冻结余额', value: '¥600', warn: true },
      { label: '关联退款', value: 'RF202606240001' },
    ],
    flows: [
      { no: 'SVT202606240006', title: '退款冻结', amount: '-¥600', time: '今日 09:50', warn: true },
      { no: 'SVT202606190021', title: '储值充值', amount: '+¥2,000', time: '06-19 11:20' },
      { no: 'SVT202606200010', title: '服务支付抵扣', amount: '-¥400', time: '06-20 16:00' },
    ],
    timeline: [
      { time: '今日 09:50', text: '退款申请触发储值冻结。', done: true },
      { time: '待处理', text: '等待财务审批后处理冻结金额。', warn: true },
    ],
  },
  {
    no: 'SVA202606240003',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    level: '银卡会员',
    store: '滨江调理中心',
    status: '冻结中',
    statusType: 'danger',
    summary: '客户存在售后与高风险标识，账户已冻结，禁止继续储值消费抵扣。',
    available: '¥0',
    frozen: '¥1,260',
    totalRecharge: '¥3,000',
    totalConsume: '¥1,740',
    tags: ['高风险', '售后中', '限制消费'],
    snapshots: [
      { label: '账户币种', value: 'CNY人民币' },
      { label: '可用余额', value: '¥0' },
      { label: '冻结余额', value: '¥1,260', warn: true },
      { label: '风险状态', value: '高风险', warn: true },
    ],
    flows: [
      { no: 'SVT202606240009', title: '风控冻结', amount: '-¥1,260', time: '今日 09:30', warn: true },
      { no: 'SVT202606100018', title: '储值充值', amount: '+¥3,000', time: '06-10 13:30' },
    ],
    timeline: [
      { time: '今日 09:20', text: '客诉触发高风险状态。', done: true },
      { time: '今日 09:30', text: '储值账户冻结并禁止消费抵扣。', done: true },
    ],
  },
]

const selected = ref<StoredAccount>(accounts[0])

const financeCards = [
  { title: '预收款余额', value: '¥2,386,400', text: '储值余额不直接计入核销收入。' },
  { title: '本月充值', value: '¥486,200', text: '进入实际收款统计。' },
  { title: '消费扣减', value: '¥214,680', text: '用于订单支付抵扣。' },
  { title: '冻结风控', value: '¥38,600', text: '退款或风险账户限制使用。', warn: true },
]

const actions = ['账户充值', '消费扣减', '冻结账户', '余额调整', '查看流水', '导出审计']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.stored-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.account-card,
.ledger-board article,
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
    radial-gradient(circle at 90% 18%, rgba(64, 156, 255, 0.14), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #f6f9ff 100%);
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
  max-width: 880px;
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
.ledger-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.ledger-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.customer span,
.account-grid span,
.panel-title span,
.snapshot-list span,
.flow-list span,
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

.stored-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.stored-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.account-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.account-head,
.customer,
.focus-head,
.panel-title,
.snapshot-list p {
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

.account-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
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
  border-color: #68aee8;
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

.account-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.account-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.account-grid div,
.snapshot-list p,
.flow-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.account-grid strong {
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
  color: #236aa8;
  background: #eef6ff;
  font-size: 12px;
  font-weight: 800;
}

.ledger-board article {
  display: grid;
  gap: 6px;
}

.ledger-board article.warn,
.snapshot-list p.warn,
.flow-list p.warn {
  background: #fff7e8;
}

.ledger-board strong {
  font-size: 24px;
}

.ledger-board span {
  font-weight: 800;
}

.ledger-board small {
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
  background: linear-gradient(150deg, #182633 0%, #236aa8 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.balance-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.balance-box strong {
  display: block;
  font-size: 36px;
}

.balance-box span {
  color: rgba(255, 255, 255, 0.76);
}

.snapshot-list,
.flow-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.flow-list p {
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
  color: #236aa8;
  background: #eef6ff;
  font-weight: 800;
  cursor: pointer;
}
</style>
