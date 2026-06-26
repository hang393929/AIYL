<template>
  <section class="schedule-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">预约排班 / 员工排班</p>
        <h1>员工排班</h1>
        <p>统一管理调理师、顾问、前台和上门人员的班次、可预约时段、资质匹配、请假占用和产能负荷，避免预约冲突和高风险服务错配。</p>
      </div>
      <div class="hero-actions">
        <el-button>导入班表</el-button>
        <el-button>复制上周</el-button>
        <el-button type="primary" @click="notice('已保存本周排班')">保存排班</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-select model-value="上海静安产后恢复中心" placeholder="选择门店">
        <el-option label="上海静安产后恢复中心" value="上海静安产后恢复中心" />
        <el-option label="杭州西湖健康调理中心" value="杭州西湖健康调理中心" />
      </el-select>
      <el-date-picker model-value="2026-06-23" type="week" format="YYYY 第 ww 周" placeholder="选择周" />
      <el-select placeholder="员工角色" clearable>
        <el-option label="调理师" value="therapist" />
        <el-option label="健康顾问" value="advisor" />
        <el-option label="上门服务" value="home" />
      </el-select>
      <el-input placeholder="搜索员工姓名 / 资质 / 班次" clearable />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="schedule-layout">
      <aside class="staff-panel">
        <section class="panel-card">
          <div class="panel-head">
            <strong>员工列表</strong>
            <span>点击查看班次</span>
          </div>
          <button v-for="staff in staffList" :key="staff.name" :class="{ active: selected.name === staff.name }" @click="selected = staff">
            <img :src="staff.avatar" :alt="staff.name" />
            <span>
              <strong>{{ staff.name }}</strong>
              <em>{{ staff.role }} · {{ staff.skill }}</em>
            </span>
            <b>{{ staff.load }}</b>
          </button>
        </section>
      </aside>

      <main class="week-board">
        <div class="board-head">
          <div>
            <span>2026-06-22 至 2026-06-28</span>
            <h2>本周员工班表</h2>
          </div>
          <div class="legend">
            <i class="morning"></i>早班
            <i class="middle"></i>中班
            <i class="night"></i>晚班
            <i class="leave"></i>请假/不可约
          </div>
        </div>

        <section class="shift-grid">
          <div class="day-head" v-for="day in days" :key="day.date">
            <strong>{{ day.name }}</strong>
            <span>{{ day.date }}</span>
          </div>
          <article v-for="shift in selected.shifts" :key="shift.day" :class="['shift-card', shift.type]">
            <div>
              <strong>{{ shift.title }}</strong>
              <span>{{ shift.time }}</span>
            </div>
            <em>{{ shift.note }}</em>
            <small>{{ shift.capacity }}</small>
          </article>
        </section>

        <section class="rule-grid">
          <article v-for="rule in rules" :key="rule.title" :class="rule.tone">
            <strong>{{ rule.title }}</strong>
            <p>{{ rule.text }}</p>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="panel-card focus">
          <div class="profile-head">
            <img :src="selected.avatar" :alt="selected.name" />
            <div>
              <span>当前员工</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.role }} · {{ selected.skill }}</p>
            </div>
          </div>
          <div class="profile-kpis">
            <div v-for="item in selected.kpis" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
        </section>

        <section class="panel-card">
          <div class="panel-head">
            <strong>资质与限制</strong>
            <span>预约匹配</span>
          </div>
          <div class="check-list">
            <p v-for="item in selected.checks" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="panel-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>排班维护</span>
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

interface StaffItem {
  name: string
  role: string
  skill: string
  avatar: string
  load: string
  kpis: Array<{ label: string; value: string }>
  shifts: Array<{ day: string; title: string; time: string; note: string; capacity: string; type: string }>
  checks: Array<{ title: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '本周排班员工', value: '28', hint: '调理师 18 / 顾问 6', tone: 'blue' },
  { label: '可预约工时', value: '1,248h', hint: '较上周 +6%', tone: 'green' },
  { label: '高负荷员工', value: '3', hint: '超过85%产能', tone: 'orange' },
  { label: '请假占用', value: '7', hint: '需调整预约', tone: 'red' },
]

