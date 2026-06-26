<template>
  <section class="member-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 会员列表</p>
        <h1>会员列表</h1>
        <p>统一管理会员等级、权益、积分、储值余额、套餐状态、复购机会、生日关怀和流失风险。手机号默认脱敏展示，敏感字段查看需权限校验并记录操作日志。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开会员导入')">批量导入</el-button>
        <el-button @click="notice('已导出会员列表')">导出</el-button>
        <el-button type="primary" @click="notice('已新建会员')">新建会员</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索会员姓名 / 手机号 / 会员编号" clearable />
      <el-select placeholder="会员等级" clearable>
        <el-option label="铂金会员" value="platinum" />
        <el-option label="金卡会员" value="gold" />
        <el-option label="银卡会员" value="silver" />
        <el-option label="普通会员" value="normal" />
      </el-select>
      <el-select placeholder="客户分层" clearable>
        <el-option label="高价值" value="high" />
        <el-option label="成长客户" value="growth" />
        <el-option label="沉睡预警" value="sleep" />
        <el-option label="流失风险" value="risk" />
      </el-select>
      <el-select placeholder="所属门店" clearable>
        <el-option label="滨江调理中心" value="binjiang" />
        <el-option label="城西产康中心" value="west" />
        <el-option label="未来科技城店" value="future" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="入会开始" end-placeholder="入会结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="member-layout">
      <main class="member-main">
        <section class="member-card">
          <div class="card-title">
            <div>
              <strong>会员客户池</strong>
              <span>按等级、价值、活跃度和运营机会排序</span>
            </div>
            <div class="switch-tabs">
              <button class="active">全部</button>
              <button>高价值</button>
              <button>生日关怀</button>
              <button>流失预警</button>
            </div>
          </div>

          <div class="member-list">
            <article v-for="member in members" :key="member.no" :class="{ active: selected.no === member.no }" @click="selected = member">
              <div class="member-head">
                <div class="customer">
                  <img :src="member.avatar" :alt="member.name" />
                  <div>
                    <span>{{ member.no }} · {{ member.phone }}</span>
                    <h2>{{ member.name }} · {{ member.level }}</h2>
                  </div>
                </div>
                <el-tag :type="member.statusType">{{ member.status }}</el-tag>
              </div>

              <p class="member-summary">{{ member.summary }}</p>

              <div class="member-grid">
                <div>
                  <span>累计消费</span>
                  <strong>{{ member.totalSpend }}</strong>
                </div>
                <div>
                  <span>储值余额</span>
                  <strong>{{ member.storedBalance }}</strong>
                </div>
                <div>
                  <span>积分</span>
                  <strong>{{ member.points }}</strong>
                </div>
                <div>
                  <span>运营机会</span>
                  <strong>{{ member.opportunity }}</strong>
                </div>
              </div>

              <div class="tag-row">
                <span v-for="tag in member.tags" :key="tag">{{ tag }}</span>
              </div>
            </article>
          </div>
        </section>

        <section class="segment-board">
          <article v-for="item in segments" :key="item.title" :class="{ warn: item.warn }">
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
              <span>当前会员</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.level }} · {{ selected.store }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="value-box">
            <strong>{{ selected.totalSpend }}</strong>
            <span>累计消费金额，收款与核销收入分开统计</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>会员档案</strong>
            <span>脱敏展示</span>
          </div>
          <div class="profile-list">
            <p v-for="row in selected.profileRows" :key="row.label" :class="{ warn: row.warn }">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>权益与机会</strong>
            <span>运营建议</span>
          </div>
          <div class="benefit-list">
            <p v-for="item in selected.benefits" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>最近动态</strong>
            <span>客户时间轴</span>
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
            <span>权限留痕</span>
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

interface MemberItem {
  no: string
  name: string
  phone: string
  avatar: string
  level: string
  status: string
  statusType: TagType
  store: string
  summary: string
  totalSpend: string
  storedBalance: string
  points: string
  opportunity: string
  tags: string[]
  profileRows: Array<{ label: string; value: string; warn?: boolean }>
  benefits: Array<{ title: string; text: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '会员总数', value: '8,426人', hint: '本月新增 326 人', tone: 'blue' },
  { label: '高价值会员', value: '1,286人', hint: '累计贡献 62.4%', tone: 'green' },
  { label: '储值余额', value: '¥2,386,400', hint: '需关注未核销余额', tone: 'purple' },
  { label: '流失预警', value: '186人', hint: '需运营召回', tone: 'red' },
]

const members: MemberItem[] = [
  {
    no: 'MB202606240001',
    name: '陈女士',
    phone: '137****1234',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    level: '铂金会员',
    status: '高价值',
    statusType: 'success',
    store: '滨江调理中心',
    summary: '规律到店，套餐剩余1次，已预约阶段复评，具备续费和家庭账户转化机会。',
    totalSpend: '¥32,560',
    storedBalance: '¥3,200',
    points: '8,620',
    opportunity: '续费 ¥12,560',
    tags: ['高价值', '复购机会', '规律到店'],
    profileRows: [
      { label: '入会时间', value: '2025-08-18' },
      { label: '所属顾问', value: '张晓丽' },
      { label: '最近到店', value: '35天前' },
      { label: '套餐剩余', value: '1次' },
    ],
    benefits: [
      { title: '专属复评', text: '可使用铂金会员阶段复评权益。' },
      { title: '积分抵扣', text: '当前积分可抵扣部分服务或兑换护理用品。' },
      { title: '家庭账户', text: '适合推荐家庭账户，绑定亲属共同使用权益。' },
    ],
    timeline: [
      { time: '昨日 15:20', text: '复购回访完成，客户同意阶段复评。', done: true },
      { time: '明日 10:30', text: '等待客户到店复评。', warn: true },
    ],
  },
  {
    no: 'MB202606240002',
    name: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    level: '金卡会员',
    status: '成长客户',
    statusType: 'warning',
    store: '城西产康中心',
    summary: '产后阶段报告已发布，客户关注睡眠与疲劳状态，需完成报告解读后推进服务建议。',
    totalSpend: '¥18,960',
    storedBalance: '¥1,000',
    points: '4,180',
    opportunity: '方案 ¥8,960',
    tags: ['报告已读', '产后恢复', '高意向'],
    profileRows: [
      { label: '入会时间', value: '2026-03-12' },
      { label: '所属顾问', value: '李佳' },
      { label: '健康评分', value: '76分' },
      { label: '报告解读', value: '今日 19:30' },
    ],
    benefits: [
      { title: '报告解读', text: '优先完成健康状态分析报告解读。' },
      { title: '生日关怀', text: '生日月可领取专属到店关怀券。' },
      { title: '服务建议', text: '根据评估结果提供调理服务建议。' },
    ],
    timeline: [
      { time: '今日 09:10', text: '报告发布并生成解读任务。', done: true },
      { time: '今日 19:30', text: '待电话解读报告。', warn: true },
    ],
  },
  {
    no: 'MB202606240003',
    name: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=facearea&w=96&h=96&q=80',
    level: '银卡会员',
    status: '流失风险',
    statusType: 'danger',
    store: '滨江调理中心',
    summary: '存在售后与高风险标识，套餐已冻结，暂不建议营销触达，需主管复核后处理。',
    totalSpend: '¥12,560',
    storedBalance: '¥0',
    points: '1,260',
    opportunity: '挽回优先',
    tags: ['高风险', '售后中', '限制触达'],
    profileRows: [
      { label: '入会时间', value: '2026-01-05' },
      { label: '所属顾问', value: '张晓丽' },
      { label: '风险状态', value: '高风险', warn: true },
      { label: '套餐状态', value: '已冻结', warn: true },
    ],
    benefits: [
      { title: '服务限制', text: '暂停自动推荐、自动预约和未经审核核销。' },
      { title: '售后跟进', text: '优先完成客诉处理与风险回访。' },
      { title: '权益保护', text: '冻结期间保留账户状态日志和操作记录。' },
    ],
    timeline: [
      { time: '今日 09:20', text: '客诉升级为高风险。', done: true },
      { time: '今日 16:00', text: '等待主管二次回访。', warn: true },
    ],
  },
]

const selected = ref<MemberItem>(members[0])

const segments = [
  { title: '生日关怀', value: '86人', text: '7天内生日，待发送关怀券' },
  { title: '复购机会', value: '128人', text: '套餐剩余不超过2次' },
  { title: '高价值会员', value: '1,286人', text: '建议维护专属顾问' },
  { title: '流失预警', value: '186人', text: '超过30天未到店', warn: true },
]

const actions = ['查看详情', '创建任务', '发放优惠券', '积分调整', '储值充值', '写入时间轴']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.member-page {
  min-width: 1280px;
  display: grid;
  gap: 18px;
  color: #162435;
}

.page-hero,
.toolbar,
.summary-grid article,
.member-card,
.segment-board article,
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
  grid-template-columns: 2fr 1fr 1fr 1fr 1.5fr auto;
  gap: 12px;
  padding: 18px;
  border-radius: 18px;
}

