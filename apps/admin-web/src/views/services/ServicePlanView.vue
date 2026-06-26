<template>
  <section class="plan-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">调理服务 / 调理方案</p>
        <h1>调理方案</h1>
        <p>调理方案承接健康评估和AI报告审核结果，用于规划服务阶段、项目组合、频次、风险确认和复评节点。方案通过后才能进入报价或预约。</p>
      </div>
      <div class="head-actions">
        <el-button>复制方案</el-button>
        <el-button type="primary" @click="showMessage('已创建调理方案草稿')">新建方案</el-button>
      </div>
    </header>

    <section class="plan-tabs">
      <button v-for="item in tabs" :key="item.label" :class="{ active: item.active }">
        <strong>{{ item.value }}</strong>
        <span>{{ item.label }}</span>
      </button>
    </section>

    <div class="plan-layout">
      <main class="plan-main">
        <section class="filter-card">
          <el-input placeholder="搜索客户 / 方案编号 / 顾问" clearable />
          <el-select placeholder="方案状态" clearable>
            <el-option label="草稿" value="draft" />
            <el-option label="待审核" value="review" />
            <el-option label="执行中" value="active" />
            <el-option label="已完成" value="done" />
          </el-select>
          <el-select placeholder="客户阶段" clearable>
            <el-option label="产后恢复期" value="postpartum" />
            <el-option label="孕期" value="pregnancy" />
            <el-option label="普通成人" value="adult" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="plan-card" v-for="plan in plans" :key="plan.no" :class="{ active: selectedPlan.no === plan.no }" @click="selectedPlan = plan">
          <div class="plan-head">
            <div>
              <span>{{ plan.no }}</span>
              <h2>{{ plan.customer }} · {{ plan.name }}</h2>
              <p>{{ plan.summary }}</p>
            </div>
            <div class="plan-tags">
              <el-tag :type="plan.statusType">{{ plan.status }}</el-tag>
              <el-tag :type="plan.riskType">{{ plan.risk }}</el-tag>
            </div>
          </div>

          <div class="plan-meta">
            <div v-for="item in plan.meta" :key="item.label">
              <strong>{{ item.value }}</strong>
              <span>{{ item.label }}</span>
            </div>
          </div>

          <div class="stage-list">
            <article v-for="stage in plan.stages" :key="stage.name">
              <strong>{{ stage.name }}</strong>
              <span>{{ stage.period }}</span>
              <p>{{ stage.items }}</p>
            </article>
          </div>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedPlan.customer }}</h2>
              <p>{{ selectedPlan.no }} · {{ selectedPlan.name }}</p>
            </div>
            <el-tag :type="selectedPlan.statusType">{{ selectedPlan.status }}</el-tag>
          </div>
          <div class="goal-box">
            <span>方案目标</span>
            <strong>{{ selectedPlan.goal }}</strong>
            <small>{{ selectedPlan.source }}</small>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>项目组合</strong>
            <span>执行和报价引用</span>
          </div>
          <div class="item-list">
            <div v-for="item in selectedPlan.items" :key="item.name">
              <strong>{{ item.name }}</strong>
              <span>{{ item.times }} 次 · {{ item.frequency }}</span>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>审核与限制</strong>
            <span>发布前确认</span>
          </div>
          <div class="rule-list">
            <p v-for="rule in selectedPlan.rules" :key="rule.title" :class="rule.tone">
              <strong>{{ rule.title }}</strong>
              <span>{{ rule.desc }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>下一步</strong>
            <span>业务流向</span>
          </div>
          <div class="next-list">
            <button v-for="item in nextActions" :key="item" @click="showMessage(`已进入：${item}`)">{{ item }}</button>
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

interface PlanItem {
  no: string
  customer: string
  name: string
  summary: string
  status: string
  statusType: TagType
  risk: string
  riskType: TagType
  goal: string
  source: string
  meta: Array<{ label: string; value: string }>
  stages: Array<{ name: string; period: string; items: string }>
  items: Array<{ name: string; times: string; frequency: string }>
  rules: Array<{ title: string; desc: string; tone: string }>
}

const tabs = [
  { label: '全部方案', value: '126', active: true },
  { label: '草稿', value: '18', active: false },
  { label: '待审核', value: '12', active: false },
  { label: '执行中', value: '72', active: false },
  { label: '高风险限制', value: '6', active: false },
]

const plans: PlanItem[] = [
  {
    no: 'SP202606230001',
    customer: '李女士',
    name: '产后阶段调理方案',
    summary: '根据产后阶段评估和AI报告审核结果，规划三阶段服务、复评和回访。',
    status: '待审核',
    statusType: 'warning',
    risk: '低风险',
    riskType: 'success',
    goal: '改善睡眠、肩颈状态和产后阶段恢复体验',
    source: '评估 AS202606230001 · 报告 HR202606230001',
    meta: [
      { label: '计划周期', value: '28天' },
      { label: '服务次数', value: '8次' },
      { label: '预计金额', value: '¥5,280' },
      { label: '负责人', value: '张晓丽' },
    ],
    stages: [
      { name: '启动期', period: '第1周', items: '产后恢复调理 2次，服务后回访 1次' },
      { name: '强化期', period: '第2-3周', items: '产后恢复调理 4次，睡眠改善调理 1次' },
      { name: '复评期', period: '第4周', items: '复评问卷，方案调整，报告解读' },
    ],
    items: [
      { name: '产后恢复调理', times: '6', frequency: '每周2次' },
      { name: '睡眠改善调理', times: '2', frequency: '每周1次' },
    ],
    rules: [
      { title: '审核要求', desc: '方案发布前需健康顾问确认服务频次和客户授权。', tone: 'warn' },
      { title: '风险限制', desc: '低风险，可进入报价流程。', tone: 'ok' },
      { title: '复评节点', desc: '第14天和第28天自动生成复评计划。', tone: 'ok' },
    ],
  },
  {
    no: 'SP202606230002',
    customer: '王女士',
    name: '孕期舒缓方案',
    summary: '孕期客户服务前需确认禁忌，仅保留低强度舒缓和生活方式建议。',
    status: '草稿',
    statusType: 'info',
    risk: '需确认',
    riskType: 'warning',
    goal: '阶段性舒缓肩颈不适反馈，保持服务边界和风险提示',
    source: '评估 AS202606230002 · 风险规则 RR-PREG-002',
    meta: [
      { label: '计划周期', value: '14天' },
      { label: '服务次数', value: '3次' },
      { label: '预计金额', value: '¥1,560' },
      { label: '负责人', value: '李佳' },
    ],
    stages: [
      { name: '确认期', period: '服务前', items: '人工确认孕期阶段和服务禁忌' },
      { name: '舒缓期', period: '第1-2周', items: '孕期肩颈舒缓 3次，服务后回访 2次' },
      { name: '复评期', period: '第14天', items: '复评舒适度和风险提示' },
    ],
    items: [
      { name: '孕期肩颈舒缓', times: '3', frequency: '顾问确认后预约' },
    ],
    rules: [
      { title: '审核要求', desc: '必须专业人员确认后才能进入报价。', tone: 'warn' },
      { title: '风险限制', desc: '未确认前不允许自动预约服务项目。', tone: 'warn' },
      { title: '服务边界', desc: '不展示高强度项目建议。', tone: 'ok' },
    ],
  },
]

const selectedPlan = ref<PlanItem>(plans[0])

const nextActions = ['创建报价单', '提交方案审核', '生成客户沟通版', '创建复评计划']

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.plan-page {
  display: grid;
  gap: 18px;
  min-width: 1080px;
}

.page-head {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 26px 28px;
  border: 1px solid #deebe7;
  border-radius: 18px;
  background: linear-gradient(135deg, #f8fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-head h1 { margin: 8px 0 10px; color: #132521; font-size: 32px; }
.page-head p { max-width: 850px; margin: 0; color: #5d6d78; line-height: 1.8; }
.head-actions { display: flex; align-items: flex-start; gap: 10px; }

.plan-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  padding: 8px;
  border: 1px solid #e4eeea;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.9);
}

.plan-tabs button {
  min-width: 136px;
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

.plan-tabs button.active {
  color: #0f766e;
  background: #eefaf6;
}

.plan-tabs strong {
  color: inherit;
  font-size: 20px;
}

.plan-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 360px;
  gap: 16px;
}

.plan-main,
.detail-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.filter-card,
.plan-card,
.detail-card {
  border: 1px solid #e2e9e6;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.filter-card {
  display: grid;
  grid-template-columns: minmax(260px, 1.6fr) repeat(2, minmax(150px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.plan-card {
  display: grid;
  gap: 14px;
  padding: 20px;
  cursor: pointer;
}

.plan-card.active {
  border-color: rgba(47, 185, 143, 0.55);
  background:
    radial-gradient(circle at 95% 10%, rgba(47, 185, 143, 0.12), transparent 24%),
    #fff;
}

.plan-head,
.detail-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
}

.plan-head span,
.detail-head p {
  color: #6d7b88;
}

.plan-head h2,
.detail-head h2 {
  margin: 6px 0 8px;
  color: #152033;
  font-size: 22px;
}

.plan-head p {
  margin: 0;
  color: #5d6d78;
  line-height: 1.7;
}

.plan-tags {
  display: flex;
  gap: 8px;
  align-items: flex-start;
}

.plan-meta,
.stage-list {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 10px;
}

.plan-meta div,
.stage-list article,
.item-list div,
.rule-list p,
.next-list button {
  border-radius: 12px;
  background: #f7faf9;
}

.plan-meta div,
.stage-list article {
  padding: 14px;
}

.plan-meta strong,
.plan-meta span,
.stage-list strong,
.stage-list span,
.item-list strong,
.item-list span,
.rule-list strong,
.rule-list span {
  display: block;
}

.plan-meta strong,
.stage-list strong,
.item-list strong,
.rule-list strong {
  color: #152033;
}

.plan-meta span,
.stage-list span,
.stage-list p,
.item-list span,
.rule-list span {
  margin-top: 6px;
  color: #6d7b88;
  line-height: 1.6;
}

.detail-card {
  padding: 18px;
}

.goal-box {
  display: grid;
  gap: 6px;
  padding: 18px;
  border-radius: 14px;
  background: #eefaf6;
}

.goal-box span,
.goal-box small {
  color: #6d7b88;
}

.goal-box strong {
  color: #0f766e;
  line-height: 1.5;
}

.panel-head {
  margin-bottom: 12px;
}

.panel-head strong,
.panel-head span {
  display: block;
}

.panel-head strong {
  color: #152033;
}

.panel-head span {
  margin-top: 4px;
  color: #6d7b88;
}

.item-list,
.rule-list,
.next-list {
  display: grid;
  gap: 10px;
}

.item-list div,
.rule-list p,
.next-list button {
  margin: 0;
  padding: 13px;
}

.rule-list p.ok {
  background: #eefaf6;
}

.rule-list p.warn {
  background: #fff8ed;
}

.next-list button {
  border: 0;
  color: #0f766e;
  text-align: left;
  cursor: pointer;
}
</style>
