<template>
  <section class="exception-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">调理服务 / 服务异常</p>
        <h1>服务异常</h1>
        <p>用于管理服务过程中出现的客户不适反馈、流程偏差、迟到爽约、记录缺失、风险命中和核销限制。异常必须有负责人、处理动作和闭环结果。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出异常</el-button>
        <el-button type="primary" @click="notice('已新建服务异常单')">新建异常</el-button>
      </div>
    </header>

    <section class="filter-card">
      <el-input placeholder="搜索客户 / 服务单号 / 异常编号 / 负责人" clearable />
      <el-select placeholder="异常等级" clearable>
        <el-option label="低风险" value="low" />
        <el-option label="中风险" value="middle" />
        <el-option label="高风险" value="high" />
        <el-option label="紧急" value="urgent" />
      </el-select>
      <el-select placeholder="处理状态" clearable>
        <el-option label="待处理" value="pending" />
        <el-option label="处理中" value="processing" />
        <el-option label="待复核" value="review" />
        <el-option label="已闭环" value="closed" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <section class="status-row">
      <article v-for="item in statusCards" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.desc }}</small>
      </article>
    </section>

    <div class="exception-layout">
      <main class="exception-list">
        <article
          v-for="item in exceptions"
          :key="item.no"
          class="exception-card"
          :class="{ active: selected.no === item.no }"
          @click="selected = item"
        >
          <div class="card-head">
            <div>
              <span>{{ item.no }} · {{ item.serviceNo }}</span>
              <h2>{{ item.customer }} · {{ item.type }}</h2>
              <p>{{ item.summary }}</p>
            </div>
            <div class="tags">
              <el-tag :type="item.levelType">{{ item.level }}</el-tag>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>
          </div>

          <div class="meta-grid">
            <div v-for="meta in item.meta" :key="meta.label">
              <span>{{ meta.label }}</span>
              <strong>{{ meta.value }}</strong>
            </div>
          </div>

          <div class="timeline">
            <div v-for="node in item.timeline" :key="node.title" :class="{ done: node.done, current: node.current }">
              <b></b>
              <strong>{{ node.title }}</strong>
              <span>{{ node.time }}</span>
            </div>
          </div>

          <div class="card-actions">
            <el-button @click.stop="notice(`已查看 ${item.no}`)">查看</el-button>
            <el-button @click.stop="notice(`已指派 ${item.owner}`)">指派</el-button>
            <el-button type="primary" @click.stop="notice(`${item.no} 已提交复核`)">提交复核</el-button>
          </div>
        </article>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前异常</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.type }}</p>
            </div>
            <el-tag :type="selected.levelType">{{ selected.level }}</el-tag>
          </div>
          <div class="lock-box">
            <strong>{{ selected.lockTitle }}</strong>
            <span>{{ selected.lockText }}</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>处理要求</strong>
            <span>闭环前必须完成</span>
          </div>
          <div class="require-list">
            <p v-for="item in selected.requires" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>业务影响</strong>
            <span>自动限制</span>
          </div>
          <div class="impact-grid">
            <div v-for="item in selected.impacts" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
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

interface ServiceException {
  no: string
  serviceNo: string
  customer: string
  type: string
  summary: string
  level: string
  levelType: TagType
  status: string
  statusType: TagType
  owner: string
  lockTitle: string
  lockText: string
  meta: Array<{ label: string; value: string }>
  timeline: Array<{ title: string; time: string; done: boolean; current?: boolean }>
  requires: Array<{ title: string; text: string; warn?: boolean }>
  impacts: Array<{ label: string; value: string }>
}

const statusCards = [
  { label: '今日新增', value: '8', desc: '服务过程上报', tone: 'blue' },
  { label: '待处理', value: '13', desc: '需负责人响应', tone: 'orange' },
  { label: '高风险', value: '4', desc: '限制自动核销', tone: 'red' },
  { label: '已闭环', value: '26', desc: '本周处理完成', tone: 'green' },
]

