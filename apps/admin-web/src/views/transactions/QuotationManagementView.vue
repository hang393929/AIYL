<template>
  <section class="quote-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 报价单</p>
        <h1>报价单</h1>
        <p>围绕客户评估结果、调理方案、商品套餐和优惠政策生成报价。报价确认后才能转订单，优惠超限需审批，报价全过程保留版本和操作日志。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出报价</el-button>
        <el-button>复制报价</el-button>
        <el-button type="primary" @click="notice('已创建报价单草稿')">新建报价</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索客户 / 报价编号 / 顾问 / 商品" clearable />
      <el-select placeholder="报价状态" clearable>
        <el-option label="草稿" value="draft" />
        <el-option label="待确认" value="pending" />
        <el-option label="优惠审批中" value="approval" />
        <el-option label="已转订单" value="ordered" />
        <el-option label="已失效" value="expired" />
      </el-select>
      <el-select placeholder="报价类型" clearable>
        <el-option label="套餐报价" value="package" />
        <el-option label="单次项目" value="single" />
        <el-option label="升级补差" value="upgrade" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="创建开始" end-placeholder="创建结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="quote-layout">
      <main class="quote-main">
        <section class="quote-list">
          <article v-for="quote in quotes" :key="quote.no" :class="{ active: selected.no === quote.no }" @click="selected = quote">
            <div class="quote-head">
              <div class="customer-cell">
                <img :src="quote.avatar" :alt="quote.customer" />
                <div>
                  <span>{{ quote.no }} · {{ quote.type }}</span>
                  <h2>{{ quote.customer }} · {{ quote.title }}</h2>
                </div>
              </div>
              <el-tag :type="quote.statusType">{{ quote.status }}</el-tag>
            </div>
            <p>{{ quote.desc }}</p>
            <div class="money-row">
              <div>
                <span>原价</span>
                <strong>{{ quote.originalAmount }}</strong>
              </div>
              <div>
                <span>优惠</span>
                <strong>{{ quote.discountAmount }}</strong>
              </div>
              <div>
                <span>应付</span>
                <strong>{{ quote.payableAmount }}</strong>
              </div>
              <div>
                <span>有效期</span>
                <strong>{{ quote.expireAt }}</strong>
              </div>
            </div>
            <div class="item-list">
              <p v-for="item in quote.items" :key="item.name">
                <strong>{{ item.name }}</strong>
                <span>{{ item.qty }} · {{ item.amount }}</span>
              </p>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前报价</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.title }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="pay-box">
            <strong>{{ selected.payableAmount }}</strong>
            <span>客户应付金额，转订单后进入收款流程</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>优惠与审批</strong>
            <span>价格管控</span>
          </div>
          <div class="approval-list">
            <p v-for="item in selected.approvals" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>转订单前检查</strong>
            <span>业务规则</span>
          </div>
          <div class="check-list">
            <p v-for="item in selected.checks" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>报价流转</span>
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

interface QuoteItem {
  no: string
  customer: string
  avatar: string
  type: string
  title: string
  desc: string
  status: string
  statusType: TagType
  originalAmount: string
  discountAmount: string
  payableAmount: string
  expireAt: string
  items: Array<{ name: string; qty: string; amount: string }>
  approvals: Array<{ title: string; text: string; warn?: boolean }>
  checks: Array<{ title: string; text: string }>
}

const summary = [
  { label: '本月报价', value: '186', hint: '转订单率 42.5%', tone: 'blue' },
  { label: '待客户确认', value: '38', hint: '需顾问跟进', tone: 'orange' },
  { label: '优惠审批中', value: '12', hint: '超权限折扣', tone: 'red' },
  { label: '已转订单', value: '79', hint: '成交 ¥686,000', tone: 'green' },
]

