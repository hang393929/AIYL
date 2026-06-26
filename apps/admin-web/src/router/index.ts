import { createRouter, createWebHistory } from 'vue-router'
import LoginView from '@/views/login/LoginView.vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import WorkbenchCenterView from '@/views/dashboard/WorkbenchCenterView.vue'
import CustomerCenterView from '@/views/customers/CustomerCenterView.vue'
import AssessmentCenterView from '@/views/assessments/AssessmentCenterView.vue'
import ReportCenterView from '@/views/reports/ReportCenterView.vue'
import ServiceCenterView from '@/views/services/ServiceCenterView.vue'
import AppointmentCenterView from '@/views/appointments/AppointmentCenterView.vue'
import TransactionCenterView from '@/views/transactions/TransactionCenterView.vue'
import RefundCenterView from '@/views/refunds/RefundCenterView.vue'
import FollowupCenterView from '@/views/followups/FollowupCenterView.vue'
import MembershipCenterView from '@/views/memberships/MembershipCenterView.vue'
import ChannelCenterView from '@/views/channels/ChannelCenterView.vue'
import PlaceholderView from '@/views/system/PlaceholderView.vue'
import { useAuthStore } from '@/stores/auth'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/login',
      name: 'login',
      component: LoginView,
      meta: { public: true },
    },
    {
      path: '/',
      component: AdminLayout,
      redirect: '/dashboard',
      children: [
        { path: 'dashboard', redirect: '/dashboard/1' },
        {
          path: 'dashboard/:sectionId',
          name: 'workbench-section',
          component: WorkbenchCenterView,
          meta: { title: '工作台', parentTitle: '工作台' },
        },
        { path: 'customers', redirect: '/customers/1' },
        {
          path: 'customers/:sectionId',
          name: 'customer-center-section',
          component: CustomerCenterView,
          meta: { title: '客户中心', parentTitle: '客户中心' },
        },
        { path: 'assessments', redirect: '/assessments/1' },
        {
          path: 'assessments/:sectionId',
          name: 'assessment-center-section',
          component: AssessmentCenterView,
          meta: { title: '健康评估', parentTitle: '健康评估' },
        },
        { path: 'reports', redirect: '/reports/1' },
        {
          path: 'reports/:sectionId',
          name: 'report-center-section',
          component: ReportCenterView,
          meta: { title: 'AI健康报告', parentTitle: 'AI健康报告' },
        },
        { path: 'services', redirect: '/services/1' },
        {
          path: 'services/:sectionId',
          name: 'service-center-section',
          component: ServiceCenterView,
          meta: { title: '调理服务', parentTitle: '调理服务' },
        },
        { path: 'appointments', redirect: '/appointments/1' },
        {
          path: 'appointments/:sectionId',
          name: 'appointment-center-section',
          component: AppointmentCenterView,
          meta: { title: '预约排班', parentTitle: '预约排班' },
        },
        { path: 'transactions', redirect: '/transactions/1' },
        {
          path: 'transactions/:sectionId',
          name: 'transaction-center-section',
          component: TransactionCenterView,
          meta: { title: '交易中心', parentTitle: '交易中心' },
        },
        { path: 'refunds', redirect: '/refunds/1' },
        {
          path: 'refunds/:sectionId',
          name: 'refund-center-section',
          component: RefundCenterView,
          meta: { title: '退款与售后', parentTitle: '退款与售后' },
        },
        { path: 'followups', redirect: '/followups/1' },
        {
          path: 'followups/:sectionId',
          name: 'followup-center-section',
          component: FollowupCenterView,
          meta: { title: '回访与任务', parentTitle: '回访与任务' },
        },
        { path: 'memberships', redirect: '/memberships/1' },
        {
          path: 'memberships/:sectionId',
          name: 'membership-center-section',
          component: MembershipCenterView,
          meta: { title: '会员运营', parentTitle: '会员运营' },
        },
        { path: 'channels', redirect: '/channels/1' },
        {
          path: 'channels/:sectionId',
          name: 'channel-center-section',
          component: ChannelCenterView,
          meta: { title: '渠道管理', parentTitle: '渠道管理' },
        },
        { path: ':pathMatch(.*)*', name: 'placeholder', component: PlaceholderView },
      ],
    },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()
  if (to.meta.public) return true
  if (!auth.isAuthenticated) return { name: 'login', query: { redirect: to.fullPath } }
  if (!auth.user) {
    await auth.loadSession().catch(async () => {
      await auth.logout()
    })
  }
  return auth.isAuthenticated || { name: 'login' }
})

export default router
