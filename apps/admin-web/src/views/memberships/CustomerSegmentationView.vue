<template>
  <section class="segment-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 客户分层</p>
        <h1>客户分层</h1>
        <p>
          结合消费贡献、服务频次、健康评估活跃度、回访响应、风险状态和复购意向，沉淀可执行的客户分层。分层结果用于运营触达、顾问跟进、服务建议和复评计划，不替代人工判断。
        </p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开分层模型配置')">模型配置</el-button>
        <el-button @click="notice('已导出客户分层')">导出</el-button>
        <el-button type="primary" @click="notice('已生成本周分层快照')">生成快照</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索客户姓名 / 手机号 / 客户编号 / 归属顾问" clearable />
      <el-select placeholder="客户层级" clearable>
        <el-option label="高价值深耕" value="valuable" />
        <el-option label="成长培育" value="growth" />
        <el-option label="新客激活" value="new" />
        <el-option label="沉睡唤醒" value="sleeping" />
        <el-option label="风险关怀" value="risk" />
      </el-select>
      <el-select placeholder="所属门店" clearable>
        <el-option label="杭州滨江旗舰店" value="hz-bj" />
        <el-option label="上海静安店" value="sh-ja" />
        <el-option label="南京河西店" value="nj-hx" />
      </el-select>
      <el-select placeholder="复购倾向" clearable>
        <el-option label="高" value="high" />
        <el-option label="中" value="middle" />
        <el-option label="低" value="low" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="最近服务开始" end-placeholder="最近服务结束" />
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="segment-layout">
      <main class="segment-main">
        <section class="model-card">
          <div class="card-title">
            <div>
              <strong>分层模型</strong>
              <span>本周快照 · 权重可配置 · 结果需运营确认后用于触达</span>
            </div>
            <el-tag type="success">运行正常</el-tag>
          </div>

          <div class="model-body">
            <div class="pyramid">
              <div v-for="level in levels" :key="level.name" :class="['level', level.tone]">
                <span>{{ level.name }}</span>
                <strong>{{ level.count }}</strong>
                <small>{{ level.strategy }}</small>
              </div>
            </div>

            <div class="weights">
              <div v-for="weight in weights" :key="weight.label" class="weight-row">
                <div>
                  <strong>{{ weight.label }}</strong>
                  <span>{{ weight.text }}</span>
                </div>
                <em>{{ weight.value }}</em>
                <div class="bar">
                  <i :style="{ width: weight.value }"></i>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="customer-card">
          <div class="card-title">
            <div>
              <strong>分层客户池</strong>
              <span>按价值、活跃、风险和最近动作综合排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>高价值</button>
              <button>待激活</button>
              <button>需关怀</button>
            </div>
          </div>

          <div class="customer-list">
            <article v-for="customer in customers" :key="customer.no" :class="{ active: selected.no === customer.no }" @click="selected = customer">
              <div class="customer-head">
                <div class="customer-info">
                  <img :src="customer.avatar" :alt="customer.name" />
                  <div>
                    <span>{{ customer.no }} · {{ customer.phone }}</span>
                    <h2>{{ customer.name }} · {{ customer.stage }}</h2>
                  </div>
                </div>
                <el-tag :type="customer.segmentType">{{ customer.segment }}</el-tag>
              </div>

              <p class="customer-summary">{{ customer.summary }}</p>

              <div class="customer-grid">
                <div>
                  <span>客户价值</span>
                  <strong>{{ customer.valueScore }}</strong>
                </div>
                <div>
                  <span>复购倾向</span>
                  <strong>{{ customer.repurchase }}</strong>
                </div>
                <div>
                  <span>最近服务</span>
                  <strong>{{ customer.lastService }}</strong>
                </div>
                <div>
                  <span>下一动作</span>
                  <strong>{{ customer.nextAction }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in customer.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前客户</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.no }} · {{ selected.owner }}</p>
            </div>
            <el-tag :type="selected.segmentType">{{ selected.segment }}</el-tag>
          </div>
          <div class="score-ring">
            <strong>{{ selected.totalScore }}</strong>
            <span>综合分层分</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>分层依据</strong>
            <span>评分拆解</span>
          </div>
          <div class="reason-list">
            <p v-for="reason in selected.reasons" :key="reason.label" :class="{ warn: reason.warn }">
              <span>{{ reason.label }}</span>
              <strong>{{ reason.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>运营策略</strong>
            <span>建议动作</span>
          </div>
          <div class="strategy-list">
            <p v-for="strategy in selected.strategies" :key="strategy.title" :class="{ warn: strategy.warn }">
              <strong>{{ strategy.title }}</strong>
              <span>{{ strategy.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>最近动态</strong>
            <span>客户时间线</span>
          </div>
          <div class="timeline">
            <p v-for="step in selected.timeline" :key="step.time" :class="{ done: step.done, warn: step.warn }">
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
            <strong>快捷动作</strong>
            <span>触达闭环</span>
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

interface SegmentCustomer {
  no: string
  name: string
  phone: string
  avatar: string
  stage: string
  owner: string
  segment: string
  segmentType: TagType
  summary: string
  valueScore: string
  repurchase: string
  lastService: string
  nextAction: string
  totalScore: string
  tags: string[]
  reasons: Array<{ label: string; value: string; warn?: boolean }>
  strategies: Array<{ title: string; text: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '已分层客户', value: '8,426人', hint: '覆盖有效会员 92.8%', tone: 'blue' },
  { label: '高价值深耕', value: '862人', hint: '贡献近90天收入 46%', tone: 'green' },
  { label: '待激活客户', value: '1,286人', hint: '首单后未完成二次服务', tone: 'orange' },
  { label: '需关怀客户', value: '438人', hint: '含风险、沉睡和投诉标签', tone: 'red' },
]

const levels = [
  { name: '高价值深耕', count: '862人', strategy: '专属顾问 + 复购权益', tone: 'green' },
  { name: '成长培育', count: '2,184人', strategy: '周期服务 + 会员权益', tone: 'blue' },
  { name: '新客激活', count: '1,642人', strategy: '首单后回访 + 二次预约', tone: 'cyan' },
  { name: '沉睡唤醒', count: '928人', strategy: '关怀内容 + 限时权益', tone: 'orange' },
  { name: '风险关怀', count: '438人', strategy: '人工确认 + 谨慎服务建议', tone: 'red' },
]

const weights = [
  { label: '消费贡献', text: '近180天实收、核销收入和套餐余额', value: '34%' },
  { label: '服务活跃', text: '预约频次、到店完成率和核销稳定性', value: '26%' },
  { label: '健康评估活跃', text: '评估完成、复评计划和报告阅读', value: '18%' },
  { label: '互动响应', text: '回访响应、活动参与和消息触达', value: '14%' },
  { label: '风险修正', text: '投诉、服务异常、高风险提示会下调层级', value: '8%' },
]

const customers: SegmentCustomer[] = [
  {
    no: 'KH202606240086',
    name: '陈女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=160&q=80',
    stage: '产后恢复期',
    owner: '张晓丽',
    segment: '高价值深耕',
    segmentType: 'success',
    summary: '近90天完成6次服务，套餐余额充足，报告阅读和复评响应积极，适合维护长期周期服务。',
    valueScore: '96',
    repurchase: '高',
    lastService: '06-23',
    nextAction: '专属复评',
    totalScore: '92',
    tags: ['高价值', '复购意向强', '产后恢复', '会员权益'],
    reasons: [
      { label: '近180天实收', value: '¥18,600' },
      { label: '核销稳定性', value: '92%' },
      { label: '报告阅读', value: '3次' },
      { label: '风险修正', value: '正常' },
    ],
    strategies: [
      { title: '顾问深耕', text: '安排顾问在本周完成复评沟通，确认下一阶段服务建议。' },
      { title: '权益维护', text: '匹配会员专属服务提醒和家庭账户共享权益。' },
      { title: '转介绍机会', text: '可邀请参与老带新活动，优先发放体验权益。' },
    ],
    timeline: [
      { time: '今天 09:30', text: '完成产后恢复服务并生成服务记录。', done: true },
      { time: '昨天 15:20', text: '阅读AI健康报告分享版。', done: true },
      { time: '06-20', text: '顾问完成复评计划确认。', done: true },
    ],
  },
  {
    no: 'KH202606240129',
    name: '李女士',
    phone: '139****4321',
    avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=160&q=80',
    stage: '孕期 30周',
    owner: '李佳',
    segment: '新客激活',
    segmentType: 'info',
    summary: '已完成首单和基础评估，尚未形成连续服务，建议在24小时内完成报告解读和二次预约确认。',
    valueScore: '68',
    repurchase: '中',
    lastService: '06-21',
    nextAction: '报告解读',
    totalScore: '71',
    tags: ['新客', '待二次预约', '孕期护理', '报告待解读'],
    reasons: [
      { label: '首单状态', value: '已支付' },
      { label: '服务次数', value: '1次' },
      { label: '回访响应', value: '较好' },
      { label: '复评计划', value: '未建立', warn: true },
    ],
    strategies: [
      { title: '首单后激活', text: '安排客服完成报告解读任务，推动建立周期服务计划。' },
      { title: '内容触达', text: '发送孕期作息、饮食和注意事项内容，不使用夸大承诺。' },
      { title: '预约承接', text: '推荐低风险基础服务项目，并由专业人员确认适配性。' },
    ],
    timeline: [
      { time: '今天 11:10', text: '系统生成报告解读任务。', done: true },
      { time: '06-21', text: '完成首次服务核销。', done: true },
      { time: '06-20', text: '完成健康评估授权。', done: true },
    ],
  },
  {
    no: 'KH202606240205',
    name: '王女士',
    phone: '137****8765',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=160&q=80',
    stage: '普通成人',
    owner: '陈婷婷',
    segment: '沉睡唤醒',
    segmentType: 'warning',
    summary: '近60天无服务记录，优惠券将到期，历史服务评价较好，可通过关怀内容和复评提醒唤醒。',
    valueScore: '54',
    repurchase: '低',
    lastService: '04-18',
    nextAction: '唤醒回访',
    totalScore: '58',
    tags: ['沉睡', '券将到期', '需回访', '老客户'],
    reasons: [
      { label: '未服务天数', value: '67天', warn: true },
      { label: '历史消费', value: '¥6,800' },
      { label: '优惠券', value: '3天后到期', warn: true },
      { label: '评价均分', value: '4.8' },
    ],
    strategies: [
      { title: '温和唤醒', text: '优先发送关怀消息，再由顾问电话确认近期需求。' },
      { title: '权益提醒', text: '提醒即将到期优惠券和未使用套餐权益。' },
      { title: '复评引导', text: '建议预约复评，更新健康状态后再给出服务建议。' },
    ],
    timeline: [
      { time: '今天 10:05', text: '进入沉睡唤醒客户池。', warn: true },
      { time: '05-02', text: '微信关怀消息未读。', warn: true },
      { time: '04-18', text: '完成肩颈调理服务。', done: true },
    ],
  },
  {
    no: 'KH202606240318',
    name: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1551836022-deb4988cc6c0?auto=format&fit=crop&w=160&q=80',
    stage: '哺乳期',
    owner: '张伟',
    segment: '风险关怀',
    segmentType: 'danger',
    summary: '客户存在高风险提示和未完成专业复核，自动触达和服务建议需谨慎，优先人工确认。',
    valueScore: '49',
    repurchase: '中',
    lastService: '06-19',
    nextAction: '人工复核',
    totalScore: '46',
    tags: ['高风险提示', '需人工确认', '哺乳期', '暂停自动建议'],
    reasons: [
      { label: '风险状态', value: '高风险', warn: true },
      { label: '专业复核', value: '待处理', warn: true },
      { label: '服务异常', value: '1条', warn: true },
      { label: '客户响应', value: '正常' },
    ],
    strategies: [
      { title: '人工确认', text: '由专业审核人员先处理风险提示，必要时建议咨询专业医疗机构。', warn: true },
      { title: '限制自动推荐', text: '暂停自动发布报告和高风险项目预约。', warn: true },
      { title: '客服安抚', text: '客服使用合规话术说明后续处理流程并记录。' },
    ],
    timeline: [
      { time: '今天 14:20', text: '风险回访任务已派发给客服主管。', warn: true },
      { time: '06-19', text: '服务记录触发风险提示。', warn: true },
      { time: '06-18', text: '完成阶段评估。', done: true },
    ],
  },
]

const selected = ref(customers[0])

const actions = ['创建回访任务', '生成触达名单', '调整客户层级', '分配顾问', '查看客户详情', '加入活动人群']

const notice = (message: string) => {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.segment-page {
  min-width: 1280px;
  color: #16233a;
}

.page-hero {
  display: flex;
  justify-content: space-between;
  gap: 24px;
  padding: 30px 32px;
  border-radius: 22px;
  background:
    radial-gradient(circle at 92% 18%, rgba(39, 183, 139, 0.16), transparent 30%),
    linear-gradient(135deg, #f3fbf8 0%, #ffffff 58%, #f6f9ff 100%);
  border: 1px solid rgba(216, 228, 225, 0.9);
  box-shadow: 0 18px 46px rgba(33, 52, 70, 0.08);
}

.eyebrow {
  margin: 0 0 8px;
  color: #12a273;
  font-size: 13px;
  font-weight: 700;
}

.page-hero h1 {
  margin: 0 0 12px;
  font-size: 32px;
}

.page-hero p:last-child {
  max-width: 800px;
  margin: 0;
  color: #6a7787;
  line-height: 1.8;
}

.hero-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  white-space: nowrap;
}

.toolbar {
  display: grid;
  grid-template-columns: 1.45fr repeat(3, 0.75fr) 1.05fr auto auto;
  gap: 12px;
  margin: 18px 0;
  padding: 18px;
  border-radius: 18px;
  background: #fff;
  border: 1px solid #edf1f5;
  box-shadow: 0 14px 34px rgba(26, 42, 68, 0.05);
}

.summary-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
  margin-bottom: 18px;
}

.summary-grid article {
  padding: 20px;
  border-radius: 18px;
  background: #fff;
  border: 1px solid #eef2f4;
  box-shadow: 0 14px 34px rgba(26, 42, 68, 0.05);
}

.summary-grid span,
.summary-grid small {
  display: block;
  color: #7b8794;
}

.summary-grid strong {
  display: block;
  margin: 10px 0 6px;
  font-size: 28px;
}

.summary-grid .green strong {
  color: #11a36c;
}

.summary-grid .blue strong {
  color: #2563eb;
}

.summary-grid .orange strong {
  color: #f59e0b;
}

.summary-grid .red strong {
  color: #ef4444;
}

.segment-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 360px;
  gap: 18px;
}

.segment-main,
.detail-panel {
  display: grid;
  gap: 18px;
  align-content: start;
}

.model-card,
.customer-card,
.detail-card {
  border-radius: 20px;
  background: #fff;
  border: 1px solid #edf1f5;
  box-shadow: 0 16px 40px rgba(26, 42, 68, 0.06);
}

.model-card,
.customer-card {
  padding: 22px;
}

.card-title,
.panel-title,
.focus-head {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  align-items: flex-start;
}

.card-title strong,
.panel-title strong {
  display: block;
  font-size: 18px;
}

.card-title span,
.panel-title span,
.focus-head span {
  display: block;
  margin-top: 6px;
  color: #7b8794;
  font-size: 13px;
}

.model-body {
  display: grid;
  grid-template-columns: 350px 1fr;
  gap: 22px;
  margin-top: 22px;
}

.pyramid {
  display: grid;
  gap: 10px;
  padding: 18px;
  border-radius: 18px;
  background: linear-gradient(180deg, #f8fbfa, #f3f7f6);
}

.level {
  min-height: 68px;
  padding: 14px 18px;
  border-radius: 16px;
  color: #fff;
  box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.26);
}

.level:nth-child(1) {
  width: 68%;
  margin: 0 auto;
}

.level:nth-child(2) {
  width: 78%;
  margin: 0 auto;
}

.level:nth-child(3) {
  width: 88%;
  margin: 0 auto;
}

.level:nth-child(4),
.level:nth-child(5) {
  width: 100%;
}

.level span,
.level small {
  display: block;
  opacity: 0.9;
}

.level strong {
  display: block;
  margin: 4px 0;
  font-size: 24px;
}

.level.green {
  background: linear-gradient(135deg, #12a273, #40c895);
}

.level.blue {
  background: linear-gradient(135deg, #2563eb, #67a6ff);
}

.level.cyan {
  background: linear-gradient(135deg, #0ea5a5, #65d8d0);
}

.level.orange {
  background: linear-gradient(135deg, #f59e0b, #fbc76a);
}

.level.red {
  background: linear-gradient(135deg, #ef4444, #fb8b8b);
}

.weights {
  display: grid;
  gap: 14px;
}

.weight-row {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 10px 16px;
  padding: 16px;
  border-radius: 16px;
  background: #f8fafb;
  border: 1px solid #eef2f4;
}

.weight-row strong,
.weight-row span {
  display: block;
}

.weight-row span {
  margin-top: 5px;
  color: #7b8794;
}

.weight-row em {
  color: #10a678;
  font-style: normal;
  font-weight: 800;
}

.bar {
  grid-column: 1 / -1;
  height: 8px;
  border-radius: 999px;
  background: #e9f0ef;
  overflow: hidden;
}

.bar i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #14b883, #57d2f7);
}

.switch-tabs {
  display: flex;
  gap: 8px;
  padding: 4px;
  border-radius: 999px;
  background: #f3f6f7;
}

.switch-tabs button {
  border: 0;
  border-radius: 999px;
  padding: 7px 13px;
  color: #73808c;
  background: transparent;
  cursor: pointer;
}

.switch-tabs .active {
  color: #0f7f61;
  background: #fff;
  box-shadow: 0 6px 18px rgba(31, 45, 43, 0.08);
}

.customer-list {
  display: grid;
  gap: 14px;
  margin-top: 20px;
}

.customer-list article {
  padding: 18px;
  border-radius: 18px;
  background: #fbfcfd;
  border: 1px solid #edf1f5;
  cursor: pointer;
  transition: 0.2s ease;
}

.customer-list article:hover,
.customer-list article.active {
  background: #fff;
  border-color: rgba(17, 163, 108, 0.35);
  box-shadow: 0 18px 34px rgba(31, 45, 43, 0.08);
  transform: translateY(-1px);
}

.customer-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 14px;
}

.customer-info {
  display: flex;
  gap: 12px;
  align-items: center;
}

.customer-info img {
  width: 48px;
  height: 48px;
  border-radius: 16px;
  object-fit: cover;
}

.customer-info span {
  color: #8a96a3;
  font-size: 13px;
}

.customer-info h2 {
  margin: 5px 0 0;
  font-size: 18px;
}

.customer-summary {
  margin: 14px 0;
  color: #667485;
  line-height: 1.7;
}

.customer-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.customer-grid div {
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.customer-grid span,
.customer-grid strong {
  display: block;
}

.customer-grid span {
  color: #8a96a3;
  font-size: 12px;
}

.customer-grid strong {
  margin-top: 5px;
}

.tag-row {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 14px;
}

.tag-row span {
  padding: 5px 10px;
  border-radius: 999px;
  color: #0f7f61;
  background: #edf9f4;
  font-size: 12px;
}

.detail-panel {
  position: sticky;
  top: 84px;
}

.detail-card {
  padding: 20px;
}

.detail-card.focus {
  background: linear-gradient(160deg, #143c34, #1f6654);
  color: #fff;
}

.focus h2 {
  margin: 8px 0 4px;
  font-size: 24px;
}

.focus p {
  margin: 0;
  color: rgba(255, 255, 255, 0.76);
}

.score-ring {
  display: grid;
  place-items: center;
  width: 150px;
  height: 150px;
  margin: 22px auto 6px;
  border-radius: 50%;
  background:
    radial-gradient(circle, #183b34 0 54%, transparent 55%),
    conic-gradient(#67e8b8 0 92%, rgba(255, 255, 255, 0.22) 92% 100%);
}

.score-ring strong,
.score-ring span {
  display: block;
  text-align: center;
}

.score-ring strong {
  font-size: 42px;
}

.score-ring span {
  margin-top: -28px;
  color: rgba(255, 255, 255, 0.72);
}

.reason-list,
.strategy-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 16px;
}

.reason-list p,
.strategy-list p {
  margin: 0;
  padding: 13px;
  border-radius: 14px;
  background: #f7faf9;
}

.reason-list p {
  display: flex;
  justify-content: space-between;
  gap: 12px;
}

.reason-list span,
.strategy-list span {
  color: #6d7a88;
}

.reason-list .warn,
.strategy-list .warn {
  background: #fff6f4;
  color: #d94841;
}

.strategy-list strong,
.strategy-list span {
  display: block;
}

.strategy-list span {
  margin-top: 6px;
  line-height: 1.6;
}

.timeline p {
  display: grid;
  grid-template-columns: 12px 1fr;
  gap: 10px;
  margin: 0;
}

.timeline b {
  width: 10px;
  height: 10px;
  margin-top: 6px;
  border-radius: 50%;
  background: #cbd5dd;
}

.timeline .done b {
  background: #18b987;
}

.timeline .warn b {
  background: #f59e0b;
}

.timeline strong,
.timeline small {
  display: block;
}

.timeline small {
  margin-top: 3px;
  color: #6d7a88;
  line-height: 1.5;
}

.actions {
  grid-template-columns: repeat(2, 1fr);
}

.actions button {
  border: 0;
  border-radius: 12px;
  padding: 11px 10px;
  color: #0f7f61;
  background: #edf9f4;
  cursor: pointer;
}
</style>
