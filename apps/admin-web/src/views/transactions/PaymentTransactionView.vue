<template>
  <section class="flow-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 支付流水</p>
        <h1>支付流水</h1>
        <p>记录微信、支付宝、银行卡、POS、现金、转账和储值支付的流水明细，追踪支付回调、幂等处理、渠道对账和异常补录。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出流水</el-button>
        <el-button>发起对账</el-button>
        <el-button type="primary" @click="notice('已创建人工补录流水')">人工补录</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索流水号 / 收款单 / 订单号 / 客户" clearable />
      <el-select placeholder="支付渠道" clearable>
        <el-option label="微信" value="wechat" />
        <el-option label="支付宝" value="alipay" />
        <el-option label="现金" value="cash" />
        <el-option label="银行转账" value="transfer" />
      </el-select>
      <el-select placeholder="流水状态" clearable>
        <el-option label="成功" value="success" />
        <el-option label="失败" value="failed" />
        <el-option label="已撤销" value="cancelled" />
        <el-option label="待确认" value="pending" />
      </el-select>
      <el-select placeholder="对账状态" clearable>
        <el-option label="已匹配" value="matched" />
        <el-option label="待对账" value="pending" />
        <el-option label="金额不符" value="diff" />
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

    <div class="flow-layout">
      <main class="table-card">
        <el-table :data="transactions" row-key="no" @row-click="selectRow">
          <el-table-column prop="no" label="流水号" min-width="190" />
          <el-table-column prop="paymentNo" label="收款单" min-width="170" />
          <el-table-column prop="customer" label="客户" width="110" />
          <el-table-column prop="channel" label="渠道" width="100" />
          <el-table-column prop="amount" label="金额" width="120" />
          <el-table-column prop="paidAt" label="支付时间" min-width="150" />
          <el-table-column label="状态" width="100">
            <template #default="{ row }">
              <el-tag :type="row.statusType">{{ row.status }}</el-tag>
            </template>
          </el-table-column>
          <el-table-column label="对账" width="110">
            <template #default="{ row }">
              <el-tag :type="row.reconcileType">{{ row.reconcile }}</el-tag>
            </template>
          </el-table-column>
          <el-table-column label="操作" width="170">
            <template #default="{ row }">
              <el-button link type="primary" @click.stop="notice(`已查看 ${row.no}`)">查看</el-button>
              <el-button link type="primary" @click.stop="notice('已重放回调')">重放</el-button>
              <el-button link type="primary" @click.stop="notice('已标记异常')">异常</el-button>
            </template>
          </el-table-column>
        </el-table>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前流水</span>
              <h2>{{ selected.channel }} · {{ selected.amount }}</h2>
              <p>{{ selected.no }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="idempotent-box">
            <strong>{{ selected.idempotencyKey }}</strong>
            <span>幂等键，重复回调不重复入账</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>渠道信息</strong>
            <span>第三方返回</span>
          </div>
          <div class="info-grid">
            <div v-for="item in selected.info" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>处理日志</strong>
            <span>回调与对账</span>
          </div>
          <div class="log-list">
            <p v-for="item in selected.logs" :key="item.time" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.time }} · {{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>异常处理</span>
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

interface TransactionRow {
  no: string
  paymentNo: string
  customer: string
  channel: string
  amount: string
  paidAt: string
  status: string
  statusType: TagType
  reconcile: string
  reconcileType: TagType
  idempotencyKey: string
  info: Array<{ label: string; value: string }>
  logs: Array<{ title: string; time: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '今日流水', value: '¥126,800', hint: '36笔成功', tone: 'green' },
  { label: '待对账', value: '12', hint: '现金/转账为主', tone: 'orange' },
  { label: '回调失败', value: '2', hint: '需重放或人工确认', tone: 'red' },
  { label: '重复回调', value: '18', hint: '幂等拦截成功', tone: 'blue' },
]

const transactions: TransactionRow[] = [
  {
    no: 'TX202606230001',
    paymentNo: 'PAY202606230001',
    customer: '李女士',
    channel: '微信',
    amount: '¥8,960',
    paidAt: '今日 10:36:22',
    status: '成功',
    statusType: 'success',
    reconcile: '已匹配',
    reconcileType: 'success',
    idempotencyKey: 'WECHAT_PAY202606230001_001',
    info: [
      { label: '渠道流水号', value: '420000239920260623001' },
      { label: '支付订单号', value: 'PAY202606230001' },
      { label: '订单号', value: 'OD202606230001' },
      { label: '回调次数', value: '2次' },
    ],
    logs: [
      { title: '支付成功', time: '10:36:22', text: '微信返回支付成功。' },
      { title: '幂等校验', time: '10:36:23', text: '首次回调入账，重复回调已拦截。' },
      { title: '对账匹配', time: '10:40:01', text: '渠道金额与收款单金额一致。' },
    ],
  },
  {
    no: 'TX202606230002',
    paymentNo: 'PAY202606230002',
    customer: '王女士',
    channel: '现金',
    amount: '¥300',
    paidAt: '今日 11:24:10',
    status: '待确认',
    statusType: 'warning',
    reconcile: '待对账',
    reconcileType: 'warning',
    idempotencyKey: 'CASH_PAY202606230002_002',
    info: [
      { label: '渠道流水号', value: '人工收款' },
      { label: '支付订单号', value: 'PAY202606230002' },
      { label: '订单号', value: 'OD202606230002' },
      { label: '确认人', value: '待财务' },
    ],
    logs: [
      { title: '前台录入', time: '11:24:10', text: '前台录入现金收款。' },
      { title: '待财务确认', time: '11:25:00', text: '需纳入门店日结现金对账。', warn: true },
    ],
  },
]

const selected = ref<TransactionRow>(transactions[0])
const actions = ['重放支付回调', '人工确认入账', '标记对账异常', '查看收款单']

function selectRow(row: TransactionRow) {
  selected.value = row
}

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.flow-page { display: grid; gap: 18px; min-width: 1280px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 900px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.toolbar-card {
  display: grid; grid-template-columns: minmax(320px,1.5fr) repeat(3,150px) auto auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .table-card, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .blue { box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.flow-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.table-card { padding: 16px; overflow: hidden; }
.detail-panel { display: grid; gap: 16px; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 23px; }
.detail-head p { margin: 6px 0 0; color: #657583; }
.idempotent-box { margin-top: 16px; padding: 18px; border-radius: 16px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.idempotent-box strong, .idempotent-box span { display: block; word-break: break-all; }
.idempotent-box span { margin-top: 8px; color: rgba(255,255,255,.82); }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.info-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 10px; }
.info-grid div { padding: 12px; border-radius: 14px; background: #f8faf9; }
.info-grid span, .info-grid strong { display: block; }
.info-grid span { color: #75838f; font-size: 12px; }
.info-grid strong { margin-top: 6px; color: #172033; }
.log-list, .action-list { display: grid; gap: 10px; }
.log-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.log-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.log-list strong, .log-list span { display: block; }
.log-list strong { margin-bottom: 6px; color: #172033; }
.log-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
