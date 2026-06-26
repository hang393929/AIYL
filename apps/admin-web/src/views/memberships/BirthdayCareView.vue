<template>
  <section class="birthday-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 生日关怀</p>
        <h1>生日关怀</h1>
        <p>围绕会员生日月自动生成关怀任务，发放生日券、安排顾问触达、记录祝福与到店转化。手机号和生日属于敏感信息，默认脱敏展示，查看完整信息需权限和审计日志。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开生日关怀规则')">关怀规则</el-button>
        <el-button @click="notice('已导出生日客户')">导出</el-button>
        <el-button type="primary" @click="notice('已创建生日关怀批次')">新建批次</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索会员 / 手机号 / 顾问 / 客户编号" clearable />
      <el-select placeholder="生日范围" clearable>
        <el-option label="今日生日" value="today" />
        <el-option label="7天内生日" value="7days" />
        <el-option label="本月生日" value="month" />
        <el-option label="下月生日" value="next" />
      </el-select>
      <el-select placeholder="触达状态" clearable>
        <el-option label="待触达" value="pending" />
        <el-option label="已触达" value="contacted" />
        <el-option label="已到店" value="visited" />
        <el-option label="未接通" value="missed" />
      </el-select>
      <el-select placeholder="会员等级" clearable>
        <el-option label="铂金会员" value="platinum" />
        <el-option label="金卡会员" value="gold" />
        <el-option label="银卡会员" value="silver" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="生日开始" end-placeholder="生日结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="birthday-layout">
      <main class="birthday-main">
        <section class="care-card">
          <div class="card-title">
            <div>
              <strong>生日客户池</strong>
              <span>按生日时间、会员等级、客户价值和触达状态排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>今日</button>
              <button>待触达</button>
              <button>已到店</button>
            </div>
          </div>

          <div class="care-list">
            <article v-for="item in cares" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="care-head">
                <div class="customer">
                  <img :src="item.avatar" :alt="item.customer" />
                  <div>
                    <span>{{ item.no }} · {{ item.phone }}</span>
                    <h2>{{ item.customer }} · {{ item.level }}</h2>
                  </div>
                </div>
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
              </div>

              <p class="care-summary">{{ item.summary }}</p>

              <div class="care-grid">
                <div>
                  <span>生日</span>
                  <strong>{{ item.birthday }}</strong>
                </div>
                <div>
                  <span>关怀券</span>
                  <strong>{{ item.coupon }}</strong>
                </div>
                <div>
                  <span>所属顾问</span>
                  <strong>{{ item.owner }}</strong>
                </div>
                <div>
                  <span>转化机会</span>
                  <strong>{{ item.opportunity }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="campaign-board">
          <article v-for="item in campaignCards" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前关怀</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.level }} · {{ selected.birthday }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="gift-box">
            <strong>{{ selected.coupon }}</strong>
            <span>生日关怀权益，需在有效期内使用</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>客户信息</strong>
            <span>脱敏展示</span>
          </div>
          <div class="profile-list">
            <p v-for="row in selected.profileRows" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>关怀话术</strong>
            <span>温和触达</span>
          </div>
          <div class="script-box">
            <p>{{ selected.script }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>关怀进度</strong>
            <span>触达留痕</span>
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
            <span>操作留痕</span>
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

interface BirthdayCare {
  no: string
  customer: string
  phone: string
  avatar: string
  level: string
  birthday: string
  status: string
  statusType: TagType
  summary: string
  coupon: string
  owner: string
  opportunity: string
  tags: string[]
  script: string
  profileRows: Array<{ label: string; value: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '本月生日会员', value: '286人', hint: '金卡以上 92 人', tone: 'blue' },
  { label: '待触达', value: '68人', hint: '今日需触达 18 人', tone: 'orange' },
  { label: '已发放关怀券', value: '218张', hint: '领取率 76.2%', tone: 'green' },
  { label: '到店转化', value: '¥42,800', hint: '生日月贡献', tone: 'purple' },
]

const cares: BirthdayCare[] = [
  {
    no: 'BC202606240001',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    level: '金卡会员',
    birthday: '06-24 今日',
    status: '待触达',
    statusType: 'warning',
    summary: '今日生日，生日关怀券已自动发放，需顾问电话或微信祝福并提示权益有效期。',
    coupon: '¥100关怀券',
    owner: '健康顾问 李佳',
    opportunity: '报告解读',
    tags: ['今日生日', '关怀券已发放', '报告已发布'],
    script: '生日快乐！今天主要是给您送上一份生日祝福，也提醒您生日月关怀券已经到账。后续如果方便，我们也可以帮您安排报告解读或阶段复评。',
    profileRows: [
      { label: '生日信息', value: '06-24（已脱敏）' },
      { label: '最近报告', value: 'HR202606240006' },
      { label: '健康评分', value: '76分' },
      { label: '触达限制', value: '无' },
    ],
    timeline: [
      { time: '今日 08:00', text: '系统自动发放生日关怀券。', done: true },
      { time: '今日 10:00', text: '生成顾问触达任务。', done: true },
      { time: '待触达', text: '等待顾问发送祝福。', warn: true },
    ],
  },
  {
    no: 'BC202606240002',
    customer: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    level: '铂金会员',
    birthday: '06-28 4天后',
    status: '已预约',
    statusType: 'success',
    summary: '铂金会员生日临近，已预约阶段复评，可结合生日权益做高价值维护。',
    coupon: '复评权益+¥100券',
    owner: '健康顾问 张晓丽',
    opportunity: '续费复购',
    tags: ['铂金会员', '已预约复评', '高价值'],
    script: '提前祝您生日快乐！我们已经为您保留了生日月复评权益，复评时可以一起看看近期状态变化，再确认下一阶段健康管理计划。',
    profileRows: [
      { label: '生日信息', value: '06-28（已脱敏）' },
      { label: '累计消费', value: '¥32,560' },
      { label: '预约时间', value: '06-25 10:30' },
      { label: '套餐剩余', value: '1次' },
    ],
    timeline: [
      { time: '今日 09:30', text: '生日关怀任务生成。', done: true },
      { time: '今日 11:20', text: '顾问已确认复评预约。', done: true },
    ],
  },
  {
    no: 'BC202606240003',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    level: '银卡会员',
    birthday: '06-26 2天后',
    status: '限制触达',
    statusType: 'danger',
    summary: '客户存在高风险与售后状态，生日关怀需主管确认后再触达。',
    coupon: '暂缓发放',
    owner: '客服主管 张晓丽',
    opportunity: '售后挽回',
    tags: ['高风险', '限制触达', '售后中'],
    script: '当前客户需要先完成售后与风险复核，暂不直接进行生日营销触达。',
    profileRows: [
      { label: '生日信息', value: '06-26（已脱敏）' },
      { label: '风险状态', value: '高风险', warn: true },
      { label: '售后状态', value: '处理中', warn: true },
      { label: '触达限制', value: '主管确认后触达', warn: true },
    ],
    timeline: [
      { time: '今日 08:00', text: '生日关怀任务被风控拦截。', done: true },
      { time: '待处理', text: '等待主管确认触达方式。', warn: true },
    ],
  },
]

const selected = ref<BirthdayCare>(cares[0])

const campaignCards = [
  { title: '自动发券', value: '218张', text: '本月生日关怀券已发放' },
  { title: '触达完成', value: '150人', text: '触达率 69.4%' },
  { title: '到店转化', value: '42人', text: '生日月预约或复评' },
  { title: '限制触达', value: '8人', text: '风险或授权异常需复核', warn: true },
]

const actions = ['微信祝福', '电话关怀', '发放券', '预约复评', '主管复核', '写入时间轴']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.birthday-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.care-card,
.campaign-board article,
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
    radial-gradient(circle at 90% 18%, rgba(255, 109, 152, 0.13), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #fff7fa 100%);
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
.campaign-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.campaign-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.customer span,
.care-grid span,
.panel-title span,
.profile-list span,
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

.summary-grid .orange {
  border-color: #ffe2b8;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.summary-grid .purple {
  border-color: #eadcff;
}

.birthday-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.birthday-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.care-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.care-head,
.customer,
.focus-head,
.panel-title,
.profile-list p {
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

.care-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.care-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.care-list article:hover,
.care-list article.active {
  border-color: #e6a0bd;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.customer {
  justify-content: flex-start;
}

.customer img {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  object-fit: cover;
}

.customer h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.care-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.care-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.care-grid div,
.profile-list p,
.script-box,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.care-grid strong {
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
  color: #b54874;
  background: #fff0f6;
  font-size: 12px;
  font-weight: 800;
}

.campaign-board article {
  display: grid;
  gap: 6px;
}

.campaign-board article.warn,
.profile-list p.warn {
  background: #fff7e8;
}

.campaign-board strong {
  font-size: 24px;
}

.campaign-board span {
  font-weight: 800;
}

.campaign-board small {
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
  background: linear-gradient(150deg, #182633 0%, #b54874 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.gift-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.gift-box strong {
  display: block;
  font-size: 34px;
}

.gift-box span {
  color: rgba(255, 255, 255, 0.76);
}

.profile-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.script-box {
  margin-top: 14px;
}

.script-box p {
  margin: 0;
  color: #536477;
  line-height: 1.8;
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
  color: #b54874;
  background: #fff0f6;
  font-weight: 800;
  cursor: pointer;
}
</style>
