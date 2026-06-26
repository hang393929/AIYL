<template>
  <section class="after-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">退款与售后 / 售后记录</p>
        <h1>售后记录</h1>
        <p>沉淀退款、套餐终止、客诉、补偿、回访和客户确认的全过程记录。售后记录用于追溯服务质量、财务处理、客户满意度和后续运营动作。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开售后模板')">记录模板</el-button>
        <el-button @click="notice('已导出售后记录')">导出</el-button>
        <el-button type="primary" @click="notice('已新增售后记录')">新增记录</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索售后单 / 客户 / 手机号 / 订单号" clearable />
      <el-select placeholder="售后类型" clearable>
        <el-option label="退款跟进" value="refund" />
        <el-option label="客诉处理" value="complaint" />
        <el-option label="服务补偿" value="compensation" />
        <el-option label="回访确认" value="followup" />
      </el-select>
      <el-select placeholder="处理结果" clearable>
        <el-option label="待跟进" value="pending" />
        <el-option label="处理中" value="processing" />
        <el-option label="客户已确认" value="confirmed" />
        <el-option label="已关闭" value="closed" />
      </el-select>
      <el-select placeholder="满意度" clearable>
        <el-option label="满意" value="good" />
        <el-option label="一般" value="normal" />
        <el-option label="不满意" value="bad" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="记录开始" end-placeholder="记录结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="after-layout">
      <main class="record-main">
        <section class="record-list">
          <article v-for="item in records" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="record-head">
              <div class="customer">
                <img :src="item.avatar" :alt="item.customer" />
                <div>
                  <span>{{ item.no }} · {{ item.relatedNo }}</span>
                  <h2>{{ item.customer }} · {{ item.phone }}</h2>
                </div>
              </div>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>

            <p class="summary">{{ item.summary }}</p>

            <div class="meta-grid">
              <div>
                <span>售后类型</span>
                <strong>{{ item.type }}</strong>
              </div>
              <div>
                <span>负责人</span>
                <strong>{{ item.owner }}</strong>
              </div>
              <div>
                <span>满意度</span>
                <strong>{{ item.satisfaction }}</strong>
              </div>
              <div>
                <span>下次跟进</span>
                <strong>{{ item.nextFollow }}</strong>
              </div>
            </div>
          </article>
        </section>

        <section class="quality-board">
          <article v-for="item in qualityCards" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前售后</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.type }} · {{ selected.relatedNo }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="score-box">
            <strong>{{ selected.satisfaction }}</strong>
            <span>客户反馈结果，关闭前需完成确认记录</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>关联业务</strong>
            <span>可追溯</span>
          </div>
          <div class="info-list">
            <p v-for="row in selected.links" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>处理纪要</strong>
            <span>时间线</span>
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
            <strong>后续动作</strong>
            <span>闭环管理</span>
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

interface AfterSalesRecord {
  no: string
  relatedNo: string
  customer: string
  phone: string
  avatar: string
  type: string
  status: string
  statusType: TagType
  summary: string
  owner: string
  satisfaction: string
  nextFollow: string
  links: Array<{ label: string; value: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '今日记录', value: '28条', hint: '退款跟进 11 条', tone: 'blue' },
  { label: '待跟进', value: '9条', hint: '2条即将超时', tone: 'orange' },
  { label: '客户已确认', value: '18条', hint: '确认率 81.8%', tone: 'green' },
  { label: '不满意反馈', value: '3条', hint: '需主管介入', tone: 'red' },
]

const records: AfterSalesRecord[] = [
  {
    no: 'AS202606240001',
    relatedNo: 'RF202606240001',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '退款跟进',
    status: '处理中',
    statusType: 'warning',
    summary: '客户已确认退款原因和金额计算，等待业务审批后继续跟进退款进度。',
    owner: '售后 李佳',
    satisfaction: '一般',
    nextFollow: '今日 17:00',
    links: [
      { label: '退款申请', value: 'RF202606240001' },
      { label: '订单编号', value: 'OD202606230018' },
      { label: '套餐账户', value: 'PA202606120009' },
      { label: '跟进渠道', value: '微信客服' },
    ],
    timeline: [
      { time: '10:12', text: '客户咨询退款进度。', done: true },
      { time: '10:20', text: '售后发送可退金额明细。', done: true },
      { time: '待跟进', text: '审批通过后需同步退款流水号。', warn: true },
    ],
  },
  {
    no: 'AS202606240002',
    relatedNo: 'CP202606240001',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '客诉处理',
    status: '主管介入',
    statusType: 'danger',
    summary: '客户对服务体验不满意并申请终止套餐，已暂停服务并进入主管复核。',
    owner: '客服主管 张晓丽',
    satisfaction: '不满意',
    nextFollow: '今日 16:30',
    links: [
      { label: '客诉单', value: 'CP202606240001' },
      { label: '终止单', value: 'PT202606230006' },
      { label: '退款流水', value: 'RFT202606230006' },
      { label: '处理门店', value: '滨江调理中心' },
    ],
    timeline: [
      { time: '09:20', text: '客诉升级为高风险。', done: true },
      { time: '10:05', text: '暂停服务并冻结套餐权益。', done: true },
      { time: '待处理', text: '等待主管确认协商方案。', warn: true },
    ],
  },
  {
    no: 'AS202606230011',
    relatedNo: 'RFT202606240003',
    customer: '王女士',
    phone: '139****5678',
    avatar: 'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?auto=format&fit=facearea&w=96&h=96&q=80',
    type: '回访确认',
    status: '客户已确认',
    statusType: 'success',
    summary: '客户确认微信退款已到账，现金退款凭证已补传，售后记录可关闭。',
    owner: '客服 陈婷婷',
    satisfaction: '满意',
    nextFollow: '无需跟进',
    links: [
      { label: '退款流水', value: 'RFT202606240003' },
      { label: '退款申请', value: 'RF202606240002' },
      { label: '支付方式', value: '微信 + 现金' },
      { label: '关闭人', value: '客服 陈婷婷' },
    ],
    timeline: [
      { time: '昨日 16:30', text: '发现线下凭证缺失。', done: true },
      { time: '今日 09:40', text: '客户确认已收款。', done: true },
      { time: '今日 10:18', text: '上传签收凭证并关闭记录。', done: true },
    ],
  },
]

const selected = ref<AfterSalesRecord>(records[0])

const qualityCards = [
  { title: '平均首次响应', value: '12分', text: '较上周缩短 4 分钟' },
  { title: '退款解释完成', value: '21条', text: '均已发送金额明细' },
  { title: '待主管介入', value: '3条', text: '含不满意反馈', warn: true },
  { title: '关闭后复访', value: '14条', text: '24小时内二次确认' },
]

const actions = ['新增跟进', '关联退款', '上传凭证', '生成回访', '升级主管', '关闭记录']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.after-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.record-list,
.quality-board article,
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
    radial-gradient(circle at 90% 18%, rgba(26, 155, 117, 0.14), transparent 30%),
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
  max-width: 830px;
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
.customer span,
.meta-grid span,
.panel-title span,
.info-list span,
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

.summary-grid .green {
  border-color: #cfecd9;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.after-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.record-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.record-list {
  display: grid;
  gap: 14px;
  padding: 18px;
  border-radius: 22px;
}

.record-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.record-list article:hover,
.record-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.record-head,
.customer,
.focus-head,
.panel-title,
.info-list p {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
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

.summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.meta-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.meta-grid div,
.info-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.meta-grid strong {
  display: block;
  margin-top: 6px;
}

.quality-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.quality-board article {
  display: grid;
  gap: 6px;
  padding: 16px;
  border-radius: 18px;
}

.quality-board article.warn {
  background: #fff7e8;
}

.quality-board strong {
  font-size: 24px;
}

.quality-board span {
  font-weight: 800;
}

.quality-board small {
  color: #718093;
}

.detail-panel {
  position: sticky;
  top: 18px;
}

.detail-card {
  padding: 18px;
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

.score-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.score-box strong {
  display: block;
  font-size: 34px;
}

.score-box span {
  color: rgba(255, 255, 255, 0.76);
}

.info-list,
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
