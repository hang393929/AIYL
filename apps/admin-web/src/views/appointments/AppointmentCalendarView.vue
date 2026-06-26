<template>
  <section class="calendar-page">
    <header class="calendar-hero">
      <div>
        <p class="eyebrow">预约排班 / 预约日历</p>
        <h1>预约日历</h1>
        <p>综合查看门店产能、调理师排班、房间资源、上门服务、客户风险和预约履约状态，帮助前台与运营在同一张日历上完成调度。</p>
      </div>
      <div class="hero-actions">
        <el-button>同步排班</el-button>
        <el-button>批量提醒</el-button>
        <el-button type="primary" @click="notice('已打开新建预约面板')">新建预约</el-button>
      </div>
    </header>

    <section class="calendar-toolbar">
      <el-select model-value="上海静安产后恢复中心" placeholder="选择门店">
        <el-option label="上海静安产后恢复中心" value="上海静安产后恢复中心" />
        <el-option label="杭州西湖健康调理中心" value="杭州西湖健康调理中心" />
        <el-option label="苏州湖东经络调理店" value="苏州湖东经络调理店" />
      </el-select>
      <el-date-picker model-value="2026-06-23" type="date" placeholder="选择日期" />
      <el-segmented :model-value="'day'" :options="['day', 'week', 'month']" />
      <el-input placeholder="搜索客户 / 手机号 / 调理师 / 房间" clearable />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="capacity-row">
      <article v-for="item in capacity" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="calendar-layout">
      <aside class="resource-panel">
        <section class="panel-card">
          <div class="panel-head">
            <strong>资源筛选</strong>
            <span>今日可用</span>
          </div>
          <div class="resource-list">
            <button v-for="item in resources" :key="item.name" :class="item.state">
              <b>{{ item.name }}</b>
              <span>{{ item.role }}</span>
              <em>{{ item.load }}</em>
            </button>
          </div>
        </section>

        <section class="panel-card">
          <div class="panel-head">
            <strong>房间状态</strong>
            <span>实时占用</span>
          </div>
          <div class="room-grid">
            <div v-for="room in rooms" :key="room.name" :class="room.state">
              <strong>{{ room.name }}</strong>
              <span>{{ room.text }}</span>
            </div>
          </div>
        </section>
      </aside>

      <main class="calendar-board">
        <div class="board-head">
          <div>
            <span>2026年06月23日 · 星期二</span>
            <h2>上海静安产后恢复中心预约排班</h2>
          </div>
          <div class="legend">
            <i class="done"></i>已到店
            <i class="waiting"></i>待签到
            <i class="risk"></i>风险确认
            <i class="home"></i>上门服务
          </div>
        </div>

        <section class="schedule-grid">
          <div class="time-col">
            <span v-for="time in times" :key="time">{{ time }}</span>
          </div>
          <div class="staff-col" v-for="staff in staffColumns" :key="staff.name">
            <div class="staff-head">
              <img :src="staff.avatar" :alt="staff.name" />
              <div>
                <strong>{{ staff.name }}</strong>
                <span>{{ staff.role }}</span>
              </div>
            </div>
            <article v-for="item in staff.items" :key="item.title" :class="['booking-card', item.state]" :style="{ top: item.top, height: item.height }">
              <strong>{{ item.time }} {{ item.title }}</strong>
              <span>{{ item.customer }} · {{ item.room }}</span>
              <em>{{ item.note }}</em>
            </article>
          </div>
        </section>
      </main>

      <aside class="insight-panel">
        <section class="panel-card focus">
          <div class="panel-head">
            <strong>调度提醒</strong>
            <span>需优先处理</span>
          </div>
          <div class="alert-list">
            <p v-for="item in alerts" :key="item.title" :class="item.tone">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="panel-card">
          <div class="panel-head">
            <strong>待办动作</strong>
            <span>预约闭环</span>
          </div>
          <div class="action-list">
            <button v-for="item in actions" :key="item" @click="notice(`已处理：${item}`)">{{ item }}</button>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ElMessage } from 'element-plus'

