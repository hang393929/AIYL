<template>
  <section class="package-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 套餐管理</p>
        <h1>套餐管理</h1>
        <p>配置套餐权益、服务次数、核销金额、有效期、可用门店和可用项目。套餐售出后生成客户套餐账户，收入必须在服务核销后逐次确认。</p>
      </div>
      <div class="hero-actions">
        <el-button>复制套餐</el-button>
        <el-button>批量上下架</el-button>
        <el-button type="primary" @click="notice('已创建套餐草稿')">新建套餐</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索套餐名称 / 编号 / 服务项目 / 门店" clearable />
      <el-select placeholder="套餐类型" clearable>
        <el-option label="产后恢复" value="postpartum" />
        <el-option label="经络调理" value="meridian" />
        <el-option label="孕期舒缓" value="pregnancy" />
        <el-option label="储值组合" value="stored" />
      </el-select>
      <el-select placeholder="套餐状态" clearable>
        <el-option label="已上架" value="enabled" />
        <el-option label="需复核" value="review" />
        <el-option label="草稿" value="draft" />
        <el-option label="已下架" value="disabled" />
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

    <div class="package-layout">
      <main class="package-main">
        <section class="package-grid">
          <article v-for="pkg in packages" :key="pkg.code" :class="{ active: selected.code === pkg.code }" @click="selected = pkg">
            <div class="package-head">
              <div>
                <span>{{ pkg.code }} · {{ pkg.category }}</span>
                <h2>{{ pkg.name }}</h2>
              </div>
              <el-tag :type="pkg.statusType">{{ pkg.status }}</el-tag>
            </div>
            <p>{{ pkg.desc }}</p>
            <div class="price-panel">
              <div>
                <span>套餐售价</span>
                <strong>{{ pkg.price }}</strong>
              </div>
              <div>
                <span>总权益</span>
                <strong>{{ pkg.totalRights }}</strong>
              </div>
              <div>
                <span>单次核销</span>
                <strong>{{ pkg.writeoff }}</strong>
              </div>
            </div>
            <div class="items-list">
              <p v-for="item in pkg.items" :key="item.name">
                <strong>{{ item.name }}</strong>
                <span>{{ item.times }} · {{ item.value }}</span>
              </p>
            </div>
            <div class="tag-row">
              <em v-for="tag in pkg.tags" :key="tag">{{ tag }}</em>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前套餐</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.code }} · {{ selected.category }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="account-box">
            <strong>{{ selected.price }}</strong>
            <span>支付成功后生成套餐账户，未服务部分计入未核销余额</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>套餐账户字段</strong>
            <span>售后生成</span>
          </div>
          <div class="account-grid">
            <div v-for="item in selected.account" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>业务规则</strong>
            <span>订单与核销</span>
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
            <span>套餐维护</span>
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

interface PackageItem {
  code: string
  name: string
  category: string
  desc: string
  price: string
  totalRights: string
  writeoff: string
  status: string
  statusType: TagType
  tags: string[]
  items: Array<{ name: string; times: string; value: string }>
  account: Array<{ label: string; value: string }>
  rules: Array<{ title: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '在售套餐', value: '28', hint: '本月新增 4 个', tone: 'blue' },
  { label: '套餐预收款', value: '¥1,286,000', hint: '未核销余额需单独看', tone: 'green' },
  { label: '未核销余额', value: '¥826,400', hint: '服务后逐次确认收入', tone: 'orange' },
  { label: '需复核套餐', value: '5', hint: '价格或退款规则变更', tone: 'red' },
]

const packages: PackageItem[] = [
  {
    code: 'PKG202606230001',
    name: '产后恢复8次标准套餐',
    category: '产后恢复',
    desc: '适用于产后恢复期客户的标准服务套餐，覆盖阶段调理、服务前后评估和服务后回访。',
    price: '¥8,960',
    totalRights: '8次 / 180天',
    writeoff: '¥1,120/次',
    status: '已上架',
    statusType: 'success',
    tags: ['可延期', '可转赠需审批', '生成套餐账户'],
    items: [
      { name: '产后恢复调理', times: '6次', value: '¥1,120/次' },
      { name: '服务前后评估', times: '2次', value: '随服务核销' },
      { name: '服务后回访', times: '4次', value: '权益内' },
    ],
    account: [
      { label: '总次数', value: '8次' },
      { label: '总金额', value: '¥8,960' },
      { label: '有效期', value: '180天' },
      { label: '可用门店', value: '全部门店' },
      { label: '可转赠', value: '审批后' },
      { label: '可延期', value: '是' },
    ],
    rules: [
      { title: '账户生成', text: '订单实收成功后生成客户套餐账户，初始未核销金额为套餐实收金额。' },
      { title: '收入确认', text: '完成服务记录、客户确认和套餐核销后，才确认本次核销收入。', warn: true },
      { title: '退款规则', text: '退款时按未使用权益计算可退金额，并冲销未结算提成和渠道分成。' },
    ],
  },
  {
    code: 'PKG202606230002',
    name: '经络调理4次观察套餐',
    category: '经络调理',
    desc: '用于肩颈腰背、睡眠改善等短周期观察服务，要求填写服务前后评估。',
    price: '¥2,980',
    totalRights: '4次 / 90天',
    writeoff: '¥745/次',
    status: '需复核',
    statusType: 'warning',
    tags: ['前后评估必填', '资质限制', '高风险拦截'],
    items: [
      { name: '肩颈腰背经络调理', times: '3次', value: '¥745/次' },
      { name: '睡眠改善调理', times: '1次', value: '¥745/次' },
    ],
    account: [
      { label: '总次数', value: '4次' },
      { label: '总金额', value: '¥2,980' },
      { label: '有效期', value: '90天' },
      { label: '可用门店', value: '3家门店' },
      { label: '可转赠', value: '否' },
      { label: '可延期', value: '审批后' },
    ],
    rules: [
      { title: '资质限制', text: '仅经络调理资质员工可服务和核销。' },
      { title: '风险拦截', text: '高风险客户未闭环时禁止自动预约和核销。', warn: true },
      { title: '复评要求', text: '第2次和第4次服务后必须生成前后评估。' },
    ],
  },
]

const selected = ref<PackageItem>(packages[0])
const actions = ['编辑套餐', '复制套餐', '查看关联商品', '提交复核']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.package-page { display: grid; gap: 18px; min-width: 1280px; }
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
  display: grid; grid-template-columns: minmax(320px,1.8fr) repeat(2,170px) auto auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .package-grid article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.package-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.package-main, .detail-panel { display: grid; gap: 16px; }
.package-grid { display: grid; grid-template-columns: repeat(2,minmax(0,1fr)); gap: 16px; }
.package-grid article { padding: 20px; cursor: pointer; transition: .18s ease; }
.package-grid article.active, .package-grid article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.package-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.package-head span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.package-head h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 23px; }
.package-grid p, .detail-head p { color: #637381; line-height: 1.7; }
.price-panel { display: grid; grid-template-columns: repeat(3,1fr); gap: 10px; margin: 14px 0; }
.price-panel div, .account-grid div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.price-panel span, .price-panel strong, .account-grid span, .account-grid strong { display: block; }
.price-panel span, .account-grid span { color: #75838f; font-size: 12px; }
.price-panel strong { margin-top: 6px; color: #172033; font-size: 18px; }
.items-list { display: grid; gap: 8px; }
.items-list p { display: flex; justify-content: space-between; gap: 12px; margin: 0; padding: 12px; border-radius: 14px; background: #f8faf9; }
.items-list strong { color: #172033; }
.items-list span { color: #657583; }
.tag-row { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
.tag-row em { padding: 6px 10px; border-radius: 999px; color: #168664; background: #e9f8f2; font-style: normal; font-size: 12px; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.account-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.account-box strong { font-size: 42px; }
.account-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.account-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 10px; }
.account-grid strong { margin-top: 6px; color: #172033; }
.rule-list, .action-list { display: grid; gap: 10px; }
.rule-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.rule-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.rule-list strong, .rule-list span { display: block; }
.rule-list strong { margin-bottom: 6px; color: #172033; }
.rule-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
