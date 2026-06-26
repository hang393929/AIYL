<template>
  <section class="template-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">健康评估 / 问卷模板</p>
        <h1>问卷模板</h1>
        <p>模板承载题目结构、评分规则、风险触发、自动标签和复评周期。发布后的模板需要版本化，避免影响历史评估记录。</p>
      </div>
      <div class="head-actions">
        <el-button>导入模板</el-button>
        <el-button type="primary" @click="showMessage('已创建模板草稿')">新建模板</el-button>
      </div>
    </header>

    <div class="template-shell">
      <aside class="library-panel">
        <div class="panel-title">
          <strong>模板分类</strong>
          <span>按业务场景维护</span>
        </div>
        <button v-for="item in categories" :key="item.name" :class="{ active: item.active }">
          <span>{{ item.name }}</span>
          <strong>{{ item.count }}</strong>
        </button>
      </aside>

      <main class="template-main">
        <section class="toolbar-card">
          <el-input placeholder="搜索模板名称 / 适用阶段 / 编号" clearable />
          <el-select placeholder="发布状态" clearable>
            <el-option label="已发布" value="published" />
            <el-option label="草稿" value="draft" />
            <el-option label="待审核" value="review" />
          </el-select>
          <el-select placeholder="适用对象" clearable>
            <el-option label="产后客户" value="postpartum" />
            <el-option label="孕期客户" value="pregnancy" />
            <el-option label="普通成人" value="adult" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="template-list">
          <article
            v-for="template in templates"
            :key="template.code"
            :class="{ active: selectedTemplate.code === template.code }"
            @click="selectedTemplate = template"
          >
            <div class="template-title">
              <div>
                <strong>{{ template.name }}</strong>
                <span>{{ template.code }} · {{ template.version }}</span>
              </div>
              <el-tag :type="template.tagType">{{ template.status }}</el-tag>
            </div>
            <p>{{ template.desc }}</p>
            <div class="template-meta">
              <span>{{ template.stage }}</span>
              <span>{{ template.questionCount }} 题</span>
              <span>{{ template.riskRules }} 条风险规则</span>
              <span>{{ template.used }} 次引用</span>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedTemplate.name }}</h2>
              <p>{{ selectedTemplate.code }} · 当前版本 {{ selectedTemplate.version }}</p>
            </div>
            <el-tag :type="selectedTemplate.tagType">{{ selectedTemplate.status }}</el-tag>
          </div>
          <div class="version-line">
            <div v-for="item in versionSteps" :key="item.label" :class="{ active: item.active }">
              <strong>{{ item.value }}</strong>
              <span>{{ item.label }}</span>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="section-title">
            <h2>题型结构</h2>
            <span>模板编辑器引用</span>
          </div>
          <div class="question-structure">
            <div v-for="item in selectedTemplate.structure" :key="item.type">
              <strong>{{ item.count }}</strong>
              <span>{{ item.type }}</span>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="section-title">
            <h2>规则治理</h2>
            <span>发布前校验</span>
          </div>
          <div class="rule-list">
            <p v-for="item in selectedTemplate.rules" :key="item.title" :class="item.tone">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="section-title">
            <h2>发布影响</h2>
            <span>版本不可覆盖历史</span>
          </div>
          <div class="impact-list">
            <div v-for="item in selectedTemplate.impacts" :key="item.label">
              <strong>{{ item.value }}</strong>
              <span>{{ item.label }}</span>
            </div>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'info'
type RuleTone = 'ok' | 'warn'

interface TemplateItem {
  code: string
  name: string
  version: string
  status: string
  tagType: TagType
  desc: string
  stage: string
  questionCount: number
  riskRules: number
  used: number
  structure: Array<{ type: string; count: number }>
  rules: Array<{ title: string; desc: string; tone: RuleTone }>
  impacts: Array<{ label: string; value: string }>
}

const categories = [
  { name: '全部模板', count: 12, active: true },
  { name: '产后恢复', count: 4, active: false },
  { name: '孕期舒适', count: 2, active: false },
  { name: '肩颈腰背', count: 3, active: false },
  { name: '生活方式', count: 3, active: false },
]

