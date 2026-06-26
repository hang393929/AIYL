<template>
  <section class="stats-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 任务统计</p>
        <h1>任务统计</h1>
        <p>从任务完成、员工产能、客户触达、风险闭环、复购转化和逾期预警多个维度评估回访与任务体系，帮助主管发现执行瓶颈并优化自动任务规则。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已切换统计口径')">统计口径</el-button>
        <el-button @click="notice('已导出任务统计报表')">导出报表</el-button>
        <el-button type="primary" @click="notice('已生成本周复盘')">生成复盘</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-select placeholder="统计范围" model-value="week">
        <el-option label="今日" value="today" />
        <el-option label="本周" value="week" />
        <el-option label="本月" value="month" />
      </el-select>
      <el-select placeholder="组织门店" clearable>
        <el-option label="全部门店" value="all" />
        <el-option label="滨江调理中心" value="binjiang" />
        <el-option label="城西产康中心" value="west" />
      </el-select>
      <el-select placeholder="任务类型" clearable>
        <el-option label="全部任务" value="all" />
        <el-option label="回访任务" value="followup" />
        <el-option label="风险回访" value="risk" />
        <el-option label="报告解读" value="report" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="开始日期" end-placeholder="结束日期" />
      <el-button type="primary">刷新统计</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="stats-layout">
      <main class="stats-main">
        <section class="chart-card">
          <div class="card-title">
            <div>
              <strong>任务完成趋势</strong>
              <span>近7日任务生成、完成、逾期与风险闭环走势</span>
            </div>
            <el-button @click="notice('已查看趋势明细')">查看明细</el-button>
          </div>
          <div class="trend-grid">
            <article v-for="item in trendRows" :key="item.date">
              <div class="trend-head">
                <strong>{{ item.date }}</strong>
                <span>{{ item.rate }}</span>
              </div>
              <div class="bars">
                <i class="created" :style="{ height: item.createdHeight }"></i>
                <i class="done" :style="{ height: item.doneHeight }"></i>
                <i class="risk" :style="{ height: item.riskHeight }"></i>
              </div>
              <p>{{ item.note }}</p>
            </article>
          </div>
          <div class="legend">
            <span><b class="created"></b>生成</span>
            <span><b class="done"></b>完成</span>
            <span><b class="risk"></b>风险</span>
          </div>
        </section>

        <section class="rank-card">
          <div class="card-title">
            <div>
              <strong>员工任务表现</strong>
              <span>完成率、逾期率、转化结果和质检评分</span>
            </div>
          </div>
          <div class="rank-list">
            <article v-for="staff in staffStats" :key="staff.name">
              <div class="staff-head">
                <div>
                  <strong>{{ staff.name }}</strong>
                  <span>{{ staff.role }}</span>
                </div>
                <b>{{ staff.score }}</b>
              </div>
              <div class="staff-grid">
                <p>
                  <span>完成</span>
                  <strong>{{ staff.done }}</strong>
                </p>
                <p>
                  <span>逾期</span>
                  <strong>{{ staff.overdue }}</strong>
                </p>
                <p>
                  <span>转化</span>
                  <strong>{{ staff.converted }}</strong>
                </p>
              </div>
              <el-progress :percentage="staff.rate" :stroke-width="8" :show-text="false" />
            </article>
          </div>
        </section>

        <section class="distribution-board">
          <article v-for="item in distributions" :key="item.title" :class="{ warn: item.warn }">
            <strong>{{ item.value }}</strong>
            <span>{{ item.title }}</span>
            <small>{{ item.text }}</small>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div>
            <span>本周任务健康度</span>
            <h2>良好</h2>
            <p>完成率稳定，但风险任务响应和逾期复访仍需主管跟进。</p>
          </div>
          <div class="score-box">
            <strong>86分</strong>
            <span>综合任务执行评分</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>任务类型表现</strong>
            <span>本周</span>
          </div>
          <div class="type-list">
            <p v-for="item in typeStats" :key="item.type">
              <span>{{ item.type }}</span>
              <strong>{{ item.done }} / {{ item.total }}</strong>
              <el-progress :percentage="item.rate" :stroke-width="7" :show-text="false" />
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>管理提醒</strong>
            <span>优先处理</span>
          </div>
          <div class="alert-list">
            <p v-for="item in alerts" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>快捷操作</strong>
            <span>复盘动作</span>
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
import { ElMessage } from 'element-plus'

const summary = [
  { label: '任务生成', value: '486项', hint: '自动生成 71.6%', tone: 'blue' },
  { label: '完成率', value: '84.2%', hint: '较上周 +4.8%', tone: 'green' },
  { label: '逾期任务', value: '31项', hint: '风险相关 7 项', tone: 'orange' },
  { label: '转化结果', value: '¥128,600', hint: '复购/预约贡献', tone: 'purple' },
]

const trendRows = [
  { date: '06/18', rate: '78%', createdHeight: '62%', doneHeight: '48%', riskHeight: '18%', note: '服务后回访集中' },
  { date: '06/19', rate: '82%', createdHeight: '68%', doneHeight: '56%', riskHeight: '20%', note: '报告解读增加' },
  { date: '06/20', rate: '86%', createdHeight: '72%', doneHeight: '62%', riskHeight: '14%', note: '复购任务转化好' },
  { date: '06/21', rate: '80%', createdHeight: '58%', doneHeight: '46%', riskHeight: '26%', note: '客诉风险上升' },
  { date: '06/22', rate: '88%', createdHeight: '76%', doneHeight: '67%', riskHeight: '16%', note: '主管响应改善' },
  { date: '06/23', rate: '84%', createdHeight: '70%', doneHeight: '59%', riskHeight: '19%', note: '复访任务较多' },
  { date: '今日', rate: '68%', createdHeight: '82%', doneHeight: '56%', riskHeight: '24%', note: '仍有待办积压' },
]

