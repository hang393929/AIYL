<template>
  <section class="campaign-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 客户活动</p>
        <h1>客户活动</h1>
        <p>统一管理会员沙龙、节气关怀、产后课堂、老客复购、流失召回等活动，跟踪报名、触达、到店、核销、成交和活动成本，活动话术避免医疗承诺。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开活动模板')">活动模板</el-button>
        <el-button @click="notice('已导出活动数据')">导出</el-button>
        <el-button type="primary" @click="notice('已创建客户活动')">新建活动</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索活动名称 / 活动编号 / 门店 / 负责人" clearable />
      <el-select placeholder="活动类型" clearable>
        <el-option label="会员沙龙" value="salon" />
        <el-option label="产后课堂" value="class" />
        <el-option label="节气关怀" value="solar" />
        <el-option label="复购活动" value="repurchase" />
        <el-option label="流失召回" value="recall" />
      </el-select>
      <el-select placeholder="活动状态" clearable>
        <el-option label="筹备中" value="draft" />
        <el-option label="报名中" value="signup" />
        <el-option label="进行中" value="running" />
        <el-option label="已结束" value="ended" />
      </el-select>
      <el-select placeholder="目标人群" clearable>
        <el-option label="铂金会员" value="platinum" />
        <el-option label="产后客户" value="postpartum" />
        <el-option label="沉睡客户" value="sleep" />
        <el-option label="高价值客户" value="high" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="活动开始" end-placeholder="活动结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="campaign-layout">
      <main class="campaign-main">
        <section class="campaign-card">
          <div class="card-title">
            <div>
              <strong>活动列表</strong>
              <span>按活动进度、报名转化和经营贡献排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>报名中</button>
              <button>高转化</button>
              <button>待复盘</button>
            </div>
          </div>

          <div class="campaign-list">
            <article v-for="campaign in campaigns" :key="campaign.no" :class="{ active: selected.no === campaign.no }" @click="selected = campaign">
              <div class="campaign-head">
                <div class="campaign-icon" :class="campaign.tone">{{ campaign.icon }}</div>
                <div>
                  <span>{{ campaign.no }} · {{ campaign.type }}</span>
                  <h2>{{ campaign.name }}</h2>
                </div>
                <el-tag :type="campaign.statusType">{{ campaign.status }}</el-tag>
              </div>

              <p class="campaign-summary">{{ campaign.summary }}</p>

              <div class="campaign-grid">
                <div>
                  <span>报名人数</span>
                  <strong>{{ campaign.signups }}</strong>
                </div>
                <div>
                  <span>到店人数</span>
                  <strong>{{ campaign.visits }}</strong>
                </div>
                <div>
                  <span>成交金额</span>
                  <strong>{{ campaign.revenue }}</strong>
                </div>
                <div>
                  <span>活动成本</span>
                  <strong>{{ campaign.cost }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in campaign.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="performance-board">
          <article v-for="item in performanceCards" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前活动</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.type }} · {{ selected.store }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="conversion-box">
            <strong>{{ selected.conversionRate }}</strong>
            <span>报名到店转化率，后续用于活动复盘</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>活动配置</strong>
            <span>目标与规则</span>
          </div>
          <div class="config-list">
            <p v-for="row in selected.configRows" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>触达与权益</strong>
            <span>联动资源</span>
          </div>
          <div class="touch-list">
            <p v-for="item in selected.touchPlans" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>活动进度</strong>
            <span>运营闭环</span>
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
            <span>活动管理</span>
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

interface CampaignItem {
  no: string
  name: string
  icon: string
  tone: string
  type: string
  status: string
  statusType: TagType
  store: string
  summary: string
  signups: string
  visits: string
  revenue: string
  cost: string
  conversionRate: string
  tags: string[]
  configRows: Array<{ label: string; value: string; warn?: boolean }>
  touchPlans: Array<{ title: string; text: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '进行中活动', value: '18场', hint: '门店活动 11 场', tone: 'blue' },
  { label: '报名客户', value: '1,286人', hint: '会员占比 72%', tone: 'green' },
  { label: '到店转化', value: '46.8%', hint: '较上月 +6.4%', tone: 'purple' },
  { label: '活动成交', value: '¥386,200', hint: '复购贡献 62%', tone: 'orange' },
]

const campaigns: CampaignItem[] = [
  {
    no: 'AC202606240001',
    name: '夏季产后恢复会员沙龙',
    icon: '沙',
    tone: 'green',
    type: '会员沙龙',
    status: '报名中',
    statusType: 'success',
    store: '滨江调理中心',
    summary: '面向产后3-12个月会员，围绕健康状态分析、生活方式建议和阶段复评开展沙龙。',
    signups: '126人',
    visits: '待开始',
    revenue: '预计¥86,000',
    cost: '¥12,800',
    conversionRate: '待统计',
    tags: ['产后客户', '报告解读', '复评权益'],
    configRows: [
      { label: '目标人群', value: '产后3-12个月会员' },
      { label: '活动时间', value: '06-28 14:00' },
      { label: '人数上限', value: '40人/场' },
      { label: '合规要求', value: '避免医疗承诺话术', warn: true },
    ],
    touchPlans: [
      { title: '微信通知', text: '发送活动邀请和报名链接。' },
      { title: '权益联动', text: '铂金会员可领取阶段复评权益。' },
      { title: '顾问任务', text: '报名后自动生成顾问确认任务。' },
    ],
    timeline: [
      { time: '06-20', text: '活动方案审核通过。', done: true },
      { time: '06-24', text: '活动开始报名。', done: true },
      { time: '06-28', text: '等待活动执行和到店核销。', warn: true },
    ],
  },
  {
    no: 'AC202606240002',
    name: '节气睡眠关怀活动',
    icon: '眠',
    tone: 'blue',
    type: '节气关怀',
    status: '进行中',
    statusType: 'warning',
    store: '全部门店',
    summary: '面向睡眠疲劳标签客户，推送节气作息建议，发放复评券并引导到店复评。',
    signups: '420人',
    visits: '168人',
    revenue: '¥128,600',
    cost: '¥28,400',
    conversionRate: '40.0%',
    tags: ['睡眠改善', '节气内容', '复评券'],
    configRows: [
      { label: '目标人群', value: '睡眠疲劳标签客户' },
      { label: '活动周期', value: '06-21 至 06-30' },
      { label: '券包配置', value: '复评券 + 满减券' },
      { label: '触达频次', value: '最多2次' },
    ],
    touchPlans: [
      { title: '内容触达', text: '推送节气作息建议和健康管理内容。' },
      { title: '优惠券', text: '发放复评券和服务满减券。' },
      { title: '回访任务', text: '领券未使用客户生成跟进任务。' },
    ],
    timeline: [
      { time: '06-21', text: '活动上线并推送第一批内容。', done: true },
      { time: '06-24', text: '168名客户到店复评或服务。', done: true },
      { time: '06-30', text: '活动结束后生成复盘报告。', warn: true },
    ],
  },
  {
    no: 'AC202606240003',
    name: '沉睡客户复评召回',
    icon: '召',
    tone: 'orange',
    type: '流失召回',
    status: '待复盘',
    statusType: 'info',
    store: '城西产康中心',
    summary: '针对30天未到店客户发放复评券，结合顾问回访促进恢复预约。',
    signups: '286人',
    visits: '96人',
    revenue: '¥64,800',
    cost: '¥18,600',
    conversionRate: '33.6%',
    tags: ['沉睡客户', '复评召回', '待复盘'],
    configRows: [
      { label: '目标人群', value: '30天以上未到店' },
      { label: '排除条件', value: '高风险/黑名单/授权异常', warn: true },
      { label: '活动权益', value: '免费复评券' },
      { label: '执行门店', value: '城西产康中心' },
    ],
    touchPlans: [
      { title: '客户筛选', text: '排除高风险、黑名单和隐私授权异常客户。' },
      { title: '顾问回访', text: '顾问确认客户意向后预约复评。' },
      { title: '结果回流', text: '到店结果同步流失召回统计。' },
    ],
    timeline: [
      { time: '06-10', text: '召回活动启动。', done: true },
      { time: '06-22', text: '完成最后一批客户触达。', done: true },
      { time: '待复盘', text: '需要运营主管复盘ROI。', warn: true },
    ],
  },
]

const selected = ref<CampaignItem>(campaigns[0])

const performanceCards = [
  { title: '报名转化', value: '38.6%', text: '触达客户到报名转化' },
  { title: '到店核销', value: '46.8%', text: '报名客户到店占比' },
  { title: '复购贡献', value: '¥238,600', text: '活动后7天内成交' },
  { title: '待复盘活动', value: '5场', text: '需完成成本与转化复盘', warn: true },
]

const actions = ['编辑活动', '报名管理', '发放券包', '生成任务', '活动复盘', '导出明细']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.campaign-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.campaign-card,
.performance-board article,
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
.performance-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.performance-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.campaign-head span,
.campaign-grid span,
.panel-title span,
.config-list span,
.touch-list span,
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

.campaign-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.campaign-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.campaign-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.campaign-head,
.focus-head,
.panel-title,
.config-list p {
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

.campaign-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.campaign-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.campaign-list article:hover,
.campaign-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.campaign-icon {
  width: 54px;
  height: 54px;
  display: grid;
  place-items: center;
  border-radius: 16px;
  color: #fff;
  font-size: 22px;
  font-weight: 900;
}

.campaign-icon.green {
  background: linear-gradient(135deg, #15966f, #47c79d);
}

.campaign-icon.blue {
  background: linear-gradient(135deg, #236aa8, #69a9e8);
}

.campaign-icon.orange {
  background: linear-gradient(135deg, #b97723, #e9b666);
}

.campaign-head h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.campaign-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.campaign-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.campaign-grid div,
.config-list p,
.touch-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.campaign-grid strong {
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

.performance-board article {
  display: grid;
  gap: 6px;
}

.performance-board article.warn,
.config-list p.warn {
  background: #fff7e8;
}

.performance-board strong {
  font-size: 24px;
}

.performance-board span {
  font-weight: 800;
}

.performance-board small {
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

.conversion-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.conversion-box strong {
  display: block;
  font-size: 36px;
}

.conversion-box span {
  color: rgba(255, 255, 255, 0.76);
}

.config-list,
.touch-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.touch-list p {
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
