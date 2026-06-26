<template>
  <div class="timeline-page">
    <section class="timeline-hero">
      <div>
        <h2>李女士客户时间轴</h2>
        <p>统一沉淀授权、建档、评估、AI报告、服务、交易、回访、风险处理和操作审计。</p>
      </div>
      <div class="hero-kpis">
        <div v-for="item in kpis" :key="item.label">
          <strong>{{ item.value }}</strong>
          <span>{{ item.label }}</span>
        </div>
      </div>
    </section>

    <div class="timeline-layout">
      <aside class="profile-panel">
        <div class="profile-head">
          <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=120&q=80" alt="" />
          <h3>李女士</h3>
          <p>KH20240520001 / 138****5678</p>
          <el-tag type="success">服务中</el-tag>
        </div>
        <div class="filter-card">
          <strong>事件筛选</strong>
          <el-checkbox-group v-model="checkedTypes">
            <el-checkbox v-for="type in eventTypes" :key="type" :label="type" />
          </el-checkbox-group>
        </div>
        <div class="filter-card">
          <strong>风险提示</strong>
          <p>当前无紧急风险。AI报告、健康评估和服务异常事件仍需保留审核记录。</p>
        </div>
      </aside>

      <main class="event-stream">
        <div v-for="group in filteredGroups" :key="group.date" class="date-group">
          <div class="date-label">
            <strong>{{ group.date }}</strong>
            <span>{{ group.items.length }} 条事件</span>
          </div>
          <div class="event-list">
            <article v-for="event in group.items" :key="event.id" class="event-card" :class="event.tone">
              <div class="event-marker">{{ event.short }}</div>
              <div class="event-content">
                <div class="event-title">
                  <div>
                    <el-tag :type="event.tagType" effect="light">{{ event.type }}</el-tag>
                    <strong>{{ event.title }}</strong>
                  </div>
                  <time>{{ event.time }}</time>
                </div>
                <p>{{ event.content }}</p>
                <div class="event-meta">
                  <span>操作人：{{ event.operator }}</span>
                  <span>来源：{{ event.source }}</span>
                  <span>审计：{{ event.audit }}</span>
                </div>
              </div>
            </article>
          </div>
        </div>
      </main>

      <aside class="audit-panel">
        <el-card shadow="never">
          <template #header>
            <strong>审计摘要</strong>
          </template>
          <div class="audit-list">
            <div v-for="item in auditItems" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
        </el-card>
        <el-card shadow="never">
          <template #header>
            <strong>下一步建议</strong>
          </template>
          <ol class="next-steps">
            <li>7 天内完成服务后回访。</li>
            <li>复评前补充睡眠、饮水、运动记录。</li>
            <li>AI报告发布前继续保留人工审核。</li>
          </ol>
        </el-card>
      </aside>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'

const kpis = [
  { label: '累计事件', value: '128' },
  { label: '本月新增', value: '24' },
  { label: '待处理', value: '3' },
]

const eventTypes = ['授权', '建档', '评估', 'AI报告', '服务', '交易', '回访', '风险']
const checkedTypes = ref([...eventTypes])

const groups = [
  {
    date: '2024-05-19',
    items: [
      { id: 'e1', type: '服务', short: '服', tagType: 'success', tone: 'service', title: '完成肩颈调理服务', time: '10:30', content: '完成服务记录并由客户确认，本次核销套餐权益 1 次，服务反馈为良好。', operator: '陈婷婷', source: '服务记录', audit: '已记录' },
      { id: 'e2', type: '回访', short: '访', tagType: 'primary', tone: 'follow', title: '生成服务后回访任务', time: '11:10', content: '系统根据服务完成事件生成 24 小时回访任务，建议关注睡眠和肩颈反馈。', operator: '系统任务', source: '自动任务', audit: '待执行' },
    ],
  },
  {
    date: '2024-05-18',
    items: [
      { id: 'e3', type: 'AI报告', short: 'AI', tagType: 'warning', tone: 'ai', title: 'AI健康报告审核通过', time: '14:20', content: '报告草稿完成敏感表达检测和专业人员审核，发布版本 V2。', operator: '专业审核人员', source: 'AI中心', audit: '已审核' },
      { id: 'e4', type: '评估', short: '评', tagType: 'success', tone: 'assess', title: '完成产后阶段健康评估', time: '11:40', content: '健康评分 82，重点关注肩颈状态、睡眠质量和阶段性复评计划。', operator: '张晓丽', source: '健康评估', audit: '已保存' },
      { id: 'e5', type: '授权', short: '授', tagType: 'info', tone: 'consent', title: '完成隐私授权', time: '10:20', content: '客户授权健康档案、AI报告辅助生成、服务后回访，授权版本 P2024-05。', operator: '客户本人', source: '客户授权', audit: '已留痕' },
    ],
  },
  {
    date: '2024-05-17',
    items: [
      { id: 'e6', type: '交易', short: '款', tagType: 'success', tone: 'payment', title: '完成套餐订单收款', time: '16:45', content: '客户支付产后恢复套餐，实收金额 8,960 元。收入将在服务核销后分期确认。', operator: '张晓丽', source: '交易中心', audit: '已对账' },
      { id: 'e7', type: '建档', short: '档', tagType: 'primary', tone: 'file', title: '建立客户健康档案', time: '09:30', content: '补充基础资料、产后阶段、手术史、过敏史、服务禁忌和医生特别提醒字段。', operator: '张晓丽', source: '客户中心', audit: '已记录' },
    ],
  },
]