const days = [
  { name: '周一', date: '06/22' },
  { name: '周二', date: '06/23' },
  { name: '周三', date: '06/24' },
  { name: '周四', date: '06/25' },
  { name: '周五', date: '06/26' },
  { name: '周六', date: '06/27' },
  { name: '周日', date: '06/28' },
]

const staffList: StaffItem[] = [
  {
    name: '张晓丽',
    role: '调理师',
    skill: '产后恢复',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    load: '86%',
    kpis: [
      { label: '本周预约', value: '32' },
      { label: '可用工时', value: '42h' },
      { label: '好评率', value: '98%' },
      { label: '资质项目', value: '6项' },
    ],
    shifts: [
      { day: '1', title: '早班', time: '09:00-17:00', note: 'A01/A02', capacity: '可约7人', type: 'morning' },
      { day: '2', title: '早班', time: '09:00-17:00', note: 'A01', capacity: '可约8人', type: 'morning' },
      { day: '3', title: '中班', time: '11:00-19:00', note: 'VIP1', capacity: '可约6人', type: 'middle' },
      { day: '4', title: '培训', time: '不可预约', note: '总部培训', capacity: '0人', type: 'leave' },
      { day: '5', title: '早班', time: '09:00-17:00', note: 'A02', capacity: '可约8人', type: 'morning' },
      { day: '6', title: '周末班', time: '10:00-18:00', note: 'A01', capacity: '可约7人', type: 'middle' },
      { day: '7', title: '休息', time: '不可预约', note: '排休', capacity: '0人', type: 'leave' },
    ],
    checks: [
      { title: '资质匹配', text: '可执行产后恢复、服务前后评估和套餐核销相关服务。' },
      { title: '负荷提醒', text: '本周负荷86%，建议避免继续追加长时段服务。', warn: true },
      { title: '风险限制', text: '高风险客户需专业审核人员确认后分配。' },
    ],
  },
  {
    name: '陈婷婷',
    role: '调理师',
    skill: '经络调理',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    load: '72%',
    kpis: [
      { label: '本周预约', value: '24' },
      { label: '可用工时', value: '38h' },
      { label: '好评率', value: '96%' },
      { label: '资质项目', value: '5项' },
    ],
    shifts: [
      { day: '1', title: '中班', time: '11:00-19:00', note: 'B03', capacity: '可约6人', type: 'middle' },
      { day: '2', title: '中班', time: '11:00-19:00', note: 'B03', capacity: '可约6人', type: 'middle' },
      { day: '3', title: '早班', time: '09:00-17:00', note: 'A02', capacity: '可约7人', type: 'morning' },
      { day: '4', title: '早班', time: '09:00-17:00', note: 'A01', capacity: '可约7人', type: 'morning' },
      { day: '5', title: '晚班', time: '13:00-21:00', note: 'B03', capacity: '可约6人', type: 'night' },
      { day: '6', title: '休息', time: '不可预约', note: '排休', capacity: '0人', type: 'leave' },
      { day: '7', title: '晚班', time: '13:00-21:00', note: 'B03', capacity: '可约6人', type: 'night' },
    ],
    checks: [
      { title: '资质匹配', text: '可执行经络调理、肩颈腰背、睡眠改善服务。' },
      { title: '服务记录', text: '经络项目必须填写服务前后评估。' },
      { title: '可追加预约', text: '本周仍有适量空余产能。' },
    ],
  },
]

const selected = ref<StaffItem>(staffList[0])

const rules = [
  { title: '班次冲突检查', text: '同一员工同一时间段只能绑定一个服务预约或上门任务。', tone: 'ok' },
  { title: '资质限制', text: '孕期、经络和高风险项目必须匹配对应资质。', tone: 'warn' },
  { title: '高负荷提醒', text: '员工周负荷超过85%时，创建预约前提示运营确认。', tone: 'warn' },
]

