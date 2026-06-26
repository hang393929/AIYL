<template>
  <section class="stats-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">健康评估 / 评估统计</p>
        <h1>评估统计</h1>
        <p>关注评估过程质量、模板使用效果、评分分布、风险命中和复评闭环，帮助优化问卷设计和后续服务衔接。</p>
      </div>
      <div class="head-actions">
        <el-date-picker type="daterange" start-placeholder="开始日期" end-placeholder="结束日期" />
        <el-button type="primary">刷新统计</el-button>
      </div>
    </header>

    <section class="insight-strip">
      <article v-for="item in insightCards" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="stats-shell">
      <main class="stats-main">
        <section class="stats-card">
          <div class="section-title">
            <div>
              <h2>评估完成路径</h2>
              <p>从客户授权、问卷提交、评分完成到报告草稿生成，定位每一步流失。</p>
            </div>
            <el-tag type="success">本月</el-tag>
          </div>
          <div class="funnel-list">
            <div v-for="item in funnelRows" :key="item.label">
              <span>{{ item.label }}</span>
              <div><i :style="{ width: `${item.percent}%` }"></i><b>{{ item.value }}</b></div>
              <small>{{ item.loss }}</small>
            </div>
          </div>
        </section>

        <section class="stats-card">
          <div class="section-title compact">
            <h2>评分分布</h2>
            <span>按已完成评估</span>
          </div>
          <div class="score-bars">
            <article v-for="item in scoreRanges" :key="item.label" :class="item.tone">
              <strong>{{ item.count }}</strong>
              <span>{{ item.label }}</span>
              <div><i :style="{ width: `${item.percent}%` }"></i></div>
            </article>
          </div>
        </section>

        <section class="stats-card span-2">
          <div class="section-title">
            <div>
              <h2>模板使用效果</h2>
              <p>比较模板引用量、完成率、平均评分、风险命中和报告生成情况。</p>
            </div>
            <el-button>导出明细</el-button>
          </div>
          <el-table :data="templateRows" stripe>
            <el-table-column prop="template" label="模板" min-width="170" />
            <el-table-column prop="used" label="使用次数" min-width="100" />
            <el-table-column prop="complete" label="完成率" min-width="100" />
            <el-table-column prop="avgScore" label="平均分" min-width="90" />
            <el-table-column prop="risk" label="风险命中" min-width="100" />
            <el-table-column prop="report" label="报告生成" min-width="110" />
            <el-table-column prop="suggestion" label="优化建议" min-width="210" />
          </el-table>
        </section>

        <section class="stats-card span-2">
          <div class="section-title compact">
            <h2>复评闭环质量</h2>
            <span>评估后的持续跟进</span>
          </div>
          <div class="closure-grid">
            <div v-for="item in closureRows" :key="item.title">
              <strong>{{ item.value }}</strong>
              <span>{{ item.title }}</span>
              <small>{{ item.hint }}</small>
            </div>
          </div>
        </section>
      </main>

      <aside class="stats-side">
        <section class="side-card">
          <div class="panel-head">
            <strong>风险命中来源</strong>
            <span>用于调整问卷和服务边界</span>
          </div>
          <div class="risk-source-list">
            <div v-for="item in riskSources" :key="item.name">
              <strong>{{ item.name }}</strong>
              <span>{{ item.value }} 条</span>
              <div><i :style="{ width: `${item.percent}%` }"></i></div>
            </div>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>统计解读</strong>
            <span>运营和专业审核关注</span>
          </div>
          <div class="analysis-list">
            <p v-for="item in analysisNotes" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>改进动作</strong>
            <span>建议进入配置页处理</span>
          </div>
          <div class="action-list">
            <button v-for="item in actionItems" :key="item" @click="showMessage(`已记录动作：${item}`)">{{ item }}</button>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ElMessage } from 'element-plus'

const insightCards = [
  { label: '评估完成率', value: '84.6%', hint: '较上月 +6.2%', tone: 'green' },
  { label: '平均健康评分', value: '78.4', hint: '重点关注区间占 18%', tone: 'blue' },
  { label: '风险命中率', value: '12.8%', hint: '高风险 56 人', tone: 'orange' },
  { label: '复评闭环率', value: '71.5%', hint: '逾期 18 项', tone: 'purple' },
]

const funnelRows = [
  { label: '客户授权', value: '1,086', percent: 100, loss: '基准' },
  { label: '开始评估', value: '986', percent: 91, loss: '流失 100' },
  { label: '问卷提交', value: '912', percent: 84, loss: '流失 74' },
  { label: '评分完成', value: '846', percent: 78, loss: '待补全 66' },
  { label: '风险预检', value: '846', percent: 78, loss: '命中 108' },
  { label: '报告草稿', value: '628', percent: 58, loss: '待生成 218' },
]

const scoreRanges = [
  { label: '状态良好 90-100', count: '186', percent: 44, tone: 'green' },
  { label: '轻度关注 75-89', count: '428', percent: 86, tone: 'blue' },
  { label: '重点关注 60-74', count: '176', percent: 36, tone: 'orange' },
  { label: '高风险复核 <60', count: '56', percent: 18, tone: 'red' },
]

