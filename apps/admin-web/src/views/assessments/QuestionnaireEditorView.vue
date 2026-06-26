<template>
  <section class="editor-page">
    <header class="editor-head">
      <div>
        <p class="eyebrow">健康评估 / 问卷编辑器</p>
        <h1>问卷编辑器</h1>
        <p>配置题目、分组、条件显示、评分规则、风险触发和复评建议。编辑器保存草稿，不直接覆盖已发布版本。</p>
      </div>
      <div class="head-actions">
        <el-button>预览问卷</el-button>
        <el-button>保存草稿</el-button>
        <el-button type="primary" @click="showMessage('已提交发布审核')">提交审核</el-button>
      </div>
    </header>

    <div class="editor-shell">
      <aside class="component-panel">
        <div class="panel-head">
          <strong>题型组件</strong>
          <span>点击添加到当前分组</span>
        </div>
        <button v-for="item in questionTypes" :key="item.name" @click="showMessage(`已添加${item.name}`)">
          <strong>{{ item.name }}</strong>
          <span>{{ item.desc }}</span>
        </button>
      </aside>

      <main class="canvas-panel">
        <section class="template-summary">
          <div>
            <span>当前模板</span>
            <strong>产后阶段健康评估 v2.4 草稿</strong>
          </div>
          <div>
            <span>题目数</span>
            <strong>42</strong>
          </div>
          <div>
            <span>评分规则</span>
            <strong>16</strong>
          </div>
          <div>
            <span>风险触发</span>
            <strong>9</strong>
          </div>
        </section>

        <section class="section-card" v-for="section in sections" :key="section.name">
          <div class="section-title">
            <div>
              <h2>{{ section.name }}</h2>
              <p>{{ section.desc }}</p>
            </div>
            <el-tag>{{ section.questions.length }} 题</el-tag>
          </div>

          <article
            v-for="question in section.questions"
            :key="question.code"
            :class="{ active: selectedQuestion.code === question.code }"
            class="question-card"
            @click="selectedQuestion = question"
          >
            <div class="question-main">
              <span>{{ question.code }}</span>
              <strong>{{ question.title }}</strong>
              <small>{{ question.type }} · {{ question.required ? '必填' : '选填' }}</small>
            </div>
            <div class="question-tags">
              <el-tag v-if="question.score" type="success">计分</el-tag>
              <el-tag v-if="question.risk" type="danger">风险</el-tag>
              <el-tag v-if="question.condition" type="warning">条件显示</el-tag>
            </div>
          </article>
        </section>
      </main>

      <aside class="property-panel">
        <section class="property-card">
          <div class="panel-head">
            <strong>题目属性</strong>
            <span>{{ selectedQuestion.code }}</span>
          </div>
          <label>
            <span>题目标题</span>
            <el-input v-model="selectedQuestion.title" />
          </label>
          <label>
            <span>题型</span>
            <el-select v-model="selectedQuestion.type">
              <el-option label="单选" value="单选" />
              <el-option label="多选" value="多选" />
              <el-option label="评分" value="评分" />
              <el-option label="文本" value="文本" />
              <el-option label="身体部位" value="身体部位" />
            </el-select>
          </label>
          <div class="switch-row">
            <span>是否必填</span>
            <el-switch v-model="selectedQuestion.required" />
          </div>
          <div class="switch-row">
            <span>参与评分</span>
            <el-switch v-model="selectedQuestion.score" />
          </div>
          <div class="switch-row">
            <span>触发风险</span>
            <el-switch v-model="selectedQuestion.risk" />
          </div>
        </section>

        <section class="property-card">
          <div class="panel-head">
            <strong>条件与规则</strong>
            <span>发布前校验</span>
          </div>
          <div class="rule-item" v-for="item in ruleItems" :key="item.title" :class="item.tone">
            <strong>{{ item.title }}</strong>
            <span>{{ item.desc }}</span>
          </div>
        </section>

        <section class="property-card">
          <div class="panel-head">
            <strong>发布检查</strong>
            <span>不会覆盖历史版本</span>
          </div>
          <div class="check-list">
            <p v-for="item in publishChecks" :key="item">{{ item }}</p>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { reactive, ref } from 'vue'
import { ElMessage } from 'element-plus'

interface QuestionItem {
  code: string
  title: string
  type: string
  required: boolean
  score: boolean
  risk: boolean
  condition: boolean
}

const questionTypes = [
  { name: '单选', desc: '阶段、状态、是否类问题' },
  { name: '多选', desc: '症状、习惯、关注点' },
  { name: '评分', desc: '0-10分或量表评分' },
  { name: '滑块', desc: '程度、频率、持续时间' },
  { name: '文本', desc: '客户主诉和备注' },
  { name: '日期', desc: '分娩日期、复评日期' },
  { name: '图片上传', desc: '附件资料，需文件鉴权' },
  { name: '身体部位', desc: '肩颈腰背等触发点' },
]

