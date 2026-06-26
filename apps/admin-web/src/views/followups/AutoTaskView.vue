<template>
  <section class="auto-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">回访与任务 / 自动任务</p>
        <h1>自动任务</h1>
        <p>管理由系统事件和业务规则自动生成的任务，包括服务后回访、报告解读、复评提醒、套餐临期、风险回访和售后闭环。自动任务先按规则生成，再进入人工执行或主管审核。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开任务规则配置')">规则配置</el-button>
        <el-button @click="notice('已导出自动任务日志')">导出日志</el-button>
        <el-button type="primary" @click="notice('已创建自动任务规则')">新建规则</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索规则 / 任务模板 / 触发事件 / 负责人" clearable />
      <el-select placeholder="触发事件" clearable>
        <el-option label="服务完成" value="service_done" />
        <el-option label="报告发布" value="report_publish" />
        <el-option label="风险标记" value="risk_marked" />
        <el-option label="套餐临期" value="package_expire" />
        <el-option label="退款完成" value="refund_done" />
      </el-select>
      <el-select placeholder="规则状态" clearable>
        <el-option label="启用中" value="enabled" />
        <el-option label="已停用" value="disabled" />
        <el-option label="草稿" value="draft" />
      </el-select>
      <el-select placeholder="执行结果" clearable>
        <el-option label="成功" value="success" />
        <el-option label="等待中" value="waiting" />
        <el-option label="失败" value="failed" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>批量启停</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="auto-layout">
      <main class="auto-main">
        <section class="rule-list-card">
          <div class="card-title">
            <div>
              <strong>自动任务规则</strong>
              <span>按触发事件、生成条件、分派策略和执行结果管理</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部规则</button>
              <button>启用中</button>
              <button>失败重试</button>
              <button>待审核</button>
            </div>
          </div>

          <div class="rule-list">
            <article v-for="rule in rules" :key="rule.no" :class="{ active: selected.no === rule.no }" @click="selected = rule">
              <div class="rule-head">
                <div>
                  <span>{{ rule.no }} · {{ rule.event }}</span>
                  <h2>{{ rule.name }}</h2>
                </div>
                <el-tag :type="rule.statusType">{{ rule.status }}</el-tag>
              </div>
              <p>{{ rule.description }}</p>
              <div class="rule-grid">
                <div>
                  <span>今日生成</span>
                  <strong>{{ rule.generated }}</strong>
                </div>
                <div>
                  <span>成功率</span>
                  <strong>{{ rule.successRate }}</strong>
                </div>
                <div>
                  <span>分派方式</span>
                  <strong>{{ rule.assignment }}</strong>
                </div>
                <div>
                  <span>下次执行</span>
                  <strong>{{ rule.nextRun }}</strong>
                </div>
              </div>
              <div class="tag-row">
                <span v-for="tag in rule.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="execution-board">
          <article v-for="item in executions" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前规则</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.no }} · {{ selected.event }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="rate-box">
            <strong>{{ selected.successRate }}</strong>
            <span>近7天生成成功率，失败任务进入重试队列</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>触发条件</strong>
            <span>规则口径</span>
          </div>
          <div class="condition-list">
            <p v-for="row in selected.conditions" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>任务模板</strong>
            <span>生成内容</span>
          </div>
          <div class="template-box">
            <strong>{{ selected.templateTitle }}</strong>
            <p>{{ selected.templateText }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>执行日志</strong>
            <span>最近记录</span>
          </div>
          <div class="timeline">
            <p v-for="step in selected.logs" :key="step.time" :class="{ done: step.done, warn: step.warn }">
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
            <span>规则审计</span>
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

interface AutoRule {
  no: string
  name: string
  event: string
  status: string
  statusType: TagType
  description: string
  generated: string
  successRate: string
  assignment: string
  nextRun: string
  tags: string[]
  templateTitle: string
  templateText: string
  conditions: Array<{ label: string; value: string }>
  logs: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '启用规则', value: '28条', hint: '覆盖9类业务事件', tone: 'blue' },
  { label: '今日生成', value: '146项', hint: '已入任务池 139 项', tone: 'green' },
  { label: '等待执行', value: '32项', hint: '高优先级 6 项', tone: 'orange' },
  { label: '失败重试', value: '7项', hint: '需检查分派条件', tone: 'red' },
]

const rules: AutoRule[] = [
  {
    no: 'AR202606240001',
    name: '服务完成后24小时回访',
    event: '服务完成',
    status: '启用中',
    statusType: 'success',
    description: '客户完成服务记录并核销后，自动生成服务后回访任务，确认服务感受、注意事项和下一次预约。',
    generated: '42项',
    successRate: '98.2%',
    assignment: '服务门店客服',
    nextRun: '实时触发',
    tags: ['服务核销', '24小时', '客户确认'],
    templateTitle: '服务后回访任务',
    templateText: '请在服务完成24小时内联系客户，确认服务体验、是否存在不适、是否需要调整下次预约，并将反馈写入客户时间轴。',
    conditions: [
      { label: '触发事件', value: '服务记录完成 + 核销成功' },
      { label: '延迟时间', value: '24小时' },
      { label: '客户范围', value: '所有已授权客户' },
      { label: '排除条件', value: '套餐已冻结 / 黑名单' },
    ],
    logs: [
      { time: '今日 10:30', text: '生成服务后回访 6 项。', done: true },
      { time: '今日 11:00', text: '自动分派至门店客服。', done: true },
      { time: '今日 11:05', text: '1项因负责人休假进入重新分派。', warn: true },
    ],
  },
  {
    no: 'AR202606240002',
    name: 'AI报告发布后解读任务',
    event: '报告发布',
    status: '启用中',
    statusType: 'success',
    description: '健康报告通过人工审核并发布后，自动生成顾问解读任务，确保客户理解健康状态分析和生活方式建议。',
    generated: '18项',
    successRate: '100%',
    assignment: '客户归属顾问',
    nextRun: '实时触发',
    tags: ['AI报告', '人工解读', '复评提醒'],
    templateTitle: '报告解读回访',
    templateText: '联系客户解读评估摘要、健康状态概览、调理建议和复评时间。提醒客户报告仅作健康管理参考，异常情况建议咨询专业医疗机构。',
    conditions: [
      { label: '触发事件', value: '报告状态=已发布' },
      { label: '任务时限', value: '发布后48小时内' },
      { label: '负责人', value: '客户归属顾问' },
      { label: '风险限制', value: '高风险需专业审核人员协同' },
    ],
    logs: [
      { time: '今日 09:15', text: '报告发布生成解读任务 4 项。', done: true },
      { time: '今日 09:16', text: '高风险报告自动追加审核协同人。', done: true },
    ],
  },
  {
    no: 'AR202606240003',
    name: '高风险客户30分钟确认',
    event: '风险标记',
    status: '启用中',
    statusType: 'danger',
    description: '客户被标记为高风险或紧急风险后，30分钟内生成风险回访和主管确认任务。',
    generated: '6项',
    successRate: '91.7%',
    assignment: '客服主管 + 专业审核',
    nextRun: '实时触发',
    tags: ['高风险', '主管升级', '服务限制'],
    templateTitle: '风险确认任务',
    templateText: '确认客户当前状态、暂停相关服务推荐和自动预约，必要时提示客户咨询专业医疗机构，并记录处理结果。',
    conditions: [
      { label: '触发事件', value: '风险等级=高风险/紧急' },
      { label: '响应时限', value: '30分钟' },
      { label: '限制动作', value: '暂停自动推荐与自动发布' },
      { label: '升级规则', value: '逾期自动升级负责人' },
    ],
    logs: [
      { time: '今日 08:40', text: '生成风险确认任务 2 项。', done: true },
      { time: '今日 09:10', text: '1项负责人未在线，已重新分派。', warn: true },
      { time: '今日 10:00', text: '1项逾期进入主管预警。', warn: true },
    ],
  },
  {
    no: 'AR202606240004',
    name: '套餐剩余1次复购提醒',
    event: '套餐账户变更',
    status: '草稿',
    statusType: 'info',
    description: '客户套餐剩余1次且无退款或冻结状态时，自动生成复评与复购跟进任务。',
    generated: '0项',
    successRate: '待上线',
    assignment: '客户归属顾问',
    nextRun: '待启用',
    tags: ['套餐账户', '复购', '复评计划'],
    templateTitle: '复购跟进任务',
    templateText: '建议顾问先安排阶段复评，再根据客户状态沟通下一阶段健康管理计划。',
    conditions: [
      { label: '触发条件', value: '剩余次数=1' },
      { label: '排除条件', value: '退款中 / 已冻结 / 黑名单' },
      { label: '客户范围', value: '普通及会员客户' },
      { label: '上线状态', value: '待主管审核' },
    ],
    logs: [
      { time: '今日 11:20', text: '规则草稿已保存。', done: true },
      { time: '待审核', text: '等待运营主管审核后启用。', warn: true },
    ],
  },
]

const selected = ref<AutoRule>(rules[0])

const executions = [
  { title: '实时触发成功', value: '112项', text: '服务、报告、风险事件实时生成' },
  { title: '定时扫描生成', value: '34项', text: '套餐临期、生日关怀、沉睡客户' },
  { title: '等待重试', value: '7项', text: '负责人缺失或客户状态冲突', warn: true },
  { title: '人工接管', value: '5项', text: '高风险和客诉相关任务' },
]

const actions = ['启用规则', '暂停规则', '立即试跑', '查看日志', '失败重试', '提交审核']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.auto-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.rule-list-card,
.execution-board article,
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
    radial-gradient(circle at 90% 18%, rgba(78, 140, 255, 0.14), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #f6f9ff 100%);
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
  grid-template-columns: 2fr 1fr 1fr 1fr auto auto;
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
.rule-head span,
.rule-grid span,
.panel-title span,
.condition-list span,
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

.summary-grid .orange {
  border-color: #ffe2b8;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.auto-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.auto-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.rule-list-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.rule-head,
.focus-head,
.panel-title,
.condition-list p {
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

.rule-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.rule-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.rule-list article:hover,
.rule-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.rule-head h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.rule-list p {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.rule-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.rule-grid div,
.condition-list p,
.template-box,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.rule-grid strong {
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

.execution-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 12px;
}

.execution-board article {
  display: grid;
  gap: 6px;
  padding: 16px;
  border-radius: 18px;
}

.execution-board article.warn {
  background: #fff7e8;
}

.execution-board strong {
  font-size: 24px;
}

.execution-board span {
  font-weight: 800;
}

.execution-board small {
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
  background: linear-gradient(150deg, #182633 0%, #2467bd 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.rate-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.rate-box strong {
  display: block;
  font-size: 36px;
}

.rate-box span {
  color: rgba(255, 255, 255, 0.76);
}

.condition-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.template-box {
  margin-top: 14px;
}

.template-box p {
  margin: 8px 0 0;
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
