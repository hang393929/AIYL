<template>
  <section class="followup-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 回访任务</p>
        <h1>回访任务</h1>
        <p>统一管理客户回访计划、执行状态、触达结果、复访周期和客户反馈。任务可由服务完成、报告发布、风险标记、退款售后、会员运营等事件自动生成，也支持人工创建和转派。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开回访规则')">回访规则</el-button>
        <el-button @click="notice('已导出回访任务')">导出</el-button>
        <el-button type="primary" @click="notice('已创建回访任务')">新建回访</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索任务编号 / 客户 / 手机号 / 负责人" clearable />
      <el-select placeholder="回访类型" clearable>
        <el-option label="服务后回访" value="service" />
        <el-option label="报告解读回访" value="report" />
        <el-option label="风险回访" value="risk" />
        <el-option label="售后回访" value="after" />
        <el-option label="复购回访" value="repurchase" />
      </el-select>
      <el-select placeholder="执行状态" clearable>
        <el-option label="待回访" value="pending" />
        <el-option label="已触达" value="contacted" />
        <el-option label="需复访" value="revisit" />
        <el-option label="已完成" value="done" />
      </el-select>
      <el-select placeholder="客户结果" clearable>
        <el-option label="已预约" value="appointment" />
        <el-option label="待考虑" value="consider" />
        <el-option label="不满意" value="bad" />
        <el-option label="未接通" value="missed" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="计划开始" end-placeholder="计划结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="followup-layout">
      <main class="followup-main">
        <section class="pool-card">
          <div class="card-title">
            <div>
              <strong>回访任务池</strong>
              <span>按计划时间、客户风险、业务阶段和触达结果管理</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>待回访</button>
              <button>需复访</button>
              <button>已逾期</button>
            </div>
          </div>

          <div class="task-list">
            <article v-for="task in tasks" :key="task.no" :class="{ active: selected.no === task.no }" @click="selected = task">
              <div class="task-head">
                <div class="customer">
                  <img :src="task.avatar" :alt="task.customer" />
                  <div>
                    <span>{{ task.no }} · {{ task.source }}</span>
                    <h2>{{ task.customer }} · {{ task.phone }}</h2>
                  </div>
                </div>
                <el-tag :type="task.statusType">{{ task.status }}</el-tag>
              </div>

              <p class="task-summary">{{ task.summary }}</p>

              <div class="task-grid">
                <div>
                  <span>回访类型</span>
                  <strong>{{ task.type }}</strong>
                </div>
                <div>
                  <span>计划时间</span>
                  <strong>{{ task.planAt }}</strong>
                </div>
                <div>
                  <span>负责人</span>
                  <strong>{{ task.owner }}</strong>
                </div>
                <div>
                  <span>客户结果</span>
                  <strong>{{ task.result }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in task.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="rule-board">
          <article v-for="rule in rules" :key="rule.title" :class="{ warn: rule.warn }">
            <strong>{{ rule.value }}</strong>
            <span>{{ rule.title }}</span>
            <small>{{ rule.text }}</small>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前回访</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.type }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="plan-box">
            <strong>{{ selected.planAt }}</strong>
            <span>计划回访时间，逾期自动进入主管看板</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>客户背景</strong>
            <span>回访依据</span>
          </div>
          <div class="context-list">
            <p v-for="row in selected.contextRows" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>回访结果记录</strong>
            <span>结构化沉淀</span>
          </div>
          <div class="result-form">
            <el-select v-model="selectedResult" placeholder="选择回访结果">
              <el-option label="已预约" value="已预约" />
              <el-option label="需复访" value="需复访" />
              <el-option label="未接通" value="未接通" />
              <el-option label="不满意" value="不满意" />
            </el-select>
            <el-input v-model="note" type="textarea" :rows="4" placeholder="填写客户反馈、下一步动作和复访时间" />
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>跟进时间线</strong>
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
import { ref, watch } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface FollowupTask {
  no: string
  source: string
  customer: string
  phone: string
  avatar: string
  type: string
  status: string
  statusType: TagType
  summary: string
  planAt: string
  owner: string
  result: string
  tags: string[]
  contextRows: Array<{ label: string; value: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '任务池总量', value: '184项', hint: '近7天新增 72 项', tone: 'blue' },
  { label: '待回访', value: '46项', hint: '今日需完成 18 项', tone: 'orange' },
  { label: '需复访', value: '21项', hint: '二次触达待安排', tone: 'purple' },
  { label: '已完成', value: '117项', hint: '完成率 63.6%', tone: 'green' },
]

