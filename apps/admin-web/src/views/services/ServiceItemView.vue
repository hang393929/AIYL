<template>
  <section class="service-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">调理服务 / 服务项目</p>
        <h1>服务项目</h1>
        <p>服务项目是套餐售卖、预约排班、服务记录和套餐核销的基础配置。这里重点维护项目本身：怎么服务、谁能服务、适合谁、哪些情况要拦截。</p>
      </div>
      <div class="head-actions">
        <el-button>导入项目</el-button>
        <el-button type="primary" @click="showMessage('已创建服务项目草稿')">新建服务项目</el-button>
      </div>
    </header>

    <section class="filter-band">
      <div class="category-tabs">
        <button v-for="item in categories" :key="item.name" :class="{ active: item.active }">
          <span>{{ item.name }}</span>
          <strong>{{ item.count }}</strong>
        </button>
      </div>
      <div class="filter-line">
        <el-input placeholder="搜索项目名称 / 编号 / 适用阶段" clearable />
        <el-select placeholder="项目状态" clearable>
          <el-option label="已上架" value="enabled" />
          <el-option label="需复核" value="review" />
          <el-option label="草稿" value="draft" />
          <el-option label="已下架" value="disabled" />
        </el-select>
        <el-select placeholder="风险限制" clearable>
          <el-option label="低风险" value="low" />
          <el-option label="服务前确认" value="confirm" />
          <el-option label="高风险限制" value="high" />
        </el-select>
        <el-button type="primary">查询</el-button>
        <el-button>重置</el-button>
      </div>
    </section>

    <section class="project-board">
      <article v-for="(item, index) in serviceItems" :key="item.code" class="project-card" :class="{ featured: index === 0 }">
        <div class="project-head">
          <div>
            <span class="code">{{ item.code }}</span>
            <h2>{{ item.name }}</h2>
            <p>{{ item.summary }}</p>
          </div>
          <div class="project-state">
            <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            <el-tag :type="item.riskType">{{ item.risk }}</el-tag>
          </div>
        </div>

        <div class="project-core">
          <div class="price-panel">
            <span>单次价格</span>
            <strong>{{ item.price }}</strong>
            <small>{{ item.duration }} · {{ item.category }}</small>
          </div>
          <div class="core-grid">
            <div v-for="meta in item.meta" :key="meta.label">
              <span>{{ meta.label }}</span>
              <strong>{{ meta.value }}</strong>
            </div>
          </div>
        </div>

        <div class="project-section">
          <h3>适用与禁忌</h3>
          <div class="rule-grid">
            <p v-for="rule in item.rules" :key="rule.title" :class="rule.tone">
              <strong>{{ rule.title }}</strong>
              <span>{{ rule.desc }}</span>
            </p>
          </div>
        </div>

        <div class="project-section">
          <h3>标准服务流程</h3>
          <div class="process-line">
            <div v-for="step in item.process" :key="step.step">
              <b>{{ step.step }}</b>
              <strong>{{ step.title }}</strong>
              <span>{{ step.text }}</span>
            </div>
          </div>
        </div>

        <div class="project-bottom">
          <div class="require-list">
            <div v-for="require in item.requires" :key="require.label">
              <strong>{{ require.label }}</strong>
              <span>{{ require.value }}</span>
            </div>
          </div>
          <div class="project-actions">
            <el-button>查看详情</el-button>
            <el-button>复制项目</el-button>
            <el-button type="primary" @click="showMessage(`已进入 ${item.name} 编辑`)">编辑项目</el-button>
          </div>
        </div>
      </article>
    </section>
  </section>
</template>

<script setup lang="ts">
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface ServiceItem {
  code: string
  name: string
  category: string
  summary: string
  duration: string
  price: string
  status: string
  statusType: TagType
  risk: string
  riskType: TagType
  meta: Array<{ label: string; value: string }>
  rules: Array<{ title: string; desc: string; tone: string }>
  process: Array<{ step: string; title: string; text: string }>
  requires: Array<{ label: string; value: string }>
}

const categories = [
  { name: '全部项目', count: 48, active: true },
  { name: '产后恢复', count: 14, active: false },
  { name: '孕期舒缓', count: 6, active: false },
  { name: '经络调理', count: 12, active: false },
  { name: '肩颈腰背', count: 9, active: false },
  { name: '睡眠改善', count: 7, active: false },
]

