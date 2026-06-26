<template>
  <section class="scoring-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">健康评估 / 评分规则</p>
        <h1>评分规则</h1>
        <p>将问卷答案转换为健康评分、关注等级、自动标签和复评建议。规则变更需版本化发布，避免影响历史评估结果。</p>
      </div>
      <div class="head-actions">
        <el-button>复制规则集</el-button>
        <el-button>保存草稿</el-button>
        <el-button type="primary" @click="showMessage('评分规则已提交审核')">提交审核</el-button>
      </div>
    </header>

    <div class="rule-shell">
      <aside class="rule-set-panel">
        <div class="panel-head">
          <strong>规则集</strong>
          <span>绑定问卷模板版本</span>
        </div>
        <button v-for="item in ruleSets" :key="item.code" :class="{ active: selectedRuleSet.code === item.code }" @click="selectedRuleSet = item">
          <strong>{{ item.name }}</strong>
          <span>{{ item.code }} · {{ item.version }}</span>
        </button>
      </aside>

      <main class="rule-main">
        <section class="summary-card">
          <div>
            <span>当前规则集</span>
            <strong>{{ selectedRuleSet.name }}</strong>
            <small>{{ selectedRuleSet.template }}</small>
          </div>
          <div>
            <span>总分</span>
            <strong>100</strong>
            <small>低分代表需要更多关注</small>
          </div>
          <div>
            <span>评分维度</span>
            <strong>{{ scoreDimensions.length }}</strong>
            <small>睡眠、疲劳、生活方式等</small>
          </div>
          <div>
            <span>发布状态</span>
            <strong>{{ selectedRuleSet.status }}</strong>
            <small>版本 {{ selectedRuleSet.version }}</small>
          </div>
        </section>

        <section class="dimension-card">
          <div class="section-title">
            <div>
              <h2>评分维度与权重</h2>
              <p>总权重需等于100%，每个维度绑定一组问卷题目和分值计算方式。</p>
            </div>
            <el-button>新增维度</el-button>
          </div>
          <el-table :data="scoreDimensions" stripe>
            <el-table-column prop="name" label="维度" min-width="120" />
            <el-table-column prop="questions" label="关联题目" min-width="150" />
            <el-table-column prop="weight" label="权重" min-width="90" />
            <el-table-column prop="method" label="计算方式" min-width="120" />
            <el-table-column prop="lowScoreAction" label="低分动作" min-width="180" />
            <el-table-column label="状态" min-width="90">
              <template #default="{ row }">
                <el-tag :type="row.tagType">{{ row.status }}</el-tag>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="range-card">
          <div class="section-title">
            <div>
              <h2>评分区间解释</h2>
              <p>区间解释会进入评估摘要和AI报告草稿，需使用合规表述。</p>
            </div>
            <el-button>编辑区间</el-button>
          </div>
          <div class="range-list">
            <article v-for="item in scoreRanges" :key="item.label" :class="item.tone">
              <strong>{{ item.range }}</strong>
              <span>{{ item.label }}</span>
              <p>{{ item.desc }}</p>
            </article>
          </div>
        </section>
      </main>

      <aside class="govern-panel">
        <section class="govern-card">
          <div class="panel-head">
            <strong>规则预览</strong>
            <span>样例客户：李女士</span>
          </div>
          <div class="score-preview">
            <strong>82</strong>
            <span>预估健康评分</span>
          </div>
          <div class="preview-list">
            <p v-for="item in previewRows" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="govern-card">
          <div class="panel-head">
            <strong>自动动作</strong>
            <span>评分后触发</span>
          </div>
          <div class="action-list">
            <div v-for="item in autoActions" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </div>
          </div>
        </section>

        <section class="govern-card">
          <div class="panel-head">
            <strong>发布校验</strong>
            <span>架构约束</span>
          </div>
          <div class="check-list">
            <p v-for="item in publishChecks" :key="item" class="ok">{{ item }}</p>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning'

interface RuleSet {
  code: string
  name: string
  template: string
  version: string
  status: string
}

const ruleSets = [
  { code: 'SR-POSTPARTUM-001', name: '产后阶段评分规则', template: '产后阶段健康评估 v2.3', version: 'v1.6', status: '已发布' },
  { code: 'SR-PREGNANCY-002', name: '孕期舒适度评分规则', template: '孕期舒适度评估 v1.8', version: 'v1.2', status: '待审核' },
  { code: 'SR-BODY-003', name: '肩颈腰背评分规则', template: '肩颈腰背状态评估 v1.5', version: '草稿', status: '草稿' },
]

const selectedRuleSet = ref<RuleSet>(ruleSets[0])

const scoreDimensions: Array<{
  name: string
  questions: string
  weight: string
  method: string
  lowScoreAction: string
  status: string
  tagType: TagType
}> = [
  { name: '睡眠质量', questions: 'Q011, Q014', weight: '20%', method: '均值换算', lowScoreAction: '生成作息建议与复评提醒', status: '启用', tagType: 'success' },
  { name: '疲劳状态', questions: 'Q012, Q015', weight: '18%', method: '反向计分', lowScoreAction: '进入重点关注问题', status: '启用', tagType: 'success' },
  { name: '肩颈腰背', questions: 'Q021, Q022', weight: '22%', method: '部位加权', lowScoreAction: '限制自动推荐高强度项目', status: '启用', tagType: 'success' },
  { name: '生活习惯', questions: 'Q031-Q036', weight: '25%', method: '累计得分', lowScoreAction: '生成生活方式建议', status: '启用', tagType: 'success' },
  { name: '风险修正', questions: 'Q041, Q042', weight: '15%', method: '扣分项', lowScoreAction: '进入人工复核', status: '需复核', tagType: 'warning' },
]