const exceptions: ServiceException[] = [
  {
    no: 'EX202606230001',
    serviceNo: 'SR202606230002',
    customer: '王女士',
    type: '孕期服务复核',
    summary: '孕期肩颈舒缓服务后客户仍反馈担心睡眠，缺少主管复核，系统限制自动核销。',
    level: '中风险',
    levelType: 'warning',
    status: '处理中',
    statusType: 'warning',
    owner: '客服主管',
    lockTitle: '已限制自动核销',
    lockText: '客户确认、主管复核和服务后回访完成前，不触发核销收入和服务提成。',
    meta: [
      { label: '所属门店', value: '杭州西湖店' },
      { label: '调理师', value: '李佳' },
      { label: '上报来源', value: '服务记录' },
      { label: '上报时间', value: '今日 11:10' },
      { label: '处理人', value: '客服主管' },
      { label: '截止时间', value: '今日 18:00' },
    ],
    timeline: [
      { title: '异常上报', time: '10:58', done: true },
      { title: '自动限制', time: '10:59', done: true },
      { title: '负责人处理', time: '进行中', done: false, current: true },
      { title: '主管复核', time: '待处理', done: false },
      { title: '闭环归档', time: '待处理', done: false },
    ],
    requires: [
      { title: '补全服务记录', text: '补齐服务后附件、客户确认和调理师备注。' },
      { title: '主管复核', text: '确认服务过程、客户反馈和下一步建议。', warn: true },
      { title: '回访闭环', text: '完成24小时回访，记录客户当前状态。' },
    ],
    impacts: [
      { label: '套餐核销', value: '暂停' },
      { label: '核销收入', value: '不确认' },
      { label: '服务提成', value: '不触发' },
      { label: '客户标识', value: '需关注' },
    ],
  },
  {
    no: 'EX202606230002',
    serviceNo: 'SR202606230006',
    customer: '刘女士',
    type: '客户不适反馈',
    summary: '服务后客户反馈腰背不适感加重，需要暂停自动推荐并建议咨询专业医疗机构。',
    level: '高风险',
    levelType: 'danger',
    status: '待复核',
    statusType: 'danger',
    owner: '专业审核人员',
    lockTitle: '已暂停相关服务推荐',
    lockText: '风险处理结果闭环前，不允许自动预约高风险项目，不允许自动发布服务建议。',
    meta: [
      { label: '所属门店', value: '上海静安店' },
      { label: '调理师', value: '陈婷婷' },
      { label: '上报来源', value: '客户回访' },
      { label: '上报时间', value: '今日 14:20' },
      { label: '处理人', value: '专业审核人员' },
      { label: '截止时间', value: '今日 16:00' },
    ],
    timeline: [
      { title: '客户反馈', time: '14:20', done: true },
      { title: '风险升级', time: '14:23', done: true },
      { title: '专业复核', time: '进行中', done: false, current: true },
      { title: '处理结果', time: '待处理', done: false },
      { title: '解除限制', time: '待处理', done: false },
    ],
    requires: [
      { title: '专业人员确认', text: '人工确认服务记录、风险描述和客户反馈。', warn: true },
      { title: '风险提示', text: '如出现明显不适或持续加重，建议咨询专业医疗机构。', warn: true },
      { title: '后续跟进', text: '记录处理结果，必要时暂停后续服务安排。' },
    ],
    impacts: [
      { label: '自动预约', value: '限制' },
      { label: 'AI建议', value: '需审核' },
      { label: '套餐核销', value: '复核后' },
      { label: '风险标识', value: '高风险' },
    ],
  },
]

const selected = ref<ServiceException>(exceptions[0])

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.exception-page {
  display: grid;
  gap: 18px;
  min-width: 1120px;
}

