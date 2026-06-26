<template>
  <section class="room-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">预约排班 / 房间资源</p>
        <h1>房间资源</h1>
        <p>统一管理调理室、VIP房、评估室和上门物料间的占用、清洁、维护、设备配置和可预约范围，避免预约冲突和服务资源错配。</p>
      </div>
      <div class="hero-actions">
        <el-button>批量维护</el-button>
        <el-button>同步预约</el-button>
        <el-button type="primary" @click="notice('已新建房间资源')">新建房间</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-select model-value="上海静安产后恢复中心" placeholder="选择门店">
        <el-option label="上海静安产后恢复中心" value="上海静安产后恢复中心" />
        <el-option label="杭州西湖健康调理中心" value="杭州西湖健康调理中心" />
      </el-select>
      <el-date-picker model-value="2026-06-23" type="date" placeholder="选择日期" />
      <el-select placeholder="房间类型" clearable>
        <el-option label="调理室" value="therapy" />
        <el-option label="VIP房" value="vip" />
        <el-option label="评估室" value="assessment" />
      </el-select>
      <el-input placeholder="搜索房间编号 / 设备 / 服务项目" clearable />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="room-layout">
      <main class="room-main">
        <section class="room-grid">
          <article v-for="room in rooms" :key="room.code" :class="['room-card', room.state, { active: selected.code === room.code }]" @click="selected = room">
            <div class="room-head">
              <div>
                <span>{{ room.code }}</span>
                <h2>{{ room.name }}</h2>
              </div>
              <el-tag :type="room.tagType">{{ room.status }}</el-tag>
            </div>
            <p>{{ room.desc }}</p>
            <div class="room-meta">
              <div v-for="item in room.meta" :key="item.label">
                <span>{{ item.label }}</span>
                <strong>{{ item.value }}</strong>
              </div>
            </div>
            <div class="time-line">
              <i v-for="slot in room.slots" :key="slot.time" :class="slot.state">
                <b>{{ slot.time }}</b>
                <span>{{ slot.text }}</span>
              </i>
            </div>
          </article>
        </section>

        <section class="plan-board">
          <div class="panel-head">
            <strong>今日房间占用时间轴</strong>
            <span>预约、清洁、维护统一展示</span>
          </div>
          <div class="timeline-board">
            <div class="time-labels">
              <span v-for="time in times" :key="time">{{ time }}</span>
            </div>
            <div class="room-line" v-for="line in roomLines" :key="line.name">
              <strong>{{ line.name }}</strong>
              <div>
                <i v-for="item in line.items" :key="item.text" :class="item.state" :style="{ left: item.left, width: item.width }">{{ item.text }}</i>
              </div>
            </div>
          </div>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前房间</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.code }} · {{ selected.type }}</p>
            </div>
            <el-tag :type="selected.tagType">{{ selected.status }}</el-tag>
          </div>
          <div class="usage-box">
            <strong>{{ selected.usage }}</strong>
            <span>今日占用率</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>设备与服务范围</strong>
            <span>预约匹配</span>
          </div>
          <div class="device-list">
            <p v-for="item in selected.devices" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>资源预警</strong>
            <span>需处理</span>
          </div>
          <div class="warning-list">
            <p v-for="item in selected.warnings" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>资源维护</span>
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

interface RoomItem {
  code: string
  name: string
  type: string
  status: string
  tagType: TagType
  state: string
  desc: string
  usage: string
  meta: Array<{ label: string; value: string }>
  slots: Array<{ time: string; text: string; state: string }>
  devices: Array<{ title: string; text: string }>
  warnings: Array<{ title: string; text: string; warn?: boolean }>
}

const summary = [
  { label: '房间总数', value: '18', hint: '调理室 12 / VIP 3', tone: 'blue' },
  { label: '当前占用', value: '72%', hint: '14:00后高峰', tone: 'green' },
  { label: '清洁待确认', value: '4', hint: '影响下一场预约', tone: 'orange' },
  { label: '维护中', value: '2', hint: '不可预约', tone: 'red' },
]

