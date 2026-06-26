<template>
  <section class="new-assessment-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">健康评估 / 新建评估</p>
        <h1>新建评估</h1>
        <p>从客户授权数据出发，选择问卷模板，录入关键健康信息，并在提交前完成风险预检。</p>
      </div>
      <div class="head-actions">
        <el-button>保存草稿</el-button>
        <el-button type="primary" @click="submitAssessment">提交评估</el-button>
      </div>
    </header>

    <div class="create-shell">
      <aside class="step-card">
        <el-steps direction="vertical" :active="activeStep" finish-status="success">
          <el-step title="选择客户" description="确认授权和基础资料" />
          <el-step title="选择模板" description="匹配阶段和评估目的" />
          <el-step title="填写问卷" description="录入评分和重点关注" />
          <el-step title="风险预检" description="提交前人工确认" />
        </el-steps>
      </aside>

      <main class="form-area">
        <section class="form-card">
          <div class="section-head">
            <div>
              <span>01</span>
              <h2>客户与授权</h2>
            </div>
            <el-tag type="success">已授权评估使用</el-tag>
          </div>
          <div class="customer-selector">
            <el-input placeholder="搜索客户姓名 / 手机号 / 客户编号" />
            <el-button type="primary">选择客户</el-button>
          </div>
          <div class="customer-card">
            <div class="avatar">李</div>
            <div>
              <strong>李女士</strong>
              <p>KH20240520001 · 138****5678 · 产后恢复期</p>
              <small>授权范围：健康评估、报告草稿、服务建议、回访提醒</small>
            </div>
            <el-tag>低风险</el-tag>
          </div>
        </section>

        <section class="form-card">
          <div class="section-head">
            <div>
              <span>02</span>
              <h2>评估模板</h2>
            </div>
            <small>模板会决定问题、评分规则、风险触发和复评周期。</small>
          </div>
          <el-radio-group v-model="selectedTemplate" class="template-grid">
            <el-radio-button v-for="item in templateOptions" :key="item.value" :label="item.value">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </el-radio-button>
          </el-radio-group>
        </section>

        <section class="form-card">
          <div class="section-head">
            <div>
              <span>03</span>
              <h2>本次评估内容</h2>
            </div>
            <small>以下为原型假数据，后续接入问卷模板引擎。</small>
          </div>

          <div class="question-grid">
            <label>
              <span>睡眠质量评分</span>
              <el-slider v-model="form.sleep" :min="0" :max="10" show-input />
            </label>
            <label>
              <span>疲劳感评分</span>
              <el-slider v-model="form.fatigue" :min="0" :max="10" show-input />
            </label>
            <label>
              <span>饮水习惯</span>
              <el-select v-model="form.water" placeholder="请选择">
                <el-option label="偏少" value="low" />
                <el-option label="基本正常" value="normal" />
                <el-option label="较好" value="good" />
              </el-select>
            </label>
            <label>
              <span>复评建议时间</span>
              <el-date-picker v-model="form.reviewDate" type="date" placeholder="选择日期" />
            </label>
          </div>

          <div class="focus-editor">
            <div>
              <h3>重点关注部位</h3>
              <p>点击标记用于记录客户主诉和服务前关注点。</p>
              <el-checkbox-group v-model="form.focusAreas">
                <el-checkbox v-for="item in focusAreas" :key="item" :label="item" />
              </el-checkbox-group>
            </div>
            <div class="body-map">
              <button
                v-for="point in bodyPoints"
                :key="point.label"
                :class="{ active: form.focusAreas.includes(point.label) }"
                :style="{ left: point.left, top: point.top }"
              >
                {{ point.short }}
              </button>
              <div class="body-line head"></div>
              <div class="body-line torso"></div>
              <div class="body-line arms"></div>
              <div class="body-line legs"></div>
            </div>
          </div>

          <label class="note-field">
            <span>评估备注</span>
            <el-input
              v-model="form.note"
              type="textarea"
              :rows="4"
              placeholder="记录客户反馈、生活方式观察、服务前注意事项。避免使用自动诊断、保证疗效等不合规表达。"
            />
          </label>
        </section>
      </main>

      <aside class="review-panel">
        <section class="review-card">
          <h2>提交前预检</h2>
          <div class="score-box">
            <strong>{{ computedScore }}</strong>
            <span>预估健康评分</span>
          </div>
          <div class="risk-list">
            <p v-for="item in riskChecks" :key="item.title" :class="item.tone">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </p>
          </div>
        </section>

        <section class="review-card">
          <h2>提交后流向</h2>
          <div class="flow-list">
            <div v-for="item in submitFlows" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </div>
          </div>
        </section>

        <el-alert
          type="warning"
          show-icon
          :closable="false"
          title="高风险客户不会自动进入服务推荐，需人工确认后继续。"
        />
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { computed, reactive, ref } from 'vue'
import { ElMessage } from 'element-plus'

