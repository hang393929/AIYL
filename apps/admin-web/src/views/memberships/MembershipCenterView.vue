<template>
  <MemberListView v-if="sectionId === '1'" />
  <MemberLevelView v-else-if="sectionId === '2'" />
  <MemberBenefitView v-else-if="sectionId === '3'" />
  <PointsManagementView v-else-if="sectionId === '4'" />
  <CouponManagementView v-else-if="sectionId === '5'" />
  <StoredValueManagementView v-else-if="sectionId === '6'" />
  <BirthdayCareView v-else-if="sectionId === '7'" />
  <CustomerCampaignView v-else-if="sectionId === '8'" />
  <ReferralProgramView v-else-if="sectionId === '9'" />
  <FamilyAccountView v-else-if="sectionId === '10'" />
  <CustomerSegmentationView v-else-if="sectionId === '11'" />
  <ChurnWarningView v-else-if="sectionId === '12'" />
  <section v-else class="membership-placeholder">
    <h1>{{ fallbackTitle }}</h1>
    <p>会员运营模块已接入，后续页面将按等级、权益、积分、优惠券、储值、活动、老带新、家庭账户和客户分层逐页设计。</p>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import MemberListView from './MemberListView.vue'
import MemberLevelView from './MemberLevelView.vue'
import MemberBenefitView from './MemberBenefitView.vue'
import PointsManagementView from './PointsManagementView.vue'
import CouponManagementView from './CouponManagementView.vue'
import StoredValueManagementView from './StoredValueManagementView.vue'
import BirthdayCareView from './BirthdayCareView.vue'
import CustomerCampaignView from './CustomerCampaignView.vue'
import ReferralProgramView from './ReferralProgramView.vue'
import FamilyAccountView from './FamilyAccountView.vue'
import CustomerSegmentationView from './CustomerSegmentationView.vue'
import ChurnWarningView from './ChurnWarningView.vue'

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const titles: Record<string, string> = {
  '2': '会员等级',
  '3': '会员权益',
  '4': '积分管理',
  '5': '优惠券',
  '6': '储值管理',
  '7': '生日关怀',
  '8': '客户活动',
  '9': '老带新',
  '10': '家庭账户',
  '11': '客户分层',
  '12': '流失预警',
}

const fallbackTitle = computed(() => titles[sectionId.value] || '会员运营')
</script>

<style scoped lang="scss">
.membership-placeholder {
  min-height: 520px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.membership-placeholder h1 {
  margin: 0;
  color: #152033;
}

.membership-placeholder p {
  margin: 0;
  color: #6d7b88;
}
</style>
