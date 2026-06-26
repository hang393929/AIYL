<template>
  <TodayTaskView v-if="sectionId === '1'" />
  <FollowupTaskView v-else-if="sectionId === '2'" />
  <AutoTaskView v-else-if="sectionId === '3'" />
  <FollowupRecordView v-else-if="sectionId === '4'" />
  <CustomerFollowupView v-else-if="sectionId === '5'" />
  <ReportInterpretationTaskView v-else-if="sectionId === '6'" />
  <PostServiceFollowupView v-else-if="sectionId === '7'" />
  <LostCustomerRecallView v-else-if="sectionId === '8'" />
  <RiskFollowupView v-else-if="sectionId === '9'" />
  <TaskStatsView v-else-if="sectionId === '10'" />
  <section v-else class="followup-placeholder">
    <h1>{{ fallbackTitle }}</h1>
    <p>回访与任务模块已接入，后续页面将按回访、自动任务、客户跟进、报告解读、风险回访和任务统计逐页设计。</p>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import TodayTaskView from './TodayTaskView.vue'
import FollowupTaskView from './FollowupTaskView.vue'
import AutoTaskView from './AutoTaskView.vue'
import FollowupRecordView from './FollowupRecordView.vue'
import CustomerFollowupView from './CustomerFollowupView.vue'
import ReportInterpretationTaskView from './ReportInterpretationTaskView.vue'
import PostServiceFollowupView from './PostServiceFollowupView.vue'
import LostCustomerRecallView from './LostCustomerRecallView.vue'
import RiskFollowupView from './RiskFollowupView.vue'
import TaskStatsView from './TaskStatsView.vue'

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const titles: Record<string, string> = {
  '2': '回访任务',
  '3': '自动任务',
  '4': '回访记录',
  '5': '客户跟进',
  '6': '报告解读任务',
  '7': '服务后回访',
  '8': '流失客户召回',
  '9': '风险回访',
  '10': '任务统计',
}

const fallbackTitle = computed(() => titles[sectionId.value] || '回访与任务')
</script>

<style scoped lang="scss">
.followup-placeholder {
  min-height: 520px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.followup-placeholder h1 {
  margin: 0;
  color: #152033;
}

.followup-placeholder p {
  margin: 0;
  color: #6d7b88;
}
</style>