const filteredGroups = computed(() =>
  groups
    .map((group) => ({
      ...group,
      items: group.items.filter((item) => checkedTypes.value.includes(item.type)),
    }))
    .filter((group) => group.items.length),
)

const auditItems = [
  { label: '操作日志', value: '42 条' },
  { label: '敏感字段访问', value: '6 次' },
  { label: '报告审核记录', value: '2 条' },
  { label: '导出记录', value: '0 次' },
]
</script>

<style scoped lang="scss">
.timeline-page {
  display: grid;
  gap: 16px;
}

.timeline-hero {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 28px;
  border-radius: 12px;
  color: #fff;
  background:
    radial-gradient(circle at 78% 20%, rgba(255, 255, 255, 0.24), transparent 28%),
    linear-gradient(135deg, #172331, #284b63 46%, #2a9d8f);
  box-shadow: 0 22px 54px rgba(23, 35, 49, 0.16);

  h2 {
    margin: 0 0 10px;
    font-size: 26px;
  }

  p {
    margin: 0;
    color: rgba(255, 255, 255, 0.78);
  }
}

.hero-kpis {
  display: flex;
  gap: 12px;

  div {
    min-width: 108px;
    padding: 16px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 10px;
    background: rgba(255, 255, 255, 0.12);
  }

  strong,
  span {
    display: block;
    text-align: center;
  }

  strong {
    font-size: 26px;
  }

  span {
    margin-top: 5px;
    color: rgba(255, 255, 255, 0.75);
  }
}

.timeline-layout {
  display: grid;
  grid-template-columns: 270px minmax(0, 1fr) 280px;
  gap: 16px;
  align-items: start;
}

.profile-panel,
.audit-panel {
  display: grid;
  gap: 14px;
}

.profile-head,
.filter-card,
.audit-panel :deep(.el-card) {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 8px;
  background: #fff;
  box-shadow: 0 12px 34px rgba(31, 45, 43, 0.05);
}

.profile-head {
  padding: 22px;
  text-align: center;

  img {
    width: 78px;
    height: 78px;
    border-radius: 50%;
    object-fit: cover;
  }

  h3 {
    margin: 12px 0 4px;
    color: #152033;
  }

  p {
    margin: 0 0 12px;
    color: #6d7b88;
  }
}

.filter-card {
  padding: 18px;

  strong {
    display: block;
    margin-bottom: 12px;
    color: #152033;
  }

  p {
    margin: 0;
    color: #51626f;
    line-height: 1.7;
  }
}

.event-stream {
  position: relative;
}

.date-group {
  display: grid;
  grid-template-columns: 120px minmax(0, 1fr);
  gap: 16px;
  margin-bottom: 16px;
}

.date-label {
  position: sticky;
  top: 80px;
  height: fit-content;
  padding: 14px;
  border: 1px solid #e4ebe8;
  border-radius: 8px;
  background: #fff;

  strong,
  span {
    display: block;
  }

  strong {
    color: #152033;
  }

  span {
    margin-top: 5px;
    color: #71808c;
    font-size: 12px;
  }
}

.event-list {
  display: grid;
  gap: 12px;
}

.event-card {
  position: relative;
  display: grid;
  grid-template-columns: 54px minmax(0, 1fr);
  gap: 14px;
  padding: 18px;
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-left: 4px solid #2a9d8f;
  border-radius: 10px;
  background: #fff;
  box-shadow: 0 14px 34px rgba(31, 45, 43, 0.06);
}

.event-card.ai {
  border-left-color: #9b70e5;
}

.event-card.payment {
  border-left-color: #f09a2a;
}

.event-marker {
  width: 48px;
  height: 48px;
  display: grid;
  place-items: center;
  border-radius: 14px;
  color: #1f7d68;
  background: #e8f8ef;
  font-weight: 800;
}

.event-title {
  display: flex;
  justify-content: space-between;
  gap: 14px;

  div {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  strong {
    color: #152033;
  }

  time {
    color: #71808c;
  }
}

.event-content p {
  margin: 12px 0;
  color: #51626f;
  line-height: 1.8;
}

.event-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  color: #71808c;
  font-size: 12px;
}

.audit-list {
  display: grid;
  gap: 10px;
}

.audit-list div {
  display: flex;
  justify-content: space-between;
  padding: 12px;
  border-radius: 8px;
  background: #f7faf9;
}

.next-steps {
  margin: 0;
  padding-left: 18px;
  color: #51626f;
  line-height: 1.9;
}

@media (max-width: 1380px) {
  .timeline-layout {
    grid-template-columns: 240px minmax(0, 1fr);
  }

  .audit-panel {
    grid-column: 1 / -1;
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
</style>
