<template>
  <section v-if="sectionId === '1'" class="assessment-page">
    <header class="assessment-hero">
      <div>
        <p class="eyebrow">健康评估作业台</p>
        <h1>评估记录</h1>
        <p>
          重点处理评估问卷、健康评分、风险触发、复评计划和AI报告前置数据。这里不做经营大盘，只服务评估作业闭环。
        </p>
      </div>
      <div class="hero-panel">
        <span>当前优先处理</span>
        <strong>高风险待复核 5 份</strong>
        <small>发布报告或推荐服务前必须人工确认</small>
      </div>
    </header>

    <div class="status-tabs">
      <button v-for="item in assessmentTabs" :key="item.label" :class="{ active: item.active }">
        <strong>{{ item.value }}</strong>
        <span>{{ item.label }}</span>
      </button>
    </div>

    <section class="filter-panel">
      <div class="filter-title">
        <strong>筛选评估记录</strong>
        <span>默认按最近评估时间排序，手机号等敏感字段仅脱敏展示。</span>
      </div>
      <div class="filter-grid">
        <el-input placeholder="搜索客户姓名/手机号/评估编号" clearable />
        <el-select placeholder="评估模板" clearable>
          <el-option label="产后阶段评估" value="postpartum" />
          <el-option label="孕期舒适度评估" value="pregnancy" />
          <el-option label="肩颈腰背状态评估" value="body" />
        </el-select>
        <el-select placeholder="评估状态" clearable>
          <el-option label="已完成" value="done" />
          <el-option label="待补全" value="draft" />
          <el-option label="待复核" value="review" />
        </el-select>
        <el-select placeholder="风险等级" clearable>
          <el-option label="低风险" value="low" />
          <el-option label="中风险" value="middle" />
          <el-option label="高风险" value="high" />
        </el-select>
        <el-date-picker type="daterange" start-placeholder="开始日期" end-placeholder="结束日期" />
        <div class="filter-actions">
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
          <el-button>导出</el-button>
        </div>
      </div>
    </section>

    <div class="assessment-layout">
      <section class="assessment-card span-2 records-card">
        <div class="card-head">
          <div>
            <h2>评估记录列表</h2>
            <p>围绕“能否进入报告、是否需要复核、下一步做什么”组织列表。</p>
          </div>
          <div class="head-actions">
            <el-button>批量复核</el-button>
            <el-button type="primary">新建评估</el-button>
          </div>
        </div>

        <el-table :data="assessmentRows" stripe>
          <el-table-column prop="no" label="评估编号" min-width="150" />
          <el-table-column prop="customer" label="客户" min-width="110" />
          <el-table-column prop="template" label="评估模板" min-width="150" />
          <el-table-column prop="score" label="健康评分" min-width="100" />
          <el-table-column label="风险等级" min-width="100">
            <template #default="{ row }">
              <el-tag :type="row.riskType">{{ row.risk }}</el-tag>
            </template>
          </el-table-column>
          <el-table-column prop="owner" label="负责人" min-width="100" />
          <el-table-column prop="status" label="状态" min-width="100" />
          <el-table-column prop="next" label="下一步" min-width="170" />
          <el-table-column label="操作" width="160" fixed="right">
            <template #default="{ row }">
              <el-button link type="primary" @click="selectedRecord = row">查看</el-button>
              <el-button link>处理</el-button>
            </template>
          </el-table-column>
        </el-table>
      </section>

      <aside class="assessment-card detail-card">
        <div class="card-head compact">
          <h2>评估审阅</h2>
          <el-tag :type="selectedRecord.riskType">{{ selectedRecord.risk }}</el-tag>
        </div>
        <div class="customer-brief">
          <strong>{{ selectedRecord.customer }}</strong>
          <span>{{ selectedRecord.stage }} · {{ selectedRecord.template }}</span>
          <small>{{ selectedRecord.no }}</small>
        </div>
        <div class="score-ring">
          <strong>{{ selectedRecord.score }}</strong>
          <span>健康评分</span>
        </div>
        <div class="focus-list">
          <p v-for="item in selectedRecord.focus" :key="item">{{ item }}</p>
        </div>
        <div class="detail-actions">
          <el-button type="primary">进入评估详情</el-button>
          <el-button>创建复评计划</el-button>
        </div>
      </aside>

      <section class="assessment-card">
        <div class="card-head compact">
          <h2>风险触发重点</h2>
          <span class="muted">用于人工判断</span>
        </div>
        <div class="risk-bars">
          <div v-for="item in riskTriggers" :key="item.name">
            <strong>{{ item.name }}</strong>
            <span>{{ item.value }} 条</span>
            <div><i :style="{ width: `${item.percent}%` }"></i></div>
          </div>
        </div>
      </section>

      <section class="assessment-card span-2">
        <div class="card-head compact">
          <h2>复评与报告衔接</h2>
          <span class="muted">下一步动作</span>
        </div>
        <div class="review-list action-list">
          <p v-for="item in reviewPlans" :key="item">{{ item }}</p>
        </div>
      </section>
    </div>
  </section>

  <NewAssessmentView v-else-if="sectionId === '2'" />
  <QuestionnaireTemplateView v-else-if="sectionId === '3'" />
  <QuestionnaireEditorView v-else-if="sectionId === '4'" />
  <ScoringRulesView v-else-if="sectionId === '5'" />
  <RiskTriggerRulesView v-else-if="sectionId === '6'" />
  <ReassessmentPlanView v-else-if="sectionId === '7'" />
  <AssessmentStatsView v-else-if="sectionId === '8'" />

  <section v-else class="assessment-placeholder">
    <h1>{{ fallbackTitle }}</h1>
    <p>该页面已接入健康评估菜单，后续可按评估记录的视觉体系继续扩展。</p>
  </section>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { useRoute } from 'vue-router'
