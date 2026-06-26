<template>
  <AppointmentCalendarView v-if="sectionId === '1'" />
  <AppointmentListView v-else-if="sectionId === '2'" />
  <AppointmentCreateView v-else-if="sectionId === '3'" />
  <AppointmentStaffScheduleView v-else-if="sectionId === '4'" />
  <AppointmentRoomResourceView v-else-if="sectionId === '5'" />
  <AppointmentHomeServiceView v-else-if="sectionId === '6'" />
  <AppointmentLeaveManagementView v-else-if="sectionId === '7'" />
  <AppointmentRuleView v-else-if="sectionId === '8'" />
  <AppointmentNoShowView v-else-if="sectionId === '9'" />
  <section v-else class="appointment-placeholder">
    <h1>{{ fallbackTitle }}</h1>
    <p>预约排班模块已接入，后续页面将按预约履约链路独立设计。</p>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import AppointmentCalendarView from './AppointmentCalendarView.vue'
import AppointmentCreateView from './AppointmentCreateView.vue'
import AppointmentHomeServiceView from './AppointmentHomeServiceView.vue'
import AppointmentLeaveManagementView from './AppointmentLeaveManagementView.vue'
import AppointmentListView from './AppointmentListView.vue'
import AppointmentNoShowView from './AppointmentNoShowView.vue'
import AppointmentRoomResourceView from './AppointmentRoomResourceView.vue'
import AppointmentRuleView from './AppointmentRuleView.vue'
import AppointmentStaffScheduleView from './AppointmentStaffScheduleView.vue'

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const titles: Record<string, string> = {
  '2': '预约列表',
  '3': '新建预约',
  '4': '员工排班',
  '5': '房间资源',
  '6': '上门服务',
  '7': '请假管理',
  '8': '预约规则',
  '9': '爽约记录',
}

const fallbackTitle = computed(() => titles[sectionId.value] || '预约排班')
</script>

<style scoped lang="scss">
.appointment-placeholder {
  min-height: 520px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.appointment-placeholder h1 {
  margin: 0;
  color: #152033;
}

.appointment-placeholder p {
  margin: 0;
  color: #6d7b88;
}
</style>
