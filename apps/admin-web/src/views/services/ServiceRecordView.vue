<template>
  <section class="record-page">
    <header class="record-hero">
      <div>
        <p class="eyebrow">调理服务 / 服务记录</p>
        <h1>服务记录</h1>
        <p>
          服务记录承接预约到店、服务执行、客户反馈、异常上报和套餐核销。页面重点看本次服务是否完整、是否可核销、是否需要风险或主管复核。
        </p>
      </div>
      <div class="hero-actions">
        <el-button>导出记录</el-button>
        <el-button type="primary" @click="notice('已新建服务记录草稿')">新建记录</el-button>
      </div>
    </header>

    <section class="record-filter">
      <el-input placeholder="搜索客户 / 服务编号 / 项目 / 调理师" clearable />
      <el-select placeholder="记录状态" clearable>
        <el-option label="待补全" value="pending" />
        <el-option label="待确认" value="confirm" />
        <el-option label="可核销" value="writeoff" />
        <el-option label="已核销" value="done" />
        <el-option label="异常复核" value="risk" />
      </el-select>
      <el-select placeholder="所属门店" clearable>
        <el-option label="上海静安店" value="shanghai" />
        <el-option label="杭州西湖店" value="hangzhou" />
        <el-option label="苏州湖东店" value="suzhou" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="服务开始" end-placeholder="服务结束" />
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <section class="status-strip">
      <article v-for="item in statusCards" :key="item.label" :class="item.tone">
        <strong>{{ item.value }}</strong>
        <span>{{ item.label }}</span>
        <small>{{ item.desc }}</small>
      </article>
    </section>

    <div class="record-layout">
      <main class="record-main">
        <article
          v-for="record in records"
          :key="record.no"
          class="record-card"
          :class="{ active: selectedRecord.no === record.no }"
          @click="selectedRecord = record"
        >
          <div class="record-top">
            <div>
              <span>{{ record.no }} · {{ record.store }}</span>
              <h2>{{ record.customer }} · {{ record.project }}</h2>
              <p>{{ record.summary }}</p>
            </div>
            <div class="record-tags">
              <el-tag :type="record.statusType">{{ record.status }}</el-tag>
              <el-tag :type="record.riskType">{{ record.risk }}</el-tag>
            </div>
          </div>

          <div class="service-flow">
            <div v-for="step in record.flow" :key="step.label" :class="{ done: step.done, active: step.active }">
              <b>{{ step.time }}</b>
              <strong>{{ step.label }}</strong>
              <span>{{ step.owner }}</span>
            </div>
          </div>

          <div class="record-grid">
            <div v-for="item in record.meta" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>

          <div class="record-bottom">
            <div>
              <em v-for="tag in record.tags" :key="tag">{{ tag }}</em>
            </div>
            <div class="record-actions">
              <el-button @click.stop="notice(`已打开 ${record.customer} 的服务详情`)">查看</el-button>
              <el-button @click.stop="notice(`已提醒 ${record.staff} 补全记录`)">提醒补全</el-button>
              <el-button type="primary" @click.stop="notice(`${record.no} 已进入核销校验`)">核销校验</el-button>
            </div>
          </div>
        </article>
      </main>

      <aside class="record-detail">
        <section class="detail-card profile">
          <div class="detail-head">
            <div>
              <span>当前服务</span>
              <h2>{{ selectedRecord.customer }}</h2>
              <p>{{ selectedRecord.no }} · {{ selectedRecord.project }}</p>
            </div>
            <el-tag :type="selectedRecord.statusType">{{ selectedRecord.status }}</el-tag>
          </div>
          <div class="check-score">
            <strong>{{ selectedRecord.completeness }}%</strong>
            <span>记录完整度</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>记录内容</strong>
            <span>核销前检查</span>
          </div>
          <div class="content-list">
            <p v-for="item in selectedRecord.contents" :key="item.title" :class="{ missing: !item.done }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>核销判断</strong>
            <span>套餐账户联动</span>
          </div>
          <div class="writeoff-box">
            <div v-for="item in selectedRecord.writeoff" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
          <el-button class="wide-btn" type="primary" @click="notice('已提交核销前业务校验')">提交核销校验</el-button>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface ServiceRecord {
  no: string
  customer: string
  project: string
  store: string
  staff: string
  summary: string
  status: string
  statusType: TagType
  risk: string
  riskType: TagType
  completeness: number
  tags: string[]
  flow: Array<{ label: string; time: string; owner: string; done: boolean; active?: boolean }>
  meta: Array<{ label: string; value: string }>
  contents: Array<{ title: string; text: string; done: boolean }>
  writeoff: Array<{ label: string; value: string }>
}

