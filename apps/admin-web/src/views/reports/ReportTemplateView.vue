<template>
  <section class="template-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">AI健康报告 / 报告模板</p>
        <h1>报告模板</h1>
        <p>管理报告章节结构、适用评估模板、提示词模板、引用来源和合规校验。模板发布后生成版本，不影响历史报告。</p>
      </div>
      <div class="head-actions">
        <el-button>导入模板</el-button>
        <el-button type="primary" @click="showMessage('已创建报告模板草稿')">新建模板</el-button>
      </div>
    </header>

    <div class="template-shell">
      <aside class="category-panel">
        <div class="panel-head">
          <strong>模板分类</strong>
          <span>按报告场景维护</span>
        </div>
        <button v-for="item in categories" :key="item.name" :class="{ active: item.active }">
          <span>{{ item.name }}</span>
          <strong>{{ item.count }}</strong>
        </button>
      </aside>

      <main class="template-main">
        <section class="toolbar-card">
          <el-input placeholder="搜索模板名称 / 编号 / 适用评估" clearable />
          <el-select placeholder="发布状态" clearable>
            <el-option label="已发布" value="published" />
            <el-option label="草稿" value="draft" />
            <el-option label="待审核" value="review" />
          </el-select>
          <el-select placeholder="适用阶段" clearable>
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
              <span>{{ template.sections.length }} 个章节</span>
              <span>{{ template.prompts }} 个提示词</span>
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
              <p>{{ selectedTemplate.code }} · {{ selectedTemplate.version }}</p>
            </div>
            <el-tag :type="selectedTemplate.tagType">{{ selectedTemplate.status }}</el-tag>
          </div>
          <div class="impact-grid">
            <div v-for="item in selectedTemplate.impacts" :key="item.label">
              <strong>{{ item.value }}</strong>
              <span>{{ item.label }}</span>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>章节结构</strong>
            <span>客户可见报告组成</span>
          </div>
          <div class="section-list">
            <div v-for="item in selectedTemplate.sections" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>合规校验</strong>
            <span>发布前检查</span>
          </div>
          <div class="check-list">
            <p v-for="item in selectedTemplate.checks" :key="item.title" :class="item.tone">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </p>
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

interface TemplateItem {
  code: string
  name: string
  version: string
  status: string
  tagType: TagType
  desc: string
  stage: string
  prompts: number
  used: number
  sections: Array<{ title: string; desc: string }>
  checks: Array<{ title: string; desc: string; tone: string }>
  impacts: Array<{ label: string; value: string }>
}

const categories = [
  { name: '全部模板', count: 9, active: true },
  { name: '产后阶段', count: 3, active: false },
  { name: '孕期舒适', count: 2, active: false },
  { name: '肩颈腰背', count: 2, active: false },
  { name: '生活方式', count: 2, active: false },
]

const templates: TemplateItem[] = [
  {
    code: 'RT-POSTPARTUM-001',
    name: '产后阶段健康报告',
    version: 'v2.1',
    status: '已发布',
    tagType: 'success',
    desc: '适用于产后阶段评估，包含健康状态概览、重点关注问题、生活方式建议、调理方向和复评计划。',
    stage: '产后客户',
    prompts: 6,
    used: 286,
    sections: [
      { title: '评估摘要', desc: '结构化呈现本次问卷和评分结果。' },
      { title: '健康状态分析', desc: '按授权数据生成健康状态分析。' },
      { title: '调理方向建议', desc: '仅输出调理建议和服务建议。' },
      { title: '风险提示', desc: '高风险内容必须进入人工审核。' },
      { title: '下一阶段计划', desc: '复评时间、回访任务和注意事项。' },
    ],
    checks: [
      { title: '敏感表达', desc: '模板文案未包含禁用医疗表达。', tone: 'ok' },
      { title: '引用来源', desc: '所有章节均要求引用评估记录或知识库来源。', tone: 'ok' },
      { title: '审核流程', desc: '发布前绑定人工审核规则。', tone: 'ok' },
    ],
    impacts: [
      { label: '已生成报告', value: '286' },
      { label: '绑定评估模板', value: '3' },
      { label: '引用提示词', value: '6' },
      { label: '待审核变更', value: '0' },
    ],
  },
  {
    code: 'RT-PREG-002',
    name: '孕期舒适度报告',
    version: 'v1.6',
    status: '待审核',
    tagType: 'warning',
    desc: '适用于孕期舒适度评估，重点呈现生活方式建议、风险提示和服务前确认事项。',
    stage: '孕期客户',
    prompts: 5,
    used: 96,
    sections: [
      { title: '孕期阶段摘要', desc: '呈现孕周和授权评估数据。' },
      { title: '舒适度分析', desc: '肩颈、睡眠、疲劳等维度分析。' },
      { title: '服务前确认', desc: '展示风险提示和人工确认要求。' },
      { title: '生活方式建议', desc: '饮水、作息、轻柔拉伸建议。' },
    ],
    checks: [
      { title: '敏感表达', desc: '新增文案需审核风险提示表达。', tone: 'warn' },
      { title: '服务建议边界', desc: '已限制自动推荐高风险项目。', tone: 'ok' },
      { title: '审核流程', desc: '待专业审核人员确认。', tone: 'warn' },
    ],
    impacts: [
      { label: '已生成报告', value: '96' },
      { label: '绑定评估模板', value: '2' },
      { label: '引用提示词', value: '5' },
      { label: '待审核变更', value: '2' },
    ],
  },
]

const selectedTemplate = ref<TemplateItem>(templates[0])

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.template-page {
  display: grid;
  gap: 18px;
  min-width: 1080px;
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

.template-shell {
  display: grid;
  grid-template-columns: 220px minmax(0, 1fr) 380px;
  gap: 16px;
}

.category-panel,
.toolbar-card,
.template-list article,
.detail-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.category-panel,
.template-main,
.detail-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.category-panel {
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

.category-panel button {
  display: flex;
  justify-content: space-between;
  gap: 10px;
  padding: 12px 13px;
  border: 0;
  border-radius: 10px;
  background: transparent;
  color: #51626f;
}

.category-panel button.active {
  color: #0f766e;
  background: #eefaf6;
}

.toolbar-card {
  display: grid;
  grid-template-columns: minmax(220px, 1.6fr) repeat(2, minmax(130px, 1fr)) auto auto;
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
.detail-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
}

.template-title strong,
.detail-head h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.template-title span,
.template-list p,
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

.impact-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
  margin-top: 16px;
}

.impact-grid div,
.section-list div,
.check-list p {
  border-radius: 12px;
  background: #f7faf9;
}

.impact-grid div {
  min-height: 82px;
  padding: 13px;
}

.impact-grid strong,
.impact-grid span,
.section-list strong,
.section-list span,
.check-list strong,
.check-list span {
  display: block;
}

.impact-grid strong {
  color: #152033;
  font-size: 24px;
}

.impact-grid span,
.section-list span,
.check-list span {
  margin-top: 5px;
  color: #6d7b88;
  line-height: 1.6;
}

.section-list,
.check-list {
  display: grid;
  gap: 10px;
}

.section-list div,
.check-list p {
  margin: 0;
  padding: 13px;
}

.section-list strong,
.check-list strong {
  color: #152033;
}

.check-list p.warn {
  background: #fff8ed;
}

.check-list p.ok {
  background: #eefaf6;
}
</style>
