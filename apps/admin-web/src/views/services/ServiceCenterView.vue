<template>
  <ServiceItemView v-if="sectionId === '1'" />
  <ServiceCategoryView v-else-if="sectionId === '2'" />
  <ServicePlanView v-else-if="sectionId === '3'" />
  <ServiceCycleView v-else-if="sectionId === '4'" />
  <ServiceRecordView v-else-if="sectionId === '5'" />
  <ServiceAssessmentCompareView v-else-if="sectionId === '6'" />
  <ServiceExceptionView v-else-if="sectionId === '7'" />
  <ServiceReviewView v-else-if="sectionId === '8'" />
  <ServiceStandardFlowView v-else-if="sectionId === '9'" />

  <section v-else class="service-placeholder">
    <h1>{{ fallbackTitle }}</h1>
    <p>调理服务模块已接入，后续页面将按服务交付链路独立设计。</p>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import ServiceItemView from './ServiceItemView.vue'
import ServiceCategoryView from './ServiceCategoryView.vue'
import ServiceCycleView from './ServiceCycleView.vue'
import ServicePlanView from './ServicePlanView.vue'
import ServiceAssessmentCompareView from './ServiceAssessmentCompareView.vue'
import ServiceExceptionView from './ServiceExceptionView.vue'
import ServiceRecordView from './ServiceRecordView.vue'
import ServiceReviewView from './ServiceReviewView.vue'
import ServiceStandardFlowView from './ServiceStandardFlowView.vue'

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const fallbackTitles: Record<string, string> = {
  '2': '服务分类',
  '3': '调理方案',
  '4': '服务周期',
  '5': '服务记录',
  '6': '服务前后评估',
  '7': '服务异常',
  '8': '服务评价',
  '9': '服务标准流程',
}

const fallbackTitle = computed(() => fallbackTitles[sectionId.value] || '调理服务')
</script>

<style scoped lang="scss">
.service-placeholder {
  min-height: 520px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.service-placeholder h1 {
  margin: 0;
  color: #152033;
}

.service-placeholder p {
  margin: 0;
  color: #6d7b88;
}
</style>
