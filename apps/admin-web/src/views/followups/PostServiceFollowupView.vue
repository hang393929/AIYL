<template>
  <section class="post-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 服务后回访</p>
        <h1>服务后回访</h1>
        <p>围绕客户完成服务后的24小时、72小时和阶段性反馈进行跟进，确认服务感受、注意事项、异常反馈、复约意向和服务质量，结果同步客户时间轴与服务评价。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开服务后回访SOP')">回访SOP</el-button>
        <el-button @click="notice('已导出服务后回访')">导出</el-button>
        <el-button type="primary" @click="notice('已新增服务后回访')">新增回访</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索客户 / 手机号 / 服务记录 / 调理师" clearable />
      <el-select placeholder="回访阶段" clearable>
        <el-option label="24小时回访" value="24h" />
        <el-option label="72小时回访" value="72h" />
        <el-option label="周期回访" value="cycle" />
      </el-select>
      <el-select placeholder="反馈结果" clearable>
        <el-option label="满意" value="good" />
        <el-option label="一般" value="normal" />
        <el-option label="有异常反馈" value="exception" />
        <el-option label="未接通" value="missed" />
      </el-select>
      <el-select placeholder="复约状态" clearable>
        <el-option label="已复约" value="booked" />
        <el-option label="待确认" value="pending" />
        <el-option label="暂不预约" value="none" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="服务开始" end-placeholder="服务结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="post-layout">
      <main class="post-main">
        <section class="service-card">
          <div class="card-title">
            <div>
              <strong>服务后回访队列</strong>
              <span>按服务完成时间、反馈风险和复约价值排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>24小时</button>
              <button>异常反馈</button>
              <button>待复约</button>
            </div>
          </div>

          <div class="service-list">
            <article v-for="item in followups" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="service-head">
                <div class="customer">
                  <img :src="item.avatar" :alt="item.customer" />
                  <div>
                    <span>{{ item.no }} · {{ item.serviceRecord }}</span>
                    <h2>{{ item.customer }} · {{ item.phone }}</h2>
                  </div>
                </div>
                <el-tag :type="item.resultType">{{ item.result }}</el-tag>
              </div>

              <p class="service-summary">{{ item.summary }}</p>

              <div class="service-grid">
                <div>
                  <span>服务项目</span>
                  <strong>{{ item.serviceItem }}</strong>
                </div>
                <div>
                  <span>服务员工</span>
                  <strong>{{ item.staff }}</strong>
                </div>
                <div>
                  <span>回访阶段</span>
                  <strong>{{ item.stage }}</strong>
                </div>
                <div>
                  <span>复约状态</span>
                  <strong>{{ item.bookingStatus }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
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
              <span>当前服务后回访</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.serviceItem }} · {{ selected.stage }}</p>
            </div>
            <el-tag :type="selected.resultType">{{ selected.result }}</el-tag>
          </div>
          <div class="score-box">
            <strong>{{ selected.satisfaction }}</strong>
            <span>客户服务反馈，用于服务评价和质量改进</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>服务上下文</strong>
            <span>回访前查看</span>
          </div>
          <div class="context-list">
            <p v-for="row in selected.contextRows" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>回访话术</strong>
            <span>温和确认</span>
          </div>
          <div class="script-box">
            <p>{{ selected.script }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>反馈与动作</strong>
            <span>服务闭环</span>
          </div>
          <div class="timeline">
            <p v-for="step in selected.steps" :key="step.time" :class="{ done: step.done, warn: step.warn }">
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
            <span>结果回流</span>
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

interface PostServiceFollowup {
  no: string
  serviceRecord: string
  customer: string
  phone: string
  avatar: string
  serviceItem: string
  staff: string
  stage: string
  result: string
  resultType: TagType
  bookingStatus: string
  satisfaction: string
  summary: string
  script: string
  tags: string[]
  contextRows: Array<{ label: string; value: string }>
  steps: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '今日待回访', value: '39项', hint: '24小时回访 26 项', tone: 'blue' },
  { label: '已完成', value: '58项', hint: '满意率 92.8%', tone: 'green' },
  { label: '异常反馈', value: '4项', hint: '需服务主管确认', tone: 'red' },
  { label: '已复约', value: '21项', hint: '复约率 36.2%', tone: 'orange' },
]