const staffStats = [
  { name: '李佳', role: '健康顾问', score: '92分', done: '68项', overdue: '2项', converted: '¥42,800', rate: 92 },
  { name: '陈婷婷', role: '客服专员', score: '89分', done: '74项', overdue: '3项', converted: '¥18,600', rate: 89 },
  { name: '张晓丽', role: '客服主管', score: '86分', done: '52项', overdue: '4项', converted: '¥31,200', rate: 86 },
  { name: '王敏', role: '门店主管', score: '78分', done: '39项', overdue: '7项', converted: '¥14,900', rate: 78 },
]

const distributions = [
  { title: '报告解读完成', value: '96份', text: '48小时内完成率 91.4%' },
  { title: '服务后回访', value: '184项', text: '满意率 92.8%' },
  { title: '风险闭环', value: '42项', text: '高风险平均响应 23分钟' },
  { title: '逾期未处理', value: '31项', text: '需主管督办', warn: true },
]

const typeStats = [
  { type: '服务后回访', done: 156, total: 184, rate: 85 },
  { type: '报告解读任务', done: 96, total: 104, rate: 92 },
  { type: '风险回访', done: 42, total: 49, rate: 86 },
  { type: '流失客户召回', done: 54, total: 83, rate: 65 },
  { type: '复购跟进', done: 72, total: 86, rate: 84 },
]

const alerts = [
  { title: '风险任务响应', text: '仍有7项风险任务接近响应时限，建议主管优先分派。', warn: true },
  { title: '流失召回偏低', text: '召回任务完成率65%，需优化触达时间和权益策略。', warn: true },
  { title: '报告解读稳定', text: '报告解读48小时完成率保持在90%以上。' },
  { title: '质检抽样建议', text: '建议抽检高风险回访和售后回访记录。' },
]

const actions = ['生成周报', '导出明细', '督办逾期', '调整规则', '员工复盘', '查看质检']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.stats-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.chart-card,
.rank-card,
.distribution-board article,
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
  grid-template-columns: 1fr 1fr 1fr 1.8fr auto;
  gap: 12px;
  padding: 18px;
  border-radius: 18px;
}

.summary-grid,
.distribution-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.distribution-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.trend-head span,
.trend-grid p,
.staff-head span,
.staff-grid span,
.panel-title span,
.alert-list span {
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

.summary-grid .purple {
  border-color: #eadcff;
}

.stats-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.stats-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.chart-card,
.rank-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.trend-head,
.staff-head,
.panel-title {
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

.trend-grid {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  gap: 12px;
  margin-top: 16px;
}

.trend-grid article {
  display: grid;
  gap: 10px;
  padding: 14px;
  border-radius: 16px;
  background: #f7faf9;
}

.bars {
  height: 160px;
  display: flex;
  align-items: end;
  justify-content: center;
  gap: 8px;
  padding: 10px;
  border-radius: 14px;
  background: #fff;
}

.bars i {
  width: 18px;
  min-height: 18px;
  border-radius: 999px 999px 4px 4px;
  display: block;
}

.created {
  background: #b8d7ff;
}

.done {
  background: #20b486;
}

.risk {
  background: #ff9d8d;
}

.trend-grid p {
  margin: 0;
  font-size: 13px;
}

.legend {
  display: flex;
  gap: 16px;
  margin-top: 14px;
  color: #667789;
}

.legend span {
  display: flex;
  align-items: center;
  gap: 6px;
}

.legend b {
  width: 10px;
  height: 10px;
  border-radius: 50%;
}

.rank-list {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
  margin-top: 16px;
}

.rank-list article {
  display: grid;
  gap: 12px;
  padding: 16px;
  border-radius: 18px;
  background: #f7faf9;
}

.staff-head b {
  color: #15966f;
  font-size: 22px;
}

.staff-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
}

.staff-grid p {
  margin: 0;
  padding: 10px;
  border-radius: 12px;
  background: #fff;
}

.staff-grid strong {
  display: block;
  margin-top: 4px;
}

.distribution-board article {
  display: grid;
  gap: 6px;
}

.distribution-board article.warn,
.alert-list p.warn {
  background: #fff7e8;
}

.distribution-board strong {
  font-size: 24px;
}

.distribution-board span {
  font-weight: 800;
}

.distribution-board small {
  color: #718093;
  line-height: 1.6;
}

.detail-panel {
  position: sticky;
  top: 18px;
}

.focus {
  color: #fff;
  background: linear-gradient(150deg, #182633 0%, #1a9b75 100%);
}

.focus span,
.focus p {
  color: rgba(255, 255, 255, 0.76);
}

.focus h2 {
  margin: 8px 0;
  font-size: 26px;
}

.focus p {
  margin: 0;
  line-height: 1.7;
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

.type-list,
.alert-list,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.type-list p,
.alert-list p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.type-list p {
  display: grid;
  gap: 8px;
}

.type-list strong {
  color: #162435;
}

.alert-list p {
  display: grid;
  gap: 6px;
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
