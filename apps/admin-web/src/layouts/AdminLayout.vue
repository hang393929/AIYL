<template>
  <el-container class="admin-shell">
    <el-aside width="224px" class="sidebar">
      <div class="brand">
        <div class="brand-logo">海</div>
        <div>
          <strong>海康母婴护理</strong>
          <span>智慧服务运营平台</span>
        </div>
      </div>
      <el-scrollbar>
        <el-menu router :default-active="$route.path" background-color="transparent" text-color="#dbe6ed" active-text-color="#ffffff">
          <template v-for="menu in auth.menus" :key="menu.code">
            <el-sub-menu v-if="menu.children.length" :index="menu.path || menu.code">
              <template #title>
                <span>{{ menu.title }}</span>
              </template>
              <el-menu-item v-for="child in menu.children" :key="child.code" :index="child.path">
                {{ child.title }}
              </el-menu-item>
            </el-sub-menu>
            <el-menu-item v-else :index="menu.path">{{ menu.title }}</el-menu-item>
          </template>
        </el-menu>
      </el-scrollbar>
    </el-aside>

    <el-container>
      <el-header class="topbar">
        <div class="breadcrumb-wrap">
          <button class="menu-trigger">☰</button>
          <el-breadcrumb separator="/">
            <el-breadcrumb-item>首页</el-breadcrumb-item>
            <el-breadcrumb-item v-if="parentTitle">{{ parentTitle }}</el-breadcrumb-item>
            <el-breadcrumb-item>{{ routeTitle }}</el-breadcrumb-item>
          </el-breadcrumb>
        </div>
        <div class="topbar-actions">
          <el-input class="global-search" placeholder="搜索客户姓名/手机号/客户编号" clearable />
          <button class="icon-action"><span class="badge">12</span>🔔</button>
          <button class="text-action"><span class="badge">8</span>待办</button>
          <button class="text-action">? 帮助</button>
          <el-dropdown>
            <span class="user-name">
              <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=80&q=80" alt="" />
              <span>
                {{ auth.user?.name }}
                <small>总部运营</small>
              </span>
            </span>
            <template #dropdown>
              <el-dropdown-menu>
                <el-dropdown-item>个人中心</el-dropdown-item>
                <el-dropdown-item divided @click="handleLogout">退出登录</el-dropdown-item>
              </el-dropdown-menu>
            </template>
          </el-dropdown>
        </div>
      </el-header>

      <el-main class="workspace">
        <RouterView />
      </el-main>
    </el-container>
  </el-container>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()

const customerSectionTitles: Record<string, string> = {
  '1': '客户列表',
  '2': '新建客户',
  '3': '客户详情',
  '4': '客户健康档案',
  '5': '客户标签',
  '6': '客户分组',
  '7': '客户归属',
  '8': '客户公海',
  '9': '客户合并',
  '10': '黑名单',
  '11': '隐私授权记录',
  '12': '客户时间轴',
}

const workbenchSectionTitles: Record<string, string> = {
  '1': '经营总览',
  '2': '今日待办',
  '3': '今日预约',
  '4': '实时收款',
  '5': '今日核销',
  '6': '风险预警',
  '7': '客户转化漏斗',
  '8': '收款与核销趋势',
  '9': '员工业绩排行',
  '10': '医院渠道排行',
}

const assessmentSectionTitles: Record<string, string> = {
  '1': '评估记录',
  '2': '新建评估',
  '3': '问卷模板',
  '4': '问卷编辑器',
  '5': '评分规则',
  '6': '风险触发规则',
  '7': '复评计划',
  '8': '评估统计',
}

const reportSectionTitles: Record<string, string> = {
  '1': '报告列表',
  '2': '待生成报告',
  '3': '待审核报告',
  '4': '已发布报告',
  '5': '报告模板',
  '6': '报告版本',
  '7': 'AI生成记录',
  '8': '敏感词检测',
  '9': '人工审核规则',
}

const serviceSectionTitles: Record<string, string> = {
  '1': '服务项目',
  '2': '服务分类',
  '3': '调理方案',
  '4': '服务周期',
  '5': '服务记录',
  '6': '服务前后评估',
  '7': '服务异常',
  '8': '服务评价',
  '9': '服务标准流程',
}

const appointmentSectionTitles: Record<string, string> = {
  '1': '预约日历',
  '2': '预约列表',
  '3': '新建预约',
  '4': '员工排班',
  '5': '房间资源',
  '6': '上门服务',
  '7': '请假管理',
  '8': '预约规则',
  '9': '爽约记录',
}