const followups: PostServiceFollowup[] = [
  {
    no: 'PSF202606240001',
    serviceRecord: 'SR202606230018',
    customer: '王女士',
    phone: '139****5678',
    avatar: 'https://images.unsplash.com/photo-1502685104226-ee32379fefbe?auto=format&fit=facearea&w=96&h=96&q=80',
    serviceItem: '肩颈调理',
    staff: '陈婷婷',
    stage: '24小时回访',
    result: '满意',
    resultType: 'success',
    bookingStatus: '已复约',
    satisfaction: '5星',
    summary: '客户反馈肩颈放松明显，无不适，已确认下一次预约。',
    tags: ['已复约', '服务后24小时', '满意'],
    script: '您好，想跟您确认一下昨天服务后的整体感受。若有不适或特殊情况请及时告诉我们；如果状态稳定，我也可以帮您确认下一次预约安排。',
    contextRows: [
      { label: '服务时间', value: '06-23 15:00' },
      { label: '核销记录', value: 'WO202606230018' },
      { label: '套餐剩余', value: '3次' },
      { label: '下次预约', value: '06-25 14:30' },
    ],
    steps: [
      { time: '今日 09:00', text: '服务后24小时回访任务生成。', done: true },
      { time: '今日 10:10', text: '电话回访完成，客户反馈满意。', done: true },
      { time: '今日 10:25', text: '已确认下次预约。', done: true },
    ],
  },
  {
    no: 'PSF202606240002',
    serviceRecord: 'SR202606230022',
    customer: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    serviceItem: '经络调理',
    staff: '李佳',
    stage: '24小时回访',
    result: '异常反馈',
    resultType: 'danger',
    bookingStatus: '暂停预约',
    satisfaction: '不满意',
    summary: '客户反馈服务体验不佳，已暂停后续服务并升级主管处理。',
    tags: ['异常反馈', '高风险', '主管介入'],
    script: '您好，我们先确认您当前的感受和主要诉求。后续服务会先暂停安排，由主管进一步跟进。如果现在有明显不适或紧急情况，建议及时咨询专业医疗机构。',
    contextRows: [
      { label: '服务时间', value: '06-23 11:00' },
      { label: '客诉单', value: 'CP202606240001' },
      { label: '套餐状态', value: '已冻结' },
      { label: '风险等级', value: '高风险' },
    ],
    steps: [
      { time: '今日 08:50', text: '服务后回访任务生成。', done: true },
      { time: '今日 09:20', text: '客户反馈异常体验。', done: true },
      { time: '今日 09:30', text: '已升级主管并暂停自动预约。', warn: true },
    ],
  },
  {
    no: 'PSF202606240003',
    serviceRecord: 'SR202606220016',
    customer: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    serviceItem: '睡眠改善',
    staff: '张晓丽',
    stage: '72小时回访',
    result: '需观察',
    resultType: 'warning',
    bookingStatus: '待确认',
    satisfaction: '4星',
    summary: '客户反馈睡眠略有改善，希望观察两天后再确认下次预约。',
    tags: ['72小时', '需复访', '睡眠改善'],
    script: '您好，想了解您这两天睡眠和疲劳状态是否有变化。我们可以先记录您的反馈，再根据复评结果确认下一步服务建议。',
    contextRows: [
      { label: '服务时间', value: '06-22 16:00' },
      { label: '健康评分', value: '82分' },
      { label: '套餐剩余', value: '1次' },
      { label: '复访时间', value: '06-26 10:00' },
    ],
    steps: [
      { time: '今日 10:00', text: '72小时回访完成。', done: true },
      { time: '今日 10:15', text: '客户希望继续观察。', done: true },
      { time: '06-26 10:00', text: '系统已生成二次复访任务。', warn: true },
    ],
  },
]

const selected = ref<PostServiceFollowup>(followups[0])

const qualityCards = [
  { title: '24小时完成率', value: '94.1%', text: '较上周 +3.2%' },
  { title: '服务满意率', value: '92.8%', text: '满意/非常满意占比' },
  { title: '异常闭环', value: '4项', text: '全部进入主管看板', warn: true },
  { title: '复约转化', value: '21项', text: '已创建下一次预约' },
]

const actions = ['电话回访', '微信触达', '记录反馈', '创建复约', '升级异常', '写入评价']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.post-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.service-card,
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
  max-width: 860px;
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
.quality-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.quality-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.customer span,
.service-grid span,
.panel-title span,
.context-list span,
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

.summary-grid .red {
  border-color: #ffd8d8;
}

.summary-grid .orange {
  border-color: #ffe2b8;
}

.post-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.post-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.service-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.service-head,
.customer,
.focus-head,
.panel-title,
.context-list p {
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

.service-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.service-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.service-list article:hover,
.service-list article.active {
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

.service-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.service-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.service-grid div,
.context-list p,
.script-box,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.service-grid strong {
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

.quality-board article {
  display: grid;
  gap: 6px;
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
  font-size: 36px;
}

.score-box span {
  color: rgba(255, 255, 255, 0.76);
}

.context-list,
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
