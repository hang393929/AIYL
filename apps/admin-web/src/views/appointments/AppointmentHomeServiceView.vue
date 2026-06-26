<template>
  <section class="home-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">预约排班 / 上门服务</p>
        <h1>上门服务</h1>
        <p>统一调度上门服务订单、路线、人员、物料、客户地址授权和到达确认。上门服务需要更严格的时间、隐私、安全和服务记录闭环。</p>
      </div>
      <div class="hero-actions">
        <el-button>路线优化</el-button>
        <el-button>批量提醒</el-button>
        <el-button type="primary" @click="notice('已创建上门服务单')">新建上门单</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索客户 / 手机号 / 上门单号 / 服务人员" clearable />
      <el-select placeholder="上门状态" clearable>
        <el-option label="待出发" value="ready" />
        <el-option label="路途中" value="onway" />
        <el-option label="服务中" value="serving" />
        <el-option label="已完成" value="done" />
      </el-select>
      <el-select placeholder="服务区域" clearable>
        <el-option label="静安 / 黄浦" value="city" />
        <el-option label="浦东新区" value="pudong" />
        <el-option label="西湖区" value="xihu" />
      </el-select>
      <el-date-picker type="date" placeholder="上门日期" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="home-layout">
      <main class="home-main">
        <section class="route-board">
          <div class="board-head">
            <div>
              <span>今日路线</span>
              <h2>上门服务调度地图</h2>
            </div>
            <el-tag type="success">路线已优化</el-tag>
          </div>
          <div class="map-stage">
            <div v-for="pin in pins" :key="pin.name" :class="['map-pin', pin.state]" :style="{ left: pin.left, top: pin.top }">
              <b>{{ pin.index }}</b>
              <span>{{ pin.name }}</span>
            </div>
            <i class="route-line one"></i>
            <i class="route-line two"></i>
            <i class="route-line three"></i>
          </div>
        </section>

        <section class="order-list">
          <article v-for="order in orders" :key="order.no" :class="{ active: selected.no === order.no }" @click="selected = order">
            <div class="order-head">
              <div>
                <span>{{ order.no }} · {{ order.area }}</span>
                <h2>{{ order.customer }} · {{ order.project }}</h2>
              </div>
              <el-tag :type="order.statusType">{{ order.status }}</el-tag>
            </div>
            <p>{{ order.address }}</p>
            <div class="order-meta">
              <div v-for="item in order.meta" :key="item.label">
                <span>{{ item.label }}</span>
                <strong>{{ item.value }}</strong>
              </div>
            </div>
            <div class="progress-line">
              <i v-for="step in order.steps" :key="step.title" :class="{ done: step.done, current: step.current }">
                <b></b>
                <span>{{ step.title }}</span>
              </i>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="profile-head">
            <img :src="selected.avatar" :alt="selected.customer" />
            <div>
              <span>当前上门单</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.project }}</p>
            </div>
          </div>
          <div class="time-box">
            <strong>{{ selected.time }}</strong>
            <span>{{ selected.address }}</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>上门前检查</strong>
            <span>出发前必检</span>
          </div>
          <div class="check-list">
            <p v-for="item in selected.checks" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>物料包</strong>
            <span>服务配置</span>
          </div>
          <div class="kit-grid">
            <div v-for="item in selected.kit" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>现场闭环</span>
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

interface HomeOrder {
  no: string
  customer: string
  avatar: string
  project: string
  area: string
  address: string
  time: string
  status: string
  statusType: TagType
  meta: Array<{ label: string; value: string }>
  steps: Array<{ title: string; done: boolean; current?: boolean }>
  checks: Array<{ title: string; text: string; warn?: boolean }>
  kit: Array<{ label: string; value: string }>
}

const summary = [
  { label: '今日上门单', value: '12', hint: '待出发 4 / 服务中 3', tone: 'blue' },
  { label: '准时率', value: '94%', hint: '较上周 +3%', tone: 'green' },
  { label: '路线冲突', value: '2', hint: '需调整顺序', tone: 'orange' },
  { label: '风险确认', value: '1', hint: '出发前复核', tone: 'red' },
]

const pins = [
  { index: '总', name: '门店', left: '14%', top: '54%', state: 'store' },
  { index: '1', name: '陈女士', left: '36%', top: '28%', state: 'done' },
  { index: '2', name: '周女士', left: '58%', top: '42%', state: 'current' },
  { index: '3', name: '赵女士', left: '75%', top: '66%', state: 'risk' },
]

