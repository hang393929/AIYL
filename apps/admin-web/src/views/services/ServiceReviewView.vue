<template>
  <section class="review-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">调理服务 / 服务评价</p>
        <h1>服务评价</h1>
        <p>沉淀客户对服务过程、调理师、环境、沟通和服务后感受的评价，用于服务质量改进、员工评级、回访任务和风险识别。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出评价</el-button>
        <el-button type="primary" @click="notice('已生成评价邀请')">生成评价邀请</el-button>
      </div>
    </header>

    <section class="review-summary">
      <article class="score-card">
        <span>综合评分</span>
        <strong>4.86</strong>
        <small>近30天 1,286 条评价</small>
      </article>
      <article v-for="item in summary" :key="item.label">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.desc }}</small>
      </article>
    </section>

    <section class="filter-card">
      <el-input placeholder="搜索客户 / 服务单号 / 调理师 / 评价关键词" clearable />
      <el-select placeholder="评分范围" clearable>
        <el-option label="5星" value="5" />
        <el-option label="4星" value="4" />
        <el-option label="3星及以下" value="low" />
      </el-select>
      <el-select placeholder="评价状态" clearable>
        <el-option label="已回复" value="replied" />
        <el-option label="待回复" value="pending" />
        <el-option label="需回访" value="followup" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <div class="review-layout">
      <main class="review-list">
        <article
          v-for="item in reviews"
          :key="item.no"
          class="review-card"
          :class="{ active: selected.no === item.no }"
          @click="selected = item"
        >
          <div class="review-head">
            <div class="customer">
              <img :src="item.avatar" :alt="item.customer" />
              <div>
                <span>{{ item.no }} · {{ item.serviceNo }}</span>
                <h2>{{ item.customer }} · {{ item.project }}</h2>
              </div>
            </div>
            <div class="rating">
              <strong>{{ item.score }}</strong>
              <span>★★★★★</span>
            </div>
          </div>

          <p class="comment">{{ item.comment }}</p>

          <div class="tag-row">
            <em v-for="tag in item.tags" :key="tag">{{ tag }}</em>
          </div>

          <div class="meta-grid">
            <div v-for="meta in item.meta" :key="meta.label">
              <span>{{ meta.label }}</span>
              <strong>{{ meta.value }}</strong>
            </div>
          </div>

          <div class="review-actions">
            <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            <div>
              <el-button @click.stop="notice(`已查看 ${item.customer} 的评价`)">查看</el-button>
              <el-button type="primary" @click.stop="notice('已创建评价回访任务')">回访</el-button>
            </div>
          </div>
        </article>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前评价</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.project }} · {{ selected.staff }}</p>
            </div>
            <strong>{{ selected.score }}</strong>
          </div>
          <p class="quote">{{ selected.comment }}</p>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>分项评分</strong>
            <span>服务质量维度</span>
          </div>
          <div class="dimension-list">
            <div v-for="item in selected.dimensions" :key="item.label">
              <span>{{ item.label }}</span>
              <i><b :style="{ width: `${item.value * 20}%` }"></b></i>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>系统建议</strong>
            <span>后续动作</span>
          </div>
          <div class="suggest-list">
            <p v-for="item in selected.suggestions" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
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

interface ReviewItem {
  no: string
  serviceNo: string
  customer: string
  avatar: string
  project: string
  staff: string
  score: string
  comment: string
  status: string
  statusType: TagType
  tags: string[]
  meta: Array<{ label: string; value: string }>
  dimensions: Array<{ label: string; value: number }>
  suggestions: Array<{ title: string; text: string }>
}

const summary = [
  { label: '好评率', value: '96.8%', desc: '较上月 +2.1%' },
  { label: '待回复', value: '18', desc: '需客服跟进' },
  { label: '需回访', value: '7', desc: '评分低或含风险词' },
  { label: '表扬员工', value: '42', desc: '本周新增' },
]

const reviews: ReviewItem[] = [
  {
    no: 'RV202606230001',
    serviceNo: 'SR202606230001',
    customer: '李女士',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    project: '产后恢复调理',
    staff: '张晓丽',
    score: '5.0',
    comment: '调理师沟通很细致，服务后腰背轻松很多，回访也很及时，希望下次继续安排同一位老师。',
    status: '已回复',
    statusType: 'success',
    tags: ['沟通细致', '服务后轻松', '愿意复购'],
    meta: [
      { label: '评价时间', value: '今日 11:20' },
      { label: '所属门店', value: '上海静安店' },
      { label: '服务次数', value: '第3/8次' },
      { label: '回访状态', value: '已完成' },
    ],
    dimensions: [
      { label: '服务专业度', value: 5 },
      { label: '沟通体验', value: 5 },
      { label: '环境舒适度', value: 4.8 },
      { label: '服务后感受', value: 5 },
    ],
    suggestions: [
      { title: '复购机会', text: '客户主动表达继续指定调理师，可进入顾问跟进。' },
      { title: '员工表扬', text: '建议纳入张晓丽本月服务好评记录。' },
      { title: '服务跟进', text: '下次预约前复核腰背状态和睡眠反馈。' },
    ],
  },
  {
    no: 'RV202606230002',
    serviceNo: 'SR202606230002',
    customer: '王女士',
    avatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80',
    project: '孕期肩颈舒缓',
    staff: '李佳',
    score: '3.5',
    comment: '服务态度可以，但我还是有点担心晚上睡不好，希望有人再跟我确认一下注意事项。',
    status: '需回访',
    statusType: 'warning',
    tags: ['需回访', '睡眠担忧', '孕期服务'],
    meta: [
      { label: '评价时间', value: '今日 12:05' },
      { label: '所属门店', value: '杭州西湖店' },
      { label: '服务次数', value: '第1/4次' },
      { label: '回访状态', value: '待处理' },
    ],
    dimensions: [
      { label: '服务专业度', value: 4 },
      { label: '沟通体验', value: 3.5 },
      { label: '环境舒适度', value: 4.5 },
      { label: '服务后感受', value: 3 },
    ],
    suggestions: [
      { title: '立即回访', text: '客户含担忧表达，建议2小时内由客服主管回访。' },
      { title: '风险提示', text: '如客户出现明显不适，应建议咨询专业医疗机构。' },
      { title: '服务复核', text: '孕期服务建议同步主管复核后再安排下次服务。' },
    ],
  },
]

