<template>
  <section class="category-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">调理服务 / 服务分类</p>
        <h1>服务分类</h1>
        <p>服务分类用于组织项目、控制上架范围、绑定人员资质、预约资源、服务风险和套餐归类。分类不是展示标签，而是业务规则入口。</p>
      </div>
      <div class="head-actions">
        <el-button>调整排序</el-button>
        <el-button type="primary" @click="showMessage('已创建服务分类草稿')">新建分类</el-button>
      </div>
    </header>

    <div class="category-layout">
      <main class="category-main">
        <section class="filter-card">
          <el-input placeholder="搜索分类名称 / 编号 / 适用阶段" clearable />
          <el-select placeholder="分类状态" clearable>
            <el-option label="启用" value="enabled" />
            <el-option label="需复核" value="review" />
            <el-option label="停用" value="disabled" />
          </el-select>
          <el-select placeholder="风险边界" clearable>
            <el-option label="低风险" value="low" />
            <el-option label="服务前确认" value="confirm" />
            <el-option label="高风险限制" value="risk" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="category-grid">
          <article v-for="item in categories" :key="item.code" :class="{ active: selectedCategory.code === item.code }" @click="selectedCategory = item">
            <div class="card-head">
              <div>
                <span>{{ item.code }}</span>
                <h2>{{ item.name }}</h2>
              </div>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>
            <p>{{ item.desc }}</p>
            <div class="category-meta">
              <div v-for="meta in item.meta" :key="meta.label">
                <strong>{{ meta.value }}</strong>
                <span>{{ meta.label }}</span>
              </div>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedCategory.name }}</h2>
              <p>{{ selectedCategory.code }} · {{ selectedCategory.status }}</p>
            </div>
            <el-tag :type="selectedCategory.riskType">{{ selectedCategory.risk }}</el-tag>
          </div>
          <div class="scope-box">
            <span>分类定位</span>
            <strong>{{ selectedCategory.position }}</strong>
            <small>{{ selectedCategory.desc }}</small>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>业务规则</strong>
            <span>分类下项目继承</span>
          </div>
          <div class="rule-list">
            <p v-for="rule in selectedCategory.rules" :key="rule.title" :class="rule.tone">
              <strong>{{ rule.title }}</strong>
              <span>{{ rule.desc }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>资源与资质</strong>
            <span>预约排班使用</span>
          </div>
          <div class="resource-grid">
            <div v-for="item in selectedCategory.resources" :key="item.label">
              <strong>{{ item.value }}</strong>
              <span>{{ item.label }}</span>
            </div>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger'

interface CategoryItem {
  code: string
  name: string
  desc: string
  status: string
  statusType: TagType
  risk: string
  riskType: TagType
  position: string
  meta: Array<{ label: string; value: string }>
  rules: Array<{ title: string; desc: string; tone: string }>
  resources: Array<{ label: string; value: string }>
}

const categories: CategoryItem[] = [
  {
    code: 'SC-POSTPARTUM',
    name: '产后恢复',
    desc: '覆盖产后阶段调理项目，常用于套餐售卖、阶段复评和服务后回访。',
    status: '启用',
    statusType: 'success',
    risk: '服务前确认',
    riskType: 'warning',
    position: '产后阶段客户的核心服务分类',
    meta: [
      { label: '服务项目', value: '14' },
      { label: '套餐引用', value: '6' },
      { label: '本月核销', value: '486' },
      { label: '适用门店', value: '全部' },
    ],
    rules: [
      { title: '阶段限制', desc: '默认适用于产后0-180天客户，可由评估结果调整。', tone: 'ok' },
      { title: '风险边界', desc: '医生特别提醒或高风险标识命中时，必须人工确认。', tone: 'warn' },
      { title: '服务记录', desc: '分类下项目必须填写服务记录和客户反馈。', tone: 'ok' },
    ],
    resources: [
      { label: '默认房间', value: '调理室A/B' },
      { label: '人员资质', value: '产后恢复' },
      { label: '服务时长', value: '45-75分钟' },
      { label: '核销口径', value: '按项目价' },
    ],
  },
  {
    code: 'SC-PREGNANCY',
    name: '孕期舒缓',
    desc: '面向孕期客户的低强度服务分类，重点管理禁忌、人工确认和服务边界。',
    status: '需复核',
    statusType: 'warning',
    risk: '高风险限制',
    riskType: 'danger',
    position: '需要严格服务前确认的特殊分类',
    meta: [
      { label: '服务项目', value: '6' },
      { label: '套餐引用', value: '2' },
      { label: '本月核销', value: '86' },
      { label: '适用门店', value: '指定' },
    ],
    rules: [
      { title: '阶段限制', desc: '仅适用于已完成孕期舒适度评估的客户。', tone: 'ok' },
      { title: '禁忌确认', desc: '命中孕期服务禁忌时，不允许自动预约。', tone: 'warn' },
      { title: '服务表达', desc: '仅使用生活方式建议、风险提示、调理建议等合规表达。', tone: 'ok' },
    ],
    resources: [
      { label: '默认房间', value: '独立调理室' },
      { label: '人员资质', value: '孕产服务' },
      { label: '服务时长', value: '30-50分钟' },
      { label: '核销口径', value: '需复核' },
    ],
  },
  {
    code: 'SC-MERIDIAN',
    name: '经络调理',
    desc: '围绕肩颈腰背、睡眠、疲劳等状态的经络调理分类，依赖员工资质和服务流程。',
    status: '启用',
    statusType: 'success',
    risk: '高风险限制',
    riskType: 'danger',
    position: '需资质和风险校验的专业服务分类',
    meta: [
      { label: '服务项目', value: '12' },
      { label: '套餐引用', value: '5' },
      { label: '本月核销', value: '328' },
      { label: '适用门店', value: '3家' },
    ],
    rules: [
      { title: '资质限制', desc: '仅允许具备经络调理资质员工接单。', tone: 'ok' },
      { title: '风险限制', desc: '高风险客户未闭环时，限制预约与核销。', tone: 'warn' },
      { title: '前后评估', desc: '重点项目需填写服务前后状态对比。', tone: 'ok' },
    ],
    resources: [
      { label: '默认房间', value: '经络调理室' },
      { label: '人员资质', value: '经络调理' },
      { label: '服务时长', value: '60-90分钟' },
      { label: '核销口径', value: '套餐折算' },
    ],
  },
]

const selectedCategory = ref<CategoryItem>(categories[0])

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.category-page {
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

.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-head h1 { margin: 8px 0 10px; color: #132521; font-size: 32px; }
.page-head p { max-width: 850px; margin: 0; color: #5d6d78; line-height: 1.8; }
.head-actions { display: flex; align-items: flex-start; gap: 10px; }

.category-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 360px;
  gap: 16px;
}

.category-main,
.detail-panel {
  display: grid;
  align-content: start;
  gap: 16px;
}

.filter-card,
.category-grid article,
.detail-card {
  border: 1px solid #e2e9e6;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.filter-card {
  display: grid;
  grid-template-columns: minmax(260px, 1.6fr) repeat(2, minmax(150px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.category-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 16px;
}

.category-grid article {
  display: grid;
  gap: 14px;
  padding: 20px;
  cursor: pointer;
}

.category-grid article.active {
  border-color: rgba(47, 185, 143, 0.55);
  background:
    radial-gradient(circle at 95% 10%, rgba(47, 185, 143, 0.12), transparent 24%),
    #fff;
}

.card-head,
.detail-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
}

.card-head span,
.detail-head p {
  color: #6d7b88;
}

.card-head h2,
.detail-head h2 {
  margin: 6px 0 0;
  color: #152033;
  font-size: 22px;
}

.category-grid article p {
  margin: 0;
  color: #5d6d78;
  line-height: 1.7;
}

.category-meta,
.resource-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 10px;
}

.category-meta div,
.resource-grid div,
.rule-list p {
  border-radius: 12px;
  background: #f7faf9;
}

.category-meta div,
.resource-grid div {
  padding: 13px;
}

.category-meta strong,
.category-meta span,
.resource-grid strong,
.resource-grid span,
.rule-list strong,
.rule-list span {
  display: block;
}

.category-meta strong,
.resource-grid strong,
.rule-list strong {
  color: #152033;
}

.category-meta span,
.resource-grid span,
.rule-list span {
  margin-top: 5px;
  color: #6d7b88;
  line-height: 1.6;
}

.detail-card {
  padding: 18px;
}

.scope-box {
  display: grid;
  gap: 6px;
  padding: 18px;
  border-radius: 14px;
  background: #eefaf6;
}

.scope-box span,
.scope-box small {
  color: #6d7b88;
}

.scope-box strong {
  color: #0f766e;
  line-height: 1.5;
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

.rule-list {
  display: grid;
  gap: 10px;
}

.rule-list p {
  margin: 0;
  padding: 13px;
}

.rule-list p.ok {
  background: #eefaf6;
}

.rule-list p.warn {
  background: #fff8ed;
}
</style>