const transactionSectionTitles: Record<string, string> = {
  '1': '商品管理',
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

const refundSectionTitles: Record<string, string> = {
  '1': '退款申请',
  '2': '退款审核',
  '3': '退款流水',
  '4': '套餐终止',
  '5': '客诉处理',
  '6': '售后记录',
  '7': '提成冲销',
  '8': '渠道分成冲销',
}

const followupSectionTitles: Record<string, string> = {
  '1': '今日任务',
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

const membershipSectionTitles: Record<string, string> = {
  '1': '会员列表',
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

const channelSectionTitles: Record<string, string> = {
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

const isCustomerRoute = computed(() => route.path.startsWith('/customers/'))
const isWorkbenchRoute = computed(() => route.path.startsWith('/dashboard/'))
const isAssessmentRoute = computed(() => route.path.startsWith('/assessments/'))
const isReportRoute = computed(() => route.path.startsWith('/reports/'))
const isServiceRoute = computed(() => route.path.startsWith('/services/'))
const isAppointmentRoute = computed(() => route.path.startsWith('/appointments/'))
const isTransactionRoute = computed(() => route.path.startsWith('/transactions/'))
const isRefundRoute = computed(() => route.path.startsWith('/refunds/'))
const isFollowupRoute = computed(() => route.path.startsWith('/followups/'))
const isMembershipRoute = computed(() => route.path.startsWith('/memberships/'))
const isChannelRoute = computed(() => route.path.startsWith('/channels/'))
const parentTitle = computed(() => {
  if (isCustomerRoute.value) return '客户中心'
  if (isWorkbenchRoute.value) return '工作台'
  if (isAssessmentRoute.value) return '健康评估'
  if (isReportRoute.value) return 'AI健康报告'
  if (isServiceRoute.value) return '调理服务'
  if (isAppointmentRoute.value) return '预约排班'
  if (isTransactionRoute.value) return '交易中心'
  if (isRefundRoute.value) return '退款与售后'
  if (isFollowupRoute.value) return '回访与任务'
  if (isMembershipRoute.value) return '会员运营'
  if (isChannelRoute.value) return '渠道管理'
  return route.meta.parentTitle?.toString()
})
const routeTitle = computed(() => {
  if (isCustomerRoute.value) {
    return customerSectionTitles[String(route.params.sectionId)] || '客户中心'
  }
  if (isWorkbenchRoute.value) {
    return workbenchSectionTitles[String(route.params.sectionId)] || '工作台'
  }
  if (isAssessmentRoute.value) {
    return assessmentSectionTitles[String(route.params.sectionId)] || '健康评估'
  }
  if (isReportRoute.value) {
    return reportSectionTitles[String(route.params.sectionId)] || 'AI健康报告'
  }
  if (isServiceRoute.value) {
    return serviceSectionTitles[String(route.params.sectionId)] || '调理服务'
  }
  if (isAppointmentRoute.value) {
    return appointmentSectionTitles[String(route.params.sectionId)] || '预约排班'
  }
  if (isTransactionRoute.value) {
    return transactionSectionTitles[String(route.params.sectionId)] || '交易中心'
  }
  if (isRefundRoute.value) {
    return refundSectionTitles[String(route.params.sectionId)] || '退款与售后'
  }
  if (isFollowupRoute.value) {
    return followupSectionTitles[String(route.params.sectionId)] || '回访与任务'
  }
  if (isMembershipRoute.value) {
    return membershipSectionTitles[String(route.params.sectionId)] || '会员运营'
  }
  if (isChannelRoute.value) {
    return channelSectionTitles[String(route.params.sectionId)] || '渠道管理'
  }
  return route.meta.title?.toString() || '业务页面'
})

async function handleLogout() {
  await auth.logout()
  await router.push('/login')
}
</script>

<style scoped lang="scss">
.admin-shell {
  min-height: 100vh;
  background: #f5f7fb;
}

.sidebar {
  background:
    radial-gradient(circle at 20% 0%, rgba(42, 156, 132, 0.28), transparent 28%),
    linear-gradient(180deg, #172331 0%, #111d29 100%);
  color: #fff;
}

.brand {
  height: 72px;
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 0 20px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);

  strong {
    display: block;
    color: #fff;
    font-size: 15px;
  }

  span {
    display: block;
    margin-top: 3px;
    color: rgba(255, 255, 255, 0.82);
    font-size: 12px;
  }
}

.brand-logo {
  width: 34px;
  height: 34px;
  display: grid;
  place-items: center;
  border-radius: 10px;
  background: linear-gradient(135deg, #36c98f, #39a7d7);
  font-weight: 800;
}

:deep(.el-menu) {
  border-right: 0;
  padding: 10px 10px 20px;
}

:deep(.el-sub-menu__title),
:deep(.el-menu-item) {
  height: 42px;
  border-radius: 8px;
  margin-bottom: 3px;
}

:deep(.el-menu-item.is-active) {
  background: rgba(47, 190, 148, 0.18);
}

:deep(.el-sub-menu__title:hover),
:deep(.el-menu-item:hover) {
  background: rgba(255, 255, 255, 0.08);
}

.topbar {
  height: 64px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 1px solid #e6ebf1;
  background: rgba(255, 255, 255, 0.92);
  backdrop-filter: blur(16px);
}

.breadcrumb-wrap {
  display: flex;
  align-items: center;
  gap: 18px;
}

.menu-trigger {
  border: 0;
  background: transparent;
  color: #172331;
  font-size: 22px;
  cursor: pointer;
}

.topbar-actions {
  display: flex;
  align-items: center;
  gap: 12px;
}

.global-search {
  width: 330px;
}

.icon-action,
.text-action {
  position: relative;
  min-width: 34px;
  height: 34px;
  border: 0;
  border-radius: 999px;
  background: transparent;
  color: #172331;
  cursor: pointer;
}

.text-action {
  padding: 0 8px;
  font-weight: 600;
}

.badge {
  position: absolute;
  top: -4px;
  right: -2px;
  min-width: 16px;
  height: 16px;
  padding: 0 4px;
  border-radius: 999px;
  background: #e73737;
  color: #fff;
  font-size: 10px;
  line-height: 16px;
}

.user-name {
  display: flex;
  align-items: center;
  gap: 10px;
  cursor: pointer;
  color: #172331;
  font-weight: 600;

  img {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
  }

  small {
    display: block;
    margin-top: 2px;
    color: #6d7b88;
    font-size: 12px;
    font-weight: 500;
  }
}

.workspace {
  padding: 20px 22px 28px;
  overflow-x: auto;
}
</style>
