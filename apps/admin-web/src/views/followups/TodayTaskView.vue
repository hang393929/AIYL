<template>
  <section class="task-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 今日任务</p>
        <h1>今日任务</h1>
        <p>聚合今天需要完成的回访、报告解读、服务后跟进、风险确认、复购提醒和售后闭环任务。页面以优先级、时限、客户状态和负责人为核心，帮助主管快速调度。</p>
      </div>
      <div class="hero-panel">
        <span>今日完成率</span>
        <strong>68.4%</strong>
        <small>已完成 52 / 76 项，逾期 4 项</small>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索任务 / 客户 / 手机号 / 负责人" clearable />
      <el-select placeholder="任务类型" clearable>
        <el-option label="回访任务" value="followup" />
        <el-option label="报告解读" value="report" />
        <el-option label="服务后回访" value="service" />
        <el-option label="风险回访" value="risk" />
        <el-option label="复购提醒" value="repurchase" />
      </el-select>
      <el-select placeholder="优先级" clearable>
        <el-option label="紧急" value="urgent" />
        <el-option label="高" value="high" />
        <el-option label="普通" value="normal" />
      </el-select>
      <el-select placeholder="负责人" clearable>
        <el-option label="张晓丽" value="zhang" />
        <el-option label="李佳" value="li" />
        <el-option label="陈婷婷" value="chen" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>批量分派</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="task-layout">
      <main class="task-main">
        <section class="task-board">
          <div class="board-head">
            <div>
              <strong>今日任务队列</strong>
              <span>按截止时间和风险优先级排序</span>
            </div>
            <div class="board-tabs">
              <button class="active">全部</button>
              <button>未完成</button>
              <button>风险</button>
              <button>逾期</button>
            </div>
          </div>

          <div class="task-list">
            <article v-for="task in tasks" :key="task.no" :class="{ active: selected.no === task.no }" @click="selected = task">
              <div class="task-head">
                <div class="customer">
                  <img :src="task.avatar" :alt="task.customer" />
                  <div>
                    <span>{{ task.no }} · {{ task.type }}</span>
                    <h2>{{ task.customer }} · {{ task.phone }}</h2>
                  </div>
                </div>
                <el-tag :type="task.priorityType">{{ task.priority }}</el-tag>
              </div>

              <p class="task-title">{{ task.title }}</p>

              <div class="task-meta">
                <div>
                  <span>负责人</span>
                  <strong>{{ task.owner }}</strong>
                </div>
                <div>
                  <span>截止时间</span>
                  <strong>{{ task.deadline }}</strong>
                </div>
                <div>
                  <span>客户阶段</span>
                  <strong>{{ task.stage }}</strong>
                </div>
                <div>
                  <span>状态</span>
                  <strong>{{ task.status }}</strong>
                </div>
              </div>

              <div class="progress-line">
                <span>{{ task.progressText }}</span>
                <el-progress :percentage="task.progress" :stroke-width="8" :show-text="false" />
              </div>
            </article>
          </div>
        </section>

        <section class="staff-board">
          <article v-for="staff in staffWorkload" :key="staff.name">
            <div>
              <strong>{{ staff.name }}</strong>
              <span>{{ staff.role }}</span>
            </div>
            <b>{{ staff.done }}/{{ staff.total }}</b>
            <el-progress :percentage="staff.rate" :stroke-width="8" :show-text="false" />
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前任务</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.type }}</p>
            </div>
            <el-tag :type="selected.priorityType">{{ selected.priority }}</el-tag>
          </div>
          <div class="time-box">
            <strong>{{ selected.deadline }}</strong>
            <span>截止时间，逾期会进入主管预警</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>客户上下文</strong>
            <span>触达前查看</span>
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
            <strong>建议话术</strong>
            <span>人工确认后使用</span>
          </div>
          <div class="script-box">
            <p>{{ selected.script }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>处理记录</strong>
            <span>任务留痕</span>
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
            <span>权限控制</span>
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

interface TodayTask {
  no: string
  type: string
  customer: string
  phone: string
  avatar: string
  priority: string
  priorityType: TagType
  title: string
  owner: string
  deadline: string
  stage: string
  status: string
  progress: number
  progressText: string
  script: string
  contextRows: Array<{ label: string; value: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '今日任务', value: '76项', hint: '自动生成 48 项', tone: 'blue' },
  { label: '待处理', value: '20项', hint: '高优先级 7 项', tone: 'orange' },
  { label: '风险任务', value: '6项', hint: '需专业人员确认', tone: 'red' },
  { label: '已完成', value: '52项', hint: '完成率 68.4%', tone: 'green' },
]

const tasks: TodayTask[] = [
  {
    no: 'TD202606240001',
    type: '风险回访',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    priority: '紧急',
    priorityType: 'danger',
    title: '客诉后风险回访，确认客户状态、服务暂停和退款协商意向。',
    owner: '客服主管 张晓丽',
    deadline: '今日 15:30',
    stage: '售后协商',
    status: '处理中',
    progress: 45,
    progressText: '已联系1次，等待主管复核方案',
    script: '您好，今天联系您主要是确认上次反馈的问题是否已经有专人跟进。我们会先暂停相关服务安排，并由主管协助核对后续处理方案，如有身体不适或紧急情况，建议及时咨询专业医疗机构。',
    contextRows: [
      { label: '关联客诉', value: 'CP202606240001' },
      { label: '套餐账户', value: '已冻结' },
      { label: '最近服务', value: '06-21 经络调理' },
      { label: '风险标识', value: '高风险' },
    ],
    timeline: [
      { time: '09:20', text: '系统自动生成高风险回访任务。', done: true },
      { time: '10:05', text: '客服已第一次电话联系。', done: true },
      { time: '待处理', text: '等待主管确认协商方案后再次回访。', warn: true },
    ],
  },
  {
    no: 'TD202606240002',
    type: '报告解读',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    priority: '高',
    priorityType: 'warning',
    title: 'AI健康报告已发布，需顾问进行人工解读并确认下一阶段计划。',
    owner: '健康顾问 李佳',
    deadline: '今日 16:00',
    stage: '报告已发布',
    status: '待触达',
    progress: 20,
    progressText: '报告已读，尚未完成电话解读',
    script: '您好，您的健康状态分析报告已经整理完成。我这边会重点和您说明评估摘要、生活方式建议、调理优先级和复评时间，相关建议仅作健康管理参考。',
    contextRows: [
      { label: '报告编号', value: 'HR202606240006' },
      { label: '健康评分', value: '76分' },
      { label: '重点关注', value: '睡眠、肩颈、疲劳' },
      { label: '推荐复评', value: '14天后' },
    ],
    timeline: [
      { time: '08:40', text: '报告发布后自动生成解读任务。', done: true },
      { time: '待触达', text: '等待顾问电话或微信触达客户。', warn: true },
    ],
  },
  {
    no: 'TD202606240003',
    type: '服务后回访',
    customer: '王女士',
    phone: '139****5678',
    avatar: 'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?auto=format&fit=facearea&w=96&h=96&q=80',
    priority: '普通',
    priorityType: 'success',
    title: '昨日完成肩颈调理服务，需确认服务感受和下次预约时间。',
    owner: '客服 陈婷婷',
    deadline: '今日 18:00',
    stage: '服务后24小时',
    status: '已预约',
    progress: 75,
    progressText: '已微信触达，客户确认明日到店',
    script: '您好，想跟您确认一下昨天服务后的整体感受。若有不适或特殊情况请及时告诉我们；如果状态稳定，我这边也可以帮您确认下一次预约安排。',
    contextRows: [
      { label: '服务项目', value: '肩颈调理' },
      { label: '服务员工', value: '陈婷婷' },
      { label: '套餐剩余', value: '3次' },
      { label: '下次预约', value: '06-25 14:30' },
    ],
    timeline: [
      { time: '09:00', text: '服务后24小时任务自动生成。', done: true },
      { time: '10:10', text: '微信已触达客户。', done: true },
      { time: '10:25', text: '客户确认下次预约。', done: true },
    ],
  },
  {
    no: 'TD202606240004',
    type: '复购提醒',
    customer: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    priority: '高',
    priorityType: 'warning',
    title: '套餐剩余1次，建议顾问跟进复评和续费意向。',
    owner: '健康顾问 张晓丽',
    deadline: '今日 17:20',
    stage: '临近耗尽',
    status: '待跟进',
    progress: 10,
    progressText: '尚未联系客户',
    script: '您好，看到您的套餐即将完成，我们建议先做一次阶段复评，结合近期睡眠、疲劳和服务反馈，再确认下一阶段是否需要继续健康管理计划。',
    contextRows: [
      { label: '套餐剩余', value: '1次' },
      { label: '累计消费', value: '¥12,560' },
      { label: '最近评分', value: '82分' },
      { label: '客户标签', value: '高价值、规律到店' },
    ],
    timeline: [
      { time: '08:00', text: '套餐剩余次数触发复购提醒。', done: true },
      { time: '待跟进', text: '顾问需今日完成首次触达。', warn: true },
    ],
  },
]

const selected = ref<TodayTask>(tasks[0])

const staffWorkload = [
  { name: '张晓丽', role: '客服主管', done: 12, total: 18, rate: 67 },
  { name: '李佳', role: '健康顾问', done: 15, total: 20, rate: 75 },
  { name: '陈婷婷', role: '客服专员', done: 17, total: 22, rate: 77 },
  { name: '王敏', role: '门店主管', done: 8, total: 16, rate: 50 },
]

const actions = ['电话回访', '微信触达', '转派任务', '标记完成', '升级主管', '生成记录']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.task-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.task-board,
.staff-board article,
.detail-card {
  border: 1px solid #e5edf0;
  background: #fff;
  box-shadow: 0 18px 46px rgba(30, 45, 43, 0.06);
}

.page-hero {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 300px;
  gap: 22px;
  padding: 28px;
  border-radius: 22px;
  background:
    radial-gradient(circle at 88% 18%, rgba(26, 155, 117, 0.16), transparent 30%),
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
  max-width: 820px;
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
  font-size: 36px;
}

.toolbar {
  display: grid;
  grid-template-columns: 2fr 1fr 1fr 1fr auto auto;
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
.board-head span,
.customer span,
.task-meta span,
.progress-line span,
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

.summary-grid .red {
  border-color: #ffd8d8;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.task-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.task-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.task-board,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.board-head,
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

.board-head strong {
  display: block;
  margin-bottom: 4px;
  font-size: 18px;
}

.board-tabs {
  display: flex;
  gap: 8px;
}

.board-tabs button {
  border: 0;
  border-radius: 999px;
  padding: 8px 13px;
  color: #667789;
  background: #f1f5f4;
  cursor: pointer;
}

.board-tabs .active {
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

.task-title {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.task-meta {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.task-meta div,
.context-list p,
.timeline p,
.script-box {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.task-meta strong {
  display: block;
  margin-top: 6px;
}

.progress-line {
  display: grid;
  gap: 8px;
  margin-top: 12px;
}

.staff-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.staff-board article {
  display: grid;
  gap: 10px;
  padding: 16px;
  border-radius: 18px;
}

.staff-board strong,
.staff-board span {
  display: block;
}

.staff-board span {
  color: #718093;
}

.staff-board b {
  font-size: 24px;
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

.context-list,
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
  color: #177f62;
  background: #edf9f4;
  font-weight: 800;
  cursor: pointer;
}
</style>
