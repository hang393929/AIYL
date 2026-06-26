<template>
  <div class="detail-prototype">
    <section class="customer-hero">
      <div class="identity">
        <img :src="profile.avatar" alt="" />
        <div>
          <div class="name-line">
            <h2>{{ profile.name }}</h2>
            <el-tag type="success">服务中</el-tag>
            <el-tag effect="plain">产后恢复期</el-tag>
          </div>
          <p>{{ profile.code }} / {{ profile.phone }} / 上海静安调理中心</p>
          <div class="tag-row">
            <el-tag v-for="tag in profile.tags" :key="tag" effect="light">{{ tag }}</el-tag>
          </div>
        </div>
      </div>
      <div class="hero-actions">
        <el-button type="primary" @click="openAction('新建健康评估')">新建评估</el-button>
        <el-button @click="openAction('创建预约')">创建预约</el-button>
        <el-button @click="openAction('生成AI报告草稿')">生成报告</el-button>
      </div>
    </section>

    <div class="insight-grid">
      <div v-for="item in insights" :key="item.label" class="insight-card">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </div>
    </div>

    <div class="content-grid">
      <el-card class="panel-card" shadow="never">
        <template #header>
          <div class="panel-title">
            <strong>客户概要</strong>
            <span>敏感信息默认脱敏展示</span>
          </div>
        </template>
        <el-descriptions :column="2" border>
          <el-descriptions-item label="客户来源">医院合作点 / 产后随访科</el-descriptions-item>
          <el-descriptions-item label="归属顾问">张晓丽</el-descriptions-item>
          <el-descriptions-item label="调理师">陈婷婷</el-descriptions-item>
          <el-descriptions-item label="服务禁忌">腰部急性不适需人工确认</el-descriptions-item>
          <el-descriptions-item label="隐私授权">健康档案、AI报告辅助均已授权</el-descriptions-item>
          <el-descriptions-item label="下次复评">2024-06-18</el-descriptions-item>
        </el-descriptions>
      </el-card>

      <el-card class="panel-card" shadow="never">
        <template #header>
          <div class="panel-title">
            <strong>快捷操作</strong>
            <span>按钮可触发原型反馈</span>
          </div>
        </template>
        <div class="action-grid">
          <button v-for="action in quickActions" :key="action.title" @click="openAction(action.title)">
            <strong>{{ action.title }}</strong>
            <span>{{ action.desc }}</span>
          </button>
        </div>
      </el-card>

      <el-card class="panel-card wide" shadow="never">
        <template #header>
          <div class="panel-title">
            <strong>最近业务动态</strong>
            <span>覆盖评估、报告、服务、交易、回访</span>
          </div>
        </template>
        <el-table :data="activities" stripe>
          <el-table-column prop="time" label="时间" min-width="150" />
          <el-table-column prop="type" label="类型" min-width="110" />
          <el-table-column prop="content" label="内容" min-width="260" />
          <el-table-column prop="operator" label="操作人" min-width="100" />
          <el-table-column label="状态" min-width="100">
            <template #default="{ row }">
              <el-tag :type="row.status === '待审核' ? 'warning' : 'success'">{{ row.status }}</el-tag>
            </template>
          </el-table-column>
        </el-table>
      </el-card>
    </div>

    <el-dialog v-model="actionVisible" :title="activeAction" width="560px">
      <div class="action-dialog">
        <p>这是原型交互反馈。后续接入真实接口后，这里会进入对应业务流程并记录操作日志。</p>
        <el-alert title="高风险客户执行服务、报告发布、核销等动作时，需要先完成专业人员确认。" type="warning" show-icon :closable="false" />
      </div>
      <template #footer>
        <el-button @click="actionVisible = false">取消</el-button>
        <el-button type="primary" @click="confirmAction">确认执行</el-button>
      </template>
    </el-dialog>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

const actionVisible = ref(false)
const activeAction = ref('')

const profile = {
  name: '李女士',
  code: 'KH20240520001',
  phone: '138****5678',
  avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=120&q=80',
  tags: ['产后恢复', '高价值', '已授权', '低风险'],
}