const templates: TemplateItem[] = [
  {
    code: 'QT-POSTPARTUM-001',
    name: '产后阶段健康评估',
    version: 'v2.3',
    status: '已发布',
    tagType: 'success',
    desc: '用于产后0-180天客户建档后评估，覆盖睡眠、疲劳、腰背状态、哺乳阶段和复评建议。',
    stage: '产后客户',
    questionCount: 38,
    riskRules: 8,
    used: 1268,
    structure: [
      { type: '单选', count: 12 },
      { type: '多选', count: 8 },
      { type: '评分', count: 10 },
      { type: '身体部位', count: 3 },
      { type: '文本', count: 5 },
    ],
    rules: [
      { title: '评分规则完整', desc: '健康评分、生活方式分和重点关注分均已配置。', tone: 'ok' },
      { title: '风险触发已启用', desc: '高风险客户会限制自动发布报告和自动服务建议。', tone: 'ok' },
      { title: '复评周期', desc: '默认14天复评，可按评分自动调整。', tone: 'ok' },
    ],
    impacts: [
      { label: '历史评估引用', value: '1,268' },
      { label: '报告模板引用', value: '3' },
      { label: '服务建议规则', value: '12' },
      { label: '待审核变更', value: '0' },
    ],
  },
  {
    code: 'QT-PREGNANCY-002',
    name: '孕期舒适度评估',
    version: 'v1.8',
    status: '待审核',
    tagType: 'warning',
    desc: '聚焦孕期阶段、服务禁忌确认、肩颈舒适度、睡眠和情绪状态，发布前需要专业审核。',
    stage: '孕期客户',
    questionCount: 31,
    riskRules: 11,
    used: 386,
    structure: [
      { type: '单选', count: 11 },
      { type: '多选', count: 7 },
      { type: '评分', count: 8 },
      { type: '日期', count: 2 },
      { type: '文本', count: 3 },
    ],
    rules: [
      { title: '服务禁忌规则', desc: '孕周和客户反馈会触发服务前人工确认。', tone: 'ok' },
      { title: '审核未完成', desc: '新增2条风险提示规则，需专业审核后发布。', tone: 'warn' },
      { title: '敏感表达检测', desc: '未发现自动诊断、保证疗效等表达。', tone: 'ok' },
    ],
    impacts: [
      { label: '历史评估引用', value: '386' },
      { label: '报告模板引用', value: '2' },
      { label: '服务建议规则', value: '8' },
      { label: '待审核变更', value: '2' },
    ],
  },
  {
    code: 'QT-BODY-003',
    name: '肩颈腰背状态评估',
    version: 'v1.5',
    status: '草稿',
    tagType: 'info',
    desc: '面向久坐、肩颈紧张、腰背不适反馈客户，支持身体部位选择和阶段性服务前后对比。',
    stage: '普通成人',
    questionCount: 29,
    riskRules: 5,
    used: 0,
    structure: [
      { type: '单选', count: 8 },
      { type: '多选', count: 6 },
      { type: '评分', count: 9 },
      { type: '身体部位', count: 4 },
      { type: '图片上传', count: 2 },
    ],
    rules: [
      { title: '评分规则待补全', desc: '腰背状态评分缺少区间解释。', tone: 'warn' },
      { title: '风险规则草稿', desc: '高风险动作暂未绑定暂停自动推荐。', tone: 'warn' },
      { title: '版本状态', desc: '草稿不会影响已发布模板。', tone: 'ok' },
    ],
    impacts: [
      { label: '历史评估引用', value: '0' },
      { label: '报告模板引用', value: '0' },
      { label: '服务建议规则', value: '4' },
      { label: '待审核变更', value: '5' },
    ],
  },
]

const selectedTemplate = ref<TemplateItem>(templates[0])

const versionSteps = [
  { label: '草稿', value: '编辑', active: true },
  { label: '审核', value: '规则', active: true },
  { label: '发布', value: '版本', active: true },
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.template-page {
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
  max-width: 780px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.template-shell {
  display: grid;
  grid-template-columns: 220px minmax(0, 1fr) 380px;
  gap: 16px;
}

.library-panel,
.toolbar-card,
.template-list article,
.detail-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.library-panel {
  align-self: start;
  display: grid;
  gap: 8px;
  padding: 16px;
}

.panel-title {
  margin-bottom: 8px;
}

.panel-title strong,
.panel-title span {
  display: block;
}

.panel-title strong {
  color: #152033;
}

.panel-title span {
  margin-top: 4px;
  color: #6d7b88;
}

.library-panel button {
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

.library-panel button.active {
  color: #0f766e;
  background: #eefaf6;
}

.template-main,
.detail-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.toolbar-card {
  display: grid;
  grid-template-columns: minmax(0, 1.5fr) repeat(2, minmax(150px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.template-list {
  display: grid;
  gap: 12px;
}

.template-list article {
  padding: 18px;
  cursor: pointer;
}

.template-list article.active {
  border-color: rgba(47, 185, 143, 0.6);
  background:
    radial-gradient(circle at 96% 10%, rgba(47, 185, 143, 0.12), transparent 24%),
    #fff;
}

.template-title,
.detail-head,
.section-title {
  display: flex;
  justify-content: space-between;
  gap: 12px;
}

.template-title strong,
.detail-head h2,
.section-title h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.template-title span,
.template-list p,
.section-title span,
.detail-head p {
  color: #6d7b88;
}

.template-list p {
  margin: 12px 0;
  line-height: 1.7;
}

.template-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.template-meta span {
  padding: 6px 9px;
  border-radius: 999px;
  color: #51626f;
  background: #f2f7f5;
}

.detail-card {
  padding: 18px;
}

.version-line,
.question-structure,
.impact-list {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
  margin-top: 16px;
}

.version-line div,
.question-structure div,
.impact-list div {
  min-height: 82px;
  padding: 13px;
  border-radius: 12px;
  background: #f7faf9;
}

.version-line div.active {
  background: #eefaf6;
}

.version-line strong,
.version-line span,
.question-structure strong,
.question-structure span,
.impact-list strong,
.impact-list span {
  display: block;
}

.version-line strong,
.question-structure strong,
.impact-list strong {
  color: #152033;
  font-size: 23px;
}

.version-line span,
.question-structure span,
.impact-list span {
  margin-top: 5px;
  color: #6d7b88;
}

.question-structure {
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.rule-list {
  display: grid;
  gap: 10px;
  margin-top: 16px;
}

.rule-list p {
  margin: 0;
  padding: 13px;
  border-radius: 12px;
  background: #f7faf9;
}

.rule-list p.warn {
  background: #fff8ed;
}

.rule-list strong,
.rule-list span {
  display: block;
}

.rule-list strong {
  color: #152033;
}

.rule-list span {
  margin-top: 5px;
  color: #6d7b88;
  line-height: 1.6;
}

@media (max-width: 1320px) {
  .template-shell {
    grid-template-columns: 1fr;
  }

  .toolbar-card {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

@media (max-width: 900px) {
  .page-head,
  .template-title,
  .detail-head,
  .section-title {
    flex-direction: column;
  }

  .toolbar-card,
  .version-line,
  .question-structure,
  .impact-list {
    grid-template-columns: 1fr;
  }
}
</style>