.page-hero {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 28px;
  border: 1px solid #dcebe7;
  border-radius: 20px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 60%, #fff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 880px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }

.filter-card {
  display: grid;
  grid-template-columns: minmax(320px, 1.8fr) repeat(2, minmax(160px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
  border: 1px solid #e1eae7;
  border-radius: 16px;
  background: #fff;
  box-shadow: 0 14px 36px rgba(31, 45, 43, 0.05);
}

.status-row {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.status-row article,
.exception-card,
.detail-card {
  border: 1px solid #e0e9e6;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 44px rgba(31, 45, 43, 0.06);
}

.status-row article {
  padding: 18px;
  box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31, 45, 43, 0.05);
}

.status-row article.orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31, 45, 43, 0.05); }
.status-row article.red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31, 45, 43, 0.05); }
.status-row article.green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31, 45, 43, 0.05); }
.status-row span { color: #60717f; }
.status-row strong { display: block; margin: 8px 0; color: #152033; font-size: 30px; }
.status-row small { color: #7b8994; }

.exception-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 380px;
  gap: 16px;
  align-items: start;
}

.exception-list,
.detail-panel {
  display: grid;
  gap: 16px;
}

.exception-card {
  padding: 22px;
  cursor: pointer;
  transition: .18s ease;
}

.exception-card.active,
.exception-card:hover {
  border-color: rgba(31, 154, 120, .42);
  transform: translateY(-2px);
}

.card-head,
.detail-head,
.panel-head,
.card-actions {
  display: flex;
  justify-content: space-between;
  gap: 14px;
}

.card-head span,
.detail-head span,
.panel-head span {
  color: #7b8994;
  font-size: 13px;
}

.card-head h2,
.detail-head h2 {
  margin: 6px 0 8px;
  color: #152033;
  font-size: 22px;
}

.card-head p,
.detail-head p {
  margin: 0;
  color: #637381;
  line-height: 1.7;
}

.tags {
  display: flex;
  align-items: flex-start;
  gap: 8px;
}

.meta-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 10px;
  margin: 18px 0;
}

.meta-grid div,
.impact-grid div {
  padding: 13px;
  border-radius: 14px;
  background: #f8faf9;
}

.meta-grid span,
.impact-grid span {
  display: block;
  color: #75838f;
  font-size: 12px;
}

.meta-grid strong,
.impact-grid strong {
  display: block;
  margin-top: 6px;
  color: #172033;
}

.timeline {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 8px;
  padding: 14px;
  border-radius: 16px;
  background: #f6faf8;
}

.timeline div {
  min-height: 86px;
  padding: 12px;
  border-radius: 14px;
  background: #fff;
}

.timeline b {
  display: block;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #cbd6d2;
}

.timeline .done b { background: #18a879; box-shadow: 0 0 0 6px rgba(24, 168, 121, .12); }
.timeline .current b { background: #f2994a; box-shadow: 0 0 0 6px rgba(242, 153, 74, .13); }
.timeline strong { display: block; margin: 10px 0 5px; color: #172033; }
.timeline span { color: #73818d; font-size: 13px; }

.card-actions {
  justify-content: flex-end;
  margin-top: 16px;
}

.detail-card {
  padding: 20px;
}

.detail-card.focus {
  background: linear-gradient(135deg, #fff, #f3fbf7);
}

.lock-box {
  margin-top: 16px;
  padding: 18px;
  border-radius: 16px;
  color: #fff;
  background: linear-gradient(135deg, #172033, #ef6b73);
}

.lock-box strong,
.lock-box span {
  display: block;
}

.lock-box span {
  margin-top: 8px;
  color: rgba(255, 255, 255, .82);
  line-height: 1.7;
}

.panel-head {
  align-items: center;
  margin-bottom: 14px;
}

.panel-head strong {
  color: #172033;
  font-size: 17px;
}

.require-list,
.impact-grid {
  display: grid;
  gap: 10px;
}

.require-list p {
  margin: 0;
  padding: 14px;
  border-left: 4px solid #18a879;
  border-radius: 14px;
  background: #f8faf9;
}

.require-list p.warn {
  border-left-color: #f2994a;
  background: #fffaf2;
}

.require-list strong,
.require-list span {
  display: block;
}

.require-list strong {
  margin-bottom: 6px;
  color: #172033;
}

.require-list span {
  color: #657583;
  line-height: 1.6;
}

.impact-grid {
  grid-template-columns: repeat(2, 1fr);
}
</style>
