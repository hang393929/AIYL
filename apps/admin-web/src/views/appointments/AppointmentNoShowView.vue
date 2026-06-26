<template>
  <section class="noshow-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">预约排班 / 爽约记录</p>
        <h1>爽约记录</h1>
        <p>跟踪客户未到店、临时取消、联系不上和上门失约等情况，联动提醒记录、客户分层、套餐权益、爽约规则和召回任务，降低服务资源浪费。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出记录</el-button>
        <el-button>批量召回</el-button>
        <el-button type="primary" @click="notice('已创建爽约跟进任务')">新建跟进</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索客户 / 手机号 / 预约编号 / 调理师" clearable />
      <el-select placeholder="爽约类型" clearable>
        <el-option label="未到店" value="missing" />
        <el-option label="临时取消" value="cancel" />
        <el-option label="联系不上" value="lost" />
        <el-option label="上门失约" value="home" />
      </el-select>
      <el-select placeholder="处理状态" clearable>
        <el-option label="待跟进" value="pending" />
        <el-option label="已召回" value="recalled" />
        <el-option label="已扣次" value="deducted" />
        <el-option label="已关闭" value="closed" />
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

    <div class="noshow-layout">
      <main class="record-main">
        <section class="record-list">
          <article v-for="item in records" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="record-head">
              <div class="customer-cell">
                <img :src="item.avatar" :alt="item.customer" />
                <div>
                  <span>{{ item.no }} · {{ item.appointmentNo }}</span>
                  <h2>{{ item.customer }} · {{ item.type }}</h2>
                </div>
              </div>
              <div class="tag-stack">
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
                <el-tag :type="item.levelType">{{ item.level }}</el-tag>
              </div>
            </div>

            <p>{{ item.desc }}</p>

            <div class="meta-grid">
              <div v-for="meta in item.meta" :key="meta.label">
                <span>{{ meta.label }}</span>
                <strong>{{ meta.value }}</strong>
              </div>
            </div>

            <div class="remind-flow">
              <i v-for="step in item.flow" :key="step.title" :class="{ done: step.done, current: step.current }">
                <b></b>
                <span>{{ step.title }}</span>
              </i>
            </div>
          </article>
        </section>

        <section class="analysis-card">
          <div class="panel-head">
            <strong>爽约原因分布</strong>
            <span>近30天</span>
          </div>
          <div class="reason-bars">
            <div v-for="item in reasons" :key="item.label">
              <span>{{ item.label }}</span>
              <i><b :style="{ width: item.percent }"></b></i>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="profile-head">
            <img :src="selected.avatar" :alt="selected.customer" />
            <div>
              <span>当前爽约客户</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.appointmentNo }} · {{ selected.project }}</p>
            </div>
          </div>
          <div class="risk-box">
            <strong>{{ selected.score }}</strong>
            <span>爽约风险评分</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>处理规则</strong>
            <span>套餐与费用</span>
          </div>
          <div class="rule-list">
            <p v-for="item in selected.rules" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>召回建议</strong>
            <span>客户运营</span>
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

interface NoShowRecord {
  no: string
  appointmentNo: string
  customer: string
  avatar: string
  type: string
  project: string
  desc: string
  status: string
  statusType: TagType
  level: string
  levelType: TagType
  score: string
  meta: Array<{ label: string; value: string }>
  flow: Array<{ title: string; done: boolean; current?: boolean }>
  rules: Array<{ title: string; text: string; warn?: boolean }>
  suggestions: Array<{ title: string; text: string }>
}

const summary = [
  { label: '本月爽约', value: '86', hint: '较上月 -8%', tone: 'blue' },
  { label: '待跟进', value: '19', hint: '需24小时内处理', tone: 'orange' },
  { label: '成功召回', value: '42', hint: '召回率 48.8%', tone: 'green' },
  { label: '高风险爽约', value: '7', hint: '连续2次以上', tone: 'red' },
]