const actions = ['新增班次', '设置请假', '复制本周排班', '查看预约占用']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.schedule-page { display: grid; gap: 18px; min-width: 1280px; }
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
  display: grid; grid-template-columns: 240px 190px 170px minmax(260px,1fr) auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .panel-card, .week-board {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.schedule-layout { display: grid; grid-template-columns: 280px minmax(0,1fr) 330px; gap: 16px; align-items: start; }
.staff-panel, .detail-panel { display: grid; gap: 16px; }
.panel-card { padding: 18px; }
.panel-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.panel-head, .board-head { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
.panel-head strong, .board-head h2 { color: #172033; }
.panel-head span, .board-head span { color: #75838f; font-size: 13px; }
.staff-panel button {
  display: grid; grid-template-columns: 44px 1fr auto; align-items: center; gap: 10px; width: 100%;
  margin-bottom: 10px; padding: 12px; border: 1px solid #e4ece8; border-radius: 16px;
  background: #f8faf9; text-align: left; cursor: pointer;
}
.staff-panel button.active { border-color: rgba(31,154,120,.45); background: #eefaf5; }
.staff-panel img, .profile-head img { border-radius: 16px; object-fit: cover; }
.staff-panel img { width: 44px; height: 44px; }
.staff-panel strong, .staff-panel em { display: block; }
.staff-panel strong { color: #172033; }
.staff-panel em { margin-top: 4px; color: #71818d; font-style: normal; font-size: 12px; }
.staff-panel b { color: #168664; }
.week-board { padding: 20px; }
.board-head h2 { margin: 6px 0 0; font-size: 24px; }
.legend { display: flex; flex-wrap: wrap; gap: 10px; color: #657583; font-size: 13px; align-items: center; }
.legend i { width: 10px; height: 10px; border-radius: 50%; }
.legend .morning { background: #18a879; } .legend .middle { background: #3b82f6; } .legend .night { background: #8b5cf6; } .legend .leave { background: #a8b2ba; }
.shift-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 10px; }
.day-head { padding: 12px; border-radius: 14px; background: #f8faf9; text-align: center; }
.day-head strong, .day-head span { display: block; }
.day-head strong { color: #172033; }
.day-head span { margin-top: 4px; color: #71818d; font-size: 12px; }
.shift-card { min-height: 150px; padding: 14px; border-radius: 16px; color: #fff; background: linear-gradient(135deg,#18a879,#62c9aa); }
.shift-card.middle { background: linear-gradient(135deg,#3b82f6,#75a8f8); }
.shift-card.night { background: linear-gradient(135deg,#6d55d9,#9b8cf0); }
.shift-card.leave { color: #536371; background: #eef2f0; }
.shift-card strong, .shift-card span, .shift-card em, .shift-card small { display: block; }
.shift-card span { margin: 8px 0; opacity: .86; }
.shift-card em { font-style: normal; opacity: .82; }
.shift-card small { margin-top: 12px; opacity: .82; }
.rule-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 12px; margin-top: 16px; }
.rule-grid article { padding: 16px; border-left: 4px solid #18a879; border-radius: 16px; background: #f8faf9; }
.rule-grid article.warn { border-left-color: #f2994a; background: #fffaf2; }
.rule-grid strong { color: #172033; }
.rule-grid p { margin: 8px 0 0; color: #657583; line-height: 1.6; }
.profile-head { display: flex; gap: 12px; align-items: center; }
.profile-head img { width: 64px; height: 64px; }
.profile-head span { color: #75838f; font-size: 13px; }
.profile-head h2 { margin: 5px 0; color: #172033; }
.profile-head p { margin: 0; color: #657583; }
.profile-kpis { display: grid; grid-template-columns: repeat(2,1fr); gap: 10px; margin-top: 16px; }
.profile-kpis div { padding: 12px; border-radius: 14px; background: #f8faf9; }
.profile-kpis span, .profile-kpis strong { display: block; }
.profile-kpis span { color: #75838f; font-size: 12px; }
.profile-kpis strong { margin-top: 6px; color: #172033; }
.check-list, .action-list { display: grid; gap: 10px; }
.check-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.check-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.check-list strong, .check-list span { display: block; }
.check-list strong { margin-bottom: 6px; color: #172033; }
.check-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
