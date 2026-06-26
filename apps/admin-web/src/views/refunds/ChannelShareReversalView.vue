<template>
  <section class="channel-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">退款与售后 / 渠道分成冲销</p>
        <h1>渠道分成冲销</h1>
        <p>退款、套餐终止或订单调整后，按渠道合同、分成规则和结算状态重算医院、科室、推荐人及活动渠道分成。已结算分成不删除原记录，通过负向调整进入后续结算。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开渠道分成规则')">分成规则</el-button>
        <el-button @click="notice('已导出渠道冲销明细')">导出明细</el-button>
        <el-button type="primary" @click="notice('已生成渠道冲销批次')">生成批次</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索冲销单 / 渠道 / 医院 / 退款单 / 订单号" clearable />
      <el-select placeholder="渠道类型" clearable>
        <el-option label="医院" value="hospital" />
        <el-option label="医院科室" value="department" />
        <el-option label="推荐人" value="referrer" />
        <el-option label="活动二维码" value="campaign" />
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
        <el-option label="结算中" value="settling" />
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

    <div class="channel-layout">
      <main class="channel-main">
        <section class="batch-card">
          <div class="card-title">
            <div>
              <strong>渠道分成冲销明细</strong>
              <span>按渠道、合同版本、退款单和结算批次追踪</span>
            </div>
            <el-button @click="notice('已预览渠道结算影响')">结算影响预览</el-button>
          </div>

          <div class="record-list">
            <article v-for="item in reversals" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="record-head">
                <div>
                  <span>{{ item.no }} · {{ item.refundNo }}</span>
                  <h2>{{ item.channel }} · {{ item.channelType }}</h2>
                </div>
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
              </div>
              <p>{{ item.reason }}</p>
              <div class="money-grid">
                <div>
                  <span>原分成</span>
                  <strong>{{ item.originalAmount }}</strong>
                </div>
                <div>
                  <span>退款后分成</span>
                  <strong>{{ item.afterRefundAmount }}</strong>
                </div>
                <div>
                  <span>应冲销</span>
                  <strong>{{ item.reversalAmount }}</strong>
                </div>
                <div class="highlight">
                  <span>结算影响</span>
                  <strong>{{ item.settlementImpact }}</strong>
                </div>
              </div>
              <div class="tag-row">
                <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="rule-board">
          <article v-for="item in rules" :key="item.title" :class="{ warn: item.warn }">
            <strong>{{ item.title }}</strong>
            <span>{{ item.text }}</span>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前渠道冲销</span>
              <h2>{{ selected.channel }}</h2>
              <p>{{ selected.no }} · {{ selected.contract }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="amount-box">
            <strong>{{ selected.reversalAmount }}</strong>
            <span>应冲销分成，关联渠道结算明细</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>分成重算</strong>
            <span>合同口径</span>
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
            <strong>结算影响</strong>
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
            <span>权限审计</span>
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

interface ChannelReversal {
  no: string
  refundNo: string
  channel: string
  channelType: string
  contract: string
  status: string
  statusType: TagType
  reason: string
  originalAmount: string
  afterRefundAmount: string
  reversalAmount: string
  settlementImpact: string
  tags: string[]
  calcRows: Array<{ label: string; value: string }>
  impacts: Array<{ title: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '待冲销分成', value: '¥9,680', hint: '24条明细', tone: 'orange' },
  { label: '已冻结分成', value: '¥5,420', hint: '未进入渠道结算', tone: 'blue' },
  { label: '本期抵扣', value: '¥2,760', hint: '来自已结算分成', tone: 'red' },
  { label: '本月已冲销', value: '¥31,840', hint: '已归档 67 条', tone: 'green' },
]

const reversals: ChannelReversal[] = [
  {
    no: 'CSR202606240001',
    refundNo: 'RF202606240001',
    channel: '市妇幼产康科',
    channelType: '医院科室',
    contract: 'HT-HOS-2026-V2',
    status: '待审核',
    statusType: 'warning',
    reason: '客户部分退款，科室分成需按退款后实收金额重新计算。',
    originalAmount: '¥672',
    afterRefundAmount: '¥84',
    reversalAmount: '-¥588',
    settlementImpact: '冻结未结算',
    tags: ['实收比例', '未结算', '合同V2'],
    calcRows: [
      { label: '原实收金额', value: '¥8,960' },
      { label: '退款金额', value: '- ¥7,840' },
      { label: '分成比例', value: '7.5%' },
      { label: '应冲销分成', value: '- ¥588' },
    ],
    impacts: [
      { title: '渠道结算', text: '该分成未结算，通过审核后直接冻结并冲销。' },
      { title: '合同版本', text: '使用 HT-HOS-2026-V2 规则重算。' },
      { title: '审批要求', text: '需渠道负责人确认退款单和合同适用范围。', warn: true },
    ],
  },
  {
    no: 'CSR202606240002',
    refundNo: 'RF202606230009',
    channel: '滨江月子中心',
    channelType: '第三方渠道',
    contract: 'HT-THIRD-2026-V1',
    status: '已冻结',
    statusType: 'info',
    reason: '套餐终止后按核销收入比例重算渠道应结金额。',
    originalAmount: '¥1,256',
    afterRefundAmount: '¥419',
    reversalAmount: '-¥837',
    settlementImpact: '待冲销',
    tags: ['核销收入比例', '套餐终止', '渠道冻结'],
    calcRows: [
      { label: '原订单金额', value: '¥12,560' },
      { label: '有效核销收入', value: '¥4,186' },
      { label: '分成比例', value: '10%' },
      { label: '应冲销分成', value: '- ¥837' },
    ],
    impacts: [
      { title: '核销口径', text: '按有效核销收入保留分成，未使用权益对应分成冲销。' },
      { title: '结算单', text: '渠道月结单生成前先冻结相关明细。' },
      { title: '对账说明', text: '需在渠道对账页展示退款冲销原因。' },
    ],
  },
  {
    no: 'CSR202606230006',
    refundNo: 'RF202606230009',
    channel: '推荐人 王医生',
    channelType: '推荐人',
    contract: 'REF-2026-STD',
    status: '本期抵扣',
    statusType: 'danger',
    reason: '有效客户奖励已结算，客户退款后生成负向调整进入后续结算抵扣。',
    originalAmount: '¥300',
    afterRefundAmount: '¥0',
    reversalAmount: '-¥300',
    settlementImpact: '下期抵扣',
    tags: ['固定奖励', '已结算', '负向调整'],
    calcRows: [
      { label: '原奖励金额', value: '¥300' },
      { label: '已结算金额', value: '¥300' },
      { label: '退款后奖励', value: '¥0' },
      { label: '本期抵扣', value: '- ¥300' },
    ],
    impacts: [
      { title: '不删除原记录', text: '保留已结算渠道分成，新增负向调整。', warn: true },
      { title: '推荐人结算', text: '进入下期推荐人结算单抵扣。' },
      { title: '审计日志', text: '记录原结算单、退款单、合同规则和审批人。' },
    ],
  },
]

const selected = ref<ChannelReversal>(reversals[0])

const rules = [
  { title: '按合同版本重算', text: '分成冲销必须绑定当时生效的合同版本和规则项。' },
  { title: '未结算先冻结', text: '退款进入审批后，相关未结算渠道分成先冻结。' },
  { title: '已结算负向调整', text: '已结算分成不删除，通过负向调整进入后续抵扣。', warn: true },
  { title: '对账可解释', text: '渠道对账单展示原分成、退款金额、冲销金额和原因。' },
]

const actions = ['审核通过', '退回重算', '冻结分成', '查看合同', '预览结算单', '导出日志']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.channel-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.batch-card,
.rule-board article,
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
    radial-gradient(circle at 90% 18%, rgba(64, 156, 255, 0.15), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #f4f9ff 100%);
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
  max-width: 860px;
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

.channel-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.channel-main,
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

.rule-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.rule-board article {
  display: grid;
  gap: 8px;
  padding: 16px;
  border-radius: 18px;
}

.rule-board article.warn {
  background: #fff7e8;
}

.rule-board span {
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
  background: linear-gradient(150deg, #182633 0%, #236aa8 100%);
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