const activeStep = 2
const selectedTemplate = ref('postpartum')

const form = reactive({
  sleep: 6,
  fatigue: 5,
  water: 'normal',
  reviewDate: '',
  focusAreas: ['肩颈', '腰背'],
  note: '',
})

const templateOptions = [
  { value: 'postpartum', title: '产后阶段评估', desc: '恢复阶段、睡眠、疲劳、腰背状态' },
  { value: 'pregnancy', title: '孕期舒适度评估', desc: '孕周、服务禁忌、肩颈舒适度' },
  { value: 'body', title: '肩颈腰背评估', desc: '久坐、疼痛反馈、活动习惯' },
]

const focusAreas = ['头颈', '肩颈', '腰背', '腹部', '腿部', '睡眠', '情绪', '水肿']

const bodyPoints = [
  { label: '头颈', short: '头', left: '48%', top: '11%' },
  { label: '肩颈', short: '肩', left: '34%', top: '29%' },
  { label: '腰背', short: '腰', left: '60%', top: '48%' },
  { label: '腹部', short: '腹', left: '47%', top: '45%' },
  { label: '腿部', short: '腿', left: '55%', top: '76%' },
]

const computedScore = computed(() => Math.max(60, 96 - form.sleep * 2 - form.fatigue * 3 - form.focusAreas.length).toString())

const riskChecks = computed(() => [
  { title: '敏感表达', desc: '未发现不合规词汇，提交后仍保留审核记录。', tone: 'ok' },
  { title: '服务禁忌', desc: form.focusAreas.includes('腹部') ? '腹部关注点需服务前确认。' : '暂未触发服务禁忌。', tone: form.focusAreas.includes('腹部') ? 'warn' : 'ok' },
  { title: '复评计划', desc: form.reviewDate ? '已设置复评时间。' : '建议补充复评时间。', tone: form.reviewDate ? 'ok' : 'warn' },
])

const submitFlows = [
  { title: '保存评估记录', desc: '生成唯一评估编号和状态日志。' },
  { title: '触发风险规则', desc: '高风险进入人工确认队列。' },
  { title: '进入报告流程', desc: '授权数据脱敏后可生成AI报告草稿。' },
  { title: '创建复评提醒', desc: '同步给客户归属顾问和回访任务。' },
]

function submitAssessment() {
  ElMessage.success('评估已提交，等待规则校验和人工复核')
}
</script>

<style scoped lang="scss">
.new-assessment-page {
  display: grid;
  gap: 18px;
}