const statusCards = [
  { label: '今日服务记录', value: '86', desc: '已生成履约记录', tone: 'green' },
  { label: '待补全', value: '12', desc: '缺少反馈或图片', tone: 'orange' },
  { label: '待客户确认', value: '18', desc: '确认后可核销', tone: 'blue' },
  { label: '异常复核', value: '5', desc: '需主管处理', tone: 'red' },
]

const records: ServiceRecord[] = [
  {
    no: 'SR202606230001',
    customer: '李女士',
    project: '产后恢复调理',
    store: '上海静安店',
    staff: '张晓丽',
    summary: '本次为产后28天周期第3次服务，已完成服务记录和客户反馈，等待核销校验。',
    status: '可核销',
    statusType: 'success',
    risk: '低风险',
    riskType: 'success',
    completeness: 96,
    tags: ['周期第3次', '客户已确认', '套餐权益'],
    flow: [
      { label: '到店签到', time: '09:28', owner: '前台', done: true },
      { label: '服务开始', time: '09:35', owner: '张晓丽', done: true },
      { label: '服务结束', time: '10:32', owner: '张晓丽', done: true },
      { label: '客户确认', time: '10:38', owner: '客户', done: true, active: true },
      { label: '套餐核销', time: '待处理', owner: '系统', done: false },
    ],
    meta: [
      { label: '服务时长', value: '57分钟' },
      { label: '套餐账户', value: 'PA202606010012' },
      { label: '本次核销', value: '¥680' },
      { label: '剩余次数', value: '5次' },
      { label: '客户评分', value: '4.9' },
      { label: '回访任务', value: '24小时后' },
    ],
    contents: [
      { title: '服务过程', text: '已记录本次服务重点、客户反馈和调理师备注。', done: true },
      { title: '图片附件', text: '已上传服务前后记录图片2张。', done: true },
      { title: '风险确认', text: '未命中高风险，服务禁忌已确认。', done: true },
      { title: '客户确认', text: '客户已确认本次服务完成。', done: true },
    ],
    writeoff: [
      { label: '核销状态', value: '待核销' },
      { label: '幂等键', value: '待生成' },
      { label: '收入确认', value: '核销后确认' },
      { label: '提成触发', value: '服务提成' },
    ],
  },
  {
    no: 'SR202606230002',
    customer: '王女士',
    project: '孕期肩颈舒缓',
    store: '杭州西湖店',
    staff: '李佳',
    summary: '孕期服务记录已完成基础内容，但缺少主管复核，暂不允许自动核销。',
    status: '异常复核',
    statusType: 'danger',
    risk: '服务前确认',
    riskType: 'warning',
    completeness: 78,
    tags: ['孕期服务', '需主管复核', '限制核销'],
    flow: [
      { label: '到店签到', time: '10:05', owner: '前台', done: true },
      { label: '服务开始', time: '10:12', owner: '李佳', done: true },
      { label: '服务结束', time: '10:55', owner: '李佳', done: true },
      { label: '客户确认', time: '待确认', owner: '客户', done: false, active: true },
      { label: '套餐核销', time: '已限制', owner: '系统', done: false },
    ],
    meta: [
      { label: '服务时长', value: '43分钟' },
      { label: '套餐账户', value: 'PA202606080006' },
      { label: '本次核销', value: '¥520' },
      { label: '剩余次数', value: '3次' },
      { label: '客户评分', value: '待确认' },
      { label: '回访任务', value: '已生成' },
    ],
    contents: [
      { title: '服务过程', text: '已填写基础服务记录。', done: true },
      { title: '图片附件', text: '缺少服务后附件。', done: false },
      { title: '风险确认', text: '孕期服务需主管复核后继续。', done: false },
      { title: '客户确认', text: '客户尚未确认本次服务。', done: false },
    ],
    writeoff: [
      { label: '核销状态', value: '已限制' },
      { label: '限制原因', value: '复核未完成' },
      { label: '收入确认', value: '暂不确认' },
      { label: '提成触发', value: '暂不触发' },
    ],
  },
  {
    no: 'SR202606230003',
    customer: '赵女士',
    project: '肩颈腰背经络调理',
    store: '苏州湖东店',
    staff: '陈婷婷',
    summary: '服务前后评估已填写，客户反馈改善明显，等待客户线上确认。',
    status: '待确认',
    statusType: 'warning',
    risk: '低风险',
    riskType: 'success',
    completeness: 88,
    tags: ['前后评估', '线上确认', '服务提成'],
    flow: [
      { label: '到店签到', time: '13:50', owner: '前台', done: true },
      { label: '服务开始', time: '14:00', owner: '陈婷婷', done: true },
      { label: '服务结束', time: '15:08', owner: '陈婷婷', done: true },
      { label: '客户确认', time: '待确认', owner: '客户', done: false, active: true },
      { label: '套餐核销', time: '待处理', owner: '系统', done: false },
    ],
    meta: [
      { label: '服务时长', value: '68分钟' },
      { label: '套餐账户', value: 'PA202606120009' },
      { label: '本次核销', value: '¥780' },
      { label: '剩余次数', value: '7次' },
      { label: '客户评分', value: '待确认' },
      { label: '回访任务', value: '待生成' },
    ],
    contents: [
      { title: '服务过程', text: '已记录肩颈腰背重点反馈。', done: true },
      { title: '前后评估', text: '已完成服务前后状态评分。', done: true },
      { title: '风险确认', text: '低风险，未触发服务限制。', done: true },
      { title: '客户确认', text: '线上确认通知已发送。', done: false },
    ],
    writeoff: [
      { label: '核销状态', value: '待确认' },
      { label: '确认方式', value: '客户线上' },
      { label: '收入确认', value: '确认后核销' },
      { label: '提成触发', value: '核销后触发' },
    ],
  },
]

