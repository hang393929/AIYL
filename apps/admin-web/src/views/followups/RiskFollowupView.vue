<template>
  <section class="risk-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 风险回访</p>
        <h1>风险回访</h1>
        <p>对健康问卷、AI报告、服务记录、售后投诉和员工上报产生的风险任务进行回访确认。高风险客户需显示风险标识，限制自动推荐、自动预约和未经审核的核销，并提示客户必要时咨询专业医疗机构。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开风险回访SOP')">风险SOP</el-button>
        <el-button @click="notice('已导出风险回访台账')">导出台账</el-button>
        <el-button type="primary" @click="notice('已新建风险回访')">新建回访</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索客户 / 手机号 / 风险单 / 负责人" clearable />
      <el-select placeholder="风险等级" clearable>
        <el-option label="低风险" value="low" />
        <el-option label="中风险" value="middle" />
        <el-option label="高风险" value="high" />
        <el-option label="紧急" value="urgent" />
      </el-select>
      <el-select placeholder="风险来源" clearable>
        <el-option label="健康问卷" value="assessment" />
        <el-option label="AI报告" value="report" />
        <el-option label="服务记录" value="service" />
        <el-option label="客户投诉" value="complaint" />
      </el-select>
      <el-select placeholder="处理状态" clearable>
        <el-option label="待确认" value="pending" />
        <el-option label="跟进中" value="processing" />
        <el-option label="已升级" value="upgraded" />
        <el-option label="已解除" value="resolved" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="触发开始" end-placeholder="触发结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="risk-layout">
      <main class="risk-main">
        <section class="risk-card">
          <div class="card-title">
            <div>
              <strong>风险回访队列</strong>
              <span>按风险等级、响应时限和服务限制排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>高风险</button>
              <button>紧急</button>
              <button>已升级</button>
            </div>
          </div>

          <div class="risk-list">
            <article v-for="item in risks" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="risk-head">
                <div class="customer">
                  <img :src="item.avatar" :alt="item.customer" />
                  <div>
                    <span>{{ item.no }} · {{ item.source }}</span>
                    <h2>{{ item.customer }} · {{ item.phone }}</h2>
                  </div>
                </div>
                <el-tag :type="item.levelType">{{ item.level }}</el-tag>
              </div>

              <p class="risk-summary">{{ item.summary }}</p>

              <div class="risk-grid">
                <div>
                  <span>处理状态</span>
                  <strong>{{ item.status }}</strong>
                </div>
                <div>
                  <span>负责人</span>
                  <strong>{{ item.owner }}</strong>
                </div>
                <div>
                  <span>响应时限</span>
                  <strong>{{ item.deadline }}</strong>
                </div>
                <div>
                  <span>服务限制</span>
                  <strong>{{ item.restriction }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="rule-board">
          <article v-for="item in riskRules" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前风险</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.source }}</p>
            </div>
            <el-tag :type="selected.levelType">{{ selected.level }}</el-tag>
          </div>
          <div class="time-box">
            <strong>{{ selected.deadline }}</strong>
            <span>响应时限，逾期自动升级主管</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>风险信息</strong>
            <span>回访前确认</span>
          </div>
          <div class="info-list">
            <p v-for="row in selected.infoRows" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>回访建议</strong>
            <span>合规话术</span>
          </div>
          <div class="script-box">
            <p>{{ selected.script }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>处理进度</strong>
            <span>闭环记录</span>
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
            <span>风险审计</span>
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

interface RiskFollowup {
  no: string
  customer: string
  phone: string
  avatar: string
  source: string
  level: string
  levelType: TagType
  status: string
  owner: string
  deadline: string
  restriction: string
  summary: string
  script: string
  tags: string[]
  infoRows: Array<{ label: string; value: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '待确认风险', value: '18项', hint: '30分钟内 5 项', tone: 'orange' },
  { label: '高风险客户', value: '7人', hint: '已限制自动服务', tone: 'red' },
  { label: '今日已处理', value: '26项', hint: '解除风险 9 项', tone: 'green' },
  { label: '已升级主管', value: '4项', hint: '含客诉关联 2 项', tone: 'blue' },
]

const risks: RiskFollowup[] = [
  {
    no: 'RK202606240001',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    source: '客户投诉',
    level: '高风险',
    levelType: 'danger',
    status: '已升级',
    owner: '客服主管 张晓丽',
    deadline: '今日 16:00',
    restriction: '暂停服务',
    summary: '客户售后反馈中存在高风险标识，已暂停自动预约和未经审核核销。',
    tags: ['高风险', '服务暂停', '客诉关联'],
    script: '您好，我们先确认您目前的状态和主要诉求。相关服务会先暂停安排，并由主管继续跟进处理。如有明显不适或紧急情况，建议及时咨询专业医疗机构。',
    infoRows: [
      { label: '风险来源', value: '客诉处理', warn: true },
      { label: '服务限制', value: '暂停自动预约/核销', warn: true },
      { label: '关联售后', value: 'CP202606240001' },
      { label: '专业协同', value: '需要' },
    ],
    timeline: [
      { time: '09:20', text: '客诉触发高风险标识。', done: true },
      { time: '09:30', text: '系统限制自动预约和服务核销。', done: true },
      { time: '16:00', text: '等待主管二次回访。', warn: true },
    ],
  },
  {
    no: 'RK202606240002',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    source: 'AI报告',
    level: '中风险',
    levelType: 'warning',
    status: '待确认',
    owner: '健康顾问 李佳',
    deadline: '今日 18:00',
    restriction: '人工确认',
    summary: 'AI健康报告提示睡眠与疲劳需重点关注，报告解读前需确认客户当前状态。',
    tags: ['报告解读', '睡眠疲劳', '需复评'],
    script: '您好，本次报告提示有几个需要重点关注的状态，我想先了解您最近的睡眠、疲劳和生活节奏变化。相关建议仅作健康管理参考，若有明显异常建议咨询专业医疗机构。',
    infoRows: [
      { label: '风险来源', value: 'AI报告敏感信息检测' },
      { label: '健康评分', value: '76分' },
      { label: '重点关注', value: '睡眠、疲劳、肩颈' },
      { label: '复评建议', value: '14天后' },
    ],
    timeline: [
      { time: '08:40', text: '报告发布触发风险回访。', done: true },
      { time: '待处理', text: '等待顾问电话确认客户状态。', warn: true },
    ],
  },
  {
    no: 'RK202606240003',
    customer: '王女士',
    phone: '139****5678',
    avatar: 'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?auto=format&fit=facearea&w=96&h=96&q=80',
    source: '服务记录',
    level: '低风险',
    levelType: 'success',
    status: '已解除',
    owner: '客服 陈婷婷',
    deadline: '已完成',
    restriction: '无',
    summary: '服务后回访确认客户无不适，风险标识已解除并写入客户时间轴。',
    tags: ['服务后回访', '已解除', '已复约'],
    script: '客户反馈状态稳定，已提醒服务后注意事项并确认下次预约。',
    infoRows: [
      { label: '风险来源', value: '服务后回访' },
      { label: '客户反馈', value: '无不适' },
      { label: '风险处理', value: '已解除' },
      { label: '下次预约', value: '06-25 14:30' },
    ],
    timeline: [
      { time: '09:00', text: '服务后风险回访生成。', done: true },
      { time: '10:10', text: '客户反馈状态稳定。', done: true },
      { time: '10:25', text: '解除风险并确认复约。', done: true },
    ],
  },
]

const selected = ref<RiskFollowup>(risks[0])

const riskRules = [
  { title: '高风险响应', value: '30m', text: '30分钟未处理自动升级主管。', warn: true },
  { title: '自动限制', value: '4项', text: '推荐、发布、预约、核销需人工确认。' },
  { title: '专业协同', value: '必需', text: '高风险报告或服务禁忌需专业人员参与。' },
  { title: '处理留痕', value: '100%', text: '风险处理结果写入客户时间轴。' },
]

const actions = ['电话回访', '升级主管', '暂停服务', '专业协同', '解除风险', '写入时间轴']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.risk-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.risk-card,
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
    radial-gradient(circle at 90% 18%, rgba(255, 109, 109, 0.14), transparent 30%),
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
  max-width: 870px;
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
.rule-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.rule-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.customer span,
.risk-grid span,
.panel-title span,
.info-list span,
.timeline small {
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

.summary-grid .red {
  border-color: #ffd8d8;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.summary-grid .blue {
  border-color: #dcecff;
}

.risk-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.risk-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.risk-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.risk-head,
.customer,
.focus-head,
.panel-title,
.info-list p {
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

.risk-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.risk-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.risk-list article:hover,
.risk-list article.active {
  border-color: #ef8f8f;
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

.risk-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.risk-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.risk-grid div,
.info-list p,
.script-box,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.risk-grid strong {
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

.rule-board article {
  display: grid;
  gap: 6px;
}

.rule-board article.warn,
.info-list p.warn {
  background: #fff7e8;
}

.rule-board strong {
  font-size: 24px;
}

.rule-board span {
  font-weight: 800;
}

.rule-board small {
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

.time-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.time-box strong {
  display: block;
  font-size: 34px;
}

.time-box span {
  color: rgba(255, 255, 255, 0.76);
}

.info-list,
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
  color: #b54848;
  background: #fff0ef;
  font-weight: 800;
  cursor: pointer;
}
</style>
