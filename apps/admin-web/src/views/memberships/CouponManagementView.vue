<template>
  <section class="coupon-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 优惠券</p>
        <h1>优惠券</h1>
        <p>统一管理优惠券模板、发放批次、领取使用、适用范围、核销限制和过期提醒。优惠券影响订单优惠审批、实收金额和后续财务统计，需保留发放与使用日志。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开券规则')">券规则</el-button>
        <el-button @click="notice('已导出优惠券明细')">导出</el-button>
        <el-button type="primary" @click="notice('已新建优惠券')">新建优惠券</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索券名称 / 批次号 / 客户 / 活动" clearable />
      <el-select placeholder="券类型" clearable>
        <el-option label="满减券" value="discount" />
        <el-option label="折扣券" value="rate" />
        <el-option label="服务体验券" value="trial" />
        <el-option label="生日关怀券" value="birthday" />
      </el-select>
      <el-select placeholder="券状态" clearable>
        <el-option label="发放中" value="active" />
        <el-option label="待发布" value="draft" />
        <el-option label="已暂停" value="paused" />
        <el-option label="已过期" value="expired" />
      </el-select>
      <el-select placeholder="发放场景" clearable>
        <el-option label="生日关怀" value="birthday" />
        <el-option label="流失召回" value="recall" />
        <el-option label="老带新" value="referral" />
        <el-option label="活动营销" value="campaign" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="有效期开始" end-placeholder="有效期结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="coupon-layout">
      <main class="coupon-main">
        <section class="coupon-card">
          <div class="card-title">
            <div>
              <strong>优惠券模板</strong>
              <span>按发放场景、使用率和成本管理</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>发放中</button>
              <button>高使用率</button>
              <button>即将过期</button>
            </div>
          </div>

          <div class="coupon-list">
            <article v-for="coupon in coupons" :key="coupon.no" :class="{ active: selected.no === coupon.no }" @click="selected = coupon">
              <div class="coupon-head">
                <div class="coupon-face" :class="coupon.tone">
                  <strong>{{ coupon.faceValue }}</strong>
                  <span>{{ coupon.faceLabel }}</span>
                </div>
                <div>
                  <span>{{ coupon.no }} · {{ coupon.scene }}</span>
                  <h2>{{ coupon.name }}</h2>
                </div>
                <el-tag :type="coupon.statusType">{{ coupon.status }}</el-tag>
              </div>

              <p class="coupon-summary">{{ coupon.summary }}</p>

              <div class="coupon-grid">
                <div>
                  <span>发放数量</span>
                  <strong>{{ coupon.issued }}</strong>
                </div>
                <div>
                  <span>已领取</span>
                  <strong>{{ coupon.claimed }}</strong>
                </div>
                <div>
                  <span>已使用</span>
                  <strong>{{ coupon.used }}</strong>
                </div>
                <div>
                  <span>优惠成本</span>
                  <strong>{{ coupon.cost }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in coupon.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="usage-board">
          <article v-for="item in usageCards" :key="item.title" :class="{ warn: item.warn }">
            <strong>{{ item.value }}</strong>
            <span>{{ item.title }}</span>
            <small>{{ item.text }}</small>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前优惠券</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.scene }} · {{ selected.status }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="rate-box">
            <strong>{{ selected.useRate }}</strong>
            <span>使用率，按领取后实际核销计算</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>使用规则</strong>
            <span>订单校验</span>
          </div>
          <div class="rule-list">
            <p v-for="row in selected.rules" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>适用范围</strong>
            <span>门店与商品</span>
          </div>
          <div class="scope-list">
            <p v-for="scope in selected.scopes" :key="scope.title">
              <strong>{{ scope.title }}</strong>
              <span>{{ scope.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>发放与核销</strong>
            <span>最近动态</span>
          </div>
          <div class="timeline">
            <p v-for="step in selected.timeline" :key="step.time" :class="{ done: step.done, warn: step.warn }">
              <b></b>
              <span>
                <strong>{{ step.time }}</strong>
                <small>{{ step.text }}</small>
              </span>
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

interface CouponItem {
  no: string
  name: string
  scene: string
  faceValue: string
  faceLabel: string
  tone: string
  status: string
  statusType: TagType
  summary: string
  issued: string
  claimed: string
  used: string
  cost: string
  useRate: string
  tags: string[]
  rules: Array<{ label: string; value: string; warn?: boolean }>
  scopes: Array<{ title: string; text: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '发放中券', value: '42种', hint: '覆盖6类场景', tone: 'blue' },
  { label: '本月领取', value: '8,260张', hint: '生日券占 31%', tone: 'green' },
  { label: '本月核销', value: '3,842张', hint: '使用率 46.5%', tone: 'purple' },
  { label: '即将过期', value: '1,206张', hint: '7天内到期', tone: 'orange' },
]

const coupons: CouponItem[] = [
  {
    no: 'CPN202606240001',
    name: '生日月100元关怀券',
    scene: '生日关怀',
    faceValue: '¥100',
    faceLabel: '满399可用',
    tone: 'gold',
    status: '发放中',
    statusType: 'success',
    summary: '金卡及以上会员生日月自动发放，用于指定服务项目或健康用品。',
    issued: '2,600张',
    claimed: '1,260张',
    used: '704张',
    cost: '¥70,400',
    useRate: '55.9%',
    tags: ['生日关怀', '金卡以上', '自动发放'],
    rules: [
      { label: '使用门槛', value: '满¥399可用' },
      { label: '有效期', value: '生日月当月有效' },
      { label: '叠加限制', value: '不可叠加大额优惠' },
      { label: '风险限制', value: '高风险客户需人工确认', warn: true },
    ],
    scopes: [
      { title: '适用门店', text: '全部直营门店。' },
      { title: '适用商品', text: '指定服务项目和健康用品。' },
      { title: '适用客户', text: '金卡、铂金会员。' },
    ],
    timeline: [
      { time: '06-01', text: '本月生日券自动发放。', done: true },
      { time: '今日', text: '未使用券生成提醒任务。', done: true },
    ],
  },
  {
    no: 'CPN202606240002',
    name: '流失召回复评券',
    scene: '流失召回',
    faceValue: '复评',
    faceLabel: '免费1次',
    tone: 'green',
    status: '发放中',
    statusType: 'success',
    summary: '面向30天以上未到店客户，鼓励先做阶段复评，再沟通下一阶段服务建议。',
    issued: '1,200张',
    claimed: '486张',
    used: '212张',
    cost: '¥21,200',
    useRate: '43.6%',
    tags: ['流失召回', '复评权益', '沉睡客户'],
    rules: [
      { label: '领取条件', value: '30天以上未到店' },
      { label: '使用门槛', value: '无需消费门槛' },
      { label: '有效期', value: '领取后14天' },
      { label: '排除条件', value: '黑名单/高风险限制触达', warn: true },
    ],
    scopes: [
      { title: '适用门店', text: '全部直营门店。' },
      { title: '适用项目', text: '阶段复评、健康评估。' },
      { title: '适用客户', text: '沉睡预警、疑似流失客户。' },
    ],
    timeline: [
      { time: '今日 08:00', text: '系统识别沉睡客户并发放召回券。', done: true },
      { time: '今日 15:00', text: '顾问跟进使用意向。', warn: true },
    ],
  },
  {
    no: 'CPN202606240003',
    name: '老带新体验券',
    scene: '老带新',
    faceValue: '8折',
    faceLabel: '首次体验',
    tone: 'blue',
    status: '待发布',
    statusType: 'warning',
    summary: '老会员推荐新客户后，新客户可领取首次体验折扣券，推荐人获得积分奖励。',
    issued: '待发布',
    claimed: '待发布',
    used: '待发布',
    cost: '待评估',
    useRate: '待上线',
    tags: ['老带新', '推荐奖励', '待审核'],
    rules: [
      { label: '领取条件', value: '有效推荐关系' },
      { label: '优惠方式', value: '首次体验8折' },
      { label: '使用限制', value: '仅限指定体验项目' },
      { label: '发布状态', value: '待运营主管审核', warn: true },
    ],
    scopes: [
      { title: '适用门店', text: '试点门店。' },
      { title: '适用项目', text: '指定体验服务。' },
      { title: '适用客户', text: '新客户首单。' },
    ],
    timeline: [
      { time: '今日 11:20', text: '券模板草稿已保存。', done: true },
      { time: '待审核', text: '等待活动负责人确认预算。', warn: true },
    ],
  },
]

const selected = ref<CouponItem>(coupons[0])

const usageCards = [
  { title: '领取转化', value: '58.6%', text: '领取人数 / 发放人数' },
  { title: '核销转化', value: '46.5%', text: '使用人数 / 领取人数' },
  { title: '优惠成本', value: '¥186,400', text: '本月已核销优惠金额' },
  { title: '即将过期', value: '1,206张', text: '7天内到期，需提醒', warn: true },
]

const actions = ['编辑券', '发布券', '暂停发放', '提醒使用', '查看客户', '导出日志']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.coupon-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.coupon-card,
.usage-board article,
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
    radial-gradient(circle at 90% 18%, rgba(255, 109, 109, 0.12), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #fff7f7 100%);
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

.summary-grid,
.usage-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.usage-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.coupon-head span,
.coupon-grid span,
.panel-title span,
.rule-list span,
.scope-list span,
.timeline small {
  color: #718093;
}

.summary-grid strong {
  display: block;
  margin: 8px 0 6px;
  font-size: 28px;
}

.summary-grid .blue {
  border-color: #dcecff;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.summary-grid .purple {
  border-color: #eadcff;
}

.summary-grid .orange {
  border-color: #ffe2b8;
}

.coupon-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.coupon-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.coupon-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.coupon-head,
.focus-head,
.panel-title,
.rule-list p {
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

.switch-tabs {
  display: flex;
  gap: 8px;
}

.switch-tabs button {
  border: 0;
  border-radius: 999px;
  padding: 8px 13px;
  color: #667789;
  background: #f1f5f4;
  cursor: pointer;
}

.switch-tabs .active {
  color: #fff;
  background: #17a678;
}

.coupon-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.coupon-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.coupon-list article:hover,
.coupon-list article.active {
  border-color: #e6a0a0;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.coupon-face {
  width: 78px;
  height: 58px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 2px;
  border-radius: 16px;
  color: #fff;
}

.coupon-face strong {
  font-size: 20px;
}

.coupon-face span {
  color: rgba(255, 255, 255, 0.82);
  font-size: 11px;
}

.coupon-face.gold {
  background: linear-gradient(135deg, #9b6b16, #e3b75e);
}

.coupon-face.green {
  background: linear-gradient(135deg, #15966f, #47c79d);
}

.coupon-face.blue {
  background: linear-gradient(135deg, #236aa8, #69a9e8);
}

.coupon-head h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.coupon-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.coupon-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.coupon-grid div,
.rule-list p,
.scope-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.coupon-grid strong {
  display: block;
  margin-top: 6px;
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
  color: #b54848;
  background: #fff0ef;
  font-size: 12px;
  font-weight: 800;
}

.usage-board article {
  display: grid;
  gap: 6px;
}

.usage-board article.warn,
.rule-list p.warn {
  background: #fff7e8;
}

.usage-board strong {
  font-size: 24px;
}

.usage-board span {
  font-weight: 800;
}

.usage-board small {
  color: #718093;
  line-height: 1.6;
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
  background: linear-gradient(150deg, #182633 0%, #b54848 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.rate-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.rate-box strong {
  display: block;
  font-size: 36px;
}

.rate-box span {
  color: rgba(255, 255, 255, 0.76);
}

.rule-list,
.scope-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.scope-list p {
  display: grid;
  gap: 6px;
}

.timeline p {
  display: grid;
  grid-template-columns: 14px 1fr;
  gap: 10px;
}

.timeline b {
  width: 10px;
  height: 10px;
  margin-top: 5px;
  border-radius: 50%;
  background: #cbd5dc;
}

.timeline p.done b {
  background: #18a978;
}

.timeline p.warn {
  background: #fff7e8;
}

.timeline p.warn b {
  background: #f39c12;
}

.timeline strong,
.timeline small {
  display: block;
}

.actions {
  grid-template-columns: repeat(2, 1fr);
}

.actions button {
  border: 0;
  border-radius: 12px;
  padding: 12px 10px;
  color: #b54848;
  background: #fff0ef;
  font-weight: 800;
  cursor: pointer;
}
</style>
