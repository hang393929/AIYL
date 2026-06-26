<template>
  <section class="referral-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 老带新</p>
        <h1>老带新</h1>
        <p>管理老会员推荐新客户的完整链路：推荐二维码、推荐关系、被推荐客户授权、首单转化、奖励发放、积分与优惠券联动。系统需校验重复推荐、异常手机号和虚假转化，奖励发放必须可追溯。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开推荐规则')">推荐规则</el-button>
        <el-button @click="notice('已导出推荐明细')">导出明细</el-button>
        <el-button type="primary" @click="notice('已创建老带新活动')">新建活动</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索推荐人 / 被推荐客户 / 手机号 / 推荐码" clearable />
      <el-select placeholder="推荐状态" clearable>
        <el-option label="已扫码" value="scanned" />
        <el-option label="已建档" value="profiled" />
        <el-option label="已首单" value="paid" />
        <el-option label="奖励待发" value="reward" />
      </el-select>
      <el-select placeholder="奖励类型" clearable>
        <el-option label="积分奖励" value="points" />
        <el-option label="优惠券" value="coupon" />
        <el-option label="现金等价权益" value="benefit" />
      </el-select>
      <el-select placeholder="风险校验" clearable>
        <el-option label="正常" value="normal" />
        <el-option label="疑似重复" value="duplicate" />
        <el-option label="需人工复核" value="review" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="推荐开始" end-placeholder="推荐结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="referral-layout">
      <main class="referral-main">
        <section class="referral-card">
          <div class="card-title">
            <div>
              <strong>推荐关系</strong>
              <span>按推荐阶段、首单金额和奖励状态排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>已首单</button>
              <button>待奖励</button>
              <button>需复核</button>
            </div>
          </div>

          <div class="referral-list">
            <article v-for="item in referrals" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="referral-head">
                <div class="relation">
                  <img :src="item.referrerAvatar" :alt="item.referrer" />
                  <div>
                    <span>{{ item.no }} · {{ item.code }}</span>
                    <h2>{{ item.referrer }} 推荐 {{ item.newCustomer }}</h2>
                  </div>
                </div>
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
              </div>

              <p class="referral-summary">{{ item.summary }}</p>

              <div class="referral-grid">
                <div>
                  <span>首单金额</span>
                  <strong>{{ item.firstOrder }}</strong>
                </div>
                <div>
                  <span>奖励内容</span>
                  <strong>{{ item.reward }}</strong>
                </div>
                <div>
                  <span>奖励状态</span>
                  <strong>{{ item.rewardStatus }}</strong>
                </div>
                <div>
                  <span>风险校验</span>
                  <strong>{{ item.riskCheck }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="conversion-board">
          <article v-for="item in conversionCards" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前推荐</span>
              <h2>{{ selected.referrer }}</h2>
              <p>{{ selected.newCustomer }} · {{ selected.code }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="reward-box">
            <strong>{{ selected.reward }}</strong>
            <span>推荐奖励，需首单有效后发放</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>推荐链路</strong>
            <span>业务闭环</span>
          </div>
          <div class="flow-list">
            <p v-for="row in selected.flowRows" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>奖励与校验</strong>
            <span>防刷规则</span>
          </div>
          <div class="check-list">
            <p v-for="check in selected.checks" :key="check.title" :class="{ warn: check.warn }">
              <strong>{{ check.title }}</strong>
              <span>{{ check.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>推荐进度</strong>
            <span>时间线</span>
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
            <span>操作审计</span>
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

interface ReferralItem {
  no: string
  code: string
  referrer: string
  referrerAvatar: string
  newCustomer: string
  status: string
  statusType: TagType
  summary: string
  firstOrder: string
  reward: string
  rewardStatus: string
  riskCheck: string
  tags: string[]
  flowRows: Array<{ label: string; value: string; warn?: boolean }>
  checks: Array<{ title: string; text: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '推荐关系', value: '1,286组', hint: '本月新增 168 组', tone: 'blue' },
  { label: '首单转化', value: '42.6%', hint: '较上月 +5.8%', tone: 'green' },
  { label: '待发奖励', value: '86笔', hint: '需核对首单有效性', tone: 'orange' },
  { label: '风险复核', value: '12组', hint: '疑似重复或异常', tone: 'red' },
]

const referrals: ReferralItem[] = [
  {
    no: 'RFN202606240001',
    code: 'QR-LJ-0821',
    referrer: '陈女士',
    referrerAvatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    newCustomer: '林女士',
    status: '已首单',
    statusType: 'success',
    summary: '被推荐客户已完成授权、建档、健康评估和首单支付，推荐奖励待发放。',
    firstOrder: '¥8,960',
    reward: '2,000积分 + ¥100券',
    rewardStatus: '待发放',
    riskCheck: '正常',
    tags: ['有效首单', '高价值推荐', '待奖励'],
    flowRows: [
      { label: '推荐来源', value: '会员二维码' },
      { label: '客户授权', value: '已授权' },
      { label: '首单订单', value: 'OD202606240018' },
      { label: '奖励触发', value: '首笔有效收款后' },
    ],
    checks: [
      { title: '手机号校验', text: '推荐人与被推荐人手机号不重复。' },
      { title: '首单有效', text: '订单已支付，未处于退款中。' },
      { title: '奖励规则', text: '按老带新V2规则发放积分和优惠券。' },
    ],
    timeline: [
      { time: '06-21', text: '被推荐客户扫码注册并授权。', done: true },
      { time: '06-23', text: '完成健康评估和报告生成。', done: true },
      { time: '今日 10:30', text: '首单支付成功，待发放奖励。', warn: true },
    ],
  },
  {
    no: 'RFN202606240002',
    code: 'QR-ZXL-0618',
    referrer: '李女士',
    referrerAvatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    newCustomer: '赵女士',
    status: '已建档',
    statusType: 'warning',
    summary: '被推荐客户已建档并完成初步评估，尚未形成订单，需顾问继续跟进。',
    firstOrder: '待转化',
    reward: '首单后发放',
    rewardStatus: '未触发',
    riskCheck: '正常',
    tags: ['已建档', '待转化', '顾问跟进'],
    flowRows: [
      { label: '推荐来源', value: '活动二维码' },
      { label: '客户授权', value: '已授权' },
      { label: '评估状态', value: '已完成' },
      { label: '下一步', value: '报告解读与方案沟通' },
    ],
    checks: [
      { title: '推荐关系', text: '推荐关系已锁定，有效期30天。' },
      { title: '首单触发', text: '尚未支付首单，奖励未触发。' },
      { title: '跟进任务', text: '已生成报告解读任务。' },
    ],
    timeline: [
      { time: '06-22', text: '客户扫码注册。', done: true },
      { time: '06-23', text: '完成健康评估。', done: true },
      { time: '今日 19:30', text: '等待顾问报告解读。', warn: true },
    ],
  },
  {
    no: 'RFN202606240003',
    code: 'QR-WX-0930',
    referrer: '周女士',
    referrerAvatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    newCustomer: '王女士',
    status: '需复核',
    statusType: 'danger',
    summary: '推荐人与被推荐客户存在相同设备注册记录，需人工复核后再确认奖励。',
    firstOrder: '¥1,980',
    reward: '冻结中',
    rewardStatus: '暂停发放',
    riskCheck: '疑似重复',
    tags: ['风控拦截', '设备重复', '奖励冻结'],
    flowRows: [
      { label: '推荐来源', value: '员工活动二维码' },
      { label: '客户授权', value: '已授权' },
      { label: '设备校验', value: '存在重复', warn: true },
      { label: '奖励状态', value: '暂停发放', warn: true },
    ],
    checks: [
      { title: '重复校验', text: '同一设备出现多次推荐注册。', warn: true },
      { title: '奖励冻结', text: '奖励发放前需运营主管复核。', warn: true },
      { title: '操作日志', text: '保留扫码、注册、支付和复核记录。' },
    ],
    timeline: [
      { time: '06-24 09:10', text: '客户扫码并完成注册。', done: true },
      { time: '06-24 10:00', text: '首单支付成功。', done: true },
      { time: '06-24 10:05', text: '风控识别同设备异常，奖励冻结。', warn: true },
    ],
  },
]

const selected = ref<ReferralItem>(referrals[0])

const conversionCards = [
  { title: '扫码注册', value: '428人', text: '本月推荐扫码客户' },
  { title: '建档转化', value: '68.4%', text: '扫码到客户建档转化' },
  { title: '首单转化', value: '42.6%', text: '建档到首单支付转化' },
  { title: '异常拦截', value: '12组', text: '重复设备或手机号异常', warn: true },
]

const actions = ['发放奖励', '冻结奖励', '人工复核', '查看客户', '生成跟进', '导出日志']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.referral-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.referral-card,
.conversion-board article,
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
    radial-gradient(circle at 90% 18%, rgba(26, 155, 117, 0.14), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #f7fbff 100%);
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
  max-width: 880px;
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
.conversion-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.conversion-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.relation span,
.referral-grid span,
.panel-title span,
.flow-list span,
.check-list span,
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

.summary-grid .orange {
  border-color: #ffe2b8;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.referral-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.referral-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.referral-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.referral-head,
.relation,
.focus-head,
.panel-title,
.flow-list p {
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

.referral-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.referral-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.referral-list article:hover,
.referral-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.relation {
  justify-content: flex-start;
}

.relation img {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  object-fit: cover;
}

.relation h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.referral-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.referral-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.referral-grid div,
.flow-list p,
.check-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.referral-grid strong {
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
  color: #177f62;
  background: #edf9f4;
  font-size: 12px;
  font-weight: 800;
}

.conversion-board article {
  display: grid;
  gap: 6px;
}

.conversion-board article.warn,
.flow-list p.warn,
.check-list p.warn {
  background: #fff7e8;
}

.conversion-board strong {
  font-size: 24px;
}

.conversion-board span {
  font-weight: 800;
}

.conversion-board small {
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
  background: linear-gradient(150deg, #182633 0%, #1a9b75 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.reward-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.reward-box strong {
  display: block;
  font-size: 32px;
}

.reward-box span {
  color: rgba(255, 255, 255, 0.76);
}

.flow-list,
.check-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.check-list p {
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
  color: #177f62;
  background: #edf9f4;
  font-weight: 800;
  cursor: pointer;
}
</style>