const selected = ref<ReviewItem>(reviews[0])

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.review-page {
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
  box-shadow: 0 18px 48px rgba(31, 45, 43, .07);
}

.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 860px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }

.review-summary {
  display: grid;
  grid-template-columns: 1.25fr repeat(4, 1fr);
  gap: 12px;
}

.review-summary article,
.filter-card,
.review-card,
.detail-card {
  border: 1px solid #e0e9e6;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 44px rgba(31, 45, 43, .06);
}

.review-summary article {
  padding: 18px;
}

.review-summary .score-card {
  color: #fff;
  background: linear-gradient(135deg, #142521, #1fa87a);
}

.review-summary span,
.review-summary small {
  color: #75838f;
}

.review-summary .score-card span,
.review-summary .score-card small,
.review-summary .score-card strong {
  color: #fff;
}

.review-summary strong {
  display: block;
  margin: 8px 0;
  color: #172033;
  font-size: 30px;
}

.filter-card {
  display: grid;
  grid-template-columns: minmax(320px, 1.8fr) repeat(2, minmax(160px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.review-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 380px;
  gap: 16px;
  align-items: start;
}

.review-list,
.detail-panel {
  display: grid;
  gap: 16px;
}

.review-card {
  padding: 22px;
  cursor: pointer;
  transition: .18s ease;
}

.review-card.active,
.review-card:hover {
  border-color: rgba(31, 154, 120, .42);
  transform: translateY(-2px);
}

.review-head,
.review-actions,
.detail-head,
.panel-head {
  display: flex;
  justify-content: space-between;
  gap: 14px;
}

.customer {
  display: flex;
  align-items: center;
  gap: 12px;
}

.customer img {
  width: 54px;
  height: 54px;
  border-radius: 18px;
  object-fit: cover;
}

.customer span,
.panel-head span,
.detail-head span {
  color: #7b8994;
  font-size: 13px;
}

.customer h2,
.detail-head h2 {
  margin: 6px 0 0;
  color: #152033;
  font-size: 21px;
}

.rating {
  text-align: right;
}

.rating strong,
.detail-head strong {
  display: block;
  color: #f2994a;
  font-size: 32px;
}

.rating span {
  color: #f2b94b;
  letter-spacing: 2px;
}

.comment {
  margin: 18px 0;
  color: #4d6170;
  line-height: 1.8;
}

.tag-row {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.tag-row em {
  padding: 6px 10px;
  border-radius: 999px;
  color: #168664;
  background: #e9f8f2;
  font-style: normal;
  font-size: 12px;
}

.meta-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
  margin: 16px 0;
}

.meta-grid div {
  padding: 13px;
  border-radius: 14px;
  background: #f8faf9;
}

.meta-grid span,
.meta-grid strong {
  display: block;
}

.meta-grid span {
  color: #75838f;
  font-size: 12px;
}

.meta-grid strong {
  margin-top: 6px;
  color: #172033;
}

.review-actions {
  align-items: center;
}

.detail-card {
  padding: 20px;
}

.detail-card.focus {
  background: linear-gradient(135deg, #fff, #f3fbf7);
}

.detail-head p {
  margin: 6px 0 0;
  color: #74838f;
}

.quote {
  margin: 16px 0 0;
  padding: 16px;
  border-radius: 16px;
  color: #435564;
  background: #f8faf9;
  line-height: 1.8;
}

.panel-head {
  margin-bottom: 14px;
}

.panel-head strong {
  color: #172033;
  font-size: 17px;
}

.dimension-list,
.suggest-list {
  display: grid;
  gap: 10px;
}

.dimension-list div {
  display: grid;
  grid-template-columns: 80px 1fr 36px;
  gap: 10px;
  align-items: center;
}

.dimension-list span {
  color: #5f7180;
}

.dimension-list i {
  height: 9px;
  overflow: hidden;
  border-radius: 999px;
  background: #e6efeb;
}

.dimension-list b {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #18a879, #64caaa);
}

.dimension-list strong {
  color: #172033;
}

.suggest-list p {
  margin: 0;
  padding: 14px;
  border-radius: 14px;
  background: #f8faf9;
}

.suggest-list strong,
.suggest-list span {
  display: block;
}

.suggest-list strong {
  margin-bottom: 6px;
  color: #172033;
}

.suggest-list span {
  color: #657583;
  line-height: 1.65;
}
</style>