const scoreRanges = [
  { range: '90-100', label: '状态良好', tone: 'green', desc: '整体状态较稳定，可进入常规服务建议和周期性复评。' },
  { range: '75-89', label: '轻度关注', tone: 'blue', desc: '存在若干生活方式或局部状态问题，建议生成阶段性调理建议。' },
  { range: '60-74', label: '重点关注', tone: 'orange', desc: '需要人工查看重点关注项，服务建议应更保守。' },
  { range: '<60', label: '高风险复核', tone: 'red', desc: '限制自动报告发布和自动服务推荐，建议咨询专业医疗机构。' },
]

const previewRows = [
  '睡眠质量 16/20，疲劳状态 13/18。',
  '肩颈腰背维度扣分明显，建议进入重点关注问题。',
  '未触发高风险复核，可生成AI报告草稿。',
]

const autoActions = [
  { title: '自动标签', desc: '产后恢复、睡眠待改善、肩颈关注。' },
  { title: '复评周期', desc: '建议14天后复评，低于75分自动缩短周期。' },
  { title: '报告衔接', desc: '评分解释会进入AI报告草稿，发布前人工审核。' },
  { title: '服务建议', desc: '只输出调理建议和服务建议，不输出医疗处方。' },
]

const publishChecks = [
  '总权重等于100%，不存在未绑定题目的维度。',
  '区间解释未使用自动诊断、治疗疾病、保证疗效等表达。',
  '高风险区间已绑定人工复核和自动发布限制。',
  '发布时生成新版本，历史评估结果保留原规则引用。',
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.scoring-page {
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
  max-width: 820px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.rule-shell {
  display: grid;
  grid-template-columns: 230px minmax(0, 1fr) 340px;
  gap: 16px;
}

.rule-set-panel,
.summary-card,
.dimension-card,
.range-card,
.govern-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.rule-set-panel,
.rule-main,
.govern-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.rule-set-panel {
  padding: 16px;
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

.rule-set-panel button {
  display: grid;
  gap: 5px;
  padding: 13px;
  border: 0;
  border-radius: 12px;
  background: transparent;
  text-align: left;
  cursor: pointer;
}

.rule-set-panel button.active {
  background: #eefaf6;
}

.rule-set-panel button strong {
  color: #152033;
}

.rule-set-panel button span {
  color: #6d7b88;
}

.summary-card {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 10px;
  padding: 16px;
}

.summary-card div {
  padding: 13px;
  border-radius: 12px;
  background: #f7faf9;
}

.summary-card span,
.summary-card strong,
.summary-card small {
  display: block;
}

.summary-card span,
.summary-card small {
  color: #6d7b88;
}

.summary-card strong {
  margin: 7px 0 4px;
  color: #152033;
  font-size: 22px;
}

.dimension-card,
.range-card,
.govern-card {
  padding: 18px;
}

.section-title {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
}

.section-title h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.section-title p {
  margin: 6px 0 0;
  color: #6d7b88;
}

.range-list {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.range-list article {
  min-height: 150px;
  padding: 16px;
  border-radius: 14px;
  background: #f7faf9;
}

.range-list article.green { background: #eefaf6; }
.range-list article.blue { background: #eef6ff; }
.range-list article.orange { background: #fff8ed; }
.range-list article.red { background: #fff1f1; }

.range-list strong,
.range-list span {
  display: block;
}

.range-list strong {
  color: #152033;
  font-size: 24px;
}

.range-list span {
  margin: 8px 0;
  color: #0f766e;
  font-weight: 700;
}

.range-list p {
  margin: 0;
  color: #6d7b88;
  line-height: 1.7;
}

.score-preview {
  width: 154px;
  height: 154px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 4px;
  margin: 18px auto;
  border-radius: 50%;
  background:
    radial-gradient(circle at center, #fff 0 54%, transparent 55%),
    conic-gradient(#2fb98f 0 82%, #edf3f1 82% 100%);
}

.score-preview strong {
  color: #152033;
  font-size: 40px;
}

.score-preview span {
  color: #6d7b88;
}

.preview-list,
.action-list,
.check-list {
  display: grid;
  gap: 10px;
}

.preview-list p,
.action-list div,
.check-list p {
  margin: 0;
  padding: 13px;
  border-radius: 12px;
  color: #51626f;
  line-height: 1.65;
  background: #f7faf9;
}

.action-list strong,
.action-list span {
  display: block;
}

.action-list strong {
  color: #152033;
}

.action-list span {
  margin-top: 4px;
  color: #6d7b88;
}

.check-list p.ok {
  background: #eefaf6;
}

@media (max-width: 1320px) {
  .rule-shell {
    grid-template-columns: 1fr;
  }

  .summary-card,
  .range-list {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 900px) {
  .page-head,
  .section-title {
    flex-direction: column;
  }

  .head-actions,
  .summary-card,
  .range-list {
    grid-template-columns: 1fr;
  }
}
</style>
