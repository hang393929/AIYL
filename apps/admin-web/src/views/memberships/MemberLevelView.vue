<template>
  <section class="level-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 会员等级</p>
        <h1>会员等级</h1>
        <p>配置会员等级、升级保级规则、权益组合和经营贡献口径。等级计算基于累计消费、核销活跃、储值余额、积分成长和客户风险状态，避免将预收款直接等同为当期收入。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开等级规则')">等级规则</el-button>
        <el-button @click="notice('已导出等级数据')">导出</el-button>
        <el-button type="primary" @click="notice('已新建会员等级')">新建等级</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索等级名称 / 规则编号 / 权益名称" clearable />
      <el-select placeholder="状态" clearable>
        <el-option label="启用中" value="enabled" />
        <el-option label="草稿" value="draft" />
        <el-option label="已停用" value="disabled" />
      </el-select>
      <el-select placeholder="升级口径" clearable>
        <el-option label="累计消费" value="spend" />
        <el-option label="年度消费" value="year" />
        <el-option label="积分成长值" value="points" />
        <el-option label="人工授予" value="manual" />
      </el-select>
      <el-select placeholder="适用门店" clearable>
        <el-option label="全部门店" value="all" />
        <el-option label="滨江调理中心" value="binjiang" />
        <el-option label="城西产康中心" value="west" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>排序调整</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="level-layout">
      <main class="level-main">
        <section class="level-card">
          <div class="card-title">
            <div>
              <strong>等级体系</strong>
              <span>按等级权重从高到低展示，支持拖拽排序和规则版本管理</span>
            </div>
            <el-button @click="notice('已预览等级变更影响')">影响预览</el-button>
          </div>

          <div class="level-list">
            <article v-for="level in levels" :key="level.no" :class="{ active: selected.no === level.no }" @click="selected = level">
              <div class="level-head">
                <div class="level-badge" :class="level.tone">{{ level.shortName }}</div>
                <div>
                  <span>{{ level.no }} · {{ level.version }}</span>
                  <h2>{{ level.name }}</h2>
                </div>
                <el-tag :type="level.statusType">{{ level.status }}</el-tag>
              </div>

              <p class="level-summary">{{ level.summary }}</p>

              <div class="level-grid">
                <div>
                  <span>会员数量</span>
                  <strong>{{ level.memberCount }}</strong>
                </div>
                <div>
                  <span>累计消费门槛</span>
                  <strong>{{ level.threshold }}</strong>
                </div>
                <div>
                  <span>年度保级</span>
                  <strong>{{ level.keepRule }}</strong>
                </div>
                <div>
                  <span>贡献金额</span>
                  <strong>{{ level.contribution }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in level.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="rule-board">
          <article v-for="item in ruleCards" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前等级</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.version }} · {{ selected.status }}</p>
            </div>
            <div class="mini-badge" :class="selected.tone">{{ selected.shortName }}</div>
          </div>
          <div class="value-box">
            <strong>{{ selected.memberCount }}</strong>
            <span>当前等级会员数量</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>升级与保级</strong>
            <span>计算规则</span>
          </div>
          <div class="condition-list">
            <p v-for="row in selected.conditions" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>等级权益</strong>
            <span>客户可见</span>
          </div>
          <div class="benefit-list">
            <p v-for="benefit in selected.benefits" :key="benefit.title">
              <strong>{{ benefit.title }}</strong>
              <span>{{ benefit.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>变更日志</strong>
            <span>规则审计</span>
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

interface MemberLevel {
  no: string
  name: string
  shortName: string
  tone: string
  version: string
  status: string
  statusType: TagType
  summary: string
  memberCount: string
  threshold: string
  keepRule: string
  contribution: string
  tags: string[]
  conditions: Array<{ label: string; value: string; warn?: boolean }>
  benefits: Array<{ title: string; text: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '启用等级', value: '4级', hint: '普通/银卡/金卡/铂金', tone: 'blue' },
  { label: '铂金会员', value: '386人', hint: '贡献 38.6%', tone: 'gold' },
  { label: '本月升级', value: '126人', hint: '较上月 +18.4%', tone: 'green' },
  { label: '即将降级', value: '42人', hint: '需运营保级提醒', tone: 'orange' },
]

const levels: MemberLevel[] = [
  {
    no: 'LV202606240004',
    name: '铂金会员',
    shortName: 'P',
    tone: 'platinum',
    version: 'V2.1',
    status: '启用中',
    statusType: 'success',
    summary: '面向高价值、规律到店和复购意向强的会员，提供专属顾问、优先预约和阶段复评权益。',
    memberCount: '386人',
    threshold: '¥30,000',
    keepRule: '年消费¥12,000',
    contribution: '¥6,820,000',
    tags: ['专属顾问', '优先预约', '阶段复评'],
    conditions: [
      { label: '升级条件', value: '累计消费满¥30,000' },
      { label: '保级条件', value: '自然年消费满¥12,000' },
      { label: '排除条件', value: '高风险/黑名单需人工复核', warn: true },
      { label: '统计口径', value: '实际收款 + 有效核销活跃' },
    ],
    benefits: [
      { title: '专属顾问', text: '分配固定健康顾问，优先处理评估、报告解读和复评。' },
      { title: '优先预约', text: '可使用门店优先预约权益和节假日保留时段。' },
      { title: '阶段复评', text: '每季度赠送一次阶段复评与健康状态分析。' },
    ],
    timeline: [
      { time: '2026-06-01', text: 'V2.1规则启用，新增高风险排除条件。', done: true },
      { time: '2026-06-18', text: '完成本月等级重算。', done: true },
    ],
  },
  {
    no: 'LV202606240003',
    name: '金卡会员',
    shortName: 'G',
    tone: 'gold',
    version: 'V2.1',
    status: '启用中',
    statusType: 'success',
    summary: '适用于有明确服务周期和复购潜力的成长型会员，重点提升报告解读和生日关怀触达。',
    memberCount: '1,286人',
    threshold: '¥10,000',
    keepRule: '年消费¥5,000',
    contribution: '¥9,450,000',
    tags: ['生日关怀', '积分加速', '报告解读'],
    conditions: [
      { label: '升级条件', value: '累计消费满¥10,000' },
      { label: '保级条件', value: '自然年消费满¥5,000' },
      { label: '积分成长', value: '消费积分1.2倍' },
      { label: '统计口径', value: '实际收款，不含退款金额' },
    ],
    benefits: [
      { title: '积分加速', text: '消费积分按1.2倍累计。' },
      { title: '生日关怀', text: '生日月自动生成关怀任务并发放优惠券。' },
      { title: '报告解读', text: '报告发布后48小时内优先解读。' },
    ],
    timeline: [
      { time: '2026-06-01', text: '保级规则同步更新。', done: true },
      { time: '今日', text: '42名会员接近保级边界。', warn: true },
    ],
  },
  {
    no: 'LV202606240002',
    name: '银卡会员',
    shortName: 'S',
    tone: 'silver',
    version: 'V2.0',
    status: '启用中',
    statusType: 'success',
    summary: '面向已购买套餐或完成多次服务的会员，强化服务后回访和复购提醒。',
    memberCount: '2,418人',
    threshold: '¥3,000',
    keepRule: '年消费¥1,500',
    contribution: '¥8,260,000',
    tags: ['服务回访', '复购提醒', '基础权益'],
    conditions: [
      { label: '升级条件', value: '累计消费满¥3,000' },
      { label: '保级条件', value: '自然年消费满¥1,500' },
      { label: '权益范围', value: '全部直营门店' },
      { label: '降级提醒', value: '到期前30天提醒' },
    ],
    benefits: [
      { title: '服务回访', text: '服务完成后24小时内优先回访。' },
      { title: '复购提醒', text: '套餐剩余2次时自动生成跟进任务。' },
      { title: '基础优惠', text: '可领取普通会员专属优惠券。' },
    ],
    timeline: [
      { time: '2026-05-20', text: 'V2.0规则上线。', done: true },
      { time: '今日', text: '本月新增银卡会员126人。', done: true },
    ],
  },
]

const selected = ref<MemberLevel>(levels[0])

const ruleCards = [
  { title: '自动升级', value: '每日', text: '每日凌晨按规则自动重算等级。' },
  { title: '保级提醒', value: '30天', text: '到期前30天生成保级任务。' },
  { title: '退款回退', value: '实时', text: '退款后需重新计算等级成长值。', warn: true },
  { title: '人工授予', value: '审批', text: '人工调整等级需走审批并留痕。' },
]

const actions = ['编辑等级', '配置权益', '影响预览', '重新计算', '停用等级', '查看日志']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.level-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.level-card,
.rule-board article,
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
    radial-gradient(circle at 90% 18%, rgba(255, 171, 64, 0.16), transparent 30%),
    linear-gradient(135deg, #f6fffb 0%, #fff 58%, #fff9ef 100%);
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
  max-width: 880px;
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
.rule-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.rule-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.level-head span,
.level-grid span,
.panel-title span,
.condition-list span,
.benefit-list span,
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

.summary-grid .gold {
  border-color: #ffe2b8;
}

.summary-grid .green {
  border-color: #cfecd9;
}

.summary-grid .orange {
  border-color: #ffe2b8;
}

.level-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.level-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.level-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.level-head,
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

.level-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.level-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.level-list article:hover,
.level-list article.active {
  border-color: #d6ad61;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.level-badge,
.mini-badge {
  display: grid;
  place-items: center;
  border-radius: 16px;
  color: #fff;
  font-weight: 900;
}

.level-badge {
  width: 54px;
  height: 54px;
  font-size: 22px;
}

.mini-badge {
  width: 48px;
  height: 48px;
  font-size: 20px;
}

.platinum {
  background: linear-gradient(135deg, #2b3545, #7a8da5);
}

.gold {
  background: linear-gradient(135deg, #9b6b16, #e3b75e);
}

.silver {
  background: linear-gradient(135deg, #738091, #b8c3cf);
}

.level-head h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.level-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.level-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.level-grid div,
.condition-list p,
.benefit-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.level-grid strong {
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
  color: #9b6b16;
  background: #fff6df;
  font-size: 12px;
  font-weight: 800;
}

.rule-board article {
  display: grid;
  gap: 6px;
}

.rule-board article.warn,
.condition-list p.warn {
  background: #fff7e8;
}

.rule-board strong {
  font-size: 24px;
}

.rule-board span {
  font-weight: 800;
}

.rule-board small {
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
  background: linear-gradient(150deg, #182633 0%, #a7772b 100%);
}

.focus p {
  margin: 4px 0 0;
  color: rgba(255, 255, 255, 0.76);
}

.value-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.value-box strong {
  display: block;
  font-size: 36px;
}

.value-box span {
  color: rgba(255, 255, 255, 0.76);
}

.condition-list,
.benefit-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.benefit-list p {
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
  color: #9b6b16;
  background: #fff6df;
  font-weight: 800;
  cursor: pointer;
}
</style>
