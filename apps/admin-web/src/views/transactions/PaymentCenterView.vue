<template>
  <section class="payment-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 收款中心</p>
        <h1>收款中心</h1>
        <p>管理订单收款、组合支付、部分付款、欠款催收、支付确认和回调状态。收款只代表资金到账，套餐收入需要在服务核销后逐次确认。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出收款</el-button>
        <el-button>批量催收</el-button>
        <el-button type="primary" @click="notice('已创建收款单')">新建收款</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索收款单 / 订单号 / 客户 / 支付流水" clearable />
      <el-select placeholder="收款状态" clearable>
        <el-option label="待支付" value="pending" />
        <el-option label="部分支付" value="partial" />
        <el-option label="已支付" value="paid" />
        <el-option label="支付失败" value="failed" />
      </el-select>
      <el-select placeholder="支付方式" clearable>
        <el-option label="微信" value="wechat" />
        <el-option label="支付宝" value="alipay" />
        <el-option label="银行卡" value="bank" />
        <el-option label="组合支付" value="mixed" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="收款开始" end-placeholder="收款结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="payment-layout">
      <main class="payment-main">
        <section class="payment-list">
          <article v-for="item in payments" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="payment-head">
              <div>
                <span>{{ item.no }} · {{ item.orderNo }}</span>
                <h2>{{ item.customer }} · {{ item.product }}</h2>
              </div>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>
            <div class="amount-row">
              <div>
                <span>应收</span>
                <strong>{{ item.receivable }}</strong>
              </div>
              <div>
                <span>已收</span>
                <strong>{{ item.received }}</strong>
              </div>
              <div>
                <span>待收</span>
                <strong>{{ item.pending }}</strong>
              </div>
              <div>
                <span>支付方式</span>
                <strong>{{ item.method }}</strong>
              </div>
            </div>
            <div class="channel-list">
              <p v-for="channel in item.channels" :key="channel.name">
                <strong>{{ channel.name }}</strong>
                <span>{{ channel.amount }} · {{ channel.state }}</span>
              </p>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前收款单</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.orderNo }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="pay-box">
            <strong>{{ selected.received }}</strong>
            <span>当前实际收款，收入确认需等待服务核销</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>支付校验</strong>
            <span>幂等与对账</span>
          </div>
          <div class="check-list">
            <p v-for="item in selected.checks" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>收款后动作</strong>
            <span>业务联动</span>
          </div>
          <div class="flow-list">
            <p v-for="item in selected.flows" :key="item.title" :class="{ current: item.current }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>收款处理</span>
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

interface PaymentItem {
  no: string
  orderNo: string
  customer: string
  product: string
  status: string
  statusType: TagType
  receivable: string
  received: string
  pending: string
  method: string
  channels: Array<{ name: string; amount: string; state: string }>
  checks: Array<{ title: string; text: string; warn?: boolean }>
  flows: Array<{ title: string; text: string; current?: boolean }>
}

const summary = [
  { label: '今日实收', value: '¥126,800', hint: '36笔收款', tone: 'green' },
  { label: '待支付', value: '¥48,600', hint: '18笔待跟进', tone: 'orange' },
  { label: '组合支付', value: '9', hint: '需核对多渠道', tone: 'blue' },
  { label: '支付异常', value: '3', hint: '回调失败/撤销', tone: 'red' },
]

const payments: PaymentItem[] = [
  {
    no: 'PAY202606230001',
    orderNo: 'OD202606230001',
    customer: '李女士',
    product: '产后恢复8次标准套餐',
    status: '已支付',
    statusType: 'success',
    receivable: '¥8,960',
    received: '¥8,960',
    pending: '¥0',
    method: '微信',
    channels: [
      { name: '微信支付', amount: '¥8,960', state: '已到账' },
    ],
    checks: [
      { title: '幂等键', text: 'PAY202606230001_WECHAT_001 已记录，重复回调不会重复入账。' },
      { title: '对账状态', text: '微信支付流水已匹配订单金额。' },
      { title: '账户生成', text: '已触发套餐账户生成。' },
    ],
    flows: [
      { title: '确认实际收款', text: '记录客户支付给公司的资金。' },
      { title: '生成套餐账户', text: '总额进入未核销余额。', current: true },
      { title: '等待服务核销', text: '服务完成后逐次确认核销收入。' },
    ],
  },
  {
    no: 'PAY202606230002',
    orderNo: 'OD202606230002',
    customer: '王女士',
    product: '孕期肩颈舒缓4次套餐',
    status: '部分支付',
    statusType: 'warning',
    receivable: '¥1,700',
    received: '¥800',
    pending: '¥900',
    method: '组合支付',
    channels: [
      { name: '支付宝', amount: '¥500', state: '已到账' },
      { name: '现金', amount: '¥300', state: '已确认' },
      { name: '尾款', amount: '¥900', state: '待支付' },
    ],
    checks: [
      { title: '组合支付', text: '多渠道收款金额合计未达到订单应收。', warn: true },
      { title: '尾款状态', text: '尾款未支付前不生成完整套餐账户。', warn: true },
      { title: '财务确认', text: '现金收款需财务日结确认。' },
    ],
    flows: [
      { title: '记录部分收款', text: '订单进入部分付款状态。' },
      { title: '生成催收任务', text: '尾款900元需顾问跟进。', current: true },
      { title: '支付完成后', text: '再生成套餐账户和未核销余额。' },
    ],
  },
]

const selected = ref<PaymentItem>(payments[0])
const actions = ['发起收款码', '确认现金收款', '发送尾款提醒', '查看支付流水']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.payment-page { display: grid; gap: 18px; min-width: 1280px; }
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
  display: grid; grid-template-columns: minmax(320px,1.6fr) repeat(2,160px) 260px auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .payment-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .blue { box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.payment-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.payment-list, .detail-panel { display: grid; gap: 16px; }
.payment-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.payment-list article.active, .payment-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.payment-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.payment-head span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.payment-head h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.detail-head p { margin: 6px 0 0; color: #657583; }
.amount-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin: 14px 0; }
.amount-row div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.amount-row span, .amount-row strong { display: block; }
.amount-row span { color: #75838f; font-size: 12px; }
.amount-row strong { margin-top: 6px; color: #172033; font-size: 18px; }
.channel-list { display: grid; gap: 8px; }
.channel-list p { display: flex; justify-content: space-between; gap: 12px; margin: 0; padding: 12px; border-radius: 14px; background: #f8faf9; }
.channel-list strong { color: #172033; }
.channel-list span { color: #657583; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.pay-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.pay-box strong { font-size: 42px; }
.pay-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.check-list, .flow-list, .action-list { display: grid; gap: 10px; }
.check-list p, .flow-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.check-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.flow-list p.current { border-left-color: #3b82f6; background: #f3f8ff; }
.check-list strong, .check-list span, .flow-list strong, .flow-list span { display: block; }
.check-list strong, .flow-list strong { margin-bottom: 6px; color: #172033; }
.check-list span, .flow-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
