<template>
  <ChannelListView v-if="sectionId === '1'" />
  <HospitalCooperationView v-else-if="sectionId === '2'" />
  <HospitalDepartmentView v-else-if="sectionId === '3'" />
  <StationManagementView v-else-if="sectionId === '4'" />
  <StoreChannelView v-else-if="sectionId === '5'" />
  <section v-else class="channel-placeholder">
    <h1>{{ fallbackTitle }}</h1>
    <p>渠道管理模块已接入，页面将按医院、科室、驻点、二维码、推荐人、客户转化和合同逐项建设。</p>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import ChannelListView from './ChannelListView.vue'
import HospitalCooperationView from './HospitalCooperationView.vue'
import HospitalDepartmentView from './HospitalDepartmentView.vue'
import StationManagementView from './StationManagementView.vue'
import StoreChannelView from './StoreChannelView.vue'

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const titles: Record<string, string> = {
  '1': '渠道列表',
  '2': '医院合作',
  '3': '医院科室',
  '4': '驻点管理',
  '5': '门店渠道',
  '6': '员工二维码',
  '7': '活动二维码',
  '8': '推荐人管理',
  '9': '渠道客户',
  '10': '渠道转化',
  '11': '合同管理',
}

const fallbackTitle = computed(() => titles[sectionId.value] || '渠道管理')
</script>

<style scoped lang="scss">
.channel-placeholder {
  min-height: 520px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.channel-placeholder h1,
.channel-placeholder p {
  margin: 0;
}

.channel-placeholder p {
  color: #6d7b88;
}
</style>