import NewAssessmentView from './NewAssessmentView.vue'
import QuestionnaireTemplateView from './QuestionnaireTemplateView.vue'
import QuestionnaireEditorView from './QuestionnaireEditorView.vue'
import ScoringRulesView from './ScoringRulesView.vue'
import RiskTriggerRulesView from './RiskTriggerRulesView.vue'
import ReassessmentPlanView from './ReassessmentPlanView.vue'
import AssessmentStatsView from './AssessmentStatsView.vue'

type RiskType = 'success' | 'warning' | 'danger'

interface AssessmentRow {
  no: string
  customer: string
  stage: string
  template: string
  score: string
  risk: string
  riskType: RiskType
  owner: string
  status: string
  next: string
  focus: string[]
}

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const fallbackTitles: Record<string, string> = {
  '2': '新建评估',
  '3': '问卷模板',
  '4': '问卷编辑器',
  '5': '评分规则',
  '6': '风险触发规则',
  '7': '复评计划',
  '8': '评估统计',
}

const fallbackTitle = computed(() => fallbackTitles[sectionId.value] || '健康评估')

const assessmentTabs = [
  { label: '全部记录', value: '186', active: true },
  { label: '待补全', value: '12', active: false },
  { label: '待复核', value: '9', active: false },
  { label: '高风险', value: '5', active: false },
  { label: '待生成报告', value: '28', active: false },
]

