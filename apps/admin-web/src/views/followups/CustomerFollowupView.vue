<template>
  <section class="customer-follow-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 客户跟进</p>
        <h1>客户跟进</h1>
        <p>围绕客户生命周期进行持续跟进，统一查看客户阶段、最近触达、下一步动作、成交机会、复购机会、风险提示和负责人，帮助顾问把客户从线索、评估、服务、复购到转介绍持续推进。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开跟进策略')">跟进策略</el-button>
        <el-button @click="notice('已导出客户跟进列表')">导出</el-button>
        <el-button type="primary" @click="notice('已新增客户跟进')">新增跟进</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索客户 / 手机号 / 跟进人 / 客户编号" clearable />
      <el-select placeholder="客户阶段" clearable>
        <el-option label="新线索" value="lead" />
        <el-option label="已评估" value="assessed" />
        <el-option label="服务中" value="serving" />
        <el-option label="复购机会" value="repurchase" />
        <el-option label="沉睡预警" value="sleep" />
      </el-select>
      <el-select placeholder="跟进状态" clearable>
        <el-option label="今日待跟进" value="today" />
        <el-option label="已跟进" value="done" />
        <el-option label="需复访" value="revisit" />
        <el-option label="已逾期" value="overdue" />
      </el-select>
      <el-select placeholder="机会类型" clearable>
        <el-option label="首单转化" value="first" />
        <el-option label="复购续费" value="repurchase" />
        <el-option label="转介绍" value="referral" />
        <el-option label="风险挽回" value="risk" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="跟进开始" end-placeholder="跟进结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="follow-layout">
      <main class="follow-main">
        <section class="pipeline-card">
          <div class="card-title">
            <div>
              <strong>客户跟进池</strong>
              <span>按生命周期阶段、机会价值和下一步动作排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>今日</button>
              <button>高价值</button>
              <button>逾期</button>
            </div>
          </div>

          <div class="customer-list">
            <article v-for="customer in customers" :key="customer.no" :class="{ active: selected.no === customer.no }" @click="selected = customer">
              <div class="customer-head">
                <div class="customer">
                  <img :src="customer.avatar" :alt="customer.name" />
                  <div>
                    <span>{{ customer.no }} · {{ customer.phone }}</span>
                    <h2>{{ customer.name }} · {{ customer.stage }}</h2>
                  </div>
                </div>
                <el-tag :type="customer.statusType">{{ customer.status }}</el-tag>
              </div>

              <p class="follow-summary">{{ customer.summary }}</p>

              <div class="customer-grid">
                <div>
                  <span>跟进人</span>
                  <strong>{{ customer.owner }}</strong>
                </div>
                <div>
                  <span>最近触达</span>
                  <strong>{{ customer.lastContact }}</strong>
                </div>
                <div>
                  <span>下一步</span>
                  <strong>{{ customer.nextAction }}</strong>
                </div>
                <div>
                  <span>机会金额</span>
                  <strong>{{ customer.opportunity }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in customer.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="stage-board">
          <article v-for="item in stages" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前客户</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.stage }} · {{ selected.owner }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="opportunity-box">
            <strong>{{ selected.opportunity }}</strong>
            <span>预计机会金额，需结合客户意向人工判断</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>客户画像</strong>
            <span>跟进依据</span>
          </div>
          <div class="profile-list">
            <p v-for="row in selected.profileRows" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>下一步建议</strong>
            <span>人工确认</span>
          </div>
          <div class="suggestion-box">
            <p>{{ selected.suggestion }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>跟进时间线</strong>
            <span>客户时间轴</span>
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
            <span>跟进留痕</span>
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

interface CustomerFollowup {
  no: string
  name: string
  phone: string
  avatar: string
  stage: string
  status: string
  statusType: TagType
  summary: string
  owner: string
  lastContact: string
  nextAction: string
  opportunity: string
  tags: string[]
  suggestion: string
  profileRows: Array<{ label: string; value: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '待跟进客户', value: '128人', hint: '今日需触达 42 人', tone: 'blue' },
  { label: '高价值机会', value: '31人', hint: '预计 ¥286,000', tone: 'green' },
  { label: '逾期未跟进', value: '9人', hint: '需主管督办', tone: 'orange' },
  { label: '风险挽回', value: '6人', hint: '售后/客诉关联', tone: 'red' },
]

const customers: CustomerFollowup[] = [
  {
    no: 'KH20240520001',
    name: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    stage: '报告已发布',
    status: '今日待跟进',
    statusType: 'warning',
    summary: 'AI健康报告已发布，客户已查看但未完成电话解读，适合推进阶段性调理方案沟通。',
    owner: '健康顾问 李佳',
    lastContact: '今日 10:35',
    nextAction: '电话解读报告',
    opportunity: '¥8,960',
    tags: ['报告已读', '产后恢复', '高意向'],
    suggestion: '优先围绕健康状态概览、重点关注问题和复评计划沟通，避免承诺效果，建议以生活方式建议和调理服务建议为主。',
    profileRows: [
      { label: '健康评分', value: '76分' },
      { label: '客户标签', value: '产后恢复、高意向' },
      { label: '最近预约', value: '暂无' },
      { label: '推荐动作', value: '报告解读 + 方案沟通' },
    ],
    timeline: [
      { time: '今日 09:10', text: '报告发布并生成跟进任务。', done: true },
      { time: '今日 10:35', text: '微信触达，客户约今晚电话。', done: true },
      { time: '今日 19:30', text: '待电话解读报告。', warn: true },
    ],
  },
  {
    no: 'KH20240520002',
    name: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    stage: '复购机会',
    status: '已预约复评',
    statusType: 'success',
    summary: '套餐剩余1次，客户满意度较高，已预约阶段复评，具备续费沟通窗口。',
    owner: '健康顾问 张晓丽',
    lastContact: '昨日 15:20',
    nextAction: '复评后沟通续费',
    opportunity: '¥12,560',
    tags: ['高价值客户', '复购机会', '规律到店'],
    suggestion: '复评时先确认近期睡眠、疲劳和服务反馈，再根据评估结果沟通下一阶段健康管理计划。',
    profileRows: [
      { label: '套餐剩余', value: '1次' },
      { label: '累计消费', value: '¥12,560' },
      { label: '最近评分', value: '82分' },
      { label: '预约时间', value: '06-25 10:30' },
    ],
    timeline: [
      { time: '昨日 09:00', text: '套餐临近耗尽触发跟进。', done: true },
      { time: '昨日 15:20', text: '客户同意先做阶段复评。', done: true },
      { time: '明日 10:30', text: '等待到店复评。', done: true },
    ],
  },
  {
    no: 'KH20240520003',
    name: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    stage: '售后协商',
    status: '风险挽回',
    statusType: 'danger',
    summary: '客户存在客诉和套餐终止意向，已暂停服务，需主管跟进协商方案。',
    owner: '客服主管 张晓丽',
    lastContact: '今日 10:05',
    nextAction: '主管二次回访',
    opportunity: '挽回优先',
    tags: ['高风险', '客诉关联', '套餐冻结'],
    suggestion: '以客户诉求确认为主，先处理售后体验和退款沟通，禁止自动推荐服务项目，必要时建议客户咨询专业医疗机构。',
    profileRows: [
      { label: '客诉单', value: 'CP202606240001' },
      { label: '套餐状态', value: '已冻结' },
      { label: '退款状态', value: '协商中' },
      { label: '风险等级', value: '高风险' },
    ],
    timeline: [
      { time: '今日 09:20', text: '客诉升级为高风险。', done: true },
      { time: '今日 10:05', text: '完成首次风险回访。', done: true },
      { time: '今日 16:00', text: '主管需二次回访。', warn: true },
    ],
  },
]

const selected = ref<CustomerFollowup>(customers[0])

const stages = [
  { title: '新线索待触达', value: '38人', text: '员工二维码获客后24小时内触达' },
  { title: '评估后跟进', value: '26人', text: '健康评估后需解释结果' },
  { title: '复购机会', value: '31人', text: '套餐剩余低于2次' },
  { title: '逾期未跟进', value: '9人', text: '超过计划时间未触达', warn: true },
]

const actions = ['电话跟进', '微信触达', '创建任务', '预约复评', '转派顾问', '写入时间轴']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.customer-follow-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.pipeline-card,
.stage-board article,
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
    radial-gradient(circle at 90% 18%, rgba(26, 155, 117, 0.15), transparent 30%),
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
.customer span,
.customer-grid span,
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

.summary-grid .green {
  border-color: #cfecd9;
}

.summary-grid .orange {
  border-color: #ffe2b8;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.follow-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.follow-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.pipeline-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.customer-head,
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

.customer-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.customer-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.customer-list article:hover,
.customer-list article.active {
  border-color: #68d2b1;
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

.follow-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.customer-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.customer-grid div,
.profile-list p,
.suggestion-box,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.customer-grid strong {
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

.stage-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.stage-board article {
  display: grid;
  gap: 6px;
  padding: 16px;
  border-radius: 18px;
}

.stage-board article.warn {
  background: #fff7e8;
}

.stage-board strong {
  font-size: 24px;
}

.stage-board span {
  font-weight: 800;
}

.stage-board small {
  color: #718093;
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

.opportunity-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.opportunity-box strong {
  display: block;
  font-size: 34px;
}

.opportunity-box span {
  color: rgba(255, 255, 255, 0.76);
}

.profile-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.suggestion-box {
  margin-top: 14px;
}

.suggestion-box p {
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
  color: #177f62;
  background: #edf9f4;
  font-weight: 800;
  cursor: pointer;
}
</style>
