<template>
  <section class="leave-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">预约排班 / 请假管理</p>
        <h1>请假管理</h1>
        <p>统一处理员工请假、临时不可约、培训占用和调班申请。系统会自动评估对预约、房间、上门服务和客户提醒的影响，避免服务资源断档。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出请假</el-button>
        <el-button>批量调班</el-button>
        <el-button type="primary" @click="notice('已新建请假申请')">新建请假</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索员工 / 申请编号 / 影响预约 / 审批人" clearable />
      <el-select placeholder="请假类型" clearable>
        <el-option label="事假" value="personal" />
        <el-option label="病假" value="sick" />
        <el-option label="培训" value="training" />
        <el-option label="临时不可约" value="blocked" />
      </el-select>
      <el-select placeholder="审批状态" clearable>
        <el-option label="待审批" value="pending" />
        <el-option label="已通过" value="approved" />
        <el-option label="已驳回" value="rejected" />
        <el-option label="需改派" value="reschedule" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="开始日期" end-placeholder="结束日期" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="leave-layout">
      <main class="leave-main">
        <section class="leave-list">
          <article v-for="item in leaves" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="leave-head">
              <div class="staff-cell">
                <img :src="item.avatar" :alt="item.staff" />
                <div>
                  <span>{{ item.no }} · {{ item.type }}</span>
                  <h2>{{ item.staff }} · {{ item.role }}</h2>
                </div>
              </div>
              <div class="tags">
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
                <el-tag :type="item.impactType">{{ item.impact }}</el-tag>
              </div>
            </div>
            <p>{{ item.reason }}</p>
            <div class="meta-grid">
              <div v-for="meta in item.meta" :key="meta.label">
                <span>{{ meta.label }}</span>
                <strong>{{ meta.value }}</strong>
              </div>
            </div>
            <div class="impact-flow">
              <i v-for="step in item.flow" :key="step.title" :class="{ done: step.done, current: step.current }">
                <b></b>
                <span>{{ step.title }}</span>
              </i>
            </div>
          </article>
        </section>

        <section class="calendar-card">
          <div class="panel-head">
            <strong>本周不可约时段</strong>
            <span>请假、培训、临时占用统一展示</span>
          </div>
          <div class="week-grid">
            <div v-for="day in weekDays" :key="day.date" class="day-card">
              <strong>{{ day.name }}</strong>
              <span>{{ day.date }}</span>
              <p v-for="block in day.blocks" :key="block.text" :class="block.tone">{{ block.text }}</p>
            </div>
          </div>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="profile-head">
            <img :src="selected.avatar" :alt="selected.staff" />
            <div>
              <span>当前申请</span>
              <h2>{{ selected.staff }}</h2>
              <p>{{ selected.no }} · {{ selected.type }}</p>
            </div>
          </div>
          <div class="time-box">
            <strong>{{ selected.period }}</strong>
            <span>{{ selected.status }} · {{ selected.impact }}</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>影响预约</strong>
            <span>需处理</span>
          </div>
          <div class="appointment-list">
            <p v-for="item in selected.appointments" :key="item.no" :class="{ warn: item.warn }">
              <strong>{{ item.no }} · {{ item.customer }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>审批与改派建议</strong>
            <span>系统辅助</span>
          </div>
          <div class="suggest-list">
            <p v-for="item in selected.suggestions" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>闭环处理</span>
          </div>
          <div class="action-list">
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

interface LeaveItem {
  no: string
  staff: string
  role: string
  avatar: string
  type: string
  period: string
  status: string
  statusType: TagType
  impact: string
  impactType: TagType
  reason: string
  meta: Array<{ label: string; value: string }>
  flow: Array<{ title: string; done: boolean; current?: boolean }>
  appointments: Array<{ no: string; customer: string; text: string; warn?: boolean }>
  suggestions: Array<{ title: string; text: string }>
}

const summary = [
  { label: '本周请假', value: '18', hint: '已通过 11 / 待审批 7', tone: 'blue' },
  { label: '影响预约', value: '26', hint: '需改派 9 单', tone: 'orange' },
  { label: '已改派', value: '17', hint: '客户已通知 14 单', tone: 'green' },
  { label: '高风险冲突', value: '2', hint: '需主管确认', tone: 'red' },
]

const leaves: LeaveItem[] = [
  {
    no: 'LV202606230001',
    staff: '张晓丽',
    role: '产后恢复调理师',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '培训占用',
    period: '06/25 09:00-17:00',
    status: '需改派',
    statusType: 'warning',
    impact: '影响4单',
    impactType: 'warning',
    reason: '总部产后恢复标准流程培训，全天不可预约。',
    meta: [
      { label: '申请人', value: '张晓丽' },
      { label: '审批人', value: '门店负责人' },
      { label: '影响班次', value: '早班' },
      { label: '提交时间', value: '今日 09:12' },
    ],
    flow: [
      { title: '提交申请', done: true },
      { title: '影响评估', done: true },
      { title: '预约改派', done: false, current: true },
      { title: '客户通知', done: false },
      { title: '审批通过', done: false },
    ],
    appointments: [
      { no: 'AP202606250001', customer: '李女士', text: '产后恢复调理，可改派陈婷婷或调整到06/26。', warn: true },
      { no: 'AP202606250006', customer: '周女士', text: '服务前复评，可调整到下午由健康顾问协助。' },
      { no: 'AP202606250009', customer: '赵女士', text: '高风险确认客户，需主管确认后改派。', warn: true },
    ],
    suggestions: [
      { title: '优先改派', text: '李女士套餐服务不可延误，建议改派同资质员工。' },
      { title: '客户通知', text: '改派或改期后自动发送微信通知，并写入客户时间轴。' },
      { title: '审批建议', text: '预约改派完成后再批准请假，避免服务断档。' },
    ],
  },
  {
    no: 'LV202606230002',
    staff: '王敏',
    role: '上门服务',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '事假',
    period: '06/24 13:00-18:00',
    status: '待审批',
    statusType: 'info',
    impact: '影响2单',
    impactType: 'warning',
    reason: '个人事务，下午不可执行上门服务。',
    meta: [
      { label: '申请人', value: '王敏' },
      { label: '审批人', value: '运营主管' },
      { label: '影响班次', value: '上门下午班' },
      { label: '提交时间', value: '今日 10:30' },
    ],
    flow: [
      { title: '提交申请', done: true },
      { title: '影响评估', done: true },
      { title: '预约改派', done: false, current: true },
      { title: '客户通知', done: false },
      { title: '审批通过', done: false },
    ],
    appointments: [
      { no: 'HS202606240003', customer: '陈女士', text: '上门产后回访，建议改派同区域服务人员。', warn: true },
      { no: 'HS202606240006', customer: '刘女士', text: '睡眠改善回访，可调整到06/25上午。' },
    ],
    suggestions: [
      { title: '路线影响', text: '改派后需重新计算上门路线和预计到达时间。' },
      { title: '物料交接', text: '上门物料包需要同步交接给新服务人员。' },
      { title: '审批建议', text: '客户确认改期后再通过请假。' },
    ],
  },
]

const selected = ref<LeaveItem>(leaves[0])

const weekDays = [
  { name: '周一', date: '06/22', blocks: [{ text: '陈婷婷 13:00-21:00 晚班', tone: 'normal' }] },
  { name: '周二', date: '06/23', blocks: [{ text: '王敏 16:00后临时不可约', tone: 'warn' }] },
  { name: '周三', date: '06/24', blocks: [{ text: '王敏 13:00-18:00 事假', tone: 'warn' }] },
  { name: '周四', date: '06/25', blocks: [{ text: '张晓丽 全天培训', tone: 'danger' }] },
  { name: '周五', date: '06/26', blocks: [{ text: '李佳 09:00-12:00 复训', tone: 'normal' }] },
  { name: '周六', date: '06/27', blocks: [{ text: '周末高峰，暂不建议请假', tone: 'warn' }] },
  { name: '周日', date: '06/28', blocks: [{ text: '张晓丽 排休', tone: 'normal' }] },
]

const actions = ['通过申请', '驳回申请', '批量改派预约', '发送客户通知']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.leave-page { display: grid; gap: 18px; min-width: 1280px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 880px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.toolbar-card {
  display: grid; grid-template-columns: minmax(300px,1.6fr) 150px 150px 260px auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .leave-list article, .calendar-card, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.leave-layout { display: grid; grid-template-columns: minmax(0,1fr) 370px; gap: 16px; align-items: start; }
.leave-main, .detail-panel, .leave-list { display: grid; gap: 16px; }
.leave-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.leave-list article.active, .leave-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.leave-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.staff-cell { display: flex; align-items: center; gap: 12px; }
.staff-cell img, .profile-head img { border-radius: 18px; object-fit: cover; }
.staff-cell img { width: 54px; height: 54px; }
.staff-cell span, .panel-head span, .profile-head span { color: #75838f; font-size: 13px; }
.staff-cell h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.tags { display: flex; align-items: flex-start; gap: 8px; }
.leave-list p { color: #637381; line-height: 1.7; }
.meta-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; }
.meta-grid div { padding: 12px; border-radius: 14px; background: #f8faf9; }
.meta-grid span, .meta-grid strong { display: block; }
.meta-grid span { color: #75838f; font-size: 12px; }
.meta-grid strong { margin-top: 6px; color: #172033; }
.impact-flow { display: grid; grid-template-columns: repeat(5,1fr); gap: 8px; margin-top: 14px; padding: 12px; border-radius: 16px; background: #f8faf9; }
.impact-flow i { font-style: normal; color: #74838f; }
.impact-flow b { display: block; width: 12px; height: 12px; margin-bottom: 8px; border-radius: 50%; background: #cbd6d2; }
.impact-flow .done b { background: #18a879; box-shadow: 0 0 0 6px rgba(24,168,121,.12); }
.impact-flow .current b { background: #f2994a; box-shadow: 0 0 0 6px rgba(242,153,74,.13); }
.calendar-card, .detail-card { padding: 20px; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.week-grid { display: grid; grid-template-columns: repeat(7,1fr); gap: 10px; }
.day-card { min-height: 132px; padding: 14px; border-radius: 16px; background: #f8faf9; }
.day-card strong, .day-card span { display: block; }
.day-card strong { color: #172033; }
.day-card span { margin: 4px 0 10px; color: #75838f; font-size: 12px; }
.day-card p { margin: 8px 0 0; padding: 8px; border-radius: 10px; color: #168664; background: #e9f8f2; font-size: 12px; line-height: 1.45; }
.day-card p.warn { color: #9a5b12; background: #fff0cf; }
.day-card p.danger { color: #c2414b; background: #fff0f2; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.profile-head { display: flex; gap: 12px; align-items: center; }
.profile-head img { width: 64px; height: 64px; }
.profile-head h2 { margin: 5px 0; color: #172033; }
.profile-head p { margin: 0; color: #657583; }
.time-box { margin-top: 16px; padding: 18px; border-radius: 16px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.time-box strong, .time-box span { display: block; }
.time-box span { margin-top: 8px; color: rgba(255,255,255,.82); }
.appointment-list, .suggest-list, .action-list { display: grid; gap: 10px; }
.appointment-list p, .suggest-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.appointment-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.appointment-list strong, .appointment-list span, .suggest-list strong, .suggest-list span { display: block; }
.appointment-list strong, .suggest-list strong { margin-bottom: 6px; color: #172033; }
.appointment-list span, .suggest-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