const assessmentRows: AssessmentRow[] = [
  {
    no: 'AS202606230001',
    customer: '李女士',
    stage: '产后恢复期',
    template: '产后阶段评估',
    score: '82',
    risk: '低风险',
    riskType: 'success',
    owner: '张晓丽',
    status: '已完成',
    next: '生成AI报告草稿',
    focus: ['睡眠质量偏低，建议安排服务后回访。', '肩颈状态需持续观察，可进入阶段性复评。', '饮水和轻运动习惯有改善空间。'],
  },
  {
    no: 'AS202606230002',
    customer: '王女士',
    stage: '孕期28周',
    template: '孕期舒适度评估',
    score: '76',
    risk: '中风险',
    riskType: 'warning',
    owner: '李佳',
    status: '待复核',
    next: '服务前人工确认',
    focus: ['孕期阶段需标记服务禁忌确认。', '肩颈放松项目仅保留低强度服务建议。', '建议由专业审核人员复核报告表达。'],
  },
  {
    no: 'AS202606230003',
    customer: '陈女士',
    stage: '普通成人',
    template: '肩颈腰背状态评估',
    score: '61',
    risk: '高风险',
    riskType: 'danger',
    owner: '客服主管',
    status: '待处理',
    next: '暂停自动推荐',
    focus: ['高风险标识已同步客户详情和预约页面。', '自动调理建议已限制，需人工确认。', '建议客户咨询专业医疗机构后再安排服务。'],
  },
  {
    no: 'AS202606230004',
    customer: '周女士',
    stage: '睡眠改善',
    template: '生活方式评估',
    score: '78',
    risk: '低风险',
    riskType: 'success',
    owner: '陈婷婷',
    status: '已完成',
    next: '创建复评计划',
    focus: ['疲劳感评分较上次下降。', '作息建议已进入回访话术。', '建议14天后复评睡眠质量。'],
  },
]

const selectedRecord = ref<AssessmentRow>(assessmentRows[0])

const riskTriggers = [
  { name: '服务禁忌', value: '8', percent: 72 },
  { name: '睡眠疲劳', value: '6', percent: 54 },
  { name: '孕产阶段', value: '5', percent: 46 },
  { name: '客户主诉', value: '4', percent: 36 },
]

const reviewPlans = [
  '李女士：评估完整，可进入AI报告草稿生成，发布前仍需人工审核。',
  '王女士：孕期阶段需服务前确认，报告表达需专业审核人员复核。',
  '周女士：建议创建14天复评计划，并同步服务后回访任务。',
  '陈女士：高风险记录限制自动推荐，处理结果未记录前不进入服务建议。',
]
</script>

<style scoped lang="scss">
.assessment-page {
  display: grid;
  gap: 18px;
}

