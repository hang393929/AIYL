<template>
  <ProductManagementView v-if="sectionId === '1'" />
  <PackageManagementView v-else-if="sectionId === '2'" />
  <QuotationManagementView v-else-if="sectionId === '3'" />
  <DiscountApprovalView v-else-if="sectionId === '4'" />
  <OrderCenterView v-else-if="sectionId === '5'" />
  <PaymentCenterView v-else-if="sectionId === '6'" />
  <PaymentTransactionView v-else-if="sectionId === '7'" />
  <PackageAccountView v-else-if="sectionId === '8'" />
  <StoredValueAccountView v-else-if="sectionId === '9'" />
  <ServiceWriteoffView v-else-if="sectionId === '10'" />
  <PackageTransferView v-else-if="sectionId === '11'" />
  <PackageExtensionView v-else-if="sectionId === '12'" />
  <PackageUpgradeView v-else-if="sectionId === '13'" />
  <section v-else class="transaction-placeholder">
    <h1>{{ fallbackTitle }}</h1>
    <p>交易中心模块已接入，后续页面将按报价、订单、收款、账户与核销链路独立设计。</p>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import DiscountApprovalView from './DiscountApprovalView.vue'
import OrderCenterView from './OrderCenterView.vue'
import PackageAccountView from './PackageAccountView.vue'
import PackageExtensionView from './PackageExtensionView.vue'
import PackageManagementView from './PackageManagementView.vue'
import PackageTransferView from './PackageTransferView.vue'
import PackageUpgradeView from './PackageUpgradeView.vue'
import PaymentCenterView from './PaymentCenterView.vue'
import PaymentTransactionView from './PaymentTransactionView.vue'
import ProductManagementView from './ProductManagementView.vue'
import QuotationManagementView from './QuotationManagementView.vue'
import ServiceWriteoffView from './ServiceWriteoffView.vue'
import StoredValueAccountView from './StoredValueAccountView.vue'

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const titles: Record<string, string> = {
  '2': '套餐管理',
  '3': '报价单',
  '4': '优惠审批',
  '5': '订单中心',
  '6': '收款中心',
  '7': '支付流水',
  '8': '套餐账户',
  '9': '储值账户',
  '10': '服务核销',
  '11': '套餐转赠',
  '12': '套餐延期',
  '13': '套餐升级',
}

const fallbackTitle = computed(() => titles[sectionId.value] || '交易中心')
</script>

<style scoped lang="scss">
.transaction-placeholder {
  min-height: 520px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.transaction-placeholder h1 {
  margin: 0;
  color: #152033;
}

.transaction-placeholder p {
  margin: 0;
  color: #6d7b88;
}
</style>