const capacity = [
  { label: '今日预约', value: '42', hint: '待签到 8 / 上门 3', tone: 'blue' },
  { label: '调理师产能', value: '86%', hint: '2人接近满载', tone: 'green' },
  { label: '房间占用', value: '72%', hint: '高峰 14:00-16:00', tone: 'cyan' },
  { label: '风险确认', value: '4', hint: '未确认前限制服务', tone: 'red' },
  { label: '爽约风险', value: '6', hint: '需提前提醒', tone: 'orange' },
]

const resources = [
  { name: '张晓丽', role: '产后恢复调理师', load: '7/8', state: 'busy' },
  { name: '陈婷婷', role: '经络调理师', load: '6/8', state: 'normal' },
  { name: '李佳', role: '孕产服务', load: '4/6', state: 'normal' },
  { name: '王敏', role: '上门服务', load: '3/4', state: 'home' },
]

const rooms = [
  { name: 'A01', text: '09:30-12:00 占用', state: 'busy' },
  { name: 'A02', text: '可预约', state: 'free' },
  { name: 'B03', text: '14:00后空闲', state: 'soon' },
  { name: 'VIP1', text: '风险客户预留', state: 'risk' },
]

const times = ['09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00']

const staffColumns = [
  {
    name: '张晓丽',
    role: '产后恢复',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=80&h=80&q=80',
    items: [
      { time: '09:30', title: '产后恢复调理', customer: '李女士', room: 'A01', note: '第3/8次 · 已到店', state: 'done', top: '72px', height: '118px' },
      { time: '14:00', title: '服务前复评', customer: '赵女士', room: 'VIP1', note: '高风险确认', state: 'risk', top: '378px', height: '112px' },
    ],
  },
  {
    name: '陈婷婷',
    role: '经络调理',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=80&h=80&q=80',
    items: [
      { time: '10:00', title: '肩颈腰背经络调理', customer: '刘女士', room: 'B03', note: '待签到', state: 'waiting', top: '118px', height: '138px' },
      { time: '15:30', title: '睡眠改善调理', customer: '周女士', room: 'A02', note: '需服务前评估', state: 'waiting', top: '492px', height: '112px' },
    ],
  },
  {
    name: '李佳',
    role: '孕期舒缓',
    avatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=80&h=80&q=80',
    items: [
      { time: '11:00', title: '孕期肩颈舒缓', customer: '王女士', room: 'VIP1', note: '主管复核后服务', state: 'risk', top: '188px', height: '128px' },
    ],
  },
  {
    name: '王敏',
    role: '上门服务',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=80&h=80&q=80',
    items: [
      { time: '13:30', title: '上门产后回访', customer: '陈女士', room: '浦东新区', note: '路线已规划', state: 'home', top: '342px', height: '126px' },
    ],
  },
]

const alerts = [
  { title: '高风险客户未确认', text: '赵女士 14:00 预约需专业人员确认后才能开始服务。', tone: 'risk' },
  { title: '房间高峰冲突', text: '14:00-16:00 VIP1 与 A01 接近满负荷，建议提前调整。', tone: 'warn' },
  { title: '爽约风险提醒', text: '6位客户超过7天未到店，建议批量发送到店提醒。', tone: 'info' },
]