const insights = [
  { label: '健康评分', value: '82', hint: '较上次 +6' },
  { label: '剩余套餐', value: '8 次', hint: '预计可服务 4 周' },
  { label: '累计消费', value: '¥8,960', hint: '核销收入 ¥1,000' },
  { label: '复购倾向', value: '高', hint: '建议 7 天内跟进' },
]

const quickActions = [
  { title: '新建健康评估', desc: '进入问卷和评分流程' },
  { title: '生成AI报告草稿', desc: '脱敏后进入人工审核' },
  { title: '创建调理方案', desc: '关联推荐服务项目' },
  { title: '创建报价单', desc: '支持优惠审批' },
  { title: '预约服务', desc: '检查排班和服务禁忌' },
  { title: '发起回访任务', desc: '生成客服跟进计划' },
]

const activities = [
  { time: '2024-05-19 10:30', type: '服务记录', content: '完成肩颈调理服务并提交记录', operator: '陈婷婷', status: '已完成' },
  { time: '2024-05-18 14:20', type: 'AI报告', content: '健康报告草稿通过专业审核', operator: '审核员', status: '已完成' },
  { time: '2024-05-18 11:40', type: '健康评估', content: '完成产后阶段评估，健康评分 82', operator: '张晓丽', status: '已完成' },
  { time: '2024-05-17 16:00', type: '回访任务', content: '服务后满意度回访待执行', operator: '客服主管', status: '待审核' },
]

function openAction(action: string) {
  activeAction.value = action
  actionVisible.value = true
}

function confirmAction() {
  actionVisible.value = false
  ElMessage.success(`${activeAction.value} 已进入原型流程`)
}
</script>

<style scoped lang="scss">
.detail-prototype {
  display: grid;
  gap: 16px;
}

.customer-hero {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 26px;
  border-radius: 12px;
  color: #fff;
  background:
    radial-gradient(circle at 85% 18%, rgba(255, 255, 255, 0.28), transparent 26%),
    linear-gradient(135deg, #172331 0%, #167966 52%, #2b8fd7 100%);
  box-shadow: 0 22px 54px rgba(23, 35, 49, 0.16);
}

.identity {
  display: flex;
  align-items: center;
  gap: 18px;

  img {
    width: 82px;
    height: 82px;
    border: 3px solid rgba(255, 255, 255, 0.7);
    border-radius: 50%;
    object-fit: cover;
  }

  h2,
  p {
    margin: 0;
  }

  p {
    margin-top: 8px;
    color: rgba(255, 255, 255, 0.78);
  }
}

.name-line,
.tag-row,
.hero-actions {
  display: flex;
  align-items: center;
  gap: 10px;
}

.tag-row {
  margin-top: 14px;
}

.insight-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.insight-card,
.panel-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 8px;
  box-shadow: 0 12px 34px rgba(31, 45, 43, 0.05);
}

.insight-card {
  padding: 20px;
  background: #fff;

  span,
  small {
    color: #6d7b88;
  }

  strong {
    display: block;
    margin: 10px 0 6px;
    color: #152033;
    font-size: 26px;
  }
}

.content-grid {
  display: grid;
  grid-template-columns: minmax(0, 1.3fr) minmax(360px, 0.7fr);
  gap: 16px;
}

.wide {
  grid-column: 1 / -1;
}

.panel-title {
  display: flex;
  align-items: baseline;
  justify-content: space-between;

  span {
    color: #7a8794;
    font-size: 13px;
  }
}

.action-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;

  button {
    min-height: 82px;
    padding: 14px;
    border: 1px solid #e4ebe8;
    border-radius: 8px;
    background: #fbfcfd;
    text-align: left;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  button:hover {
    border-color: #36b58d;
    box-shadow: 0 12px 26px rgba(31, 45, 43, 0.08);
    transform: translateY(-1px);
  }

  strong,
  span {
    display: block;
  }

  span {
    margin-top: 8px;
    color: #6d7b88;
  }
}

.action-dialog p {
  margin-top: 0;
  color: #51626f;
  line-height: 1.8;
}

@media (max-width: 1280px) {
  .customer-hero,
  .content-grid {
    grid-template-columns: 1fr;
  }

  .customer-hero {
    display: grid;
    gap: 20px;
  }

  .insight-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}
</style>