const tasks: FollowupTask[] = [
  {
    no: 'FU202606240012',
    source: '服务完成自动生成',
    customer: '王女士',
    phone: '139****5678',
    avatar: 'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '服务后回访',
    status: '待回访',
    statusType: 'warning',
    summary: '昨日完成肩颈调理服务，需确认服务感受、是否不适和下次预约时间。',
    planAt: '今日 14:30',
    owner: '客服 陈婷婷',
    result: '待记录',
    tags: ['服务后24小时', '套餐剩余3次', '普通客户'],
    contextRows: [
      { label: '最近服务', value: '肩颈调理 · 06-23' },
      { label: '服务人员', value: '陈婷婷' },
      { label: '套餐账户', value: 'PA202606120006' },
      { label: '下次建议', value: '3天内复约' },
    ],
    timeline: [
      { time: '今日 08:00', text: '服务完成后24小时自动生成任务。', done: true },
      { time: '今日 14:30', text: '计划首次电话回访。', warn: true },
    ],
  },
  {
    no: 'FU202606240013',
    source: '报告发布自动生成',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '报告解读回访',
    status: '已触达',
    statusType: 'info',
    summary: 'AI健康报告发布后已微信触达，客户希望今晚电话解读重点关注项。',
    planAt: '今日 19:30',
    owner: '健康顾问 李佳',
    result: '需复访',
    tags: ['健康评分76', '报告已读', '今晚复访'],
    contextRows: [
      { label: '报告编号', value: 'HR202606240006' },
      { label: '关注重点', value: '睡眠、疲劳、肩颈' },
      { label: '复评建议', value: '14天后' },
      { label: '客户意向', value: '愿意了解方案' },
    ],
    timeline: [
      { time: '09:10', text: '报告发布后生成解读回访。', done: true },
      { time: '10:35', text: '微信已触达，客户约今晚电话。', done: true },
      { time: '今日 19:30', text: '等待二次电话解读。', warn: true },
    ],
  },
  {
    no: 'FU202606230028',
    source: '风险规则触发',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '风险回访',
    status: '需复访',
    statusType: 'danger',
    summary: '客户售后协商中，需复访确认服务暂停、退款沟通和客户当前状态。',
    planAt: '今日 16:00',
    owner: '客服主管 张晓丽',
    result: '需主管跟进',
    tags: ['高风险', '客诉关联', '套餐冻结'],
    contextRows: [
      { label: '关联客诉', value: 'CP202606240001' },
      { label: '售后状态', value: '主管介入' },
      { label: '套餐状态', value: '已冻结' },
      { label: '风险要求', value: '专业人员确认' },
    ],
    timeline: [
      { time: '昨日 17:20', text: '风险规则生成回访任务。', done: true },
      { time: '今日 10:05', text: '已完成首次电话沟通。', done: true },
      { time: '今日 16:00', text: '等待主管复访确认。', warn: true },
    ],
  },
  {
    no: 'FU202606230031',
    source: '会员运营手动创建',
    customer: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '复购回访',
    status: '已完成',
    statusType: 'success',
    summary: '套餐剩余1次，顾问已完成复购沟通，客户同意先做阶段复评。',
    planAt: '昨日 15:00',
    owner: '健康顾问 张晓丽',
    result: '已预约复评',
    tags: ['高价值客户', '已预约', '复购意向'],
    contextRows: [
      { label: '套餐剩余', value: '1次' },
      { label: '累计消费', value: '¥12,560' },
      { label: '最近评分', value: '82分' },
      { label: '预约时间', value: '06-25 10:30' },
    ],
    timeline: [
      { time: '昨日 09:00', text: '系统提示套餐临近耗尽。', done: true },
      { time: '昨日 15:00', text: '顾问完成电话回访。', done: true },
      { time: '昨日 15:20', text: '已创建阶段复评预约。', done: true },
    ],
  },
]

const selected = ref<FollowupTask>(tasks[0])
const selectedResult = ref(selected.value.result)
const note = ref('客户反馈清晰，下一步需要确认复访时间并同步到客户时间轴。')

watch(selected, (task) => {
  selectedResult.value = task.result
  note.value = `当前任务：${task.summary}`
})

const rules = [
  { title: '服务后自动回访', value: '24h', text: '服务完成后24小时内生成回访任务。' },
  { title: '报告解读跟进', value: '100%', text: 'AI报告发布后必须人工解读。' },
  { title: '风险任务升级', value: '30m', text: '高风险任务30分钟未处理自动升级。', warn: true },
  { title: '未接通复访', value: '2次', text: '连续未接通需生成二次复访。' },
]

const actions = ['电话回访', '微信触达', '安排复访', '转派任务', '标记完成', '生成记录']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.followup-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.pool-card,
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
  max-width: 840px;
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
.task-grid span,
.panel-title span,
.context-list span,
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

.summary-grid .purple {
  border-color: #eadcff;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.followup-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.followup-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.pool-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.task-head,
.customer,
.focus-head,
.panel-title,
.context-list p {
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

.task-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.task-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.task-list article:hover,
.task-list article.active {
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

.task-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.task-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.task-grid div,
.context-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.task-grid strong {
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

.rule-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.rule-board article {
  display: grid;
  gap: 6px;
  padding: 16px;
  border-radius: 18px;
}

.rule-board article.warn {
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
  background: linear-gradient(150deg, #182633 0%, #1a9b75 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.plan-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.plan-box strong {
  display: block;
  font-size: 34px;
}

.plan-box span {
  color: rgba(255, 255, 255, 0.76);
}

.context-list,
.result-form,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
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
