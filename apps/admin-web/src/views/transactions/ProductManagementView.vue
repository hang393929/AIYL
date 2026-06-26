<template>
  <section class="product-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 商品管理</p>
        <h1>商品管理</h1>
        <p>商品是报价、订单、套餐账户、收款和核销的基础。这里管理单次项目、套餐商品、会员商品、储值商品和升级补差商品，明确价格、币种、可售范围和收入确认口径。</p>
      </div>
      <div class="hero-actions">
        <el-button>导入商品</el-button>
        <el-button>批量上下架</el-button>
        <el-button type="primary" @click="notice('已创建商品草稿')">新建商品</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索商品名称 / 编号 / 服务项目 / 套餐" clearable />
      <el-select placeholder="商品类型" clearable>
        <el-option label="单次项目" value="single" />
        <el-option label="套餐商品" value="package" />
        <el-option label="会员商品" value="member" />
        <el-option label="储值商品" value="stored" />
      </el-select>
      <el-select placeholder="商品状态" clearable>
        <el-option label="已上架" value="enabled" />
        <el-option label="草稿" value="draft" />
        <el-option label="需复核" value="review" />
        <el-option label="已下架" value="disabled" />
      </el-select>
      <el-select placeholder="适用门店" clearable>
        <el-option label="全部门店" value="all" />
        <el-option label="上海静安店" value="shanghai" />
        <el-option label="杭州西湖店" value="hangzhou" />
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

    <div class="product-layout">
      <main class="product-main">
        <section class="category-tabs">
          <button v-for="tab in categories" :key="tab.name" :class="{ active: tab.active }">
            <strong>{{ tab.count }}</strong>
            <span>{{ tab.name }}</span>
          </button>
        </section>

        <section class="product-grid">
          <article v-for="product in products" :key="product.code" :class="{ active: selected.code === product.code }" @click="selected = product">
            <div class="product-head">
              <div>
                <span>{{ product.code }} · {{ product.type }}</span>
                <h2>{{ product.name }}</h2>
              </div>
              <el-tag :type="product.statusType">{{ product.status }}</el-tag>
            </div>
            <p>{{ product.desc }}</p>
            <div class="price-row">
              <div>
                <span>销售价</span>
                <strong>{{ product.price }}</strong>
              </div>
              <div>
                <span>核销口径</span>
                <strong>{{ product.writeoff }}</strong>
              </div>
              <div>
                <span>币种</span>
                <strong>CNY</strong>
              </div>
            </div>
            <div class="product-meta">
              <div v-for="item in product.meta" :key="item.label">
                <span>{{ item.label }}</span>
                <strong>{{ item.value }}</strong>
              </div>
            </div>
            <div class="tag-row">
              <em v-for="tag in product.tags" :key="tag">{{ tag }}</em>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前商品</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.code }} · {{ selected.type }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="money-box">
            <strong>{{ selected.price }}</strong>
            <span>售价，实际收入按服务核销逐次确认</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>销售与适用范围</strong>
            <span>报价订单使用</span>
          </div>
          <div class="scope-list">
            <p v-for="item in selected.scope" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>财务与核销规则</strong>
            <span>禁止混淆收款和收入</span>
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
            <span>商品维护</span>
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

interface ProductItem {
  code: string
  name: string
  type: string
  desc: string
  price: string
  writeoff: string
  status: string
  statusType: TagType
  tags: string[]
  meta: Array<{ label: string; value: string }>
  scope: Array<{ title: string; text: string }>
  rules: Array<{ title: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '在售商品', value: '86', hint: '套餐商品 28 个', tone: 'blue' },
  { label: '本月成交', value: '¥986,000', hint: '实际收款，不等于收入', tone: 'green' },
  { label: '待复核价格', value: '7', hint: '涉及优惠与套餐', tone: 'orange' },
  { label: '已下架', value: '12', hint: '保留历史订单引用', tone: 'gray' },
]

const categories = [
  { name: '全部商品', count: 126, active: true },
  { name: '单次项目', count: 42, active: false },
  { name: '套餐商品', count: 28, active: false },
  { name: '会员商品', count: 16, active: false },
  { name: '储值商品', count: 9, active: false },
]

const products: ProductItem[] = [
  {
    code: 'PRD202606230001',
    name: '产后恢复8次套餐',
    type: '套餐商品',
    desc: '面向产后恢复期客户的标准套餐，支付成功后生成套餐账户，按服务核销逐次确认收入。',
    price: '¥8,960',
    writeoff: '按次核销 ¥1,120/次',
    status: '已上架',
    statusType: 'success',
    tags: ['产后恢复', '生成套餐账户', '可延期'],
    meta: [
      { label: '服务次数', value: '8次' },
      { label: '有效期', value: '180天' },
      { label: '适用门店', value: '全部门店' },
      { label: '关联项目', value: '产后恢复调理' },
    ],
    scope: [
      { title: '适用客户', text: '产后恢复期客户，需完成健康档案和服务前确认。' },
      { title: '适用门店', text: '默认全部直营门店可用，医院合作点仅可报价不可核销。' },
      { title: '关联业务', text: '报价单、订单中心、套餐账户、预约排班和服务核销。' },
    ],
    rules: [
      { title: '收款规则', text: '客户付款后记录实际收款，生成套餐账户和未核销余额。' },
      { title: '收入确认', text: '每次服务完成并核销后，按单次价值确认核销收入。', warn: true },
      { title: '退款处理', text: '退款时按未使用权益计算可退金额，并冲销未结算提成。' },
    ],
  },
  {
    code: 'PRD202606230002',
    name: '肩颈腰背经络调理单次',
    type: '单次项目',
    desc: '单次经络调理项目，可直接下单，也可作为套餐内权益项目。',
    price: '¥780',
    writeoff: '服务完成即核销',
    status: '需复核',
    statusType: 'warning',
    tags: ['经络调理', '资质限制', '前后评估'],
    meta: [
      { label: '服务时长', value: '75分钟' },
      { label: '有效期', value: '当次预约' },
      { label: '适用门店', value: '3家门店' },
      { label: '关联项目', value: '经络调理' },
    ],
    scope: [
      { title: '适用客户', text: '完成肩颈腰背评估并无高风险限制的客户。' },
      { title: '人员资质', text: '仅允许经络调理资质员工执行和核销。' },
      { title: '销售限制', text: '高风险客户需专业人员确认后才允许报价。' },
    ],
    rules: [
      { title: '价格复核', text: '涉及高风险限制项目，需运营复核后上架。', warn: true },
      { title: '核销条件', text: '服务记录和服务前后评估完整后才允许核销。' },
      { title: '提成触发', text: '服务核销后触发服务提成，不在收款时触发。' },
    ],
  },
  {
    code: 'PRD202606230003',
    name: '会员年卡',
    type: '会员商品',
    desc: '用于会员权益、生日关怀、专属优惠和服务优先预约，不直接等同服务收入。',
    price: '¥1,280',
    writeoff: '会员权益单独记录',
    status: '已上架',
    statusType: 'success',
    tags: ['会员权益', '优先预约', '优惠券'],
    meta: [
      { label: '权益周期', value: '365天' },
      { label: '优惠券', value: '12张' },
      { label: '适用门店', value: '全部门店' },
      { label: '关联模块', value: '会员运营' },
    ],
    scope: [
      { title: '适用客户', text: '所有已授权客户均可购买。' },
      { title: '权益范围', text: '优先预约、专属优惠券、生日关怀和会员活动。' },
      { title: '销售渠道', text: '门店、顾问二维码和活动二维码均可报价。' },
    ],
    rules: [
      { title: '会员收入', text: '会员商品收款后按财务规则确认，不生成服务套餐次数。' },
      { title: '优惠限制', text: '会员优惠不可与部分审批优惠叠加。' },
      { title: '退款处理', text: '已使用权益需在退款前完成价值核算。', warn: true },
    ],
  },
]

const selected = ref<ProductItem>(products[0])
const actions = ['编辑商品', '复制商品', '提交价格复核', '查看引用订单']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.product-page { display: grid; gap: 18px; min-width: 1280px; }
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
  display: grid; grid-template-columns: minmax(320px,1.6fr) repeat(3,160px) auto auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .category-tabs button, .product-grid article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .gray { box-shadow: inset 0 4px 0 #9ca3af, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.product-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.product-main, .detail-panel, .product-grid { display: grid; gap: 16px; }
.category-tabs { display: grid; grid-template-columns: repeat(5,1fr); gap: 12px; }
.category-tabs button { padding: 16px; text-align: left; cursor: pointer; }
.category-tabs button.active { border-color: rgba(31,154,120,.45); background: #eefaf5; }
.category-tabs strong, .category-tabs span { display: block; }
.category-tabs strong { color: #172033; font-size: 26px; }
.category-tabs span { margin-top: 5px; color: #71818d; }
.product-grid { grid-template-columns: repeat(2, minmax(0,1fr)); }
.product-grid article { padding: 20px; cursor: pointer; transition: .18s ease; }
.product-grid article.active, .product-grid article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.product-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.product-head span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.product-head h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.product-grid p, .detail-head p { color: #637381; line-height: 1.7; }
.price-row { display: grid; grid-template-columns: 1fr 1.35fr .75fr; gap: 10px; margin: 14px 0; }
.price-row div, .product-meta div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.price-row span, .price-row strong, .product-meta span, .product-meta strong { display: block; }
.price-row span, .product-meta span { color: #75838f; font-size: 12px; }
.price-row strong { margin-top: 6px; color: #172033; font-size: 18px; }
.product-meta { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; }
.product-meta strong { margin-top: 6px; color: #172033; }
.tag-row { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
.tag-row em { padding: 6px 10px; border-radius: 999px; color: #168664; background: #e9f8f2; font-style: normal; font-size: 12px; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.money-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.money-box strong { font-size: 42px; }
.money-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.scope-list, .rule-list, .action-list { display: grid; gap: 10px; }
.scope-list p, .rule-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.rule-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.scope-list strong, .scope-list span, .rule-list strong, .rule-list span { display: block; }
.scope-list strong, .rule-list strong { margin-bottom: 6px; color: #172033; }
.scope-list span, .rule-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
