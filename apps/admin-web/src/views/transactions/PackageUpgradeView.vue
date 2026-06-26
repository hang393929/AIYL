<template>
  <section class="upgrade-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 套餐升级</p>
        <h1>套餐升级</h1>
        <p>处理客户从原套餐升级到更高权益套餐的申请，系统折算未使用权益、计算补差价、生成补差订单，并在收款完成后更新套餐账户。</p>
      </div>
      <div class="hero-actions">
        <el-button>升级规则</el-button>
        <el-button>导出升级</el-button>
        <el-button type="primary" @click="notice('已创建套餐升级申请')">新建升级</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索升级单 / 客户 / 原套餐 / 目标套餐" clearable />
      <el-select placeholder="升级状态" clearable>
        <el-option label="待确认" value="pending" />
        <el-option label="待补差" value="paying" />
        <el-option label="已升级" value="done" />
        <el-option label="已取消" value="cancelled" />
      </el-select>
      <el-select placeholder="升级类型" clearable>
        <el-option label="次数升级" value="times" />
        <el-option label="项目升级" value="project" />
        <el-option label="门店范围升级" value="store" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="申请开始" end-placeholder="申请结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="upgrade-layout">
      <main class="upgrade-main">
        <section class="upgrade-list">
          <article v-for="item in upgrades" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="upgrade-head">
              <div class="customer-cell">
                <img :src="item.avatar" :alt="item.customer" />
                <div>
                  <span>{{ item.no }} · {{ item.accountNo }}</span>
                  <h2>{{ item.customer }} · {{ item.type }}</h2>
                </div>
              </div>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>

            <div class="package-compare">
              <div>
                <span>原套餐</span>
                <strong>{{ item.fromPackage }}</strong>
              </div>
              <b>→</b>
              <div>
                <span>目标套餐</span>
                <strong>{{ item.toPackage }}</strong>
              </div>
            </div>

            <div class="amount-grid">
              <div>
                <span>未用权益折算</span>
                <strong>{{ item.remainingValue }}</strong>
              </div>
              <div>
                <span>目标套餐价</span>
                <strong>{{ item.targetPrice }}</strong>
              </div>
              <div>
                <span>补差金额</span>
                <strong>{{ item.diffAmount }}</strong>
              </div>
              <div>
                <span>升级后次数</span>
                <strong>{{ item.afterTimes }}</strong>
              </div>
            </div>

            <div class="flow-line">
              <i v-for="step in item.flow" :key="step.title" :class="{ done: step.done, current: step.current }">
                <b></b>
                <span>{{ step.title }}</span>
              </i>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前升级</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.toPackage }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="diff-box">
            <strong>{{ selected.diffAmount }}</strong>
            <span>补差金额，收款完成后才更新套餐账户</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>升级校验</strong>
            <span>权益折算</span>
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
            <strong>账户变更</strong>
            <span>收款后执行</span>
          </div>
          <div class="change-list">
            <p v-for="item in selected.changes" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>升级处理</span>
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

interface UpgradeItem {
  no: string
  accountNo: string
  customer: string
  avatar: string
  type: string
  status: string
  statusType: TagType
  fromPackage: string
  toPackage: string
  remainingValue: string
  targetPrice: string
  diffAmount: string
  afterTimes: string
  flow: Array<{ title: string; done: boolean; current?: boolean }>
  checks: Array<{ title: string; text: string; warn?: boolean }>
  changes: Array<{ title: string; text: string }>
}

const summary = [
  { label: '本月升级', value: '32', hint: '升级成交 ¥96,800', tone: 'blue' },
  { label: '待补差', value: '9', hint: '需发送收款提醒', tone: 'orange' },
  { label: '已完成', value: '21', hint: '账户已更新', tone: 'green' },
  { label: '需复核', value: '4', hint: '权益折算异常', tone: 'red' },
]

