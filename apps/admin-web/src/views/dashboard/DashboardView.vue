<template>
  <section>
    <div class="dashboard-head">
      <div>
        <h1 class="page-title">经营总览</h1>
        <p>聚合客户、评估、报告、收款、核销、风险和渠道数据。</p>
      </div>
      <el-button v-if="auth.can('customer.create')" type="primary">新建客户</el-button>
    </div>

    <div class="metrics">
      <el-card v-for="item in metrics" :key="item.label" shadow="never">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </el-card>
    </div>

    <div class="panels">
      <el-card shadow="never">
        <template #header>风险预警</template>
        <el-table :data="risks" size="small">
          <el-table-column prop="customer" label="客户" />
          <el-table-column prop="level" label="等级">
            <template #default="{ row }">
              <el-tag :type="row.level === '高风险' ? 'danger' : 'warning'">{{ row.level }}</el-tag>
            </template>
          </el-table-column>
          <el-table-column prop="source" label="来源" />
        </el-table>
      </el-card>
      <el-card shadow="never">
        <template #header>今日待办</template>
        <el-timeline>
          <el-timeline-item v-for="task in tasks" :key="task" type="primary">{{ task }}</el-timeline-item>
        </el-timeline>
      </el-card>
    </div>
  </section>
</template>

<script setup lang="ts">
import { useAuthStore } from '@/stores/auth'

const auth = useAuthStore()

const metrics = [
  { label: '今日预约', value: '18', hint: '待签到 6' },
  { label: '实时收款', value: '¥36,800', hint: '组合支付 4 笔' },
  { label: '今日核销', value: '¥8,600', hint: '服务 17 次' },
  { label: '待审核报告', value: '9', hint: '高风险 2' },
]

const risks = [
  { customer: '陈女士', level: '高风险', source: '健康评估' },
  { customer: '林女士', level: '中风险', source: '服务记录' },
]

const tasks = ['审核 AI 健康报告 3 份', '确认门店日结', '跟进医院渠道客户', '处理退款审批']
</script>

<style scoped lang="scss">
.dashboard-head {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;

  p {
    margin: 8px 0 0;
    color: var(--app-muted);
  }
}

.metrics {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
  margin-bottom: 16px;

  span,
  small {
    color: var(--app-muted);
  }

  strong {
    display: block;
    margin: 10px 0 6px;
    font-size: 26px;
  }
}

.panels {
  display: grid;
  grid-template-columns: 1.2fr 0.8fr;
  gap: 16px;
}

@media (max-width: 980px) {
  .metrics,
  .panels {
    grid-template-columns: 1fr;
  }
}
</style>

