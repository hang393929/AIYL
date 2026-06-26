<template>
  <section class="benefit-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 会员权益</p>
        <h1>会员权益</h1>
        <p>统一配置会员权益包、领取规则、使用范围、核销限制、过期提醒和权益成本。权益可绑定会员等级、门店、服务项目、生日关怀、复评计划和营销活动。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开权益规则')">权益规则</el-button>
        <el-button @click="notice('已导出权益明细')">导出</el-button>
        <el-button type="primary" @click="notice('已新建会员权益')">新建权益</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索权益名称 / 权益编号 / 适用等级" clearable />
      <el-select placeholder="权益类型" clearable>
        <el-option label="服务权益" value="service" />
        <el-option label="复评权益" value="assessment" />
        <el-option label="优惠权益" value="discount" />
        <el-option label="生日关怀" value="birthday" />
      </el-select>
      <el-select placeholder="权益状态" clearable>
        <el-option label="启用中" value="enabled" />
        <el-option label="待发布" value="draft" />
        <el-option label="已停用" value="disabled" />
      </el-select>
      <el-select placeholder="适用等级" clearable>
        <el-option label="铂金会员" value="platinum" />
        <el-option label="金卡会员" value="gold" />
        <el-option label="银卡会员" value="silver" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>批量发布</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="benefit-layout">
      <main class="benefit-main">
        <section class="benefit-card">
          <div class="card-title">
            <div>
              <strong>权益配置</strong>
              <span>按权益类型、适用等级和使用率管理</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>服务权益</button>
              <button>生日关怀</button>
              <button>即将过期</button>
            </div>
          </div>

          <div class="benefit-list">
            <article v-for="item in benefits" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
              <div class="benefit-head">
                <div class="benefit-icon" :class="item.tone">{{ item.icon }}</div>
                <div>
                  <span>{{ item.no }} · {{ item.type }}</span>
                  <h2>{{ item.name }}</h2>
                </div>
                <el-tag :type="item.statusType">{{ item.status }}</el-tag>
              </div>

              <p class="benefit-summary">{{ item.summary }}</p>

              <div class="benefit-grid">
                <div>
                  <span>适用等级</span>
                  <strong>{{ item.levels }}</strong>
                </div>
                <div>
                  <span>已领取</span>
                  <strong>{{ item.claimed }}</strong>
                </div>
                <div>
                  <span>已使用</span>
                  <strong>{{ item.used }}</strong>
                </div>
                <div>
                  <span>权益成本</span>
                  <strong>{{ item.cost }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in item.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="usage-board">
          <article v-for="item in usageCards" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前权益</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.type }} · {{ selected.levels }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="rate-box">
            <strong>{{ selected.useRate }}</strong>
            <span>权益使用率，用于评估活动效果和成本</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>领取与使用规则</strong>
            <span>客户可见</span>
          </div>
          <div class="rule-list">
            <p v-for="row in selected.rules" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>适用范围</strong>
            <span>门店与项目</span>
          </div>
          <div class="scope-list">
            <p v-for="scope in selected.scopes" :key="scope.title">
              <strong>{{ scope.title }}</strong>
              <span>{{ scope.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>变更日志</strong>
            <span>操作审计</span>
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
            <strong>快捷操作</strong>
            <span>权限控制</span>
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

interface BenefitItem {
  no: string
  name: string
  icon: string
  tone: string
  type: string
  status: string
  statusType: TagType
  summary: string
  levels: string
  claimed: string
  used: string
  cost: string
  useRate: string
  tags: string[]
  rules: Array<{ label: string; value: string; warn?: boolean }>
  scopes: Array<{ title: string; text: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '启用权益', value: '36项', hint: '覆盖4个等级', tone: 'blue' },
  { label: '本月领取', value: '2,846次', hint: '较上月 +12.8%', tone: 'green' },
  { label: '权益使用率', value: '61.4%', hint: '服务权益最高', tone: 'purple' },
  { label: '即将过期', value: '426张', hint: '需提醒客户使用', tone: 'orange' },
]

const benefits: BenefitItem[] = [
  {
    no: 'BE202606240001',
    name: '铂金会员季度复评',
    icon: '评',
    tone: 'green',
    type: '复评权益',
    status: '启用中',
    statusType: 'success',
    summary: '铂金会员每季度可领取一次阶段复评权益，用于健康状态分析和下一阶段服务建议。',
    levels: '铂金会员',
    claimed: '286次',
    used: '198次',
    cost: '¥19,800',
    useRate: '69.2%',
    tags: ['季度权益', '复评计划', '高价值维护'],
    rules: [
      { label: '领取频率', value: '每季度1次' },
      { label: '有效期', value: '领取后30天' },
      { label: '使用限制', value: '客户高风险状态需人工确认', warn: true },
      { label: '核销方式', value: '复评完成后自动核销权益' },
    ],
    scopes: [
      { title: '适用门店', text: '全部直营门店。' },
      { title: '适用项目', text: '阶段复评、健康评估、报告解读。' },
      { title: '客户范围', text: '铂金会员且隐私授权有效。' },
    ],
    timeline: [
      { time: '2026-06-01', text: '权益V2发布，增加高风险人工确认。', done: true },
      { time: '今日', text: '88张权益将在7天内过期。', warn: true },
    ],
  },
  {
    no: 'BE202606240002',
    name: '生日月关怀券',
    icon: '礼',
    tone: 'gold',
    type: '生日关怀',
    status: '启用中',
    statusType: 'success',
    summary: '生日月自动发放关怀券，可用于到店服务优惠或健康用品兑换。',
    levels: '金卡及以上',
    claimed: '1,260张',
    used: '704张',
    cost: '¥35,200',
    useRate: '55.9%',
    tags: ['生日关怀', '优惠券', '自动任务'],
    rules: [
      { label: '发放时间', value: '生日月1日自动发放' },
      { label: '有效期', value: '当月有效' },
      { label: '使用限制', value: '不可叠加大额优惠' },
      { label: '提醒方式', value: '微信通知 + 顾问任务' },
    ],
    scopes: [
      { title: '适用门店', text: '全部门店。' },
      { title: '适用项目', text: '指定服务项目和健康用品。' },
      { title: '客户范围', text: '金卡、铂金会员。' },
    ],
    timeline: [
      { time: '2026-06-01', text: '本月生日关怀券自动发放。', done: true },
      { time: '今日', text: '未使用券生成提醒任务。', done: true },
    ],
  },
  {
    no: 'BE202606240003',
    name: '优先预约权益',
    icon: '约',
    tone: 'blue',
    type: '服务权益',
    status: '待发布',
    statusType: 'warning',
    summary: '高等级会员可在热门时段获得优先预约资格，需与排班规则和房间资源联动。',
    levels: '金卡、铂金',
    claimed: '待上线',
    used: '待上线',
    cost: '待评估',
    useRate: '待上线',
    tags: ['预约排班', '热门时段', '待发布'],
    rules: [
      { label: '领取方式', value: '等级自动拥有' },
      { label: '可用次数', value: '每月2次' },
      { label: '冲突处理', value: '需遵守员工排班和房间资源' },
      { label: '发布状态', value: '待运营主管审核', warn: true },
    ],
    scopes: [
      { title: '适用门店', text: '直营门店优先试点。' },
      { title: '适用项目', text: '非高风险项目。' },
      { title: '客户范围', text: '金卡、铂金会员且账户正常。' },
    ],
    timeline: [
      { time: '今日 10:00', text: '权益草稿已保存。', done: true },
      { time: '待审核', text: '等待运营主管确认排班影响。', warn: true },
    ],
  },
]

const selected = ref<BenefitItem>(benefits[0])

const usageCards = [
  { title: '复评权益使用', value: '69.2%', text: '带动报告解读和复购沟通' },
  { title: '生日券使用', value: '55.9%', text: '需加强生日月提醒' },
  { title: '权益成本', value: '¥86,400', text: '本月已核销权益成本' },
  { title: '即将过期', value: '426张', text: '7天内过期，需自动提醒', warn: true },
]

const actions = ['编辑权益', '发布权益', '停用权益', '查看领取', '提醒使用', '导出日志']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.benefit-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.benefit-card,
.usage-board article,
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
  grid-template-columns: 2fr 1fr 1fr 1fr auto auto;
  gap: 12px;
  padding: 18px;
  border-radius: 18px;
}

.summary-grid,
.usage-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.usage-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.benefit-head span,
.benefit-grid span,
.panel-title span,
.rule-list span,
.scope-list span,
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

.summary-grid .purple {
  border-color: #eadcff;
}

.summary-grid .orange {
  border-color: #ffe2b8;
}

.benefit-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.benefit-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.benefit-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.benefit-head,
.focus-head,
.panel-title,
.rule-list p {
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

.benefit-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.benefit-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.benefit-list article:hover,
.benefit-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.benefit-icon {
  width: 54px;
  height: 54px;
  display: grid;
  place-items: center;
  border-radius: 16px;
  color: #fff;
  font-size: 22px;
  font-weight: 900;
}

.benefit-icon.green {
  background: linear-gradient(135deg, #15966f, #47c79d);
}

.benefit-icon.gold {
  background: linear-gradient(135deg, #9b6b16, #e3b75e);
}

.benefit-icon.blue {
  background: linear-gradient(135deg, #236aa8, #69a9e8);
}

.benefit-head h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.benefit-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.benefit-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.benefit-grid div,
.rule-list p,
.scope-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.benefit-grid strong {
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

.usage-board article {
  display: grid;
  gap: 6px;
}

.usage-board article.warn,
.rule-list p.warn {
  background: #fff7e8;
}

.usage-board strong {
  font-size: 24px;
}

.usage-board span {
  font-weight: 800;
}

.usage-board small {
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

.rule-list,
.scope-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.scope-list p {
  display: grid;
  gap: 6px;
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