const serviceItems: ServiceItem[] = [
  {
    code: 'SV202606230001',
    name: '产后恢复调理',
    category: '产后恢复',
    summary: '面向产后阶段客户的基础调理项目，用于服务方案、套餐权益、预约排班和服务核销。',
    duration: '60分钟',
    price: '¥680',
    status: '已上架',
    statusType: 'success',
    risk: '低风险',
    riskType: 'success',
    meta: [
      { label: '适用阶段', value: '产后0-180天' },
      { label: '可用门店', value: '全部门店' },
      { label: '房间类型', value: '调理室A/B' },
      { label: '核销价值', value: '按单次价核销' },
      { label: '可进套餐', value: '是' },
      { label: '服务记录', value: '必填' },
    ],
    rules: [
      { title: '适用人群', desc: '已建立健康档案并完成产后阶段评估的客户。', tone: 'ok' },
      { title: '服务前确认', desc: '客户存在医生特别提醒或高风险标识时，需人工确认后服务。', tone: 'warn' },
      { title: '核销条件', desc: '服务记录、客户反馈和员工确认完整后，才允许核销套餐权益。', tone: 'ok' },
    ],
    process: [
      { step: '01', title: '服务前确认', text: '核对健康档案、风险标识和本次服务目标。' },
      { step: '02', title: '标准服务', text: '按门店SOP完成调理操作，记录重点反馈。' },
      { step: '03', title: '服务后记录', text: '填写服务记录、异常情况和下次建议。' },
      { step: '04', title: '核销闭环', text: '客户或员工确认后核销，并触发服务后回访。' },
    ],
    requires: [
      { label: '人员资质', value: '产后恢复/调理师' },
      { label: '预约间隔', value: '建议间隔2-3天' },
      { label: '材料耗用', value: '基础护理包' },
      { label: '服务后动作', value: '24小时回访' },
    ],
  },
  {
    code: 'SV202606230002',
    name: '孕期肩颈舒缓',
    category: '孕期舒缓',
    summary: '用于孕期客户的轻柔舒缓项目，必须强调服务禁忌和人工确认边界。',
    duration: '45分钟',
    price: '¥520',
    status: '需复核',
    statusType: 'warning',
    risk: '服务前确认',
    riskType: 'warning',
    meta: [
      { label: '适用阶段', value: '孕期客户' },
      { label: '可用门店', value: '指定门店' },
      { label: '房间类型', value: '独立调理室' },
      { label: '核销价值', value: '套餐配置价' },
      { label: '可进套餐', value: '需审核' },
      { label: '服务记录', value: '必填+复核' },
    ],
    rules: [
      { title: '适用人群', desc: '孕期舒适度评估后，由健康顾问确认客户阶段。', tone: 'ok' },
      { title: '禁忌限制', desc: '孕周、医生提醒或高风险命中时，不允许自动预约。', tone: 'warn' },
      { title: '服务边界', desc: '仅提供舒缓和生活方式建议，不展示高强度调理建议。', tone: 'warn' },
    ],
    process: [
      { step: '01', title: '孕期确认', text: '核对孕周、评估记录和服务禁忌提示。' },
      { step: '02', title: '轻柔服务', text: '使用轻柔流程，不使用高强度手法。' },
      { step: '03', title: '反馈记录', text: '记录客户舒适度、情绪和服务后反馈。' },
      { step: '04', title: '复评提醒', text: '必要时生成复评计划或风险回访任务。' },
    ],
    requires: [
      { label: '人员资质', value: '孕产服务认证' },
      { label: '预约间隔', value: '需顾问确认' },
      { label: '材料耗用', value: '低敏耗材' },
      { label: '服务后动作', value: '风险回访' },
    ],
  },
  {
    code: 'SV202606230003',
    name: '肩颈腰背经络调理',
    category: '经络调理',
    summary: '针对肩颈腰背状态评估后的重点部位调理项目，强依赖人员资质和服务前风险确认。',
    duration: '75分钟',
    price: '¥780',
    status: '已上架',
    statusType: 'success',
    risk: '高风险限制',
    riskType: 'danger',
    meta: [
      { label: '适用阶段', value: '普通成人/产后' },
      { label: '可用门店', value: '上海/杭州' },
      { label: '房间类型', value: '经络调理室' },
      { label: '核销价值', value: '按套餐折算' },
      { label: '可进套餐', value: '是' },
      { label: '服务记录', value: '前后评估' },
    ],
    rules: [
      { title: '适用人群', desc: '完成肩颈腰背状态评估，并标记重点关注部位。', tone: 'ok' },
      { title: '高风险限制', desc: '高风险客户需处理结果闭环后，才允许预约和核销。', tone: 'warn' },
      { title: '资质要求', desc: '仅允许具备经络调理资质的员工接单。', tone: 'ok' },
    ],
    process: [
      { step: '01', title: '部位确认', text: '确认肩颈、腰背等触发点和客户反馈。' },
      { step: '02', title: '流程执行', text: '按经络调理标准流程执行并观察反馈。' },
      { step: '03', title: '前后评估', text: '记录服务前后状态变化和异常情况。' },
      { step: '04', title: '核销提成', text: '完成核销，触发服务提成规则。' },
    ],
    requires: [
      { label: '人员资质', value: '经络调理资质' },
      { label: '预约间隔', value: '建议3-5天' },
      { label: '材料耗用', value: '经络护理包' },
      { label: '服务后动作', value: '服务后复评' },
    ],
  },
  {
    code: 'SV202606230004',
    name: '睡眠改善调理',
    category: '睡眠改善',
    summary: '围绕睡眠评分、疲劳状态和生活方式执行情况的阶段性服务项目。',
    duration: '50分钟',
    price: '¥560',
    status: '草稿',
    statusType: 'info',
    risk: '低风险',
    riskType: 'success',
    meta: [
      { label: '适用阶段', value: '睡眠评分偏低' },
      { label: '可用门店', value: '全部门店' },
      { label: '房间类型', value: '安静调理室' },
      { label: '核销价值', value: '待配置' },
      { label: '可进套餐', value: '待审核' },
      { label: '服务记录', value: '睡眠反馈' },
    ],
    rules: [
      { title: '适用人群', desc: '睡眠评分连续偏低，且无高风险拦截的客户。', tone: 'ok' },
      { title: '建议边界', desc: '仅输出生活方式建议和调理建议，不涉及医疗判断。', tone: 'ok' },
      { title: '复评要求', desc: '服务后7-14天建议进行睡眠状态复评。', tone: 'warn' },
    ],
    process: [
      { step: '01', title: '评分复核', text: '查看最近睡眠评分和疲劳反馈。' },
      { step: '02', title: '服务执行', text: '执行温和舒缓流程并记录客户感受。' },
      { step: '03', title: '建议同步', text: '同步作息和饮水等生活方式建议。' },
      { step: '04', title: '复评计划', text: '生成睡眠复评和回访提醒。' },
    ],
    requires: [
      { label: '人员资质', value: '健康顾问/调理师' },
      { label: '预约间隔', value: '每周1-2次' },
      { label: '材料耗用', value: '舒缓护理包' },
      { label: '服务后动作', value: '睡眠复评' },
    ],
  },
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.service-page {
  display: grid;
  gap: 16px;
  min-width: 1100px;
}

.page-head {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 24px 28px;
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
  max-width: 860px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.filter-band,
.project-card {
  border: 1px solid #e2e9e6;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.filter-band {
  display: grid;
  gap: 12px;
  padding: 14px;
}

.category-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.category-tabs button {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 9px 13px;
  border: 0;
  border-radius: 999px;
  background: #f3f7f5;
  color: #60707c;
  cursor: pointer;
}

.category-tabs button.active {
  color: #0f766e;
  background: #e8f8f2;
}

.filter-line {
  display: grid;
  grid-template-columns: minmax(260px, 1.7fr) repeat(2, minmax(150px, 1fr)) auto auto;
  gap: 10px;
}

.project-board {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}

.project-card {
  display: grid;
  gap: 18px;
  padding: 22px;
}

.project-card.featured {
  grid-column: 1 / -1;
  background:
    radial-gradient(circle at 94% 10%, rgba(47, 185, 143, 0.12), transparent 24%),
    #fff;
}

.project-head {
  display: flex;
  justify-content: space-between;
  gap: 16px;
}

.code {
  color: #1f9a78;
  font-size: 13px;
  font-weight: 700;
}

.project-head h2 {
  margin: 6px 0 8px;
  color: #152033;
  font-size: 25px;
}

.project-head p {
  max-width: 780px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.75;
}

.project-state {
  display: flex;
  gap: 8px;
  align-items: flex-start;
}

.project-core {
  display: grid;
  grid-template-columns: 190px minmax(0, 1fr);
  gap: 14px;
}

.price-panel,
.core-grid div,
.rule-grid p,
.process-line div,
.require-list div {
  border-radius: 13px;
  background: #f7faf9;
}

.price-panel {
  display: grid;
  align-content: center;
  gap: 6px;
  padding: 18px;
}

.price-panel span,
.price-panel small,
.core-grid span,
.rule-grid span,
.process-line span,
.require-list span {
  color: #6d7b88;
}

.price-panel strong {
  color: #0f766e;
  font-size: 34px;
}

.core-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
}

.core-grid div,
.require-list div {
  padding: 14px;
}

.core-grid span,
.core-grid strong,
.require-list strong,
.require-list span {
  display: block;
}

.core-grid strong {
  margin-top: 6px;
  color: #152033;
  font-size: 17px;
}

.project-section h3 {
  margin: 0 0 10px;
  color: #152033;
  font-size: 17px;
}

.rule-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
}

.rule-grid p {
  margin: 0;
  padding: 14px;
}

.rule-grid p.warn {
  background: #fff8ed;
}

.rule-grid p.ok {
  background: #eefaf6;
}

.rule-grid strong,
.rule-grid span,
.process-line b,
.process-line strong,
.process-line span {
  display: block;
}

.rule-grid strong,
.process-line strong,
.require-list strong {
  color: #152033;
}

.rule-grid span,
.process-line span {
  margin-top: 6px;
  line-height: 1.6;
}

.process-line {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 10px;
}

.process-line div {
  min-height: 128px;
  padding: 14px;
}

.process-line b {
  width: 32px;
  height: 32px;
  display: grid;
  place-items: center;
  margin-bottom: 10px;
  border-radius: 50%;
  color: #0f766e;
  background: #e8f8f2;
}

.project-bottom {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 14px;
  align-items: end;
}

.require-list {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 10px;
}

.require-list strong {
  margin-bottom: 6px;
}

.project-actions {
  display: flex;
  gap: 8px;
  justify-content: flex-end;
}

@media (max-width: 1280px) {
  .project-board {
    grid-template-columns: 1fr;
  }

  .project-card.featured {
    grid-column: auto;
  }
}
</style>