const quotes: QuoteItem[] = [
  {
    no: 'QT202606230001',
    customer: '李女士',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '套餐报价',
    title: '产后恢复8次标准套餐',
    desc: '根据产后恢复调理方案生成，包含8次服务、服务前后评估和服务后回访。',
    status: '待确认',
    statusType: 'warning',
    originalAmount: '¥9,600',
    discountAmount: '¥640',
    payableAmount: '¥8,960',
    expireAt: '7天',
    items: [
      { name: '产后恢复8次标准套餐', qty: '1套', amount: '¥8,960' },
      { name: '服务后回访权益', qty: '4次', amount: '权益内' },
    ],
    approvals: [
      { title: '优惠额度', text: '当前优惠640元，在健康顾问权限范围内。' },
      { title: '价格底线', text: '成交价未低于套餐最低售价。' },
      { title: '审批状态', text: '无需额外审批，可直接提交客户确认。' },
    ],
    checks: [
      { title: '客户授权', text: '客户隐私授权有效，可引用评估和调理方案。' },
      { title: '套餐状态', text: '套餐已上架，适用门店和项目范围匹配。' },
      { title: '报价有效期', text: '报价7天内有效，过期需重新确认价格。' },
    ],
  },
  {
    no: 'QT202606230002',
    customer: '王女士',
    avatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '特殊报价',
    title: '孕期肩颈舒缓4次套餐',
    desc: '孕期服务报价需确认服务边界和风险提示，优惠超出顾问权限。',
    status: '优惠审批中',
    statusType: 'danger',
    originalAmount: '¥2,080',
    discountAmount: '¥380',
    payableAmount: '¥1,700',
    expireAt: '3天',
    items: [
      { name: '孕期肩颈舒缓', qty: '4次', amount: '¥1,700' },
      { name: '风险回访', qty: '2次', amount: '权益内' },
    ],
    approvals: [
      { title: '优惠超限', text: '当前折扣低于门店负责人权限，需提交审批。', warn: true },
      { title: '风险边界', text: '孕期服务报价需展示服务边界和风险提示。', warn: true },
      { title: '审批状态', text: '等待门店负责人审批。' },
    ],
    checks: [
      { title: '客户阶段', text: '客户为孕期阶段，需完成服务前确认。' },
      { title: '服务表达', text: '报价说明仅使用调理建议、服务建议和风险提示。' },
      { title: '转订单限制', text: '审批通过前不允许转订单。' },
    ],
  },
]

const selected = ref<QuoteItem>(quotes[0])
const actions = ['发送客户确认', '提交优惠审批', '转为订单', '复制报价']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.quote-page { display: grid; gap: 18px; min-width: 1280px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 920px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.toolbar-card {
  display: grid; grid-template-columns: minmax(320px,1.6fr) repeat(2,160px) 260px auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .quote-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.quote-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.quote-list, .detail-panel { display: grid; gap: 16px; }
.quote-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.quote-list article.active, .quote-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.quote-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.customer-cell { display: flex; align-items: center; gap: 12px; }
.customer-cell img { width: 54px; height: 54px; border-radius: 18px; object-fit: cover; }
.customer-cell span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.customer-cell h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.quote-list p, .detail-head p { color: #637381; line-height: 1.7; }
.money-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin: 14px 0; }
.money-row div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.money-row span, .money-row strong { display: block; }
.money-row span { color: #75838f; font-size: 12px; }
.money-row strong { margin-top: 6px; color: #172033; font-size: 18px; }
.item-list { display: grid; gap: 8px; }
.item-list p { display: flex; justify-content: space-between; gap: 12px; margin: 0; padding: 12px; border-radius: 14px; background: #f8faf9; }
.item-list strong { color: #172033; }
.item-list span { color: #657583; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.pay-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.pay-box strong { font-size: 42px; }
.pay-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.approval-list, .check-list, .action-list { display: grid; gap: 10px; }
.approval-list p, .check-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.approval-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.approval-list strong, .approval-list span, .check-list strong, .check-list span { display: block; }
.approval-list strong, .check-list strong { margin-bottom: 6px; color: #172033; }
.approval-list span, .check-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
