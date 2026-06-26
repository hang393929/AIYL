<template>
  <ReportListView v-if="sectionId === '1'" />
  <PendingReportView v-else-if="sectionId === '2'" />
  <ReportReviewView v-else-if="sectionId === '3'" />
  <PublishedReportView v-else-if="sectionId === '4'" />
  <ReportTemplateView v-else-if="sectionId === '5'" />
  <ReportVersionView v-else-if="sectionId === '6'" />
  <AiGenerationLogView v-else-if="sectionId === '7'" />
  <SensitiveWordCheckView v-else-if="sectionId === '8'" />
  <ManualReviewRuleView v-else-if="sectionId === '9'" />

  <section v-else class="report-placeholder">
    <h1>{{ fallbackTitle }}</h1>
    <p>AI健康报告模块已接入，后续页面将按报告流程独立设计。</p>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import ReportListView from './ReportListView.vue'
import PendingReportView from './PendingReportView.vue'
import ReportReviewView from './ReportReviewView.vue'
import PublishedReportView from './PublishedReportView.vue'
import ReportTemplateView from './ReportTemplateView.vue'
import ReportVersionView from './ReportVersionView.vue'
import AiGenerationLogView from './AiGenerationLogView.vue'
import SensitiveWordCheckView from './SensitiveWordCheckView.vue'
import ManualReviewRuleView from './ManualReviewRuleView.vue'

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const fallbackTitles: Record<string, string> = {
  '2': '待生成报告',
  '3': '待审核报告',
  '4': '已发布报告',
  '5': '报告模板',
  '6': '报告版本',
  '7': 'AI生成记录',
  '8': '敏感词检测',
  '9': '人工审核规则',
}

const fallbackTitle = computed(() => fallbackTitles[sectionId.value] || 'AI健康报告')
</script>

<style scoped lang="scss">
.report-placeholder {
  min-height: 520px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.report-placeholder h1 {
  margin: 0;
  color: #152033;
}

.report-placeholder p {
  margin: 0;
  color: #6d7b88;
}
</style>