const selectedRecord = ref<ServiceRecord>(records[0])

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.record-page {
  display: grid;
  gap: 18px;
  min-width: 1120px;
}

.record-hero {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 28px;
  border: 1px solid #dcebe7;
  border-radius: 20px;
  background:
    radial-gradient(circle at 86% 18%, rgba(59, 130, 246, 0.13), transparent 30%),
    linear-gradient(135deg, #f9fcfb, #eff8f5 60%, #ffffff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.eyebrow {
  margin: 0;
  color: #1f9a78;
  font-size: 13px;
  font-weight: 700;
}

.record-hero h1 {
  margin: 8px 0 10px;
  color: #132521;
  font-size: 34px;
}

.record-hero p {
  max-width: 850px;
  margin: 0;
  color: #5f7180;
  line-height: 1.8;
}

.hero-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.record-filter {
  display: grid;
  grid-template-columns: minmax(260px, 1.5fr) repeat(2, minmax(145px, 0.8fr)) 260px auto auto;
  gap: 10px;
  padding: 16px;
  border: 1px solid #e1eae7;
  border-radius: 16px;
  background: #fff;
  box-shadow: 0 14px 36px rgba(31, 45, 43, 0.05);
}

.status-strip {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.status-strip article {
  padding: 18px;
  border: 1px solid #e3eae7;
  border-radius: 16px;
  background: #fff;
}

.status-strip strong {
  display: block;
  color: #152033;
  font-size: 28px;
}

.status-strip span {
  display: block;
  margin: 5px 0;
  color: #40515f;
  font-weight: 700;
}

.status-strip small {
  color: #788894;
}

.status-strip .green { box-shadow: inset 0 4px 0 #18a879; }
.status-strip .orange { box-shadow: inset 0 4px 0 #f2994a; }
.status-strip .blue { box-shadow: inset 0 4px 0 #3b82f6; }
.status-strip .red { box-shadow: inset 0 4px 0 #ef6b73; }

.record-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 380px;
  gap: 16px;
  align-items: start;
}

.record-main,
.record-detail {
  display: grid;
  gap: 16px;
}

.record-card,
.detail-card {
  border: 1px solid #e0e9e6;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.98);
  box-shadow: 0 18px 44px rgba(31, 45, 43, 0.06);
}

.record-card {
  padding: 22px;
  cursor: pointer;
  transition: 0.18s ease;
}

.record-card.active,
.record-card:hover {
  border-color: rgba(31, 154, 120, 0.42);
  transform: translateY(-2px);
  box-shadow: 0 22px 52px rgba(31, 154, 120, 0.11);
}

.record-top,
.record-bottom,
.detail-head,
.panel-head {
  display: flex;
  justify-content: space-between;
  gap: 16px;
}

.record-top span,
.detail-head span,
.panel-head span {
  color: #7b8b96;
  font-size: 13px;
}

.record-top h2,
.detail-head h2 {
  margin: 6px 0 8px;
  color: #152033;
  font-size: 22px;
}

.record-top p,
.detail-head p {
  margin: 0;
  color: #637381;
  line-height: 1.7;
}

.record-tags {
  display: flex;
  align-items: flex-start;
  gap: 8px;
}

.service-flow {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 10px;
  margin: 18px 0;
  padding: 14px;
  border-radius: 16px;
  background: #f6faf8;
}

.service-flow div {
  min-height: 104px;
  padding: 14px;
  border: 1px solid transparent;
  border-radius: 14px;
  background: #fff;
}

.service-flow div.done {
  border-color: #d9f1e8;
  background: #f7fffb;
}

.service-flow div.active {
  border-color: #f2ca8b;
  background: #fffaf0;
}

.service-flow b {
  color: #168664;
  font-size: 13px;
}

.service-flow strong,
.service-flow span {
  display: block;
}

.service-flow strong {
  margin: 10px 0 6px;
  color: #172033;
}

.service-flow span {
  color: #73818d;
  font-size: 13px;
}

.record-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 10px;
}

.record-grid div {
  padding: 13px;
  border-radius: 14px;
  background: #f8faf9;
}

.record-grid span,
.writeoff-box span {
  display: block;
  color: #75838f;
  font-size: 13px;
}

.record-grid strong,
.writeoff-box strong {
  display: block;
  margin-top: 6px;
  color: #172033;
}

.record-bottom {
  align-items: center;
  margin-top: 16px;
}

.record-bottom div:first-child {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.record-bottom em {
  padding: 6px 10px;
  border-radius: 999px;
  color: #168664;
  background: #e9f8f2;
  font-style: normal;
  font-size: 12px;
}

.record-actions {
  display: flex;
  gap: 8px;
}

.detail-card {
  padding: 20px;
}

.detail-card.profile {
  background: linear-gradient(135deg, #ffffff, #f0faf6);
}

.check-score {
  display: grid;
  place-items: center;
  margin-top: 18px;
  padding: 24px;
  border-radius: 18px;
  background: #132521;
  color: #fff;
}

.check-score strong {
  font-size: 42px;
}

.check-score span {
  color: rgba(255, 255, 255, 0.78);
}

.panel-head {
  align-items: center;
  margin-bottom: 14px;
}

.panel-head strong {
  color: #172033;
  font-size: 17px;
}

.content-list {
  display: grid;
  gap: 10px;
}

.content-list p {
  margin: 0;
  padding: 14px;
  border-left: 4px solid #18a879;
  border-radius: 14px;
  background: #f6faf8;
}

.content-list p.missing {
  border-left-color: #f2994a;
  background: #fffaf2;
}

.content-list strong,
.content-list span {
  display: block;
}

.content-list strong {
  margin-bottom: 6px;
  color: #172033;
}

.content-list span {
  color: #657583;
  line-height: 1.6;
}

.writeoff-box {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
}

.writeoff-box div {
  padding: 14px;
  border-radius: 14px;
  background: #f8faf9;
}

.wide-btn {
  width: 100%;
  margin-top: 14px;
}
</style>