.page-head {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 28px;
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
  max-width: 720px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.create-shell {
  display: grid;
  grid-template-columns: 220px minmax(0, 1fr) 330px;
  gap: 16px;
}

.step-card,
.form-card,
.review-card,
.review-panel :deep(.el-alert) {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.step-card {
  min-height: 420px;
  padding: 22px;
}

.form-area,
.review-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.form-card,
.review-card {
  padding: 20px;
}

.section-head {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 18px;
}

.section-head div {
  display: flex;
  align-items: center;
  gap: 10px;
}

.section-head span {
  width: 32px;
  height: 32px;
  display: grid;
  place-items: center;
  border-radius: 50%;
  color: #0f766e;
  background: #eefaf6;
  font-weight: 800;
}

.section-head h2,
.review-card h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.section-head small {
  color: #6d7b88;
}

.customer-selector {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 110px;
  gap: 10px;
}

.customer-card {
  display: grid;
  grid-template-columns: 46px minmax(0, 1fr) auto;
  gap: 12px;
  align-items: center;
  margin-top: 12px;
  padding: 14px;
  border-radius: 12px;
  background: #f7faf9;
}

.avatar {
  width: 46px;
  height: 46px;
  display: grid;
  place-items: center;
  border-radius: 14px;
  color: #fff;
  background: linear-gradient(135deg, #2fb98f, #4b8fd8);
  font-weight: 800;
}

.customer-card strong {
  color: #152033;
}

.customer-card p,
.customer-card small {
  display: block;
  margin: 3px 0 0;
  color: #6d7b88;
}

.template-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12px;
}

.template-grid :deep(.el-radio-button__inner) {
  width: 100%;
  min-height: 98px;
  display: grid;
  gap: 8px;
  align-content: center;
  border-radius: 12px;
  border: 1px solid #e2e9e6;
  text-align: left;
  white-space: normal;
}

.template-grid strong,
.template-grid span {
  display: block;
}

.template-grid span {
  color: #6d7b88;
}

.question-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 18px;
}

.question-grid label,
.note-field {
  display: grid;
  gap: 9px;
  color: #51626f;
  font-weight: 600;
}

.focus-editor {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 240px;
  gap: 18px;
  margin-top: 22px;
  padding: 18px;
  border-radius: 14px;
  background: #f7faf9;
}

.focus-editor h3 {
  margin: 0 0 6px;
  color: #152033;
}

.focus-editor p {
  margin: 0 0 14px;
  color: #6d7b88;
}

.body-map {
  position: relative;
  min-height: 260px;
  border-radius: 18px;
  background: linear-gradient(180deg, #ffffff, #edf7f3);
}

.body-map button {
  position: absolute;
  z-index: 2;
  width: 36px;
  height: 36px;
  transform: translate(-50%, -50%);
  border: 2px solid #fff;
  border-radius: 50%;
  color: #0f766e;
  background: #dff8ee;
  box-shadow: 0 0 0 6px rgba(47, 185, 143, 0.14);
  cursor: pointer;
}

.body-map button.active {
  color: #fff;
  background: #20a36b;
  box-shadow: 0 0 0 8px rgba(47, 185, 143, 0.22), 0 10px 26px rgba(32, 163, 107, 0.28);
}

.body-line {
  position: absolute;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(47, 185, 143, 0.22);
}

.body-line.head {
  top: 20px;
  width: 50px;
  height: 50px;
  border-radius: 50%;
}

.body-line.torso {
  top: 78px;
  width: 82px;
  height: 112px;
  border-radius: 42px;
}

.body-line.arms {
  top: 98px;
  width: 150px;
  height: 16px;
  border-radius: 999px;
}

.body-line.legs {
  top: 188px;
  width: 68px;
  height: 54px;
  border-radius: 0 0 30px 30px;
}

.note-field {
  margin-top: 18px;
}

.score-box {
  display: grid;
  place-items: center;
  align-content: center;
  gap: 4px;
  width: 152px;
  height: 152px;
  margin: 18px auto;
  border-radius: 50%;
  background:
    radial-gradient(circle at center, #fff 0 54%, transparent 55%),
    conic-gradient(#2fb98f 0 78%, #edf3f1 78% 100%);
}

.score-box strong {
  color: #152033;
  font-size: 38px;
}

.score-box span {
  color: #6d7b88;
}

.risk-list,
.flow-list {
  display: grid;
  gap: 10px;
}

.risk-list p,
.flow-list div {
  margin: 0;
  padding: 13px;
  border-radius: 12px;
  background: #f7faf9;
}

.risk-list p.warn {
  background: #fff8ed;
}

.risk-list strong,
.risk-list span,
.flow-list strong,
.flow-list span {
  display: block;
}

.risk-list strong,
.flow-list strong {
  color: #152033;
}

.risk-list span,
.flow-list span {
  margin-top: 4px;
  color: #6d7b88;
  line-height: 1.6;
}

@media (max-width: 1320px) {
  .create-shell {
    grid-template-columns: 1fr;
  }

  .step-card {
    min-height: auto;
  }
}

@media (max-width: 900px) {
  .page-head,
  .section-head {
    flex-direction: column;
  }

  .head-actions,
  .customer-selector,
  .template-grid,
  .question-grid,
  .focus-editor {
    grid-template-columns: 1fr;
  }
}
</style>