.assessment-hero {
  min-height: 224px;
  display: flex;
  justify-content: space-between;
  gap: 24px;
  padding: 32px;
  border: 1px solid rgba(218, 232, 228, 0.9);
  border-radius: 18px;
  background:
    radial-gradient(circle at 84% 16%, rgba(47, 185, 143, 0.2), transparent 30%),
    radial-gradient(circle at 12% 90%, rgba(75, 143, 216, 0.14), transparent 28%),
    linear-gradient(135deg, #f7fcfb 0%, #eef8f5 58%, #fff 100%);
  box-shadow: 0 22px 60px rgba(28, 55, 50, 0.08);
}

.eyebrow {
  margin: 0;
  color: #1f9a78;
  font-size: 13px;
  font-weight: 700;
}

.assessment-hero h1 {
  margin: 8px 0 12px;
  color: #132521;
  font-size: 34px;
}

.assessment-hero p {
  max-width: 780px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.hero-panel {
  width: 260px;
  min-width: 260px;
  display: grid;
  align-content: center;
  gap: 8px;
  padding: 24px;
  border-radius: 20px;
  color: #fff;
  background:
    radial-gradient(circle at 86% 20%, rgba(255, 255, 255, 0.28), transparent 28%),
    linear-gradient(135deg, #0f766e, #2fb98f);
  box-shadow: 0 18px 42px rgba(22, 133, 113, 0.24);
}

.hero-panel strong {
  font-size: 24px;
  line-height: 1.35;
}

.hero-panel small {
  opacity: 0.86;
}

.filter-panel,
.assessment-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.green { color: #20a36b; }
.blue { color: #4b8fd8; }
.cyan { color: #09aeb3; }
.purple { color: #8d5ce6; }
.orange { color: #f09a2a; }
.red { color: #e65a5a; }

.status-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  padding: 8px;
  border: 1px solid #e4eeea;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.9);
  box-shadow: 0 12px 34px rgba(31, 45, 43, 0.05);
}

.status-tabs button {
  min-width: 132px;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 11px 14px;
  border: 0;
  border-radius: 10px;
  background: transparent;
  color: #60707c;
  cursor: pointer;
}

.status-tabs button.active {
  color: #0f766e;
  background: #eefaf6;
}

.status-tabs strong {
  color: inherit;
  font-size: 20px;
}

.filter-panel {
  padding: 18px;
}

.filter-title {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
}

.filter-title strong {
  color: #152033;
}

.filter-title span {
  color: #6d7b88;
}

.filter-grid {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 12px;
  align-items: center;
}

.filter-actions {
  display: flex;
  gap: 8px;
  justify-content: flex-end;
}

.assessment-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.assessment-card {
  padding: 20px;
}

.records-card {
  min-height: 530px;
}

.span-2 {
  grid-column: span 2;
}

.span-3 {
  grid-column: 1 / -1;
}

.card-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 18px;
}

.card-head.compact {
  align-items: center;
}

.card-head h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.card-head p,
.muted {
  margin: 6px 0 0;
  color: #6d7b88;
}

.head-actions {
  display: flex;
  gap: 8px;
}

.detail-actions {
  display: grid;
  gap: 10px;
}

.detail-card {
  background:
    linear-gradient(180deg, rgba(255, 255, 255, 0.98), rgba(247, 251, 250, 0.96)),
    radial-gradient(circle at 88% 18%, rgba(47, 185, 143, 0.14), transparent 28%);
}

.customer-brief {
  display: grid;
  gap: 6px;
  padding: 16px;
  border-radius: 14px;
  background: #f7faf9;
}

.customer-brief strong {
  color: #152033;
  font-size: 22px;
}

.customer-brief span,
.customer-brief small {
  color: #6d7b88;
}

.score-ring {
  width: 170px;
  height: 170px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 4px;
  margin: 22px auto;
  border-radius: 50%;
  background:
    radial-gradient(circle at center, #fff 0 54%, transparent 55%),
    conic-gradient(#2fb98f 0 82%, #edf3f1 82% 100%);
}

.score-ring strong {
  color: #152033;
  font-size: 42px;
}

.score-ring span {
  color: #6d7b88;
}

.focus-list,
.risk-bars,
.review-list {
  display: grid;
  gap: 12px;
}

.focus-list p,
.review-list p {
  margin: 0;
  padding: 14px;
  border-radius: 12px;
  color: #51626f;
  line-height: 1.7;
  background: #f7faf9;
}

.risk-bars > div {
  padding: 14px;
  border-radius: 12px;
  background: #f7faf9;
}

.risk-bars strong,
.risk-bars span {
  display: block;
}

.risk-bars strong {
  color: #152033;
}

.risk-bars span {
  margin: 7px 0 10px;
  color: #6d7b88;
}

.risk-bars div div {
  height: 12px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf3f1;
}

.risk-bars i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #f0a23a, #e65a5a);
}

.action-list {
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.assessment-placeholder {
  min-height: 520px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.assessment-placeholder h1 {
  margin: 0;
  color: #152033;
}

.assessment-placeholder p {
  margin: 0;
  color: #6d7b88;
}

@media (max-width: 1320px) {
  .assessment-layout {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .filter-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}

@media (max-width: 900px) {
  .assessment-hero {
    flex-direction: column;
  }

  .hero-panel {
    width: 100%;
  }

  .assessment-layout,
  .filter-grid,
  .action-list {
    grid-template-columns: 1fr;
  }

  .span-2 {
    grid-column: auto;
  }
}
</style>
