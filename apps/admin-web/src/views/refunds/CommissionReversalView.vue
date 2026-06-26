<template>
  <section class="reversal-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">退款与售后 / 提成冲销</p>
        <h1>提成冲销</h1>
        <p>退款或套餐终止后，对获客、销售、服务、回访等提成进行冻结、冲销和负向调整。已结算提成不删除原记录，只生成调整记录并进入下期结算抵扣。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开提成规则')">提成规则</el-button>
        <el-button @click="notice('已导出冲销明细')">导出明细</el-button>
        <el-button type="primary" @click="notice('已生成冲销批次')">生成批次</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索冲销单 / 退款单 / 员工 / 订单号" clearable />
      <el-select placeholder="提成类型" clearable>
        <el-option label="获客奖励" value="acquire" />
        <el-option label="销售提成" value="sales" />
        <el-option label="服务提成" value="service" />
        <el-option label="复购奖励" value="repurchase" />
      </el-select>
      <el-select placeholder="冲销状态" clearable>
        <el-option label="待计算" value="pending" />
        <el-option label="待审核" value="review" />
        <el-option label="已冻结" value="frozen" />
        <el-option label="已冲销" value="done" />
      </el-select>
      <el-select placeholder="结算状态" clearable>
        <el-option label="未结算" value="unsettled" />
        <el-option label="已结算" value="settled" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="冲销开始" end-placeholder="冲销结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="reversal-layout">
      <main class="reversal-main">
        <section class="batch-card">
          <div class="card-title">
            <div>
              <strong>提成冲销明细</strong>
              <span>按退款完成时间和冲销批次汇总</span>
            </div>
            <el-button @click="notice('已预览本批次员工结算影响')">结算影响预览</el-button>
          </div>

          <div class="record-list">
            <article v-for="item in reversals" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="record-head">
                <div>
                  <span>{{ item.no }} · {{ item.refundNo }}</span>
                  <h2>{{ item.staff }} · {{ item.role }}</h2>
                </div>
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
              </div>
              <p>{{ item.reason }}</p>
              <div class="money-grid">
                <div>
                  <span>原提成</span>
                  <strong>{{ item.originalAmount }}</strong>
                </div>
                <div>
                  <span>应冲销</span>
                  <strong>{{ item.reversalAmount }}</strong>
                </div>
                <div>
                  <span>已结算</span>
                  <strong>{{ item.settledAmount }}</strong>
                </div>
                <div class="highlight">
                  <span>本期抵扣</span>
                  <strong>{{ item.deductAmount }}</strong>
                </div>
              </div>
              <div class="tag-row">
                <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="principle-board">
          <article v-for="item in principles" :key="item.title" :class="{ warn: item.warn }">
            <strong>{{ item.title }}</strong>
            <span>{{ item.text }}</span>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前冲销</span>
              <h2>{{ selected.staff }}</h2>
              <p>{{ selected.no }} · {{ selected.role }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="amount-box">
            <strong>{{ selected.reversalAmount }}</strong>
            <span>应冲销金额，写入提成调整记录</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>冲销计算</strong>
            <span>规则透明</span>
          </div>
          <div class="calc-list">
            <p v-for="row in selected.calcRows" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>审批与结算影响</strong>
            <span>负向调整</span>
          </div>
          <div class="impact-list">
            <p v-for="impact in selected.impacts" :key="impact.title" :class="{ warn: impact.warn }">
              <strong>{{ impact.title }}</strong>
              <span>{{ impact.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>快捷操作</strong>
            <span>审计留痕</span>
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

interface ReversalItem {
  no: string
  refundNo: string
  staff: string
  role: string
  status: string
  statusType: TagType
  reason: string
  originalAmount: string
  reversalAmount: string
  settledAmount: string
  deductAmount: string
  tags: string[]
  calcRows: Array<{ label: string; value: string }>
  impacts: Array<{ title: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '待冲销提成', value: '¥12,480', hint: '32条明细', tone: 'orange' },
  { label: '已冻结', value: '¥6,920', hint: '未进入结算', tone: 'blue' },
  { label: '本期抵扣', value: '¥3,860', hint: '来自已结算提成', tone: 'red' },
  { label: '已冲销', value: '¥18,240', hint: '本月累计', tone: 'green' },
]

const reversals: ReversalItem[] = [
  {
    no: 'CR202606240001',
    refundNo: 'RF202606240001',
    staff: '张晓丽',
    role: '销售顾问',
    status: '待审核',
    statusType: 'warning',
    reason: '客户部分退款，销售提成需按退款后实收金额重新计算。',
    originalAmount: '¥448',
    reversalAmount: '-¥392',
    settledAmount: '¥0',
    deductAmount: '¥0',
    tags: ['销售提成', '未结算', '退款联动'],
    calcRows: [
      { label: '原实收金额', value: '¥8,960' },
      { label: '退款金额', value: '- ¥7,840' },
      { label: '退款后口径', value: '¥1,120' },
      { label: '应冲销提成', value: '- ¥392' },
    ],
    impacts: [
      { title: '结算状态', text: '该提成未结算，通过审核后直接冻结并冲销。' },
      { title: '员工账单', text: '不进入本期应发提成。' },
      { title: '审批要求', text: '需主管确认退款金额和提成规则版本。', warn: true },
    ],
  },
  {
    no: 'CR202606240002',
    refundNo: 'RF202606230009',
    staff: '陈婷婷',
    role: '服务调理师',
    status: '已冻结',
    statusType: 'info',
    reason: '套餐终止后未使用权益冲销，未结算服务提成需冻结。',
    originalAmount: '¥520',
    reversalAmount: '-¥260',
    settledAmount: '¥0',
    deductAmount: '¥0',
    tags: ['服务提成', '核销后产生', '冻结中'],
    calcRows: [
      { label: '原服务提成', value: '¥520' },
      { label: '有效核销提成', value: '¥260' },
      { label: '未结算部分', value: '¥260' },
      { label: '应冲销提成', value: '- ¥260' },
    ],
    impacts: [
      { title: '核销口径', text: '已完成服务对应提成保留，未完成部分冲销。' },
      { title: '服务记录', text: '冲销关联服务记录和套餐账户明细。' },
      { title: '员工通知', text: '审核通过后推送员工提成变动提醒。' },
    ],
  },
  {
    no: 'CR202606230008',
    refundNo: 'RF202606230009',
    staff: '李佳',
    role: '获客员工',
    status: '本期抵扣',
    statusType: 'danger',
    reason: '首单获客奖励已结算，退款后生成负向调整进入下期抵扣。',
    originalAmount: '¥300',
    reversalAmount: '-¥300',
    settledAmount: '¥300',
    deductAmount: '-¥300',
    tags: ['获客奖励', '已结算', '负向调整'],
    calcRows: [
      { label: '原奖励金额', value: '¥300' },
      { label: '已结算金额', value: '¥300' },
      { label: '退款后有效奖励', value: '¥0' },
      { label: '本期抵扣', value: '- ¥300' },
    ],
    impacts: [
      { title: '不删除原记录', text: '保留已结算提成，新增负向调整记录。', warn: true },
      { title: '员工结算', text: '进入下期员工结算单抵扣。' },
      { title: '审计日志', text: '记录原结算单、退款单、调整原因和审批人。' },
    ],
  },
]

const selected = ref<ReversalItem>(reversals[0])

const principles = [
  { title: '未结算先冻结', text: '退款申请进入审批后，相关待结算提成先冻结。' },
  { title: '已结算不删除', text: '已结算提成通过负向调整进入下期抵扣。', warn: true },
  { title: '按触发口径计算', text: '销售按实收，服务按核销，复购按复购订单支付。' },
  { title: '批次可追踪', text: '每笔冲销关联退款单、订单、账户和规则版本。' },
]

const actions = ['审核通过', '退回重算', '冻结提成', '查看原记录', '预览结算单', '导出日志']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.reversal-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.batch-card,
.principle-board article,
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
    radial-gradient(circle at 90% 18%, rgba(255, 171, 64, 0.16), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #fff9ef 100%);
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
  max-width: 850px;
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

.summary-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.record-head span,
.money-grid span,
.panel-title span,
.calc-list span,
.impact-list span {
  color: #718093;
}

.summary-grid strong {
  display: block;
  margin: 8px 0 6px;
  font-size: 28px;
}

.summary-grid .orange {
  border-color: #ffe2b8;
}

.summary-grid .blue {
  border-color: #dcecff;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.reversal-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.reversal-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.batch-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.record-head,
.focus-head,
.panel-title,
.calc-list p {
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

.record-list {
  display: grid;
  gap: 12px;
  margin-top: 16px;
}

.record-list article {
  padding: 16px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.record-list article:hover,
.record-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.record-head h2 {
  margin: 5px 0 0;
  font-size: 18px;
}

.record-list p {
  margin: 12px 0;
  color: #536477;
  line-height: 1.6;
}

.money-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.money-grid div,
.calc-list p,
.impact-list p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.money-grid strong {
  display: block;
  margin-top: 6px;
}

.money-grid .highlight {
  color: #c93f3f;
  background: #fff4f2;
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
  color: #177f62;
  background: #edf9f4;
  font-size: 12px;
  font-weight: 800;
}

.principle-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.principle-board article {
  display: grid;
  gap: 8px;
  padding: 16px;
  border-radius: 18px;
}

.principle-board article.warn {
  background: #fff7e8;
}

.principle-board span {
  color: #657688;
  line-height: 1.7;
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
  background: linear-gradient(150deg, #182633 0%, #b97723 100%);
}

.focus h2 {
  margin: 4px 0 0;
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.amount-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.amount-box strong {
  display: block;
  font-size: 36px;
}

.amount-box span {
  color: rgba(255, 255, 255, 0.76);
}

.calc-list,
.impact-list,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.impact-list p {
  display: grid;
  gap: 6px;
}

.impact-list .warn {
  background: #fff7e8;
}

.actions {
  grid-template-columns: repeat(2, 1fr);
}

.actions button {
  border: 0;
  border-radius: 12px;
  padding: 12px 10px;
  color: #177f62;
  background: #edf9f4;
  font-weight: 800;
  cursor: pointer;
}
</style>