.summary-grid,
.segment-board {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 14px;
}

.summary-grid article,
.segment-board article {
  padding: 18px;
  border-radius: 18px;
}

.summary-grid span,
.summary-grid small,
.card-title span,
.customer span,
.member-grid span,
.panel-title span,
.profile-list span,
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

.summary-grid .green {
  border-color: #cfecd9;
}

.summary-grid .purple {
  border-color: #eadcff;
}

.summary-grid .red {
  border-color: #ffd8d8;
}

.member-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 18px;
  align-items: start;
}

.member-main,
.detail-panel {
  display: grid;
  gap: 16px;
}

.member-card,
.detail-card {
  padding: 18px;
  border-radius: 22px;
}

.card-title,
.member-head,
.customer,
.focus-head,
.panel-title,
.profile-list p {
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

.member-list {
  display: grid;
  gap: 14px;
  margin-top: 16px;
}

.member-list article {
  padding: 18px;
  border: 1px solid #ecf1f3;
  border-radius: 18px;
  background: #fbfdfc;
  cursor: pointer;
  transition: 0.18s ease;
}

.member-list article:hover,
.member-list article.active {
  border-color: #68d2b1;
  background: #fff;
  box-shadow: 0 14px 30px rgba(30, 45, 43, 0.08);
}

.customer {
  justify-content: flex-start;
}

.customer img {
  width: 46px;
  height: 46px;
  border-radius: 50%;
  object-fit: cover;
}

.customer h2,
.focus-head h2 {
  margin: 4px 0 0;
  font-size: 18px;
}

.member-summary {
  margin: 14px 0;
  color: #536477;
  line-height: 1.7;
}

.member-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.member-grid div,
.profile-list p,
.benefit-list p,
.timeline p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f6f9f8;
}

.member-grid strong {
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

.segment-board article {
  display: grid;
  gap: 6px;
}

.segment-board article.warn,
.profile-list p.warn {
  background: #fff7e8;
}

.segment-board strong {
  font-size: 24px;
}

.segment-board span {
  font-weight: 800;
}

.segment-board small {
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
  background: linear-gradient(150deg, #182633 0%, #b97723 100%);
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

.profile-list,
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

.timeline p.warn b {
  background: #f39c12;
}

.timeline p.warn {
  background: #fff7e8;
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
