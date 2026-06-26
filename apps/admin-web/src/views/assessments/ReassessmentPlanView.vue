<template>
  <section class="reassessment-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">健康评估 / 复评计划</p>
        <h1>复评计划</h1>
        <p>管理评估后的阶段性复评安排，确保风险客户、低分维度和服务后变化能被及时跟进，并回流到报告、服务建议和回访任务。</p>
      </div>
      <div class="head-actions">
        <el-button>批量提醒</el-button>
        <el-button type="primary" @click="showMessage('已创建复评计划')">新建计划</el-button>
      </div>
    </header>

    <div class="plan-shell">
      <aside class="calendar-panel">
        <div class="panel-head">
          <strong>本周复评节奏</strong>
          <span>按计划日期排程</span>
        </div>
        <div class="week-list">
          <button v-for="day in weekDays" :key="day.day" :class="{ active: day.active }">
            <span>{{ day.day }}</span>
            <strong>{{ day.count }}</strong>
            <small>{{ day.hint }}</small>
          </button>
        </div>
      </aside>

      <main class="plan-main">
        <section class="toolbar-card">
          <el-input placeholder="搜索客户姓名 / 评估编号 / 负责人" clearable />
          <el-select placeholder="复评状态" clearable>
            <el-option label="待触达" value="pending" />
            <el-option label="已预约" value="booked" />
            <el-option label="已完成" value="done" />
            <el-option label="已逾期" value="overdue" />
          </el-select>
          <el-select placeholder="复评原因" clearable>
            <el-option label="评分偏低" value="score" />
            <el-option label="服务后观察" value="service" />
            <el-option label="高风险处理" value="risk" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="plan-table-card">
          <div class="section-title">
            <div>
              <h2>复评计划列表</h2>
              <p>重点看计划来源、触达方式、是否逾期，以及复评结果回流到哪里。</p>
            </div>
            <el-button>导出计划</el-button>
          </div>
          <el-table :data="planRows" stripe>
            <el-table-column prop="customer" label="客户" min-width="100" />
            <el-table-column prop="source" label="计划来源" min-width="150" />
            <el-table-column prop="reason" label="复评原因" min-width="140" />
            <el-table-column prop="date" label="计划时间" min-width="120" />
            <el-table-column prop="owner" label="负责人" min-width="100" />
            <el-table-column label="状态" min-width="100">
              <template #default="{ row }">
                <el-tag :type="row.tagType">{{ row.status }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="next" label="下一步" min-width="170" />
            <el-table-column label="操作" width="140">
              <template #default="{ row }">
                <el-button link type="primary" @click="selectedPlan = row">查看</el-button>
                <el-button link>提醒</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="rule-card">
          <div class="section-title compact">
            <h2>自动生成规则</h2>
            <span>来自评分规则和风险触发</span>
          </div>
          <div class="rule-grid">
            <div v-for="item in autoRules" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </div>
          </div>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedPlan.customer }}</h2>
              <p>{{ selectedPlan.stage }} · {{ selectedPlan.source }}</p>
            </div>
            <el-tag :type="selectedPlan.tagType">{{ selectedPlan.status }}</el-tag>
          </div>
          <div class="plan-focus">
            <span>复评重点</span>
            <strong>{{ selectedPlan.reason }}</strong>
            <p>{{ selectedPlan.focus }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>触达记录</strong>
            <span>最近动作</span>
          </div>
          <div class="contact-list">
            <p v-for="item in contactLogs" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>完成后回流</strong>
            <span>业务闭环</span>
          </div>
          <div class="flow-list">
            <div v-for="item in resultFlows" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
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

interface PlanRow {
  customer: string
  stage: string
  source: string
  reason: string
  date: string
  owner: string
  status: string
  tagType: TagType
  next: string
  focus: string
}

const weekDays = [
  { day: '今日', count: 12, hint: '待完成', active: true },
  { day: '明日', count: 9, hint: '待触达', active: false },
  { day: '周四', count: 7, hint: '已预约', active: false },
  { day: '周五', count: 15, hint: '高峰', active: false },
  { day: '周末', count: 18, hint: '需排班', active: false },
]

const planRows: PlanRow[] = [
  {
    customer: '李女士',
    stage: '产后恢复期',
    source: '产后阶段评估 AS202606230001',
    reason: '睡眠质量偏低',
    date: '今日 15:30',
    owner: '张晓丽',
    status: '待触达',
    tagType: 'warning',
    next: '电话确认复评时间',
    focus: '睡眠评分连续两次低于7分，需要复评睡眠质量、疲劳感和生活方式执行情况。',
  },
  {
    customer: '王女士',
    stage: '孕期28周',
    source: '孕期舒适度评估 AS202606230002',
    reason: '服务前风险确认',
    date: '今日 16:00',
    owner: '李佳',
    status: '高风险',
    tagType: 'danger',
    next: '专业人员确认',
    focus: '孕期阶段存在服务前确认事项，复评前不自动生成高风险项目建议。',
  },
  {
    customer: '周女士',
    stage: '睡眠改善',
    source: '服务后回访任务',
    reason: '服务后效果观察',
    date: '明日 10:30',
    owner: '陈婷婷',
    status: '已预约',
    tagType: 'success',
    next: '复评问卷提醒',
    focus: '服务后观察睡眠质量变化，并记录客户生活方式执行情况。',
  },
  {
    customer: '陈女士',
    stage: '普通成人',
    source: '高风险处理记录',
    reason: '风险处理结果跟进',
    date: '已逾期 1 天',
    owner: '客服主管',
    status: '已逾期',
    tagType: 'danger',
    next: '主管升级处理',
    focus: '高风险处理结果未闭环，需完成电话回访并记录处理意见。',
  },
]

const selectedPlan = ref<PlanRow>(planRows[0])

const autoRules = [
  { title: '评分低于75分', desc: '自动生成14天复评计划，并提醒客户归属顾问。' },
  { title: '高风险命中', desc: '复评计划必须绑定处理人，逾期后升级客服主管。' },
  { title: '服务完成后', desc: '核销后24小时生成服务后复评或回访任务。' },
  { title: '报告发布后', desc: '报告解读完成后生成下一阶段复评提醒。' },
]

const contactLogs = [
  '今日 09:20 系统生成复评提醒。',
  '今日 10:05 张晓丽发送微信通知。',
  '今日 11:30 客户未确认，待电话触达。',
]

const resultFlows = [
  { title: '更新健康评分', desc: '复评结果生成新评估记录，不覆盖历史版本。' },
  { title: '报告局部更新', desc: '可用于重新生成下一阶段计划章节。' },
  { title: '服务建议调整', desc: '低分维度变化会影响调理建议优先级。' },
  { title: '回访任务闭环', desc: '完成后同步客户时间轴和跟进记录。' },
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.reassessment-page {
  display: grid;
  gap: 18px;
  min-width: 1102px;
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

.eyebrow {
  margin: 0;
  color: #1f9a78;
  font-size: 13px;
  font-weight: 700;
}

.page-head h1 {
  margin: 8px 0 10px;
  color: #132521;
  font-size: 32px;
}

.page-head p {
  max-width: 820px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.plan-shell {
  display: grid;
  grid-template-columns: 190px minmax(560px, 1fr) 320px;
  gap: 16px;
}

.calendar-panel,
.toolbar-card,
.plan-table-card,
.rule-card,
.detail-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.calendar-panel,
.plan-main,
.detail-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.calendar-panel {
  padding: 16px;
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

.week-list {
  display: grid;
  gap: 9px;
}

.week-list button {
  display: grid;
  gap: 4px;
  padding: 13px;
  border: 0;
  border-radius: 12px;
  background: transparent;
  text-align: left;
  cursor: pointer;
}

.week-list button.active {
  background: #eefaf6;
}

.week-list span,
.week-list small {
  color: #6d7b88;
}

.week-list strong {
  color: #152033;
  font-size: 24px;
}

.toolbar-card {
  display: grid;
  grid-template-columns: minmax(220px, 1.6fr) repeat(2, minmax(120px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.plan-table-card,
.rule-card,
.detail-card {
  padding: 18px;
}

.plan-table-card {
  overflow: hidden;
}

.section-title,
.detail-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
}

.section-title.compact {
  align-items: center;
}

.section-title h2,
.detail-head h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.section-title p,
.section-title span,
.detail-head p {
  margin: 6px 0 0;
  color: #6d7b88;
}

.rule-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(130px, 1fr));
  gap: 12px;
}

.rule-grid div {
  min-height: 112px;
  padding: 15px;
  border-radius: 12px;
  background: #f7faf9;
}

.rule-grid strong,
.rule-grid span {
  display: block;
}

.rule-grid strong {
  color: #152033;
}

.rule-grid span {
  margin-top: 8px;
  color: #6d7b88;
  line-height: 1.65;
}

.plan-focus {
  display: grid;
  gap: 8px;
  padding: 16px;
  border-radius: 14px;
  background: #f7faf9;
}

.plan-focus span {
  color: #6d7b88;
}

.plan-focus strong {
  color: #152033;
  font-size: 20px;
}

.plan-focus p {
  margin: 0;
  color: #51626f;
  line-height: 1.7;
}

.contact-list,
.flow-list {
  display: grid;
  gap: 10px;
}

.contact-list p,
.flow-list div {
  margin: 0;
  padding: 13px;
  border-radius: 12px;
  background: #f7faf9;
}

.contact-list p {
  color: #51626f;
}

.flow-list strong,
.flow-list span {
  display: block;
}

.flow-list strong {
  color: #152033;
}

.flow-list span {
  margin-top: 4px;
  color: #6d7b88;
  line-height: 1.6;
}

@media (max-width: 1120px) {
  .toolbar-card,
  .rule-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 900px) {
  .page-head,
  .section-title,
  .detail-head {
    flex-direction: column;
  }

  .head-actions,
  .toolbar-card,
  .rule-grid {
    grid-template-columns: 1fr;
  }
}
</style>