const rooms: RoomItem[] = [
  {
    code: 'A01',
    name: '产后调理室 A01',
    type: '调理室',
    status: '使用中',
    tagType: 'success',
    state: 'busy',
    desc: '适用于产后恢复、服务前后评估和基础调理项目。',
    usage: '86%',
    meta: [
      { label: '今日预约', value: '7场' },
      { label: '当前服务', value: '李女士' },
      { label: '清洁间隔', value: '15分钟' },
      { label: '可用项目', value: '6项' },
    ],
    slots: [
      { time: '09:30', text: '已占用', state: 'busy' },
      { time: '11:00', text: '清洁', state: 'clean' },
      { time: '14:00', text: '已预约', state: 'busy' },
      { time: '16:00', text: '可约', state: 'free' },
    ],
    devices: [
      { title: '基础设备', text: '调理床、护理灯、隐私帘、消毒柜。' },
      { title: '适用项目', text: '产后恢复、睡眠改善、服务前后评估。' },
      { title: '限制规则', text: '清洁未确认时，不允许创建下一场预约。' },
    ],
    warnings: [
      { title: '高占用提醒', text: '今日占用率86%，建议高峰期优先分配A02。', warn: true },
      { title: '清洁校验', text: '11:00清洁完成后需前台确认。' },
    ],
  },
  {
    code: 'VIP1',
    name: 'VIP独立调理室',
    type: 'VIP房',
    status: '风险预留',
    tagType: 'warning',
    state: 'risk',
    desc: '适用于孕期服务、高风险确认客户和隐私要求较高客户。',
    usage: '64%',
    meta: [
      { label: '今日预约', value: '4场' },
      { label: '当前服务', value: '待确认' },
      { label: '清洁间隔', value: '20分钟' },
      { label: '可用项目', value: '4项' },
    ],
    slots: [
      { time: '10:00', text: '可约', state: 'free' },
      { time: '11:00', text: '孕期服务', state: 'risk' },
      { time: '14:00', text: '风险确认', state: 'risk' },
      { time: '17:00', text: '可约', state: 'free' },
    ],
    devices: [
      { title: '基础设备', text: '独立调理床、空气净化、低敏耗材柜。' },
      { title: '适用项目', text: '孕期肩颈舒缓、产后恢复、高风险人工确认。' },
      { title: '限制规则', text: '风险客户服务前必须完成专业人员确认。' },
    ],
    warnings: [
      { title: '风险预留', text: '14:00客户未完成风险确认，不建议改派普通房间。', warn: true },
      { title: '隐私要求', text: '客户授权范围需在服务前确认。' },
    ],
  },
  {
    code: 'B03',
    name: '经络调理室 B03',
    type: '调理室',
    status: '可预约',
    tagType: 'success',
    state: 'free',
    desc: '适用于肩颈腰背、经络调理和睡眠改善类服务。',
    usage: '58%',
    meta: [
      { label: '今日预约', value: '5场' },
      { label: '当前服务', value: '空闲' },
      { label: '清洁间隔', value: '15分钟' },
      { label: '可用项目', value: '5项' },
    ],
    slots: [
      { time: '09:30', text: '可约', state: 'free' },
      { time: '10:30', text: '已预约', state: 'busy' },
      { time: '13:00', text: '可约', state: 'free' },
      { time: '15:30', text: '已预约', state: 'busy' },
    ],
    devices: [
      { title: '基础设备', text: '经络调理床、热敷设备、服务前后评估屏。' },
      { title: '适用项目', text: '肩颈腰背经络调理、睡眠改善调理。' },
      { title: '限制规则', text: '仅允许具备经络调理资质的员工预约。' },
    ],
    warnings: [
      { title: '资质匹配', text: '预约时需校验调理师经络调理资质。' },
    ],
  },
]

const selected = ref<RoomItem>(rooms[0])

