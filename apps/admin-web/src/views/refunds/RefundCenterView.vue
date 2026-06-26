<template>
  <RefundRequestView v-if="sectionId === '1'" />
  <RefundReviewView v-else-if="sectionId === '2'" />
  <RefundFlowView v-else-if="sectionId === '3'" />
  <PackageTerminationView v-else-if="sectionId === '4'" />
  <ComplaintHandlingView v-else-if="sectionId === '5'" />
  <AfterSalesRecordView v-else-if="sectionId === '6'" />
  <CommissionReversalView v-else-if="sectionId === '7'" />
  <ChannelShareReversalView v-else-if="sectionId === '8'" />
  <section v-else class="refund-placeholder">
    <h1>{{ fallbackTitle }}</h1>
    <p>退款与售后模块已接入，后续页面将按审核、退款流水、套餐终止、客诉、冲销与结算链路逐页设计。</p>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import RefundRequestView from './RefundRequestView.vue'
import RefundReviewView from './RefundReviewView.vue'
import RefundFlowView from './RefundFlowView.vue'
import PackageTerminationView from './PackageTerminationView.vue'
import ComplaintHandlingView from './ComplaintHandlingView.vue'
import AfterSalesRecordView from './AfterSalesRecordView.vue'
import CommissionReversalView from './CommissionReversalView.vue'
import ChannelShareReversalView from './ChannelShareReversalView.vue'

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const titles: Record<string, string> = {
  '2': '退款审核',
  '3': '退款流水',
  '4': '套餐终止',
  '5': '客诉处理',
  '6': '售后记录',
  '7': '提成冲销',
  '8': '渠道分成冲销',
}

const fallbackTitle = computed(() => titles[sectionId.value] || '退款与售后')
</script>

<style scoped lang="scss">
.refund-placeholder {
  min-height: 520px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.refund-placeholder h1 {
  margin: 0;
  color: #152033;
}

.refund-placeholder p {
  margin: 0;
  color: #6d7b88;
}
</style>
