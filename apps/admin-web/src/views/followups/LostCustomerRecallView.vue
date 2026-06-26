<template>
  <section class="recall-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 流失客户召回</p>
        <h1>流失客户召回</h1>
        <p>识别长期未到店、套餐停滞、报告未解读、复评逾期和售后沉默客户，按客户价值、流失原因、风险状态和可触达渠道制定召回任务。高风险、黑名单和隐私授权异常客户会被自动限制触达。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开召回策略')">召回策略</el-button>
        <el-button @click="notice('已导出流失客户池')">导出客户池</el-button>
        <el-button type="primary" @click="notice('已创建召回批次')">新建批次</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索客户 / 手机号 / 顾问 / 客户编号" clearable />
      <el-select placeholder="流失阶段" clearable>
        <el-option label="沉睡预警" value="sleep_warning" />
        <el-option label="疑似流失" value="suspected" />
        <el-option label="已流失" value="lost" />
        <el-option label="召回中" value="recalling" />
      </el-select>
      <el-select placeholder="流失原因" clearable>
        <el-option label="长期未到店" value="inactive" />
        <el-option label="套餐停滞" value="package" />
        <el-option label="价格敏感" value="price" />
        <el-option label="售后不满" value="after" />
      </el-select>
      <el-select placeholder="客户价值" clearable>
        <el-option label="高价值" value="high" />
        <el-option label="中价值" value="middle" />
        <el-option label="普通" value="normal" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="最后到店开始" end-placeholder="最后到店结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="recall-layout">
      <main class="recall-main">
        <section class="pool-card">
          <div class="card-title">
            <div>
              <strong>流失客户池</strong>
              <span>按召回价值、流失天数和触达成功率排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>高价值</button>
              <button>召回中</button>
              <button>限制触达</button>
            </div>
          </div>

          <div class="customer-list">
            <article v-for="item in customers" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="customer-head">
                <div class="customer">
                  <img :src="item.avatar" :alt="item.name" />
                  <div>
                    <span>{{ item.no }} · {{ item.phone }}</span>
                    <h2>{{ item.name }} · {{ item.stage }}</h2>
                  </div>
                </div>
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
              </div>

              <p class="summary-text">{{ item.summary }}</p>

              <div class="customer-grid">
                <div>
                  <span>最后到店</span>
                  <strong>{{ item.lastVisit }}</strong>
                </div>
                <div>
                  <span>流失天数</span>
                  <strong>{{ item.lostDays }}</strong>
                </div>
                <div>
                  <span>客户价值</span>
                  <strong>{{ item.valueLevel }}</strong>
                </div>
                <div>
                  <span>召回方案</span>
                  <strong>{{ item.plan }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="strategy-board">
          <article v-for="item in strategies" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前召回</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.stage }} · {{ selected.owner }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="value-box">
            <strong>{{ selected.recallScore }}</strong>
            <span>召回优先级评分，结合价值、意向和触达概率</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>流失画像</strong>
            <span>召回依据</span>
          </div>
          <div class="profile-list">
            <p v-for="row in selected.profileRows" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>召回建议</strong>
            <span>人工确认</span>
          </div>
          <div class="script-box">
            <p>{{ selected.script }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>召回进度</strong>
            <span>闭环跟踪</span>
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
            <span>触达留痕</span>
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

interface LostCustomer {
  no: string
  name: string
  phone: string
  avatar: string
  stage: string
  status: string
  statusType: TagType
  summary: string
  lastVisit: string
  lostDays: string
  valueLevel: string
  plan: string
  owner: string
  recallScore: string
  tags: string[]
  script: string
  profileRows: Array<{ label: string; value: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '流失客户池', value: '386人', hint: '本月新增 42 人', tone: 'blue' },
  { label: '高价值召回', value: '68人', hint: '预计机会 ¥428,000', tone: 'green' },
  { label: '召回中', value: '54人', hint: '已触达 31 人', tone: 'orange' },
  { label: '限制触达', value: '11人', hint: '风险/授权需复核', tone: 'red' },
]

const customers: LostCustomer[] = [
  {
    no: 'KH20240520008',
    name: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    stage: '限制触达',
    status: '风险复核',
    statusType: 'danger',
    summary: '客户存在售后与高风险标识，需主管确认后再进行召回沟通。',
    lastVisit: '42天前',
    lostDays: '42天',
    valueLevel: '中价值',
    plan: '风险复核',
    owner: '客服主管 张晓丽',
    recallScore: '62分',
    tags: ['高风险', '客诉关联', '需人工确认'],
    script: '当前客户需先完成风险与售后复核，不建议直接营销召回。沟通时以确认客户诉求和处理进度为主，如客户反馈身体不适，建议咨询专业医疗机构。',
    profileRows: [
      { label: '流失原因', value: '售后不满', warn: true },
      { label: '风险状态', value: '高风险', warn: true },
      { label: '套餐状态', value: '已冻结' },
      { label: '触达限制', value: '主管确认后触达' },
    ],
    timeline: [
      { time: '42天前', text: '最后一次到店服务。', done: true },
      { time: '今日 09:20', text: '系统识别为限制触达客户。', done: true },
      { time: '待处理', text: '等待主管复核召回方式。', warn: true },
    ],
  },
  {
    no: 'KH20240520012',
    name: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    stage: '沉睡预警',
    status: '召回中',
    statusType: 'warning',
    summary: '套餐剩余1次但超过30天未到店，适合用阶段复评和服务体验回访召回。',
    lastVisit: '35天前',
    lostDays: '35天',
    valueLevel: '高价值',
    plan: '复评召回',
    owner: '健康顾问 李佳',
    recallScore: '88分',
    tags: ['高价值', '套餐剩余', '复评建议'],
    script: '您好，看到您上次服务后已有一段时间，我们建议先做一次阶段复评，了解近期睡眠、疲劳和生活状态变化，再确认下一阶段是否需要继续健康管理计划。',
    profileRows: [
      { label: '流失原因', value: '长期未到店' },
      { label: '套餐剩余', value: '1次' },
      { label: '累计消费', value: '¥12,560' },
      { label: '推荐动作', value: '预约复评' },
    ],
    timeline: [
      { time: '35天前', text: '最后一次完成睡眠改善服务。', done: true },
      { time: '今日 08:00', text: '自动进入沉睡预警池。', done: true },
      { time: '今日 15:00', text: '待顾问电话召回。', warn: true },
    ],
  },
  {
    no: 'KH20240520016',
    name: '王女士',
    phone: '139****5678',
    avatar: 'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?auto=format&fit=facearea&w=96&h=96&q=80',
    stage: '疑似流失',
    status: '已触达',
    statusType: 'success',
    summary: '客户因工作繁忙暂停到店，已微信触达，愿意下周恢复预约。',
    lastVisit: '28天前',
    lostDays: '28天',
    valueLevel: '中价值',
    plan: '预约召回',
    owner: '客服 陈婷婷',
    recallScore: '79分',
    tags: ['已触达', '下周预约', '工作繁忙'],
    script: '您好，最近比较忙的话我们可以帮您选择更合适的预约时间。若状态稳定，可以先安排一次轻量回访和服务计划确认。',
    profileRows: [
      { label: '流失原因', value: '时间冲突' },
      { label: '客户意向', value: '愿意恢复预约' },
      { label: '套餐剩余', value: '3次' },
      { label: '下次动作', value: '确认预约时间' },
    ],
    timeline: [
      { time: '28天前', text: '最后一次肩颈调理。', done: true },
      { time: '今日 10:10', text: '微信触达客户。', done: true },
      { time: '明日 11:00', text: '确认下周预约时间。', warn: true },
    ],
  },
]

const selected = ref<LostCustomer>(customers[0])

const strategies = [
  { title: '复评召回', value: '42人', text: '适合套餐剩余和阶段复评客户' },
  { title: '预约召回', value: '31人', text: '适合时间冲突、愿意恢复服务客户' },
  { title: '权益提醒', value: '58人', text: '套餐临期或剩余权益未使用' },
  { title: '限制触达', value: '11人', text: '风险、黑名单或授权异常需复核', warn: true },
]

const actions = ['电话召回', '微信触达', '预约复评', '发放权益', '转主管复核', '写入时间轴']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.recall-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.pool-card,
.strategy-board article,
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
    radial-gradient(circle at 90% 18%, rgba(255, 171, 64, 0.14), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #fff9ef 100%);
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
.strategy-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.strategy-board article {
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

.recall-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.recall-main,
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

.summary-text {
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
.script-box,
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

.strategy-board article {
  display: grid;
  gap: 6px;
}

.strategy-board article.warn,
.profile-list p.warn {
  background: #fff7e8;
}

.strategy-board strong {
  font-size: 24px;
}

.strategy-board span {
  font-weight: 800;
}

.strategy-board small {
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
  background: linear-gradient(150deg, #182633 0%, #b97723 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.value-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.value-box strong {
  display: block;
  font-size: 36px;
}

.value-box span {
  color: rgba(255, 255, 255, 0.76);
}

.profile-list,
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