const times = ['09:00', '11:00', '13:00', '15:00', '17:00', '19:00']
const roomLines = [
  { name: 'A01', items: [{ text: '李女士 产后恢复', state: 'busy', left: '8%', width: '26%' }, { text: '清洁', state: 'clean', left: '36%', width: '10%' }, { text: '赵女士 复评', state: 'risk', left: '58%', width: '24%' }] },
  { name: 'VIP1', items: [{ text: '王女士 孕期服务', state: 'risk', left: '25%', width: '22%' }, { text: '风险预留', state: 'risk', left: '58%', width: '20%' }] },
  { name: 'B03', items: [{ text: '刘女士 经络调理', state: 'busy', left: '22%', width: '24%' }, { text: '周女士 睡眠改善', state: 'busy', left: '70%', width: '20%' }] },
]

const actions = ['设置不可约', '安排清洁确认', '查看占用预约', '编辑设备配置']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.room-page { display: grid; gap: 18px; min-width: 1280px; }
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
  display: grid; grid-template-columns: 240px 180px 160px minmax(260px,1fr) auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .room-card, .plan-board, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.room-layout { display: grid; grid-template-columns: minmax(0,1fr) 360px; gap: 16px; align-items: start; }
.room-main, .detail-panel { display: grid; gap: 16px; }
.room-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
.room-card { padding: 18px; cursor: pointer; transition: .18s ease; }
.room-card.active, .room-card:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.room-card.risk { background: linear-gradient(135deg,#fff,#fffaf2); }
.room-card.free { background: linear-gradient(135deg,#fff,#f3fbf7); }
.room-head, .panel-head, .detail-head { display: flex; justify-content: space-between; gap: 12px; }
.room-head span, .panel-head span, .detail-head span { color: #75838f; font-size: 13px; }
.room-head h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.room-card p, .detail-head p { color: #637381; line-height: 1.7; }
.room-meta { display: grid; grid-template-columns: repeat(2,1fr); gap: 10px; }
.room-meta div, .scope-list div { padding: 12px; border-radius: 14px; background: #f8faf9; }
.room-meta span, .room-meta strong { display: block; }
.room-meta span { color: #75838f; font-size: 12px; }
.room-meta strong { margin-top: 6px; color: #172033; }
.time-line { display: grid; grid-template-columns: repeat(4,1fr); gap: 8px; margin-top: 14px; }
.time-line i { padding: 10px; border-radius: 12px; background: #eefaf5; font-style: normal; }
.time-line i.busy { background: #eff6ff; }
.time-line i.clean { background: #fffaf2; }
.time-line i.risk { background: #fff1f2; }
.time-line b, .time-line span { display: block; }
.time-line b { color: #172033; }
.time-line span { margin-top: 4px; color: #657583; font-size: 12px; }
.plan-board, .detail-card { padding: 20px; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.timeline-board { display: grid; gap: 12px; }
.time-labels { display: grid; grid-template-columns: 80px repeat(6, 1fr); color: #75838f; font-size: 12px; }
.time-labels::before { content: ''; }
.room-line { display: grid; grid-template-columns: 80px 1fr; gap: 12px; align-items: center; }
.room-line strong { color: #172033; }
.room-line > div { position: relative; height: 44px; border-radius: 14px; background: repeating-linear-gradient(90deg,#f8faf9 0 16.5%,#eef3f0 16.7%); }
.room-line i { position: absolute; top: 7px; bottom: 7px; display: grid; place-items: center; border-radius: 999px; color: #fff; background: #3b82f6; font-size: 12px; font-style: normal; }
.room-line i.clean { color: #8a5a00; background: #ffe7b7; }
.room-line i.risk { background: #ef6b73; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.usage-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.usage-box strong { font-size: 42px; }
.usage-box span { color: rgba(255,255,255,.82); }
.device-list, .warning-list, .action-list { display: grid; gap: 10px; }
.device-list p, .warning-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.warning-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.device-list strong, .device-list span, .warning-list strong, .warning-list span { display: block; }
.device-list strong, .warning-list strong { margin-bottom: 6px; color: #172033; }
.device-list span, .warning-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
