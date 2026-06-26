<template>
  <section class="pending-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">AI健康报告 / 待生成报告</p>
        <h1>待生成报告</h1>
        <p>从已完成评估中筛选可生成报告的数据，完成授权校验、脱敏校验、风险预检后，再进入AI生成任务队列。</p>
      </div>
      <div class="head-actions">
        <el-button>生成前预检</el-button>
        <el-button type="primary" @click="showMessage('已提交批量生成任务')">批量生成</el-button>
      </div>
    </header>

    <section class="queue-tabs">
      <button v-for="item in queueTabs" :key="item.label" :class="{ active: item.active }">
        <strong>{{ item.value }}</strong>
        <span>{{ item.label }}</span>
      </button>
    </section>

    <div class="pending-shell">
      <main class="queue-area">
        <section class="filter-card">
          <el-input placeholder="搜索客户 / 评估编号 / 负责人" clearable />
          <el-select placeholder="模板类型" clearable>
            <el-option label="产后阶段报告" value="postpartum" />
            <el-option label="孕期舒适度报告" value="pregnancy" />
            <el-option label="肩颈腰背报告" value="body" />
          </el-select>
          <el-select placeholder="预检状态" clearable>
            <el-option label="可生成" value="ready" />
            <el-option label="需补授权" value="consent" />
            <el-option label="风险拦截" value="risk" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="table-card">
          <div class="section-title">
            <div>
              <h2>可生成评估队列</h2>
              <p>只有授权完整、评估已完成、风险预检通过的数据才允许提交生成任务。</p>
            </div>
            <el-button>刷新队列</el-button>
          </div>
          <el-table :data="pendingRows" stripe>
            <el-table-column prop="assessment" label="评估编号" min-width="150" />
            <el-table-column prop="customer" label="客户" min-width="100" />
            <el-table-column prop="template" label="建议模板" min-width="150" />
            <el-table-column prop="score" label="评分" min-width="80" />
            <el-table-column label="预检" min-width="100">
              <template #default="{ row }">
                <el-tag :type="row.precheckType">{{ row.precheck }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column label="风险" min-width="100">
              <template #default="{ row }">
                <el-tag :type="row.riskType">{{ row.risk }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="owner" label="负责人" min-width="100" />
            <el-table-column prop="updatedAt" label="评估完成" min-width="120" />
            <el-table-column label="操作" width="150">
              <template #default="{ row }">
                <el-button link type="primary" @click="selectedItem = row">查看</el-button>
                <el-button link>生成</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="flow-card">
          <div class="section-title compact">
            <h2>生成前流程</h2>
            <span>进入AI服务前必须完成</span>
          </div>
          <div class="flow-grid">
            <div v-for="item in generationFlow" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </div>
          </div>
        </section>
      </main>

      <aside class="side-panel">
        <section class="side-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedItem.customer }}</h2>
              <p>{{ selectedItem.assessment }} · {{ selectedItem.template }}</p>
            </div>
            <el-tag :type="selectedItem.precheckType">{{ selectedItem.precheck }}</el-tag>
          </div>
          <div class="score-card">
            <strong>{{ selectedItem.score }}</strong>
            <span>评估评分</span>
          </div>
          <div class="summary-list">
            <p v-for="item in selectedItem.summary" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>生成任务配置</strong>
            <span>默认进入人工审核</span>
          </div>
          <label>
            <span>报告模板</span>
            <el-select v-model="taskConfig.template">
              <el-option label="产后阶段报告 v2.1" value="postpartum" />
              <el-option label="孕期舒适度报告 v1.6" value="pregnancy" />
              <el-option label="肩颈腰背报告 v1.3" value="body" />
            </el-select>
          </label>
          <label>
            <span>语气风格</span>
            <el-select v-model="taskConfig.tone">
              <el-option label="专业温和" value="warm" />
              <el-option label="简洁说明" value="simple" />
              <el-option label="客户关怀" value="care" />
            </el-select>
          </label>
          <label>
            <span>生成范围</span>
            <el-checkbox-group v-model="taskConfig.sections">
              <el-checkbox label="评估摘要" />
              <el-checkbox label="健康状态分析" />
              <el-checkbox label="生活方式建议" />
              <el-checkbox label="风险提示" />
            </el-checkbox-group>
          </label>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>拦截原因</strong>
            <span>不可绕过业务规则</span>
          </div>
          <div class="block-list">
            <p v-for="item in blockReasons" :key="item.title" :class="item.tone">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </p>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { reactive, ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger'

interface PendingRow {
  assessment: string
  customer: string
  template: string
  score: string
  precheck: string
  precheckType: TagType
  risk: string
  riskType: TagType
  owner: string
  updatedAt: string
  summary: string[]
}

const queueTabs = [
  { label: '待生成', value: '28', active: true },
  { label: '可直接生成', value: '16', active: false },
  { label: '需补授权', value: '5', active: false },
  { label: '风险拦截', value: '7', active: false },
]

const pendingRows: PendingRow[] = [
  {
    assessment: 'AS202606230001',
    customer: '李女士',
    template: '产后阶段报告',
    score: '82',
    precheck: '可生成',
    precheckType: 'success',
    risk: '低风险',
    riskType: 'success',
    owner: '张晓丽',
    updatedAt: '今日 11:40',
    summary: ['客户已授权AI报告辅助生成。', '评估记录完整，评分规则版本已锁定。', '未触发高风险拦截，可提交生成草稿。'],
  },
  {
    assessment: 'AS202606230002',
    customer: '王女士',
    template: '孕期舒适度报告',
    score: '76',
    precheck: '需人工确认',
    precheckType: 'warning',
    risk: '中风险',
    riskType: 'warning',
    owner: '李佳',
    updatedAt: '今日 10:20',
    summary: ['孕期阶段存在服务前确认。', '可生成报告草稿，但发布前必须专业审核。', '风险提示章节需保留人工复核。'],
  },
  {
    assessment: 'AS202606230003',
    customer: '陈女士',
    template: '肩颈腰背报告',
    score: '61',
    precheck: '已拦截',
    precheckType: 'danger',
    risk: '高风险',
    riskType: 'danger',
    owner: '客服主管',
    updatedAt: '昨日 18:30',
    summary: ['高风险规则命中。', '缺少人工处理结果，暂不允许生成完整报告。', '可仅生成内部审核摘要。'],
  },
]

const selectedItem = ref<PendingRow>(pendingRows[0])

const taskConfig = reactive({
  template: 'postpartum',
  tone: 'warm',
  sections: ['评估摘要', '健康状态分析', '生活方式建议', '风险提示'],
})

const generationFlow = [
  { title: '授权校验', desc: '确认客户授权范围包含AI报告辅助生成。' },
  { title: '数据脱敏', desc: '手机号、健康敏感信息按权限和用途处理。' },
  { title: '风险预检', desc: '高风险客户进入人工确认，不自动发布。' },
  { title: 'AI生成草稿', desc: '生成内容保存版本和模型调用记录。' },
  { title: '人工审核', desc: '审核通过后才允许发布给客户。' },
]

const blockReasons = [
  { title: '高风险拦截', desc: '高风险处理结果未闭环时，不允许生成完整客户报告。', tone: 'warn' },
  { title: '授权缺失', desc: '客户未授权AI报告辅助生成时，只能提示补授权。', tone: 'warn' },
  { title: '评估未完成', desc: '问卷缺项或评分失败时，不能进入AI生成任务。', tone: 'ok' },
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.pending-page {
  display: grid;
  gap: 18px;
  min-width: 1080px;
}

.page-head {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 26px 28px;
  border: 1px solid #deebe7;
  border-radius: 18px;
  background: linear-gradient(135deg, #f8fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.eyebrow {
  margin: 0;
  color: #1f9a78;
  font-size: 13px;
  font-weight: 700;
}

.page-head h1 {
  margin: 8px 0 10px;
  color: #132521;
  font-size: 32px;
}

.page-head p {
  max-width: 820px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.head-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.queue-tabs {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  padding: 8px;
  border: 1px solid #e4eeea;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.9);
}

.queue-tabs button {
  min-width: 136px;
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 11px 14px;
  border: 0;
  border-radius: 10px;
  background: transparent;
  color: #60707c;
  cursor: pointer;
}

.queue-tabs button.active {
  color: #0f766e;
  background: #eefaf6;
}

.queue-tabs strong {
  color: inherit;
  font-size: 20px;
}

.pending-shell {
  display: grid;
  grid-template-columns: minmax(640px, 1fr) 350px;
  gap: 16px;
}

.queue-area,
.side-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.filter-card,
.table-card,
.flow-card,
.side-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.filter-card {
  display: grid;
  grid-template-columns: minmax(220px, 1.6fr) repeat(2, minmax(130px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.table-card,
.flow-card,
.side-card {
  padding: 18px;
  overflow: hidden;
}

.section-title,
.detail-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
}

.section-title.compact {
  align-items: center;
}

.section-title h2,
.detail-head h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.section-title p,
.section-title span,
.detail-head p {
  margin: 6px 0 0;
  color: #6d7b88;
}

.flow-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 10px;
}

.flow-grid div,
.summary-list p,
.block-list p {
  border-radius: 12px;
  background: #f7faf9;
}

.flow-grid div {
  min-height: 104px;
  padding: 13px;
}

.flow-grid strong,
.flow-grid span,
.block-list strong,
.block-list span {
  display: block;
}

.flow-grid strong,
.block-list strong {
  color: #152033;
}

.flow-grid span,
.block-list span {
  margin-top: 6px;
  color: #6d7b88;
  line-height: 1.6;
}

.score-card {
  width: 150px;
  height: 150px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 4px;
  margin: 18px auto;
  border-radius: 50%;
  background:
    radial-gradient(circle at center, #fff 0 54%, transparent 55%),
    conic-gradient(#2fb98f 0 82%, #edf3f1 82% 100%);
}

.score-card strong {
  color: #152033;
  font-size: 40px;
}

.score-card span {
  color: #6d7b88;
}

.summary-list,
.block-list {
  display: grid;
  gap: 10px;
}

.summary-list p,
.block-list p {
  margin: 0;
  padding: 13px;
  color: #51626f;
  line-height: 1.65;
}

.block-list p.warn {
  background: #fff8ed;
}

.block-list p.ok {
  background: #eefaf6;
}

.panel-head {
  margin-bottom: 12px;
}

.panel-head strong,
.panel-head span {
  display: block;
}

.panel-head strong {
  color: #152033;
}

.panel-head span {
  margin-top: 4px;
  color: #6d7b88;
}

.side-card label {
  display: grid;
  gap: 8px;
  margin-top: 12px;
  color: #51626f;
  font-weight: 600;
}

@media (max-width: 1160px) {
  .filter-card {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .flow-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }
}
</style>
