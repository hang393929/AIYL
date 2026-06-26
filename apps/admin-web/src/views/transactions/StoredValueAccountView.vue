<template>
  <section class="stored-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 储值账户</p>
        <h1>储值账户</h1>
        <p>管理客户储值余额、赠送余额、消费扣款、退款、冻结和余额调整。所有余额变动必须留痕，金额使用人民币 decimal 口径，禁止直接修改历史流水。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出账户</el-button>
        <el-button>余额对账</el-button>
        <el-button type="primary" @click="notice('已打开储值充值')">储值充值</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索客户 / 手机号 / 储值账户 / 流水号" clearable />
      <el-select placeholder="账户状态" clearable>
        <el-option label="正常" value="active" />
        <el-option label="已冻结" value="frozen" />
        <el-option label="退款中" value="refund" />
      </el-select>
      <el-select placeholder="余额范围" clearable>
        <el-option label="高余额" value="high" />
        <el-option label="低余额" value="low" />
        <el-option label="有冻结金额" value="frozen" />
      </el-select>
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

    <div class="stored-layout">
      <main class="stored-main">
        <section class="account-list">
          <article v-for="account in accounts" :key="account.no" :class="{ active: selected.no === account.no }" @click="selected = account">
            <div class="account-head">
              <div class="customer-cell">
                <img :src="account.avatar" :alt="account.customer" />
                <div>
                  <span>{{ account.no }}</span>
                  <h2>{{ account.customer }} · 储值账户</h2>
                </div>
              </div>
              <el-tag :type="account.statusType">{{ account.status }}</el-tag>
            </div>
            <div class="balance-row">
              <div>
                <span>可用余额</span>
                <strong>{{ account.available }}</strong>
              </div>
              <div>
                <span>赠送余额</span>
                <strong>{{ account.gift }}</strong>
              </div>
              <div>
                <span>冻结金额</span>
                <strong>{{ account.frozen }}</strong>
              </div>
              <div>
                <span>累计消费</span>
                <strong>{{ account.consumed }}</strong>
              </div>
            </div>
            <div class="tag-row">
              <em v-for="tag in account.tags" :key="tag">{{ tag }}</em>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前储值账户</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.status }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="balance-box">
            <strong>{{ selected.available }}</strong>
            <span>可用余额，可用于订单组合支付</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>最近余额流水</strong>
            <span>不可物理删除</span>
          </div>
          <div class="transaction-list">
            <p v-for="item in selected.transactions" :key="item.no" :class="{ debit: item.type === '支出' }">
              <strong>{{ item.type }} · {{ item.amount }}</strong>
              <span>{{ item.time }} · {{ item.desc }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>风控与财务</strong>
            <span>账户安全</span>
          </div>
          <div class="rule-list">
            <p v-for="item in selected.rules" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>需审计</span>
          </div>
          <div class="action-list">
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
  avatar: string
  status: string
  statusType: TagType
  available: string
  gift: string
  frozen: string
  consumed: string
  tags: string[]
  transactions: Array<{ no: string; type: string; amount: string; time: string; desc: string }>
  rules: Array<{ title: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '储值余额', value: '¥2,186,000', hint: '可用 ¥1,926,000', tone: 'blue' },
  { label: '今日充值', value: '¥86,000', hint: '18笔充值', tone: 'green' },
  { label: '今日消费', value: '¥42,600', hint: '组合支付 9笔', tone: 'orange' },
  { label: '冻结金额', value: '¥18,900', hint: '退款/争议冻结', tone: 'red' },
]

const accounts: StoredAccount[] = [
  {
    no: 'SV202606010001',
    customer: '周女士',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    status: '正常',
    statusType: 'success',
    available: '¥12,800',
    gift: '¥800',
    frozen: '¥0',
    consumed: '¥6,200',
    tags: ['高余额', '老客户', '可组合支付'],
    transactions: [
      { no: 'SVT202606230001', type: '收入', amount: '¥5,000', time: '今日 09:30', desc: '银行卡充值' },
      { no: 'SVT202606230002', type: '支出', amount: '¥780', time: '今日 14:20', desc: '支付经络调理订单' },
      { no: 'SVT202606220008', type: '收入', amount: '¥800', time: '昨日 16:10', desc: '充值赠送余额' },
    ],
    rules: [
      { title: '消费规则', text: '储值余额可作为组合支付的一部分，支付成功后生成支出流水。' },
      { title: '赠送余额', text: '赠送余额不可提现，退款时需先扣除已使用赠送权益。' },
      { title: '审计要求', text: '所有人工调整必须记录调整前后金额和操作人。', warn: true },
    ],
  },
  {
    no: 'SV202606020006',
    customer: '刘女士',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    status: '退款冻结',
    statusType: 'warning',
    available: '¥3,600',
    gift: '¥300',
    frozen: '¥1,200',
    consumed: '¥2,400',
    tags: ['退款中', '冻结金额', '需财务复核'],
    transactions: [
      { no: 'SVT202606210004', type: '收入', amount: '¥5,000', time: '06-21 10:10', desc: '微信充值' },
      { no: 'SVT202606220011', type: '支出', amount: '¥1,200', time: '06-22 15:00', desc: '退款冻结' },
      { no: 'SVT202606220014', type: '支出', amount: '¥780', time: '06-22 18:20', desc: '支付服务订单' },
    ],
    rules: [
      { title: '冻结原因', text: '退款申请已提交，冻结争议金额¥1,200。', warn: true },
      { title: '消费限制', text: '冻结金额不可消费，可用余额仍可组合支付。' },
      { title: '财务复核', text: '退款审批通过后生成负向储值流水，不删除原流水。' },
    ],
  },
]

const selected = ref<StoredAccount>(accounts[0])
const actions = ['储值充值', '冻结账户', '余额调整申请', '查看完整流水']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.stored-page { display: grid; gap: 18px; min-width: 1280px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 930px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.toolbar-card {
  display: grid; grid-template-columns: minmax(320px,1.7fr) repeat(2,160px) auto auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .account-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.stored-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.account-list, .detail-panel { display: grid; gap: 16px; }
.account-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.account-list article.active, .account-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.account-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.customer-cell { display: flex; align-items: center; gap: 12px; }
.customer-cell img { width: 54px; height: 54px; border-radius: 18px; object-fit: cover; }
.customer-cell span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.customer-cell h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.balance-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin: 16px 0; }
.balance-row div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.balance-row span, .balance-row strong { display: block; }
.balance-row span { color: #75838f; font-size: 12px; }
.balance-row strong { margin-top: 6px; color: #172033; font-size: 18px; }
.tag-row { display: flex; flex-wrap: wrap; gap: 8px; }
.tag-row em { padding: 6px 10px; border-radius: 999px; color: #168664; background: #e9f8f2; font-style: normal; font-size: 12px; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.detail-head p { margin: 6px 0 0; color: #657583; }
.balance-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.balance-box strong { font-size: 42px; }
.balance-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.transaction-list, .rule-list, .action-list { display: grid; gap: 10px; }
.transaction-list p, .rule-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.transaction-list p.debit { border-left-color: #f2994a; background: #fffaf2; }
.rule-list p.warn { border-left-color: #ef6b73; background: #fff5f5; }
.transaction-list strong, .transaction-list span, .rule-list strong, .rule-list span { display: block; }
.transaction-list strong, .rule-list strong { margin-bottom: 6px; color: #172033; }
.transaction-list span, .rule-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