const orders: HomeOrder[] = [
  {
    no: 'HS202606230001',
    customer: '陈女士',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    project: '上门产后回访',
    area: '浦东新区',
    address: '浦东新区世纪大道附近 · 已授权显示',
    time: '今日 13:30-15:00',
    status: '路途中',
    statusType: 'info',
    meta: [
      { label: '服务人员', value: '王敏' },
      { label: '预计路程', value: '32分钟' },
      { label: '物料包', value: '基础回访包' },
      { label: '客户确认', value: '已确认' },
    ],
    steps: [
      { title: '客户确认', done: true },
      { title: '物料领取', done: true },
      { title: '已出发', done: true, current: true },
      { title: '到达签到', done: false },
      { title: '服务记录', done: false },
    ],
    checks: [
      { title: '地址授权', text: '客户已授权本次上门地址展示。' },
      { title: '服务边界', text: '本次为产后回访和生活方式建议，不涉及医疗诊断。' },
      { title: '物料确认', text: '基础回访包已领取。' },
    ],
    kit: [
      { label: '基础耗材', value: '已领取' },
      { label: '回访问卷', value: '已同步' },
      { label: '隐私协议', value: '有效' },
      { label: '记录模板', value: '上门版' },
    ],
  },
  {
    no: 'HS202606230002',
    customer: '赵女士',
    avatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80',
    project: '上门睡眠改善回访',
    area: '静安区',
    address: '静安区南京西路附近 · 待二次确认',
    time: '今日 16:00-17:00',
    status: '待出发',
    statusType: 'warning',
    meta: [
      { label: '服务人员', value: '王敏' },
      { label: '预计路程', value: '18分钟' },
      { label: '物料包', value: '睡眠回访包' },
      { label: '客户确认', value: '待回复' },
    ],
    steps: [
      { title: '客户确认', done: false, current: true },
      { title: '物料领取', done: false },
      { title: '已出发', done: false },
      { title: '到达签到', done: false },
      { title: '服务记录', done: false },
    ],
    checks: [
      { title: '客户确认', text: '客户尚未回复上门时间，出发前需电话确认。', warn: true },
      { title: '风险提示', text: '如客户反馈明显不适，建议咨询专业医疗机构。', warn: true },
      { title: '物料确认', text: '睡眠回访包待领取。' },
    ],
    kit: [
      { label: '基础耗材', value: '待领取' },
      { label: '睡眠问卷', value: '已同步' },
      { label: '隐私协议', value: '有效' },
      { label: '记录模板', value: '回访版' },
    ],
  },
]

const selected = ref<HomeOrder>(orders[0])
const actions = ['电话确认客户', '标记已出发', '到达签到', '填写上门记录']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.home-page { display: grid; gap: 18px; min-width: 1280px; }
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
  display: grid; grid-template-columns: minmax(300px,1.5fr) 160px 160px 180px auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .route-board, .order-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.home-layout { display: grid; grid-template-columns: minmax(0,1fr) 360px; gap: 16px; align-items: start; }
.home-main, .detail-panel { display: grid; gap: 16px; }
.route-board, .detail-card { padding: 20px; }
.board-head, .panel-head, .order-head { display: flex; justify-content: space-between; gap: 12px; }
.board-head span, .panel-head span, .order-head span { color: #75838f; font-size: 13px; }
.board-head h2, .order-head h2 { margin: 6px 0 0; color: #172033; font-size: 24px; }
.map-stage {
  position: relative; height: 360px; margin-top: 16px; border-radius: 22px; overflow: hidden;
  background:
    radial-gradient(circle at 20% 30%, rgba(24,168,121,.16), transparent 18%),
    radial-gradient(circle at 75% 65%, rgba(59,130,246,.14), transparent 22%),
    linear-gradient(135deg,#f5fbf8,#eef6f3);
}
.map-stage::before {
  content: ''; position: absolute; inset: 26px; border: 1px dashed rgba(31,154,120,.25); border-radius: 28px;
}
.map-pin { position: absolute; z-index: 2; display: flex; align-items: center; gap: 8px; padding: 8px 10px; border-radius: 999px; background: #fff; box-shadow: 0 12px 28px rgba(31,45,43,.16); }
.map-pin b { display: grid; place-items: center; width: 26px; height: 26px; border-radius: 50%; color: #fff; background: #18a879; }
.map-pin.current b { background: #3b82f6; }
.map-pin.risk b { background: #ef6b73; }
.map-pin.store b { background: #172033; }
.map-pin span { color: #172033; font-weight: 700; }
.route-line { position: absolute; height: 4px; border-radius: 999px; background: linear-gradient(90deg,#18a879,#3b82f6); opacity: .45; transform-origin: left center; }
.route-line.one { left: 22%; top: 56%; width: 170px; transform: rotate(-24deg); }
.route-line.two { left: 42%; top: 36%; width: 150px; transform: rotate(18deg); }
.route-line.three { left: 62%; top: 48%; width: 150px; transform: rotate(30deg); }
.order-list { display: grid; gap: 12px; }
.order-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.order-list article.active, .order-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.order-list p { margin: 12px 0; color: #637381; }
.order-meta { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; }
.order-meta div, .kit-grid div { padding: 12px; border-radius: 14px; background: #f8faf9; }
.order-meta span, .order-meta strong, .kit-grid span, .kit-grid strong { display: block; }
.order-meta span, .kit-grid span { color: #75838f; font-size: 12px; }
.order-meta strong, .kit-grid strong { margin-top: 6px; color: #172033; }
.progress-line { display: grid; grid-template-columns: repeat(5,1fr); gap: 8px; margin-top: 14px; padding: 12px; border-radius: 16px; background: #f8faf9; }
.progress-line i { font-style: normal; color: #74838f; }
.progress-line b { display: block; width: 12px; height: 12px; margin-bottom: 8px; border-radius: 50%; background: #cbd6d2; }
.progress-line .done b { background: #18a879; box-shadow: 0 0 0 6px rgba(24,168,121,.12); }
.progress-line .current b { background: #3b82f6; box-shadow: 0 0 0 6px rgba(59,130,246,.13); }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.profile-head { display: flex; gap: 12px; align-items: center; }
.profile-head img { width: 64px; height: 64px; border-radius: 18px; object-fit: cover; }
.profile-head span { color: #75838f; font-size: 13px; }
.profile-head h2 { margin: 5px 0; color: #172033; }
.profile-head p { margin: 0; color: #657583; }
.time-box { margin-top: 16px; padding: 18px; border-radius: 16px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.time-box strong, .time-box span { display: block; }
.time-box span { margin-top: 8px; color: rgba(255,255,255,.82); line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.check-list, .kit-grid, .action-list { display: grid; gap: 10px; }
.kit-grid { grid-template-columns: repeat(2,1fr); }
.check-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.check-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.check-list strong, .check-list span { display: block; }
.check-list strong { margin-bottom: 6px; color: #172033; }
.check-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
