<template>
  <section class="order-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 订单中心</p>
        <h1>订单中心</h1>
        <p>统一管理报价转订单、客户确认、实际收款、欠款、套餐账户生成、订单状态和售后入口。订单金额、实收金额、未核销余额和核销收入必须分开呈现。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出订单</el-button>
        <el-button>批量对账</el-button>
        <el-button type="primary" @click="notice('已创建订单草稿')">新建订单</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索订单号 / 客户 / 手机号 / 商品" clearable />
      <el-select placeholder="订单状态" clearable>
        <el-option label="待付款" value="pending" />
        <el-option label="部分付款" value="partial" />
        <el-option label="已付款" value="paid" />
        <el-option label="已完成" value="done" />
        <el-option label="退款中" value="refund" />
      </el-select>
      <el-select placeholder="订单类型" clearable>
        <el-option label="套餐订单" value="package" />
        <el-option label="单次项目订单" value="single" />
        <el-option label="会员订单" value="member" />
        <el-option label="升级订单" value="upgrade" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="下单开始" end-placeholder="下单结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="order-layout">
      <main class="order-main">
        <section class="table-card">
          <div class="table-actions">
            <div>
              <el-button>批量催收</el-button>
              <el-button>批量开票</el-button>
              <el-button>导出明细</el-button>
            </div>
            <span>共 1,286 笔订单</span>
          </div>

          <el-table :data="orders" row-key="no" @row-click="selectRow">
            <el-table-column type="selection" width="44" />
            <el-table-column label="订单信息" min-width="220">
              <template #default="{ row }">
                <div class="order-cell">
                  <strong>{{ row.no }}</strong>
                  <span>{{ row.type }} · {{ row.createdAt }}</span>
                </div>
              </template>
            </el-table-column>
            <el-table-column label="客户" min-width="160">
              <template #default="{ row }">
                <div class="customer-cell">
                  <img :src="row.avatar" :alt="row.customer" />
                  <div>
                    <strong>{{ row.customer }}</strong>
                    <span>{{ row.phone }}</span>
                  </div>
                </div>
              </template>
            </el-table-column>
            <el-table-column prop="product" label="商品/套餐" min-width="180" />
            <el-table-column prop="amount" label="订单金额" width="120" />
            <el-table-column prop="paid" label="实收金额" width="120" />
            <el-table-column prop="unpaid" label="欠款" width="100" />
            <el-table-column label="状态" width="110">
              <template #default="{ row }">
                <el-tag :type="row.statusType">{{ row.status }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column label="操作" width="210">
              <template #default="{ row }">
                <el-button link type="primary" @click.stop="notice(`已查看 ${row.no}`)">查看</el-button>
                <el-button link type="primary" @click.stop="notice(`已打开 ${row.no} 收款`)">收款</el-button>
                <el-button link type="primary" @click.stop="notice('已进入售后')">售后</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前订单</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.product }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="amount-box">
            <strong>{{ selected.paid }}</strong>
            <span>当前实收金额，收入需按服务核销确认</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>资金拆分</strong>
            <span>收款不等于收入</span>
          </div>
          <div class="finance-grid">
            <div v-for="item in selected.finance" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>订单流转</strong>
            <span>状态日志</span>
          </div>
          <div class="flow-list">
            <p v-for="item in selected.flow" :key="item.title" :class="{ current: item.current }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.time }} · {{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>订单处理</span>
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

interface OrderRow {
  no: string
  type: string
  createdAt: string
  customer: string
  phone: string
  avatar: string
  product: string
  amount: string
  paid: string
  unpaid: string
  status: string
  statusType: TagType
  finance: Array<{ label: string; value: string }>
  flow: Array<{ title: string; time: string; text: string; current?: boolean }>
}