const upgrades: UpgradeItem[] = [
  {
    no: 'UP202606230001',
    accountNo: 'PA202606010012',
    customer: '李女士',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '次数升级',
    status: '待补差',
    statusType: 'warning',
    fromPackage: '产后恢复8次标准套餐',
    toPackage: '产后恢复16次进阶套餐',
    remainingValue: '¥7,840',
    targetPrice: '¥15,800',
    diffAmount: '¥7,960',
    afterTimes: '15次',
    flow: [
      { title: '升级申请', done: true },
      { title: '权益折算', done: true },
      { title: '补差收款', done: false, current: true },
      { title: '账户更新', done: false },
    ],
    checks: [
      { title: '未用权益', text: '原账户剩余7次，折算未核销余额¥7,840。' },
      { title: '补差金额', text: '目标套餐价减去未用权益，需补差¥7,960。' },
      { title: '服务范围', text: '升级后增加阶段复评和更多服务后回访权益。' },
    ],
    changes: [
      { title: '原账户处理', text: '补差收款完成后关闭原账户未用权益。' },
      { title: '新账户生成', text: '生成升级后套餐账户，继承客户归属和门店范围。' },
      { title: '财务记录', text: '补差订单单独记录实际收款，不直接确认为核销收入。' },
    ],
  },
  {
    no: 'UP202606230002',
    accountNo: 'PA202606120009',
    customer: '刘女士',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '项目升级',
    status: '需复核',
    statusType: 'danger',
    fromPackage: '经络调理4次观察套餐',
    toPackage: '经络调理8次综合套餐',
    remainingValue: '¥1,490',
    targetPrice: '¥5,600',
    diffAmount: '¥4,110',
    afterTimes: '8次',
    flow: [
      { title: '升级申请', done: true },
      { title: '权益折算', done: false, current: true },
      { title: '补差收款', done: false },
      { title: '账户更新', done: false },
    ],
    checks: [
      { title: '前后评估缺失', text: '原套餐第2次服务前后评估未完整，需补齐后折算。', warn: true },
      { title: '风险确认', text: '综合套餐包含高风险限制项目，需专业人员确认。', warn: true },
      { title: '价格复核', text: '目标套餐价格有效，但需门店负责人复核权益折算。' },
    ],
    changes: [
      { title: '暂停升级', text: '复核完成前不生成补差订单。' },
      { title: '补齐记录', text: '提示调理师补齐服务前后评估。' },
      { title: '审批日志', text: '记录复核原因、处理人和折算结果。' },
    ],
  },
]

const selected = ref<UpgradeItem>(upgrades[0])
const actions = ['生成补差订单', '发送收款提醒', '提交复核', '查看原套餐账户']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.upgrade-page { display: grid; gap: 18px; min-width: 1280px; }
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
.summary-row article, .upgrade-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.upgrade-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.upgrade-list, .detail-panel { display: grid; gap: 16px; }
.upgrade-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.upgrade-list article.active, .upgrade-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.upgrade-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.customer-cell { display: flex; align-items: center; gap: 12px; }
.customer-cell img { width: 54px; height: 54px; border-radius: 18px; object-fit: cover; }
.customer-cell span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.customer-cell h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.package-compare { display: grid; grid-template-columns: 1fr 44px 1fr; gap: 12px; align-items: center; margin: 18px 0; }
.package-compare div { padding: 16px; border-radius: 16px; background: #f8faf9; }
.package-compare b { display: grid; place-items: center; width: 42px; height: 42px; border-radius: 50%; color: #fff; background: #18a879; }
.package-compare span, .package-compare strong { display: block; }
.package-compare span { color: #75838f; font-size: 12px; }
.package-compare strong { margin-top: 7px; color: #172033; }
.amount-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; }
.amount-grid div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.amount-grid span, .amount-grid strong { display: block; }
.amount-grid span { color: #75838f; font-size: 12px; }
.amount-grid strong { margin-top: 6px; color: #172033; }
.flow-line { display: grid; grid-template-columns: repeat(4,1fr); gap: 8px; margin-top: 14px; padding: 12px; border-radius: 16px; background: #f8faf9; }
.flow-line i { font-style: normal; color: #74838f; }
.flow-line b { display: block; width: 12px; height: 12px; margin-bottom: 8px; border-radius: 50%; background: #cbd6d2; }
.flow-line .done b { background: #18a879; box-shadow: 0 0 0 6px rgba(24,168,121,.12); }
.flow-line .current b { background: #f2994a; box-shadow: 0 0 0 6px rgba(242,153,74,.13); }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.detail-head p { margin: 6px 0 0; color: #657583; }
.diff-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.diff-box strong { font-size: 42px; }
.diff-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.check-list, .change-list, .action-list { display: grid; gap: 10px; }
.check-list p, .change-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.check-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.check-list strong, .check-list span, .change-list strong, .change-list span { display: block; }
.check-list strong, .change-list strong { margin-bottom: 6px; color: #172033; }
.check-list span, .change-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
