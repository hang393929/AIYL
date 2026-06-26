<template>
  <section class="family-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 家庭账户</p>
        <h1>家庭账户</h1>
        <p>统一管理家庭成员关系、共享套餐权益、储值余额共用、成员授权、消费限制和账务追踪。家庭账户下的健康信息仍按成员独立授权与权限控制展示。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开家庭账户规则')">账户规则</el-button>
        <el-button @click="notice('已导出家庭账户')">导出</el-button>
        <el-button type="primary" @click="notice('已新建家庭账户')">新建家庭账户</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索家庭账户 / 主账户 / 手机号 / 成员姓名" clearable />
      <el-select placeholder="账户状态" clearable>
        <el-option label="正常" value="normal" />
        <el-option label="待授权" value="pending" />
        <el-option label="部分冻结" value="frozen" />
        <el-option label="已停用" value="disabled" />
      </el-select>
      <el-select placeholder="共享类型" clearable>
        <el-option label="共享套餐" value="package" />
        <el-option label="共享储值" value="stored" />
        <el-option label="共享权益" value="benefit" />
      </el-select>
      <el-select placeholder="成员数量" clearable>
        <el-option label="2人" value="2" />
        <el-option label="3-4人" value="3" />
        <el-option label="5人以上" value="5" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="创建开始" end-placeholder="创建结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="family-layout">
      <main class="family-main">
        <section class="family-card">
          <div class="card-title">
            <div>
              <strong>家庭账户列表</strong>
              <span>按共享余额、成员授权和最近使用排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>共享套餐</button>
              <button>待授权</button>
              <button>冻结</button>
            </div>
          </div>

          <div class="family-list">
            <article v-for="account in accounts" :key="account.no" :class="{ active: selected.no === account.no }" @click="selected = account">
              <div class="family-head">
                <div class="family-avatar">
                  <img :src="account.avatar" :alt="account.owner" />
                  <div>
                    <span>{{ account.no }} · {{ account.ownerPhone }}</span>
                    <h2>{{ account.name }} · 主账户 {{ account.owner }}</h2>
                  </div>
                </div>
                <el-tag :type="account.statusType">{{ account.status }}</el-tag>
              </div>

              <p class="family-summary">{{ account.summary }}</p>

              <div class="family-grid">
                <div>
                  <span>成员数量</span>
                  <strong>{{ account.members }}</strong>
                </div>
                <div>
                  <span>共享套餐</span>
                  <strong>{{ account.packageBalance }}</strong>
                </div>
                <div>
                  <span>共享储值</span>
                  <strong>{{ account.storedBalance }}</strong>
                </div>
                <div>
                  <span>最近使用</span>
                  <strong>{{ account.lastUsed }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in account.tags" :key="tag">{{ tag }}</span>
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
              <span>当前家庭账户</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.no }} · {{ selected.owner }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="balance-box">
            <strong>{{ selected.storedBalance }}</strong>
            <span>共享储值余额，使用需符合成员授权</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>家庭成员</strong>
            <span>授权关系</span>
          </div>
          <div class="member-list">
            <p v-for="member in selected.memberRows" :key="member.name" :class="{ warn: member.warn }">
              <strong>{{ member.name }}</strong>
              <span>{{ member.relation }} · {{ member.auth }} · {{ member.phone }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>共享规则</strong>
            <span>使用限制</span>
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
            <strong>使用记录</strong>
            <span>账务追踪</span>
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
            <span>权限审计</span>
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

interface FamilyAccount {
  no: string
  name: string
  owner: string
  ownerPhone: string
  avatar: string
  status: string
  statusType: TagType
  summary: string
  members: string
  packageBalance: string
  storedBalance: string
  lastUsed: string
  tags: string[]
  memberRows: Array<{ name: string; relation: string; auth: string; phone: string; warn?: boolean }>
  rules: Array<{ label: string; value: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '家庭账户', value: '426户', hint: '本月新增 38 户', tone: 'blue' },
  { label: '共享成员', value: '1,286人', hint: '平均 3.0 人/户', tone: 'green' },
  { label: '共享储值', value: '¥486,200', hint: '预收款余额', tone: 'purple' },
  { label: '待授权成员', value: '56人', hint: '需补充隐私授权', tone: 'orange' },
]

const accounts: FamilyAccount[] = [
  {
    no: 'FA202606240001',
    name: '陈女士家庭账户',
    owner: '陈女士',
    ownerPhone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    status: '正常',
    statusType: 'success',
    summary: '铂金会员家庭账户，绑定配偶与母亲，共享储值余额和部分服务权益。',
    members: '3人',
    packageBalance: '睡眠改善 1次',
    storedBalance: '¥3,200',
    lastUsed: '今日 10:30',
    tags: ['铂金家庭', '共享储值', '授权完整'],
    memberRows: [
      { name: '陈女士', relation: '本人/主账户', auth: '已授权', phone: '137****1234' },
      { name: '王先生', relation: '配偶', auth: '已授权', phone: '139****8765' },
      { name: '张女士', relation: '母亲', auth: '已授权', phone: '136****4321' },
    ],
    rules: [
      { label: '储值共享', value: '主账户授权后可用' },
      { label: '套餐共享', value: '限家庭成员实名使用' },
      { label: '健康档案', value: '成员独立授权查看', warn: true },
      { label: '单次限额', value: '¥2,000' },
    ],
    timeline: [
      { time: '今日 10:30', text: '王先生使用家庭储值抵扣服务订单¥800。', done: true },
      { time: '今日 10:31', text: '记录主账户授权和储值流水。', done: true },
    ],
  },
  {
    no: 'FA202606240002',
    name: '李女士家庭账户',
    owner: '李女士',
    ownerPhone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    status: '待授权',
    statusType: 'warning',
    summary: '客户申请绑定母亲为家庭成员，待补充隐私授权后开放共享权益。',
    members: '2人',
    packageBalance: '产后恢复 7次',
    storedBalance: '¥1,000',
    lastUsed: '未使用',
    tags: ['待授权', '共享套餐申请', '产后恢复'],
    memberRows: [
      { name: '李女士', relation: '本人/主账户', auth: '已授权', phone: '138****5678' },
      { name: '刘女士', relation: '母亲', auth: '待授权', phone: '135****9911', warn: true },
    ],
    rules: [
      { label: '储值共享', value: '待授权后可用', warn: true },
      { label: '套餐共享', value: '需顾问审核适用项目' },
      { label: '健康档案', value: '成员独立授权查看', warn: true },
      { label: '生效状态', value: '待授权' },
    ],
    timeline: [
      { time: '今日 09:20', text: '主账户申请添加家庭成员。', done: true },
      { time: '待处理', text: '等待刘女士完成隐私授权。', warn: true },
    ],
  },
  {
    no: 'FA202606240003',
    name: '周女士家庭账户',
    owner: '周女士',
    ownerPhone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    status: '部分冻结',
    statusType: 'danger',
    summary: '主账户存在高风险与售后状态，家庭共享储值和套餐权益暂时冻结。',
    members: '2人',
    packageBalance: '经络调理 8次冻结',
    storedBalance: '¥0可用 / ¥1,260冻结',
    lastUsed: '冻结中',
    tags: ['高风险', '权益冻结', '售后中'],
    memberRows: [
      { name: '周女士', relation: '本人/主账户', auth: '已授权', phone: '136****6789', warn: true },
      { name: '赵先生', relation: '配偶', auth: '已授权', phone: '138****2222' },
    ],
    rules: [
      { label: '储值共享', value: '冻结中', warn: true },
      { label: '套餐共享', value: '禁止自动核销', warn: true },
      { label: '风险处理', value: '主管确认后解除' },
      { label: '账务状态', value: '等待售后处理' },
    ],
    timeline: [
      { time: '今日 09:20', text: '客诉触发高风险标识。', done: true },
      { time: '今日 09:30', text: '家庭账户共享权益冻结。', done: true },
    ],
  },
]

const selected = ref<FamilyAccount>(accounts[0])

const usageCards = [
  { title: '共享储值使用', value: '¥86,200', text: '本月家庭账户抵扣金额' },
  { title: '共享套餐核销', value: '126次', text: '需实名成员授权' },
  { title: '家庭转化', value: '¥268,400', text: '家庭成员新增订单金额' },
  { title: '授权待补充', value: '56人', text: '隐私授权未完成', warn: true },
]

const actions = ['添加成员', '授权确认', '冻结账户', '共享设置', '查看流水', '写入日志']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.family-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.family-card,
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
  grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr auto;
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
.family-avatar span,
.family-grid span,
.panel-title span,
.member-list span,
.rule-list span,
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

.family-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.family-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.family-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.family-head,
.family-avatar,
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

.family-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.family-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.family-list article:hover,
.family-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.family-avatar {
  justify-content: flex-start;
}

.family-avatar img {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  object-fit: cover;
}

.family-avatar h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.family-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.family-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.family-grid div,
.member-list p,
.rule-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.family-grid strong {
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
.member-list p.warn,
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

.balance-box {
  margin-top: 18px;
  padding: 18px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
}

.balance-box strong {
  display: block;
  font-size: 34px;
}

.balance-box span {
  color: rgba(255, 255, 255, 0.76);
}

.member-list,
.rule-list,
.timeline,
.actions {
  display: grid;
  gap: 10px;
  margin-top: 14px;
}

.member-list p {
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