const records: NoShowRecord[] = [
  {
    no: 'NS202606230001',
    appointmentNo: 'AP202606230002',
    customer: '王女士',
    avatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '未到店',
    project: '孕期肩颈舒缓',
    desc: '预约前2小时微信提醒未回复，预约时间后15分钟仍未到店，电话联系后客户表示临时不便。',
    status: '待跟进',
    statusType: 'warning',
    level: '需关注',
    levelType: 'warning',
    score: '76',
    meta: [
      { label: '预约时间', value: '今日 11:00' },
      { label: '所属门店', value: '杭州西湖店' },
      { label: '调理师', value: '李佳' },
      { label: '历史爽约', value: '2次' },
    ],
    flow: [
      { title: '24h提醒', done: true },
      { title: '2h提醒', done: true },
      { title: '电话确认', done: false, current: true },
      { title: '跟进任务', done: false },
      { title: '重新预约', done: false },
    ],
    rules: [
      { title: '扣次规则', text: '孕期服务未完成客户确认，暂不自动扣减套餐权益。' },
      { title: '提醒记录', text: '微信提醒已发送但未读，需电话确认。', warn: true },
      { title: '再次预约', text: '再次预约前需完成客户确认，避免重复爽约。' },
    ],
    suggestions: [
      { title: '优先电话回访', text: '客户属于孕期服务，建议客服主管当天完成电话确认。' },
      { title: '降低爽约风险', text: '下次预约前增加2小时电话提醒，并保留可替补客户。' },
      { title: '客户关怀', text: '使用关怀话术了解临时取消原因，不做强压式催约。' },
    ],
  },
  {
    no: 'NS202606230002',
    appointmentNo: 'AP202606230008',
    customer: '刘女士',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '临时取消',
    project: '肩颈腰背经络调理',
    desc: '客户预约开始前30分钟取消，房间和调理师已占用，需判断是否按规则扣除预约占用。',
    status: '待判定',
    statusType: 'info',
    level: '中风险',
    levelType: 'danger',
    score: '82',
    meta: [
      { label: '预约时间', value: '今日 15:30' },
      { label: '所属门店', value: '上海静安店' },
      { label: '调理师', value: '陈婷婷' },
      { label: '历史爽约', value: '3次' },
    ],
    flow: [
      { title: '24h提醒', done: true },
      { title: '客户取消', done: true },
      { title: '规则判定', done: false, current: true },
      { title: '权益处理', done: false },
      { title: '召回跟进', done: false },
    ],
    rules: [
      { title: '取消时限', text: '低于2小时取消，需按门店规则进入人工判定。', warn: true },
      { title: '套餐权益', text: '未实际服务，不直接确认核销收入。' },
      { title: '资源损耗', text: '房间与调理师已占用，可记录为资源损耗。' },
    ],
    suggestions: [
      { title: '人工判定', text: '连续爽约客户建议主管复核是否限制在线自助预约。' },
      { title: '替补机制', text: '可从高意向待预约客户中发起临时补位。' },
      { title: '客户分层', text: '标记为爽约风险客户，后续预约增加电话确认。' },
    ],
  },
]

const reasons = [
  { label: '临时有事', value: '32%', percent: '32%' },
  { label: '忘记预约', value: '24%', percent: '24%' },
  { label: '联系不上', value: '18%', percent: '18%' },
  { label: '交通/距离', value: '14%', percent: '14%' },
  { label: '服务顾虑', value: '12%', percent: '12%' },
]

const selected = ref<NoShowRecord>(records[0])
const actions = ['电话跟进', '重新预约', '规则判定', '加入爽约风险']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.noshow-page { display: grid; gap: 18px; min-width: 1280px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 900px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.toolbar-card {
  display: grid; grid-template-columns: minmax(320px,1.6fr) 150px 150px 260px auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .record-list article, .analysis-card, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.noshow-layout { display: grid; grid-template-columns: minmax(0,1fr) 370px; gap: 16px; align-items: start; }
.record-main, .record-list, .detail-panel { display: grid; gap: 16px; }
.record-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.record-list article.active, .record-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.record-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.customer-cell { display: flex; align-items: center; gap: 12px; }
.customer-cell img, .profile-head img { border-radius: 18px; object-fit: cover; }
.customer-cell img { width: 54px; height: 54px; }
.customer-cell span, .panel-head span, .profile-head span { color: #75838f; font-size: 13px; }
.customer-cell h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.tag-stack { display: flex; gap: 8px; align-items: flex-start; }
.record-list p { color: #637381; line-height: 1.7; }
.meta-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; }
.meta-grid div { padding: 12px; border-radius: 14px; background: #f8faf9; }
.meta-grid span, .meta-grid strong { display: block; }
.meta-grid span { color: #75838f; font-size: 12px; }
.meta-grid strong { margin-top: 6px; color: #172033; }
.remind-flow { display: grid; grid-template-columns: repeat(5,1fr); gap: 8px; margin-top: 14px; padding: 12px; border-radius: 16px; background: #f8faf9; }
.remind-flow i { font-style: normal; color: #74838f; }
.remind-flow b { display: block; width: 12px; height: 12px; margin-bottom: 8px; border-radius: 50%; background: #cbd6d2; }
.remind-flow .done b { background: #18a879; box-shadow: 0 0 0 6px rgba(24,168,121,.12); }
.remind-flow .current b { background: #f2994a; box-shadow: 0 0 0 6px rgba(242,153,74,.13); }
.analysis-card, .detail-card { padding: 20px; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.reason-bars { display: grid; gap: 12px; }
.reason-bars div { display: grid; grid-template-columns: 90px 1fr 48px; gap: 12px; align-items: center; }
.reason-bars span { color: #5f7180; }
.reason-bars i { height: 11px; border-radius: 999px; overflow: hidden; background: #e7efeb; }
.reason-bars b { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg,#18a879,#64caaa); }
.reason-bars strong { color: #172033; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.profile-head { display: flex; gap: 12px; align-items: center; }
.profile-head img { width: 64px; height: 64px; }
.profile-head h2 { margin: 5px 0; color: #172033; }
.profile-head p { margin: 0; color: #657583; }
.risk-box { display: grid; place-items: center; margin-top: 16px; padding: 22px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#f2994a); }
.risk-box strong { font-size: 42px; }
.risk-box span { color: rgba(255,255,255,.82); }
.rule-list, .suggest-list, .action-list { display: grid; gap: 10px; }
.rule-list p, .suggest-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.rule-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.rule-list strong, .rule-list span, .suggest-list strong, .suggest-list span { display: block; }
.rule-list strong, .suggest-list strong { margin-bottom: 6px; color: #172033; }
.rule-list span, .suggest-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