const templateRows = [
  { template: '产后阶段健康评估', used: '386', complete: '88.2%', avgScore: '80.6', risk: '42', report: '286', suggestion: '保留当前结构，优化睡眠题解释' },
  { template: '孕期舒适度评估', used: '168', complete: '76.4%', avgScore: '77.2', risk: '31', report: '96', suggestion: '补充服务禁忌说明和人工确认提示' },
  { template: '肩颈腰背状态评估', used: '142', complete: '82.1%', avgScore: '73.8', risk: '18', report: '84', suggestion: '优化身体部位题与评分权重' },
  { template: '生活方式评估', used: '112', complete: '91.3%', avgScore: '79.1', risk: '17', report: '92', suggestion: '增加复评周期自动建议' },
]

const closureRows = [
  { title: '已生成复评计划', value: '312', hint: '来自低分和服务后观察' },
  { title: '按时完成复评', value: '223', hint: '闭环率 71.5%' },
  { title: '复评后报告更新', value: '86', hint: '主要更新下一阶段计划' },
  { title: '逾期未跟进', value: '18', hint: '需主管督办' },
]

const riskSources = [
  { name: '服务禁忌', value: '42', percent: 86 },
  { name: '评分低于阈值', value: '38', percent: 78 },
  { name: '孕产阶段确认', value: '26', percent: 54 },
  { name: '客户主诉', value: '19', percent: 42 },
  { name: 'AI报告前检', value: '11', percent: 24 },
]

const analysisNotes = [
  '孕期舒适度评估完成率偏低，可能是服务禁忌说明过长或客户填写路径不够清晰。',
  '肩颈腰背模板平均分偏低，建议检查身体部位题是否权重过高。',
  '复评闭环率低于80%，需要和回访任务、预约提醒联动。',
]

const actionItems = ['优化孕期模板说明', '检查评分权重', '创建复评督办规则', '导出专业审核清单']

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.stats-page {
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
  max-width: 780px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.insight-strip {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.insight-strip article,
.stats-card,
.side-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.insight-strip article {
  position: relative;
  overflow: hidden;
  padding: 18px;
}

.insight-strip article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 82px;
  height: 82px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.insight-strip span,
.insight-strip small {
  color: #6d7b88;
}

.insight-strip strong {
  display: block;
  margin: 9px 0 5px;
  color: #152033;
  font-size: 26px;
}

.green { color: #20a36b; }
.blue { color: #4b8fd8; }
.orange { color: #f09a2a; }
.purple { color: #8d5ce6; }
.red { color: #e65a5a; }

.stats-shell {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 330px;
  gap: 16px;
}

.stats-main {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}

.stats-side {
  display: grid;
  align-content: start;
  gap: 16px;
}

.stats-card,
.side-card {
  padding: 18px;
  overflow: hidden;
}

.span-2 {
  grid-column: span 2;
}

.section-title {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
}

.section-title.compact {
  align-items: center;
}

.section-title h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.section-title p,
.section-title span {
  margin: 6px 0 0;
  color: #6d7b88;
}

.funnel-list {
  display: grid;
  gap: 12px;
}

.funnel-list > div {
  display: grid;
  grid-template-columns: 104px minmax(0, 1fr) 86px;
  align-items: center;
  gap: 12px;
}

.funnel-list span,
.funnel-list small {
  color: #51626f;
}

.funnel-list div div {
  position: relative;
  height: 32px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf3f1;
}

.funnel-list i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #2fb98f, #4b8fd8);
}

.funnel-list b {
  position: absolute;
  inset: 0;
  display: grid;
  place-items: center;
  color: #152033;
}

.score-bars,
.risk-source-list,
.analysis-list,
.action-list {
  display: grid;
  gap: 10px;
}

.score-bars article,
.risk-source-list > div,
.analysis-list p,
.action-list button,
.closure-grid div {
  border-radius: 12px;
  background: #f7faf9;
}

.score-bars article {
  padding: 14px;
}

.score-bars strong,
.score-bars span {
  display: block;
}

.score-bars strong {
  color: #152033;
  font-size: 24px;
}

.score-bars span {
  margin: 5px 0 10px;
  color: #6d7b88;
}

.score-bars div,
.risk-source-list div div {
  height: 11px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf3f1;
}

.score-bars i,
.risk-source-list i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #2fb98f, #4b8fd8);
}

.score-bars article.orange i {
  background: linear-gradient(90deg, #f0a23a, #ffd28c);
}

.score-bars article.red i {
  background: linear-gradient(90deg, #e65a5a, #ffb0b0);
}

.closure-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.closure-grid div {
  min-height: 112px;
  padding: 15px;
}

.closure-grid strong,
.closure-grid span,
.closure-grid small {
  display: block;
}

.closure-grid strong {
  color: #152033;
  font-size: 26px;
}

.closure-grid span,
.closure-grid small {
  color: #6d7b88;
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

.risk-source-list > div {
  padding: 13px;
}

.risk-source-list strong,
.risk-source-list span {
  display: block;
}

.risk-source-list strong {
  color: #152033;
}

.risk-source-list span {
  margin: 5px 0 9px;
  color: #6d7b88;
}

.analysis-list p {
  margin: 0;
  padding: 13px;
  color: #51626f;
  line-height: 1.65;
}

.action-list button {
  padding: 12px;
  border: 0;
  color: #0f766e;
  text-align: left;
  cursor: pointer;
}

@media (max-width: 1160px) {
  .stats-shell {
    grid-template-columns: 1fr;
  }

  .stats-side {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}

@media (max-width: 900px) {
  .page-head,
  .section-title {
    flex-direction: column;
  }
}
</style>
