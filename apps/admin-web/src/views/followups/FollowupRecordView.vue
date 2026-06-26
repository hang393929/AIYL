<template>
  <section class="record-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 回访记录</p>
        <h1>回访记录</h1>
        <p>沉淀所有电话、微信、到店、短信等客户触达记录，统一关联任务、客户时间轴、服务记录、报告解读、售后处理和复访计划，方便主管质检和顾问复盘。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开质检规则')">质检规则</el-button>
        <el-button @click="notice('已导出回访记录')">导出记录</el-button>
        <el-button type="primary" @click="notice('已新增回访记录')">新增记录</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索记录编号 / 客户 / 手机号 / 任务编号" clearable />
      <el-select placeholder="触达方式" clearable>
        <el-option label="电话" value="phone" />
        <el-option label="微信" value="wechat" />
        <el-option label="短信" value="sms" />
        <el-option label="到店沟通" value="store" />
      </el-select>
      <el-select placeholder="回访结果" clearable>
        <el-option label="已完成" value="done" />
        <el-option label="需复访" value="revisit" />
        <el-option label="未接通" value="missed" />
        <el-option label="客户不满意" value="bad" />
      </el-select>
      <el-select placeholder="质检状态" clearable>
        <el-option label="待质检" value="pending" />
        <el-option label="已通过" value="passed" />
        <el-option label="需改进" value="improve" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="回访开始" end-placeholder="回访结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="record-layout">
      <main class="record-main">
        <section class="record-card">
          <div class="card-title">
            <div>
              <strong>回访记录台账</strong>
              <span>按回访完成时间倒序，支持质检、复访和客户时间轴追溯</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>待质检</button>
              <button>需复访</button>
              <button>不满意</button>
            </div>
          </div>

          <div class="record-list">
            <article v-for="record in records" :key="record.no" :class="{ active: selected.no === record.no }" @click="selected = record">
              <div class="record-head">
                <div class="customer">
                  <img :src="record.avatar" :alt="record.customer" />
                  <div>
                    <span>{{ record.no }} · {{ record.taskNo }}</span>
                    <h2>{{ record.customer }} · {{ record.phone }}</h2>
                  </div>
                </div>
                <el-tag :type="record.resultType">{{ record.result }}</el-tag>
              </div>

              <p class="record-summary">{{ record.summary }}</p>

              <div class="record-grid">
                <div>
                  <span>触达方式</span>
                  <strong>{{ record.channel }}</strong>
                </div>
                <div>
                  <span>回访人</span>
                  <strong>{{ record.owner }}</strong>
                </div>
                <div>
                  <span>回访时间</span>
                  <strong>{{ record.finishedAt }}</strong>
                </div>
                <div>
                  <span>质检状态</span>
                  <strong>{{ record.auditStatus }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in record.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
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
              <span>当前记录</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.channel }}</p>
            </div>
            <el-tag :type="selected.resultType">{{ selected.result }}</el-tag>
          </div>
          <div class="score-box">
            <strong>{{ selected.satisfaction }}</strong>
            <span>客户反馈结果，用于客户分层和服务改进</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>关联信息</strong>
            <span>业务追溯</span>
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
            <strong>回访纪要</strong>
            <span>结构化记录</span>
          </div>
          <div class="note-box">
            <p>{{ selected.note }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>后续动作</strong>
            <span>复访闭环</span>
          </div>
          <div class="timeline">
            <p v-for="step in selected.nextSteps" :key="step.time" :class="{ done: step.done, warn: step.warn }">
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
            <span>审计留痕</span>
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

interface FollowupRecord {
  no: string
  taskNo: string
  customer: string
  phone: string
  avatar: string
  channel: string
  owner: string
  finishedAt: string
  result: string
  resultType: TagType
  auditStatus: string
  satisfaction: string
  summary: string
  note: string
  tags: string[]
  links: Array<{ label: string; value: string }>
  nextSteps: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '今日记录', value: '68条', hint: '电话 41 条，微信 23 条', tone: 'blue' },
  { label: '需复访', value: '12条', hint: '明日需处理 7 条', tone: 'orange' },
  { label: '待质检', value: '24条', hint: '主管抽检比例 35%', tone: 'purple' },
  { label: '不满意反馈', value: '3条', hint: '已升级主管', tone: 'red' },
]

