<template>
  <section class="risk-rule-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">健康评估 / 风险触发规则</p>
        <h1>风险触发规则</h1>
        <p>配置问卷答案、评分区间、客户阶段和服务禁忌触发后的限制动作。高风险命中后必须进入人工确认，不自动发布报告或推荐高风险项目。</p>
      </div>
      <div class="head-actions">
        <el-button>规则模拟</el-button>
        <el-button>保存草稿</el-button>
        <el-button type="primary" @click="showMessage('风险规则已提交审核')">提交审核</el-button>
      </div>
    </header>

    <div class="risk-shell">
      <aside class="rule-nav">
        <div class="panel-head">
          <strong>规则分组</strong>
          <span>按风险来源管理</span>
        </div>
        <button v-for="item in ruleGroups" :key="item.name" :class="{ active: item.active }">
          <span>{{ item.name }}</span>
          <strong>{{ item.count }}</strong>
        </button>
      </aside>

      <main class="rule-main">
        <section class="toolbar-card">
          <el-input placeholder="搜索规则名称 / 适用模板 / 触发条件" clearable />
          <el-select placeholder="风险等级" clearable>
            <el-option label="紧急" value="urgent" />
            <el-option label="高风险" value="high" />
            <el-option label="中风险" value="middle" />
            <el-option label="低风险" value="low" />
          </el-select>
          <el-select placeholder="状态" clearable>
            <el-option label="启用" value="enabled" />
            <el-option label="草稿" value="draft" />
            <el-option label="待审核" value="review" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>新建规则</el-button>
        </section>

        <section class="rule-list">
          <article
            v-for="rule in riskRules"
            :key="rule.code"
            :class="{ active: selectedRule.code === rule.code }"
            @click="selectedRule = rule"
          >
            <div class="rule-title">
              <div>
                <strong>{{ rule.name }}</strong>
                <span>{{ rule.code }} · {{ rule.template }}</span>
              </div>
              <el-tag :type="rule.tagType">{{ rule.level }}</el-tag>
            </div>
            <p>{{ rule.condition }}</p>
            <div class="action-chips">
              <span v-for="action in rule.actions" :key="action">{{ action }}</span>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedRule.name }}</h2>
              <p>{{ selectedRule.code }} · {{ selectedRule.status }}</p>
            </div>
            <el-tag :type="selectedRule.tagType">{{ selectedRule.level }}</el-tag>
          </div>
          <div class="condition-box">
            <span>触发条件</span>
            <strong>{{ selectedRule.condition }}</strong>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>命中后限制动作</strong>
            <span>业务安全边界</span>
          </div>
          <div class="restriction-list">
            <p v-for="item in selectedRule.restrictions" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>处理流程</strong>
            <span>人工确认链路</span>
          </div>
          <div class="process-list">
            <div v-for="item in processSteps" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>命中样例</strong>
            <span>近7天</span>
          </div>
          <el-table :data="hitRows" size="small">
            <el-table-column prop="customer" label="客户" min-width="90" />
            <el-table-column prop="source" label="来源" min-width="100" />
            <el-table-column prop="status" label="处理" min-width="90" />
          </el-table>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'danger' | 'warning' | 'success'

interface RiskRule {
  code: string
  name: string
  template: string
  level: string
  tagType: TagType
  status: string
  condition: string
  actions: string[]
  restrictions: string[]
}

const ruleGroups = [
  { name: '全部规则', count: 24, active: true },
  { name: '健康问卷', count: 9, active: false },
  { name: '评分区间', count: 5, active: false },
  { name: '孕产阶段', count: 4, active: false },
  { name: '服务禁忌', count: 6, active: false },
]

const riskRules: RiskRule[] = [
  {
    code: 'RR-POSTPARTUM-001',
    name: '高风险评分复核',
    template: '产后阶段健康评估',
    level: '高风险',
    tagType: 'danger',
    status: '启用中',
    condition: '健康评分 < 60 或风险修正维度扣分超过 15 分',
    actions: ['人工复核', '限制报告发布', '暂停自动推荐'],
    restrictions: [
      'AI报告仅可生成草稿，不允许自动发布给客户。',
      '调理服务建议需专业审核人员确认后展示。',
      '预约高风险项目时弹出二次确认并记录操作日志。',
      '客户详情、预约、服务记录页面显示高风险标识。',
    ],
  },
  {
    code: 'RR-PREG-002',
    name: '孕期服务禁忌确认',
    template: '孕期舒适度评估',
    level: '紧急',
    tagType: 'danger',
    status: '待审核',
    condition: '孕期阶段选择存在医生特别提醒，或服务禁忌题选择“是”',
    actions: ['暂停服务', '主管指派', '建议咨询专业医疗机构'],
    restrictions: [
      '自动预约相关服务项目时必须拦截。',
      '服务核销前必须记录人工确认结果。',
      '系统仅输出风险提示和生活方式建议，不输出医疗判断。',
      '处理结果需进入客户时间轴和风险处理记录。',
    ],
  },
  {
    code: 'RR-SLEEP-003',
    name: '睡眠疲劳连续低分',
    template: '生活方式评估',
    level: '中风险',
    tagType: 'warning',
    status: '启用中',
    condition: '睡眠评分连续2次低于5分，且疲劳评分高于7分',
    actions: ['创建回访任务', '缩短复评周期', '标记重点关注'],
    restrictions: [
      '报告中增加风险提示和下一阶段计划。',
      '自动生成服务建议时优先展示温和项目。',
      '复评周期调整为7天。',
      '客户归属顾问需完成服务后回访。',
    ],
  },
]