const summary = [
  { label: '本月订单', value: '286', hint: '成交金额 ¥1,286,000', tone: 'blue' },
  { label: '实际收款', value: '¥986,000', hint: '含部分付款', tone: 'green' },
  { label: '待收欠款', value: '¥126,800', hint: '42笔待跟进', tone: 'orange' },
  { label: '退款中', value: '9', hint: '需售后/财务审批', tone: 'red' },
]

const orders: OrderRow[] = [
  {
    no: 'OD202606230001',
    type: '套餐订单',
    createdAt: '今日 10:28',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    product: '产后恢复8次标准套餐',
    amount: '¥8,960',
    paid: '¥8,960',
    unpaid: '¥0',
    status: '已付款',
    statusType: 'success',
    finance: [
      { label: '订单金额', value: '¥8,960' },
      { label: '实际收款', value: '¥8,960' },
      { label: '已核销收入', value: '¥1,120' },
      { label: '未核销余额', value: '¥7,840' },
      { label: '套餐账户', value: '已生成' },
      { label: '发票状态', value: '未申请' },
    ],
    flow: [
      { title: '报价确认', time: '09:50', text: '客户确认报价单' },
      { title: '订单创建', time: '10:28', text: '由报价单转订单' },
      { title: '收款完成', time: '10:36', text: '微信支付成功' },
      { title: '套餐账户', time: '10:37', text: '生成套餐账户', current: true },
    ],
  },
  {
    no: 'OD202606230002',
    type: '套餐订单',
    createdAt: '今日 11:16',
    customer: '王女士',
    phone: '139****2210',
    avatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80',
    product: '孕期肩颈舒缓4次套餐',
    amount: '¥1,700',
    paid: '¥800',
    unpaid: '¥900',
    status: '部分付款',
    statusType: 'warning',
    finance: [
      { label: '订单金额', value: '¥1,700' },
      { label: '实际收款', value: '¥800' },
      { label: '已核销收入', value: '¥0' },
      { label: '未核销余额', value: '¥800' },
      { label: '套餐账户', value: '待尾款' },
      { label: '发票状态', value: '不可开票' },
    ],
    flow: [
      { title: '优惠审批', time: '10:40', text: '审批通过' },
      { title: '订单创建', time: '11:16', text: '创建套餐订单' },
      { title: '部分收款', time: '11:24', text: '支付宝支付 ¥800', current: true },
      { title: '尾款跟进', time: '待处理', text: '待客户补齐尾款' },
    ],
  },
]

const selected = ref<OrderRow>(orders[0])
const actions = ['发起收款', '查看支付流水', '生成套餐账户', '发起退款']

function selectRow(row: OrderRow) {
  selected.value = row
}

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.order-page { display: grid; gap: 18px; min-width: 1280px; }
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
.summary-row article, .table-card, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.order-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.table-card { padding: 16px; overflow: hidden; }
.table-actions, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.table-actions { align-items: center; margin-bottom: 14px; }
.table-actions span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.order-cell strong, .order-cell span, .customer-cell strong, .customer-cell span { display: block; }
.order-cell strong, .customer-cell strong { color: #172033; }
.order-cell span, .customer-cell span { margin-top: 5px; color: #71818d; font-size: 12px; }
.customer-cell { display: flex; align-items: center; gap: 10px; }
.customer-cell img { width: 40px; height: 40px; border-radius: 14px; object-fit: cover; }
.detail-panel { display: grid; gap: 16px; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 23px; }
.detail-head p { margin: 6px 0 0; color: #657583; }
.amount-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.amount-box strong { font-size: 42px; }
.amount-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.finance-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 10px; }
.finance-grid div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.finance-grid span, .finance-grid strong { display: block; }
.finance-grid span { color: #75838f; font-size: 12px; }
.finance-grid strong { margin-top: 6px; color: #172033; }
.flow-list, .action-list { display: grid; gap: 10px; }
.flow-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.flow-list p.current { border-left-color: #3b82f6; background: #f3f8ff; }
.flow-list strong, .flow-list span { display: block; }
.flow-list strong { margin-bottom: 6px; color: #172033; }
.flow-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