const sections = reactive([
  {
    name: '基础阶段信息',
    desc: '用于判断适用问卷、评分基线和复评周期。',
    questions: [
      { code: 'Q001', title: '当前处于哪个健康管理阶段？', type: '单选', required: true, score: false, risk: false, condition: false },
      { code: 'Q002', title: '分娩方式或当前孕周信息', type: '单选', required: true, score: false, risk: true, condition: true },
    ],
  },
  {
    name: '生活方式与状态评分',
    desc: '用于生成健康状态分析和生活方式建议。',
    questions: [
      { code: 'Q011', title: '最近7天睡眠质量评分', type: '评分', required: true, score: true, risk: false, condition: false },
      { code: 'Q012', title: '疲劳感或精力状态评分', type: '评分', required: true, score: true, risk: false, condition: false },
      { code: 'Q013', title: '饮水、运动、久坐情况', type: '多选', required: false, score: true, risk: false, condition: false },
    ],
  },
  {
    name: '重点关注与风险确认',
    desc: '用于服务禁忌、人工确认和报告发布前风险提示。',
    questions: [
      { code: 'Q021', title: '请选择重点关注身体部位', type: '身体部位', required: true, score: true, risk: true, condition: false },
      { code: 'Q022', title: '是否存在医生特别提醒或服务禁忌？', type: '单选', required: true, score: false, risk: true, condition: false },
    ],
  },
])

const selectedQuestion = ref<QuestionItem>(sections[1].questions[0])

const ruleItems = [
  { title: '条件显示', desc: 'Q002选择孕期后，自动显示孕周和服务前确认问题。', tone: 'ok' },
  { title: '评分规则', desc: 'Q011、Q012、Q013进入生活方式分，低于阈值触发复评建议。', tone: 'ok' },
  { title: '风险触发', desc: 'Q022选择存在提醒后，限制自动推荐服务并要求人工确认。', tone: 'warn' },
]

const publishChecks = [
  '所有必填题已配置标题、题型和选项。',
  '评分题均绑定评分维度和区间解释。',
  '风险题已绑定处理动作和审核角色。',
  '发布将生成新版本，不覆盖历史评估记录。',
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.editor-page {
  display: grid;
  gap: 18px;
}

.editor-head {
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

.editor-head h1 {
  margin: 8px 0 10px;
  color: #132521;
  font-size: 32px;
}

.editor-head p {
  max-width: 800px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.editor-shell {
  display: grid;
  grid-template-columns: 220px minmax(0, 1fr) 330px;
  gap: 16px;
}

.component-panel,
.template-summary,
.section-card,
.property-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.component-panel,
.property-panel,
.canvas-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.component-panel {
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

.component-panel button {
  display: grid;
  gap: 5px;
  padding: 12px;
  border: 1px solid #e2e9e6;
  border-radius: 12px;
  background: #f7faf9;
  text-align: left;
  cursor: pointer;
}

.component-panel button strong {
  color: #152033;
}

.component-panel button span {
  color: #6d7b88;
}

.template-summary {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 10px;
  padding: 16px;
}

.template-summary div {
  padding: 13px;
  border-radius: 12px;
  background: #f7faf9;
}

.template-summary span,
.template-summary strong {
  display: block;
}

.template-summary span {
  color: #6d7b88;
}

.template-summary strong {
  margin-top: 6px;
  color: #152033;
  font-size: 20px;
}

.section-card,
.property-card {
  padding: 18px;
}

.section-title {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 12px;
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

.question-card {
  display: grid;
  grid-template-columns: minmax(0, 1fr) auto;
  gap: 12px;
  align-items: center;
  padding: 14px;
  border: 1px solid #edf1f0;
  border-radius: 12px;
  background: #fff;
  cursor: pointer;
}

.question-card + .question-card {
  margin-top: 10px;
}

.question-card.active {
  border-color: rgba(47, 185, 143, 0.65);
  background: #f5fffb;
}

.question-main span,
.question-main strong,
.question-main small {
  display: block;
}

.question-main span,
.question-main small {
  color: #6d7b88;
}

.question-main strong {
  margin: 4px 0;
  color: #152033;
}

.question-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  justify-content: flex-end;
}

.property-card label {
  display: grid;
  gap: 8px;
  margin-top: 14px;
  color: #51626f;
  font-weight: 600;
}

.switch-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-top: 14px;
  padding: 12px;
  border-radius: 12px;
  background: #f7faf9;
  color: #51626f;
}

.rule-item,
.check-list p {
  margin: 10px 0 0;
  padding: 13px;
  border-radius: 12px;
  background: #f7faf9;
}

.rule-item.warn {
  background: #fff8ed;
}

.rule-item strong,
.rule-item span {
  display: block;
}

.rule-item strong {
  color: #152033;
}

.rule-item span,
.check-list p {
  color: #6d7b88;
  line-height: 1.6;
}

@media (max-width: 1320px) {
  .editor-shell {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 900px) {
  .editor-head,
  .section-title {
    flex-direction: column;
  }

  .head-actions,
  .template-summary,
  .question-card {
    grid-template-columns: 1fr;
  }
}
</style>
