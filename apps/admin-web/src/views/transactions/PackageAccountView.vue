<template>
  <section class="account-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 套餐账户</p>
        <h1>套餐账户</h1>
        <p>客户付款成功后生成套餐账户，用于管理总次数、剩余次数、已核销金额、未核销余额、有效期、可用范围、冻结、延期和转赠。扣减必须防止重复核销和负数。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出账户</el-button>
        <el-button>批量提醒</el-button>
        <el-button type="primary" @click="notice('已打开套餐账户调整申请')">账户调整</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索账户编号 / 客户 / 手机号 / 订单号" clearable />
      <el-select placeholder="账户状态" clearable>
        <el-option label="生效中" value="active" />
        <el-option label="已冻结" value="frozen" />
        <el-option label="即将到期" value="expiring" />
        <el-option label="已终止" value="closed" />
      </el-select>
      <el-select placeholder="套餐类型" clearable>
        <el-option label="产后恢复" value="postpartum" />
        <el-option label="经络调理" value="meridian" />
        <el-option label="孕期舒缓" value="pregnancy" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="生效开始" end-placeholder="到期结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="account-layout">
      <main class="account-main">
        <section class="account-list">
          <article v-for="account in accounts" :key="account.no" :class="{ active: selected.no === account.no }" @click="selected = account">
            <div class="account-head">
              <div class="customer-cell">
                <img :src="account.avatar" :alt="account.customer" />
                <div>
                  <span>{{ account.no }} · {{ account.orderNo }}</span>
                  <h2>{{ account.customer }} · {{ account.packageName }}</h2>
                </div>
              </div>
              <el-tag :type="account.statusType">{{ account.status }}</el-tag>
            </div>
            <div class="progress-block">
              <div>
                <strong>{{ account.usedTimes }}/{{ account.totalTimes }}</strong>
                <span>已用/总次数</span>
              </div>
              <i><b :style="{ width: account.percent }"></b></i>
            </div>
            <div class="amount-grid">
              <div>
                <span>总金额</span>
                <strong>{{ account.totalAmount }}</strong>
              </div>
              <div>
                <span>已核销</span>
                <strong>{{ account.writeoffAmount }}</strong>
              </div>
              <div>
                <span>未核销</span>
                <strong>{{ account.balanceAmount }}</strong>
              </div>
              <div>
                <span>到期日</span>
                <strong>{{ account.expireAt }}</strong>
              </div>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前账户</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.packageName }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="balance-box">
            <strong>{{ selected.balanceAmount }}</strong>
            <span>未核销余额，不能直接确认为收入</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>账户字段</strong>
            <span>核心权益</span>
          </div>
          <div class="field-grid">
            <div v-for="item in selected.fields" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>最近核销</strong>
            <span>服务收入确认</span>
          </div>
          <div class="writeoff-list">
            <p v-for="item in selected.writeoffs" :key="item.no">
              <strong>{{ item.no }} · {{ item.amount }}</strong>
              <span>{{ item.time }} · {{ item.service }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>账户操作</strong>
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

interface PackageAccount {
  no: string
  orderNo: string
  customer: string
  avatar: string
  packageName: string
  status: string
  statusType: TagType
  usedTimes: string
  totalTimes: string
  percent: string
  totalAmount: string
  writeoffAmount: string
  balanceAmount: string
  expireAt: string
  fields: Array<{ label: string; value: string }>
  writeoffs: Array<{ no: string; amount: string; time: string; service: string }>
}

const summary = [
  { label: '生效账户', value: '1,286', hint: '覆盖客户 986 人', tone: 'blue' },
  { label: '未核销余额', value: '¥8,260,000', hint: '未来服务负债', tone: 'orange' },
  { label: '本月核销', value: '¥426,800', hint: '已确认收入', tone: 'green' },
  { label: '即将到期', value: '42', hint: '30天内到期', tone: 'red' },
]

const accounts: PackageAccount[] = [
  {
    no: 'PA202606010012',
    orderNo: 'OD202606230001',
    customer: '李女士',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '产后恢复8次标准套餐',
    status: '生效中',
    statusType: 'success',
    usedTimes: '1',
    totalTimes: '8',
    percent: '12.5%',
    totalAmount: '¥8,960',
    writeoffAmount: '¥1,120',
    balanceAmount: '¥7,840',
    expireAt: '2026-12-31',
    fields: [
      { label: '剩余次数', value: '7次' },
      { label: '所属门店', value: '上海静安店' },
      { label: '可用门店', value: '全部门店' },
      { label: '可用项目', value: '产后恢复调理' },
      { label: '可转赠', value: '审批后' },
      { label: '版本号', value: 'v3' },
    ],
    writeoffs: [
      { no: 'WO202606230001', amount: '¥1,120', time: '今日 10:40', service: '产后恢复调理' },
    ],
  },
  {
    no: 'PA202606120009',
    orderNo: 'OD202606120006',
    customer: '刘女士',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '经络调理4次观察套餐',
    status: '即将到期',
    statusType: 'warning',
    usedTimes: '2',
    totalTimes: '4',
    percent: '50%',
    totalAmount: '¥2,980',
    writeoffAmount: '¥1,490',
    balanceAmount: '¥1,490',
    expireAt: '2026-07-18',
    fields: [
      { label: '剩余次数', value: '2次' },
      { label: '所属门店', value: '上海静安店' },
      { label: '可用门店', value: '3家门店' },
      { label: '可用项目', value: '经络调理' },
      { label: '可转赠', value: '否' },
      { label: '版本号', value: 'v5' },
    ],
    writeoffs: [
      { no: 'WO202606180004', amount: '¥745', time: '06-18 15:10', service: '肩颈腰背经络调理' },
      { no: 'WO202606210006', amount: '¥745', time: '06-21 16:30', service: '睡眠改善调理' },
    ],
  },
]

const selected = ref<PackageAccount>(accounts[0])
const actions = ['冻结账户', '申请延期', '发起转赠', '查看核销明细']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.account-page { display: grid; gap: 18px; min-width: 1280px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 940px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.toolbar-card {
  display: grid; grid-template-columns: minmax(320px,1.6fr) repeat(2,160px) 260px auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .account-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.account-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.account-list, .detail-panel { display: grid; gap: 16px; }
.account-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.account-list article.active, .account-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.account-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.customer-cell { display: flex; align-items: center; gap: 12px; }
.customer-cell img { width: 54px; height: 54px; border-radius: 18px; object-fit: cover; }
.customer-cell span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.customer-cell h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.progress-block { margin: 16px 0; padding: 16px; border-radius: 16px; background: #f8faf9; }
.progress-block div { display: flex; justify-content: space-between; margin-bottom: 10px; }
.progress-block strong { color: #172033; font-size: 22px; }
.progress-block span { color: #657583; }
.progress-block i { display: block; height: 10px; overflow: hidden; border-radius: 999px; background: #e4ece8; }
.progress-block b { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg,#18a879,#64caaa); }
.amount-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; }
.amount-grid div, .field-grid div { padding: 12px; border-radius: 14px; background: #f8faf9; }
.amount-grid span, .amount-grid strong, .field-grid span, .field-grid strong { display: block; }
.amount-grid span, .field-grid span { color: #75838f; font-size: 12px; }
.amount-grid strong, .field-grid strong { margin-top: 6px; color: #172033; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.detail-head p { margin: 6px 0 0; color: #657583; }
.balance-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#f2994a); }
.balance-box strong { font-size: 42px; }
.balance-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.field-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 10px; }
.writeoff-list, .action-list { display: grid; gap: 10px; }
.writeoff-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.writeoff-list strong, .writeoff-list span { display: block; }
.writeoff-list strong { margin-bottom: 6px; color: #172033; }
.writeoff-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