const records: FollowupRecord[] = [
  {
    no: 'FR202606240001',
    taskNo: 'FU202606240012',
    customer: '王女士',
    phone: '139****5678',
    avatar: 'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?auto=format&fit=facearea&w=96&h=96&q=80',
    channel: '电话',
    owner: '客服 陈婷婷',
    finishedAt: '今日 14:38',
    result: '已完成',
    resultType: 'success',
    auditStatus: '待质检',
    satisfaction: '满意',
    summary: '服务后24小时回访，客户反馈肩颈状态放松，已确认下次预约。',
    note: '客户表示昨日服务体验较好，无明显不适。已提醒服务后饮水、休息和下次到店时间，客户确认06-25 14:30到店。',
    tags: ['服务后回访', '已预约', '满意'],
    links: [
      { label: '关联任务', value: 'FU202606240012' },
      { label: '服务记录', value: 'SR202606230018' },
      { label: '套餐账户', value: 'PA202606120006' },
      { label: '客户阶段', value: '服务中' },
    ],
    nextSteps: [
      { time: '今日 14:38', text: '回访记录已写入客户时间轴。', done: true },
      { time: '明日 14:30', text: '客户已预约到店服务。', done: true },
    ],
  },
  {
    no: 'FR202606240002',
    taskNo: 'FU202606240013',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    channel: '微信',
    owner: '健康顾问 李佳',
    finishedAt: '今日 10:35',
    result: '需复访',
    resultType: 'warning',
    auditStatus: '已通过',
    satisfaction: '一般',
    summary: '报告发布后微信触达，客户希望晚上电话解读重点关注项。',
    note: '已发送报告查看链接，客户重点关注睡眠、疲劳和肩颈状态。约定今晚19:30电话解读，提醒报告为健康管理参考。',
    tags: ['报告解读', '今晚复访', '健康评分76'],
    links: [
      { label: '报告编号', value: 'HR202606240006' },
      { label: '关联任务', value: 'FU202606240013' },
      { label: '复访时间', value: '今日 19:30' },
      { label: '客户阶段', value: '报告已发布' },
    ],
    nextSteps: [
      { time: '今日 10:35', text: '微信触达完成。', done: true },
      { time: '今日 19:30', text: '待电话解读报告重点。', warn: true },
    ],
  },
  {
    no: 'FR202606240003',
    taskNo: 'FU202606230028',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    channel: '电话',
    owner: '客服主管 张晓丽',
    finishedAt: '今日 10:05',
    result: '客户不满意',
    resultType: 'danger',
    auditStatus: '需改进',
    satisfaction: '不满意',
    summary: '风险回访中客户仍对服务体验不满意，已升级主管继续处理。',
    note: '已确认客户诉求为暂停后续服务并尽快给出退款协商方案。已提示相关服务安排暂停，并建议如有不适及时咨询专业医疗机构。',
    tags: ['高风险', '客诉关联', '主管介入'],
    links: [
      { label: '客诉单', value: 'CP202606240001' },
      { label: '售后记录', value: 'AS202606240002' },
      { label: '套餐状态', value: '已冻结' },
      { label: '风险等级', value: '高风险' },
    ],
    nextSteps: [
      { time: '今日 10:05', text: '完成首次风险回访。', done: true },
      { time: '今日 16:00', text: '主管需二次回访确认协商方案。', warn: true },
    ],
  },
  {
    no: 'FR202606230019',
    taskNo: 'FU202606230031',
    customer: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    channel: '电话',
    owner: '健康顾问 张晓丽',
    finishedAt: '昨日 15:20',
    result: '已完成',
    resultType: 'success',
    auditStatus: '已通过',
    satisfaction: '满意',
    summary: '复购回访完成，客户同意先做阶段复评。',
    note: '客户对当前服务反馈积极，愿意安排阶段复评后再确认下一阶段调理服务建议。已创建06-25 10:30复评预约。',
    tags: ['复购回访', '已预约复评', '高价值客户'],
    links: [
      { label: '复评预约', value: 'AP202606250009' },
      { label: '套餐剩余', value: '1次' },
      { label: '累计消费', value: '¥12,560' },
      { label: '客户标签', value: '高价值' },
    ],
    nextSteps: [
      { time: '昨日 15:20', text: '复购回访完成。', done: true },
      { time: '06-25 10:30', text: '等待客户到店复评。', done: true },
    ],
  },
]

const selected = ref<FollowupRecord>(records[0])

const qualityCards = [
  { title: '记录完整率', value: '96.8%', text: '关键字段缺失 2 条' },
  { title: '平均通话时长', value: '4.6分', text: '服务后回访最稳定' },
  { title: '需复访记录', value: '12条', text: '已自动生成复访任务' },
  { title: '质检需改进', value: '3条', text: '涉及高风险与售后话术', warn: true },
]

const actions = ['查看客户', '生成复访', '质检通过', '标记改进', '写入时间轴', '导出记录']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.record-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.record-card,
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
  max-width: 850px;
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
.record-grid span,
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

.summary-grid .purple {
  border-color: #eadcff;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.record-layout {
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

.record-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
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

.record-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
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

.record-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.record-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.record-grid div,
.info-list p,
.note-box,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.record-grid strong {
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

.note-box {
  margin-top: 14px;
}

.note-box p {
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