const actions = ['批量发送到店提醒', '查看风险确认单', '调整房间资源', '生成今日排班表']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.calendar-page { display: grid; gap: 18px; min-width: 1280px; }
.calendar-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background:
    radial-gradient(circle at 84% 16%, rgba(31, 154, 120, .15), transparent 30%),
    linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.calendar-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.calendar-hero p { max-width: 860px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.calendar-toolbar {
  display: grid; grid-template-columns: 220px 180px 210px minmax(280px,1fr) auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.capacity-row { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; }
.capacity-row article, .panel-card, .calendar-board {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.capacity-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.capacity-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.capacity-row .cyan { box-shadow: inset 0 4px 0 #14b8a6, 0 18px 44px rgba(31,45,43,.05); }
.capacity-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.capacity-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.capacity-row span, .capacity-row small { color: #71818d; }
.capacity-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.calendar-layout { display: grid; grid-template-columns: 260px minmax(0,1fr) 300px; gap: 16px; align-items: start; }
.resource-panel, .insight-panel { display: grid; gap: 16px; }
.panel-card { padding: 18px; }
.panel-head, .board-head { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
.panel-head strong, .board-head h2 { color: #172033; }
.panel-head span, .board-head span { color: #75838f; font-size: 13px; }
.board-head h2 { margin: 6px 0 0; font-size: 24px; }
.resource-list { display: grid; gap: 10px; }
.resource-list button {
  display: grid; gap: 5px; padding: 14px; border: 1px solid #e4ece8; border-radius: 14px;
  background: #f8faf9; text-align: left; cursor: pointer;
}
.resource-list b { color: #172033; }
.resource-list span, .resource-list em { color: #71818d; font-style: normal; font-size: 12px; }
.resource-list .busy { border-color: rgba(242,153,74,.35); background: #fffaf2; }
.resource-list .home { border-color: rgba(59,130,246,.28); background: #f3f8ff; }
.room-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
.room-grid div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.room-grid .busy { background: #fff3f1; }
.room-grid .free { background: #eefaf5; }
.room-grid .soon { background: #fffaf2; }
.room-grid .risk { background: #fff0f2; }
.room-grid strong, .room-grid span { display: block; }
.room-grid strong { color: #172033; }
.room-grid span { margin-top: 5px; color: #71818d; font-size: 12px; }
.calendar-board { padding: 20px; overflow: hidden; }
.legend { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; color: #657583; font-size: 13px; }
.legend i { width: 10px; height: 10px; border-radius: 50%; }
.legend .done { background: #18a879; } .legend .waiting { background: #3b82f6; } .legend .risk { background: #ef6b73; } .legend .home { background: #8b5cf6; }
.schedule-grid {
  position: relative; display: grid; grid-template-columns: 62px repeat(4, minmax(170px,1fr));
  min-height: 720px; border: 1px solid #e8efec; border-radius: 18px; overflow: hidden;
  background: repeating-linear-gradient(to bottom, #fff 0 69px, #eef3f0 70px);
}
.time-col { display: grid; grid-template-rows: repeat(10, 70px); padding-top: 62px; background: #f8faf9; border-right: 1px solid #e8efec; }
.time-col span { padding: 0 10px; color: #7a8995; font-size: 12px; }
.staff-col { position: relative; border-right: 1px solid #edf2ef; }
.staff-col:last-child { border-right: 0; }
.staff-head { height: 62px; display: flex; align-items: center; gap: 10px; padding: 10px; background: rgba(248,250,249,.92); border-bottom: 1px solid #e8efec; }
.staff-head img { width: 38px; height: 38px; border-radius: 13px; object-fit: cover; }
.staff-head strong, .staff-head span { display: block; }
.staff-head strong { color: #172033; }
.staff-head span { color: #71818d; font-size: 12px; }
.booking-card {
  position: absolute; left: 10px; right: 10px; padding: 12px; border-radius: 14px;
  color: #fff; background: linear-gradient(135deg, #3b82f6, #60a5fa);
  box-shadow: 0 14px 28px rgba(31,45,43,.16);
}
.booking-card.done { background: linear-gradient(135deg, #12936d, #4fc49e); }
.booking-card.risk { background: linear-gradient(135deg, #d94b58, #f0848b); }
.booking-card.home { background: linear-gradient(135deg, #6d55d9, #9b8cf0); }
.booking-card strong, .booking-card span, .booking-card em { display: block; }
.booking-card strong { font-size: 14px; }
.booking-card span { margin: 7px 0; color: rgba(255,255,255,.88); font-size: 12px; }
.booking-card em { color: rgba(255,255,255,.78); font-size: 12px; font-style: normal; }
.alert-list, .action-list { display: grid; gap: 10px; }
.alert-list p { margin: 0; padding: 14px; border-left: 4px solid #3b82f6; border-radius: 14px; background: #f8faf9; }
.alert-list p.risk { border-left-color: #ef6b73; background: #fff5f5; }
.alert-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.alert-list strong, .alert-list span { display: block; }
.alert-list strong { margin-bottom: 6px; color: #172033; }
.alert-list span { color: #657583; line-height: 1.55; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
