<template>
  <section class="review-page">
    <header class="review-hero">
      <div>
        <p class="eyebrow">退款与售后 / 退款审核</p>
        <h1>退款审核</h1>
        <p>围绕业务事实、金额复核、权益冻结、提成与渠道分成冲销进行双重审核。每次通过、驳回、补充材料都记录审批意见和操作日志。</p>
      </div>
      <div class="hero-panel">
        <span>今日待审金额</span>
        <strong>¥62,840</strong>
        <small>业务审批 8 单 · 财务审批 5 单</small>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索退款单 / 订单号 / 客户 / 审批人" clearable />
      <el-select placeholder="审核节点" clearable>
        <el-option label="业务审批" value="business" />
        <el-option label="财务审批" value="finance" />
        <el-option label="主管复核" value="manager" />
      </el-select>
      <el-select placeholder="风险等级" clearable>
        <el-option label="普通" value="normal" />
        <el-option label="需关注" value="attention" />
        <el-option label="高风险" value="risk" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="提交开始" end-placeholder="提交结束" />
      <el-button type="primary">筛选</el-button>
    </section>

    <section class="metrics">
      <article v-for="item in metrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="review-layout">
      <main class="review-board">
        <section v-for="column in columns" :key="column.title" class="review-column">
          <div class="column-head">
            <strong>{{ column.title }}</strong>
            <span>{{ column.items.length }} 单</span>
          </div>
          <article v-for="item in column.items" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="card-head">
              <div>
                <span>{{ item.no }}</span>
                <h2>{{ item.customer }} · {{ item.phone }}</h2>
              </div>
              <el-tag :type="item.riskType">{{ item.risk }}</el-tag>
            </div>
            <p>{{ item.packageName }}</p>
            <div class="money-row">
              <div>
                <span>可退金额</span>
                <strong>{{ item.refundAmount }}</strong>
              </div>
              <div>
                <span>已核销</span>
                <strong>{{ item.writeoffAmount }}</strong>
              </div>
            </div>
            <div class="review-tags">
              <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
            </div>
          </article>
        </section>
      </main>

      <aside class="review-detail">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前审核</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.node }}</p>
            </div>
            <el-tag :type="selected.riskType">{{ selected.risk }}</el-tag>
          </div>
          <div class="amount-focus">
            <strong>{{ selected.refundAmount }}</strong>
            <span>审核通过后进入冻结冲销与退款执行</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="section-title">
            <strong>金额复核</strong>
            <span>decimal 口径</span>
          </div>
          <div class="verify-list">
            <p v-for="row in selected.verifyRows" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="section-title">
            <strong>审核检查项</strong>
            <span>通过前必看</span>
          </div>
          <div class="check-list">
            <p v-for="check in selected.checks" :key="check.title" :class="{ warn: check.warn }">
              <strong>{{ check.title }}</strong>
              <span>{{ check.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="section-title">
            <strong>审批意见</strong>
            <span>写入操作日志</span>
          </div>
          <el-input v-model="reviewComment" type="textarea" :rows="4" placeholder="填写审核意见，例如：金额口径已复核，剩余权益已冻结，同意进入财务审批。" />
          <div class="actions">
            <el-button @click="notice('已退回补充材料')">退回补充</el-button>
            <el-button type="danger" plain @click="notice('已驳回退款申请')">驳回</el-button>
            <el-button type="primary" @click="notice('已通过当前审核')">通过审核</el-button>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface ReviewItem {
  no: string
  customer: string
  phone: string
  packageName: string
  node: string
  risk: string
  riskType: TagType
  refundAmount: string
  writeoffAmount: string
  tags: string[]
  verifyRows: Array<{ label: string; value: string }>
  checks: Array<{ title: string; text: string; warn?: boolean }>
}

const metrics = [
  { label: '业务待审', value: '8单', hint: '平均等待 42 分钟', tone: 'orange' },
  { label: '财务待审', value: '5单', hint: '需核对支付流水', tone: 'blue' },
  { label: '需主管复核', value: '3单', hint: '含投诉/高风险', tone: 'red' },
  { label: '今日已通过', value: '16单', hint: '通过率 82.4%', tone: 'green' },
]

const reviewItems: ReviewItem[] = [
  {
    no: 'RF202606240001',
    customer: '李女士',
    phone: '138****5678',
    packageName: '产后恢复8次标准套餐 · 部分退款',
    node: '业务审批',
    risk: '需关注',
    riskType: 'warning',
    refundAmount: '¥7,840',
    writeoffAmount: '¥1,120',
    tags: ['剩余7次', '权益待冻结', '渠道冲销'],
    verifyRows: [
      { label: '实际收款', value: '¥8,960' },
      { label: '已核销收入', value: '- ¥1,120' },
      { label: '手续费', value: '- ¥0' },
      { label: '建议可退', value: '¥7,840' },
    ],
    checks: [
      { title: '退款原因', text: '客户时间安排冲突，售后记录完整。' },
      { title: '权益冻结', text: '剩余7次需先冻结，避免审批中继续核销。', warn: true },
      { title: '提成冲销', text: '销售提成待结算，可生成冻结记录。' },
      { title: '渠道分成', text: '医院渠道分成按退款后实收口径重算。' },
    ],
  },
  {
    no: 'RF202606240002',
    customer: '王女士',
    phone: '139****5678',
    packageName: '肩颈调理4次体验套餐 · 全额退款',
    node: '财务审批',
    risk: '普通',
    riskType: 'success',
    refundAmount: '¥1,980',
    writeoffAmount: '¥0',
    tags: ['未核销', '组合支付', '原路退款'],
    verifyRows: [
      { label: '微信收款', value: '¥1,500' },
      { label: '现金收款', value: '¥480' },
      { label: '已核销收入', value: '- ¥0' },
      { label: '建议可退', value: '¥1,980' },
    ],
    checks: [
      { title: '支付流水', text: '微信与现金组合支付需分开生成退款流水。', warn: true },
      { title: '套餐账户', text: '未开始服务，可终止账户。' },
      { title: '财务对账', text: '退款完成后进入当日对账批次。' },
    ],
  },
  {
    no: 'RF202606230009',
    customer: '周女士',
    phone: '136****6789',
    packageName: '经络调理12次改善套餐 · 套餐终止',
    node: '主管复核',
    risk: '高风险',
    riskType: 'danger',
    refundAmount: '¥8,374',
    writeoffAmount: '¥4,186',
    tags: ['客户投诉', '已核销4次', '服务暂停'],
    verifyRows: [
      { label: '实际收款', value: '¥12,560' },
      { label: '已核销收入', value: '- ¥4,186' },
      { label: '人工调整', value: '¥0' },
      { label: '建议可退', value: '¥8,374' },
    ],
    checks: [
      { title: '客诉联动', text: '需确认客诉处理结论后再通过退款。', warn: true },
      { title: '服务限制', text: '退款审核期间暂停自动预约和服务核销。', warn: true },
      { title: '已结算提成', text: '不删除原记录，退款后生成负向调整。' },
    ],
  },
  {
    no: 'RF202606230010',
    customer: '陈女士',
    phone: '137****1234',
    packageName: '睡眠改善6次套餐 · 部分退款',
    node: '业务审批',
    risk: '普通',
    riskType: 'success',
    refundAmount: '¥2,400',
    writeoffAmount: '¥1,200',
    tags: ['剩余4次', '无投诉', '顾问确认'],
    verifyRows: [
      { label: '实际收款', value: '¥3,600' },
      { label: '已核销收入', value: '- ¥1,200' },
      { label: '优惠调整', value: '¥0' },
      { label: '建议可退', value: '¥2,400' },
    ],
    checks: [
      { title: '客户确认', text: '客户已确认退款后不再保留套餐权益。' },
      { title: '账户版本', text: '通过后版本号增加，防止并发更新覆盖。' },
      { title: '回访任务', text: '退款完成后生成满意度回访。' },
    ],
  },
]

const columns = computed(() => [
  { title: '业务审批', items: reviewItems.filter((item) => item.node === '业务审批') },
  { title: '财务审批', items: reviewItems.filter((item) => item.node === '财务审批') },
  { title: '主管复核', items: reviewItems.filter((item) => item.node === '主管复核') },
])

const selected = ref<ReviewItem>(reviewItems[0])
const reviewComment = ref('金额口径已复核，需先冻结剩余权益后进入下一节点。')

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.review-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.review-hero,
.toolbar,
.metrics article,
.review-column,
.detail-card {
  border: 1px solid #e5edf0;
  background: #fff;
  box-shadow: 0 18px 46px rgba(30, 45, 43, 0.06);
}

.review-hero {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 300px;
  gap: 20px;
  padding: 28px;
  border-radius: 22px;
  background:
    radial-gradient(circle at 88% 18%, rgba(26, 155, 117, 0.16), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #ffffff 58%, #f6f9ff 100%);
}

.eyebrow {
  margin: 0 0 8px;
  color: #15966f;
  font-weight: 800;
}

.review-hero h1 {
  margin: 0;
  font-size: 34px;
}

.review-hero p:last-child {
  max-width: 760px;
  margin: 10px 0 0;
  color: #657688;
  line-height: 1.8;
}

.hero-panel {
  padding: 20px;
  border-radius: 18px;
  color: #fff;
  background: linear-gradient(145deg, #182633, #1ca77e);
}

.hero-panel span,
.hero-panel small {
  color: rgba(255, 255, 255, 0.78);
}

.hero-panel strong {
  display: block;
  margin: 12px 0;
  font-size: 34px;
}

.toolbar {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1.6fr auto;
  gap: 12px;
  padding: 18px;
  border-radius: 18px;
}

.metrics {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.metrics article {
  padding: 18px;
  border-radius: 18px;
}

.metrics span,
.metrics small,
.card-head span,
.money-row span,
.section-title span,
.verify-list span,
.check-list span {
  color: #718093;
}

.metrics strong {
  display: block;
  margin: 8px 0 6px;
  font-size: 28px;
}

.metrics .orange {
  border-color: #ffe3bd;
}

.metrics .blue {
  border-color: #dcecff;
}

.metrics .red {
  border-color: #ffd8d8;
}

.metrics .green {
  border-color: #cfeee1;
}

.review-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.review-board {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 14px;
}

.review-column {
  min-height: 560px;
  padding: 14px;
  border-radius: 22px;
  background: #fbfdfc;
}

.column-head,
.card-head,
.focus-head,
.section-title,
.verify-list p {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  align-items: center;
}

.column-head {
  margin-bottom: 12px;
}

.column-head strong {
  font-size: 18px;
}

.column-head span {
  color: #15966f;
  font-weight: 700;
}

.review-column article {
  margin-bottom: 12px;
  padding: 16px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fff;
  cursor: pointer;
  transition: 0.18s ease;
}

.review-column article:hover,
.review-column article.active {
  border-color: #68d2b1;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
  transform: translateY(-2px);
}

.card-head h2 {
  margin: 5px 0 0;
  font-size: 17px;
}

.review-column p {
  margin: 12px 0;
  color: #536477;
  line-height: 1.6;
}

.money-row {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
}

.money-row div,
.verify-list p,
.check-list p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.money-row strong {
  display: block;
  margin-top: 6px;
  font-size: 18px;
}

.review-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 12px;
}

.review-tags span {
  padding: 6px 10px;
  border-radius: 999px;
  color: #177f62;
  background: #edf9f4;
  font-size: 12px;
  font-weight: 700;
}

.review-detail {
  position: sticky;
  top: 18px;
  display: grid;
  gap: 14px;
}

.detail-card {
  padding: 18px;
  border-radius: 20px;
}

.focus {
  color: #fff;
  background: linear-gradient(150deg, #182633 0%, #1a9b75 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.focus-head h2 {
  margin: 4px 0 0;
}

.amount-focus {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.amount-focus strong {
  display: block;
  font-size: 36px;
}

.amount-focus span {
  color: rgba(255, 255, 255, 0.76);
}

.verify-list,
.check-list {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.check-list p {
  display: grid;
  gap: 6px;
}

.check-list .warn {
  background: #fff7e8;
}

.actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  margin-top: 12px;
}
</style>