const selectedRule = ref<RiskRule>(riskRules[0])

const processSteps = [
  { title: '1. 规则命中', desc: '保存命中快照，记录触发题目、答案和评分上下文。' },
  { title: '2. 限制动作', desc: '按等级限制报告发布、服务推荐、预约和核销动作。' },
  { title: '3. 人工确认', desc: '指派审核角色，记录处理意见和下一步建议。' },
  { title: '4. 解除或升级', desc: '处理结果进入风险记录，并同步客户时间轴。' },
]

const hitRows = [
  { customer: '陈女士', source: '肩颈腰背评估', status: '处理中' },
  { customer: '王女士', source: '孕期舒适度评估', status: '待确认' },
  { customer: '林女士', source: 'AI报告前检', status: '已复核' },
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.risk-rule-page {
  display: grid;
  gap: 18px;
}

.page-head {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 26px 28px;
  border: 1px solid #deebe7;
  border-radius: 18px;
  background: linear-gradient(135deg, #fffafa, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.eyebrow {
  margin: 0;
  color: #c95353;
  font-size: 13px;
  font-weight: 700;
}

.page-head h1 {
  margin: 8px 0 10px;
  color: #132521;
  font-size: 32px;
}

.page-head p {
  max-width: 840px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.risk-shell {
  display: grid;
  grid-template-columns: 220px minmax(0, 1fr) 390px;
  gap: 16px;
}

.rule-nav,
.toolbar-card,
.rule-list article,
.detail-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.rule-nav,
.rule-main,
.detail-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.rule-nav {
  padding: 16px;
}

.panel-head {
  margin-bottom: 8px;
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

.rule-nav button {
  display: flex;
  justify-content: space-between;
  gap: 10px;
  padding: 12px 13px;
  border: 0;
  border-radius: 10px;
  background: transparent;
  color: #51626f;
  cursor: pointer;
}

.rule-nav button.active {
  color: #b42323;
  background: #fff1f1;
}

.toolbar-card {
  display: grid;
  grid-template-columns: minmax(0, 1.6fr) repeat(2, minmax(140px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.rule-list {
  display: grid;
  gap: 12px;
}

.rule-list article {
  padding: 18px;
  cursor: pointer;
}

.rule-list article.active {
  border-color: rgba(230, 90, 90, 0.55);
  background:
    radial-gradient(circle at 96% 12%, rgba(230, 90, 90, 0.12), transparent 24%),
    #fff;
}

.rule-title,
.detail-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
}

.rule-title strong,
.detail-head h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.rule-title span,
.rule-list p,
.detail-head p {
  color: #6d7b88;
}

.rule-list p {
  margin: 12px 0;
  line-height: 1.7;
}

.action-chips {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.action-chips span {
  padding: 6px 9px;
  border-radius: 999px;
  color: #9f3a3a;
  background: #fff1f1;
}

.detail-card {
  padding: 18px;
}

.condition-box {
  display: grid;
  gap: 8px;
  margin-top: 16px;
  padding: 16px;
  border-radius: 14px;
  background: #fff8ed;
}

.condition-box span {
  color: #a15c1c;
}

.condition-box strong {
  color: #152033;
  line-height: 1.6;
}

.restriction-list,
.process-list {
  display: grid;
  gap: 10px;
}

.restriction-list p,
.process-list div {
  margin: 0;
  padding: 13px;
  border-radius: 12px;
  background: #f7faf9;
}

.restriction-list p {
  color: #51626f;
  line-height: 1.65;
}

.process-list strong,
.process-list span {
  display: block;
}

.process-list strong {
  color: #152033;
}

.process-list span {
  margin-top: 4px;
  color: #6d7b88;
  line-height: 1.6;
}

@media (max-width: 1320px) {
  .risk-shell {
    grid-template-columns: 1fr;
  }

  .toolbar-card {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 900px) {
  .page-head,
  .rule-title,
  .detail-head {
    flex-direction: column;
  }

  .head-actions,
  .toolbar-card {
    grid-template-columns: 1fr;
  }
}
</style>
