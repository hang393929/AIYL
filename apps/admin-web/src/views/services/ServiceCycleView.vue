<template>
  <section class="cycle-page">
    <header class="cycle-hero">
      <div>
        <p class="eyebrow">调理服务 / 服务周期</p>
        <h1>服务周期</h1>
        <p>
          服务周期用于定义客户从首评、服务执行、阶段复评到回访闭环的节奏。它不是简单排班规则，而是把调理方案、预约频次、服务记录、风险确认和复评计划串起来。
        </p>
      </div>
      <div class="hero-action">
        <el-button>周期排序</el-button>
        <el-button type="primary" @click="notice('已创建服务周期草稿')">新建周期</el-button>
      </div>
    </header>

    <section class="cycle-toolbar">
      <el-input placeholder="搜索周期名称 / 适用阶段 / 关联套餐" clearable />
      <el-select placeholder="客户阶段" clearable>
        <el-option label="产后恢复期" value="postpartum" />
        <el-option label="孕期舒缓" value="pregnancy" />
        <el-option label="经络调理" value="meridian" />
        <el-option label="睡眠改善" value="sleep" />
      </el-select>
      <el-select placeholder="周期状态" clearable>
        <el-option label="启用" value="enabled" />
        <el-option label="需复核" value="review" />
        <el-option label="草稿" value="draft" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <section class="cycle-layout">
      <main class="cycle-list">
        <article
          v-for="cycle in cycles"
          :key="cycle.code"
          class="cycle-card"
          :class="{ active: selectedCycle.code === cycle.code }"
          @click="selectedCycle = cycle"
        >
          <div class="card-top">
            <div>
              <span>{{ cycle.code }}</span>
              <h2>{{ cycle.name }}</h2>
              <p>{{ cycle.summary }}</p>
            </div>
            <el-tag :type="cycle.statusType">{{ cycle.status }}</el-tag>
          </div>

          <div class="cycle-kpis">
            <div v-for="item in cycle.kpis" :key="item.label">
              <strong>{{ item.value }}</strong>
              <span>{{ item.label }}</span>
            </div>
          </div>

          <div class="stage-track">
            <div v-for="stage in cycle.stages" :key="stage.name">
              <b>{{ stage.day }}</b>
              <strong>{{ stage.name }}</strong>
              <span>{{ stage.desc }}</span>
            </div>
          </div>

          <div class="cycle-foot">
            <div>
              <em v-for="tag in cycle.tags" :key="tag">{{ tag }}</em>
            </div>
            <button @click.stop="notice(`已打开 ${cycle.name} 周期配置`)">配置规则</button>
          </div>
        </article>
      </main>

      <aside class="cycle-detail">
        <section class="detail-card selected">
          <div class="detail-title">
            <div>
              <span>当前周期</span>
              <h2>{{ selectedCycle.name }}</h2>
            </div>
            <el-tag :type="selectedCycle.statusType">{{ selectedCycle.status }}</el-tag>
          </div>
          <p>{{ selectedCycle.position }}</p>
          <div class="scope-grid">
            <div v-for="item in selectedCycle.scope" :key="item.label">
              <strong>{{ item.value }}</strong>
              <span>{{ item.label }}</span>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>执行规则</strong>
            <span>预约和服务记录使用</span>
          </div>
          <div class="rule-list">
            <p v-for="rule in selectedCycle.rules" :key="rule.title" :class="rule.tone">
              <strong>{{ rule.title }}</strong>
              <span>{{ rule.desc }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>自动触发</strong>
            <span>后续业务闭环</span>
          </div>
          <div class="trigger-list">
            <div v-for="item in selectedCycle.triggers" :key="item.time">
              <b>{{ item.time }}</b>
              <span>{{ item.text }}</span>
            </div>
          </div>
        </section>
      </aside>
    </section>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface ServiceCycle {
  code: string
  name: string
  summary: string
  status: string
  statusType: TagType
  position: string
  tags: string[]
  kpis: Array<{ label: string; value: string }>
  stages: Array<{ day: string; name: string; desc: string }>
  scope: Array<{ label: string; value: string }>
  rules: Array<{ title: string; desc: string; tone: 'ok' | 'warn' | 'info' }>
  triggers: Array<{ time: string; text: string }>
}

const cycles: ServiceCycle[] = [
  {
    code: 'CY-POST-28',
    name: '产后28天标准调理周期',
    summary: '适用于产后恢复期客户，围绕首评、阶段服务、复评和服务后回访建立连续交付节奏。',
    status: '启用',
    statusType: 'success',
    position: '产后恢复套餐的默认服务周期，强调阶段复评和服务后回访。',
    tags: ['产后恢复', '套餐默认', '复评必填'],
    kpis: [
      { label: '周期长度', value: '28天' },
      { label: '建议服务', value: '8次' },
      { label: '复评节点', value: '3个' },
      { label: '回访任务', value: '4次' },
    ],
    stages: [
      { day: 'D1', name: '首评确认', desc: '完成健康评估和服务禁忌确认' },
      { day: 'D3-D10', name: '基础调理', desc: '每3天一次，记录服务反馈' },
      { day: 'D14', name: '阶段复评', desc: '复核睡眠、疲劳和恢复状态' },
      { day: 'D28', name: '总结回访', desc: '沉淀服务总结和下阶段建议' },
    ],
    scope: [
      { label: '关联套餐', value: '产后恢复8次卡' },
      { label: '适用门店', value: '全部门店' },
      { label: '适用项目', value: '6个项目' },
      { label: '风险策略', value: '高风险需审核' },
    ],
    rules: [
      { title: '预约间隔', desc: '同一客户建议服务间隔不少于48小时。', tone: 'ok' },
      { title: '复评要求', desc: 'D14和D28必须生成复评提醒，结果回流报告和方案。', tone: 'info' },
      { title: '风险限制', desc: '高风险标识未闭环时，不允许自动生成下一次预约。', tone: 'warn' },
    ],
    triggers: [
      { time: '服务完成后2小时', text: '提醒调理师补全服务记录和客户反馈。' },
      { time: '服务完成后24小时', text: '自动生成服务后回访任务。' },
      { time: 'D14 09:00', text: '生成阶段复评提醒并推送健康顾问。' },
    ],
  },
  {
    code: 'CY-MER-14',
    name: '经络调理14天观察周期',
    summary: '适用于肩颈腰背、睡眠改善等项目，重点观察服务前后状态变化和客户主观反馈。',
    status: '需复核',
    statusType: 'warning',
    position: '经络调理项目的短周期观察规则，适合服务前后评估对比。',
    tags: ['经络调理', '前后评估', '服务观察'],
    kpis: [
      { label: '周期长度', value: '14天' },
      { label: '建议服务', value: '4次' },
      { label: '复评节点', value: '2个' },
      { label: '异常检查', value: '必填' },
    ],
    stages: [
      { day: 'D1', name: '重点部位确认', desc: '确认肩颈、腰背或睡眠关注点' },
      { day: 'D4', name: '第二次服务', desc: '对比服务前后感受和评分' },
      { day: 'D7', name: '阶段观察', desc: '检查疲劳、睡眠和服务反馈' },
      { day: 'D14', name: '复评归档', desc: '形成服务总结和后续建议' },
    ],
    scope: [
      { label: '关联套餐', value: '经络调理4次卡' },
      { label: '适用门店', value: '3家门店' },
      { label: '适用项目', value: '4个项目' },
      { label: '风险策略', value: '服务前确认' },
    ],
    rules: [
      { title: '评估绑定', desc: '每次服务记录必须绑定服务前后评分。', tone: 'ok' },
      { title: '人员资质', desc: '仅具备经络调理资质员工可执行该周期。', tone: 'info' },
      { title: '异常升级', desc: '连续两次反馈变差时，生成主管复核任务。', tone: 'warn' },
    ],
    triggers: [
      { time: '每次服务结束', text: '自动检查前后评估是否完整。' },
      { time: 'D7 10:00', text: '推送阶段观察任务给客户归属顾问。' },
      { time: '连续异常命中', text: '升级为服务异常并提示暂停自动推荐。' },
    ],
  },
  {
    code: 'CY-SLEEP-21',
    name: '睡眠改善21天陪伴周期',
    summary: '围绕睡眠、作息、疲劳和生活方式建议执行情况，建立轻服务高回访的陪伴节奏。',
    status: '草稿',
    statusType: 'info',
    position: '睡眠改善项目的陪伴型周期，服务次数较少，回访频率更高。',
    tags: ['睡眠改善', '生活方式建议', '高频回访'],
    kpis: [
      { label: '周期长度', value: '21天' },
      { label: '建议服务', value: '3次' },
      { label: '回访任务', value: '7次' },
      { label: '内容推送', value: '5次' },
    ],
    stages: [
      { day: 'D1', name: '睡眠基线', desc: '记录睡眠时长、入睡难度和疲劳度' },
      { day: 'D3-D10', name: '习惯陪伴', desc: '跟进作息建议和饮水运动执行' },
      { day: 'D14', name: '阶段反馈', desc: '观察睡眠评分和情绪变化' },
      { day: 'D21', name: '周期总结', desc: '输出下一阶段生活方式建议' },
    ],
    scope: [
      { label: '关联套餐', value: '睡眠改善陪伴包' },
      { label: '适用门店', value: '线上+门店' },
      { label: '适用项目', value: '3个项目' },
      { label: '风险策略', value: '风险提示' },
    ],
    rules: [
      { title: '内容边界', desc: '只使用生活方式建议和风险提示，避免医疗化表达。', tone: 'ok' },
      { title: '回访频次', desc: '周期内每3天至少一次轻回访。', tone: 'info' },
      { title: '风险提示', desc: '出现明显不适或紧急风险时，建议咨询专业医疗机构。', tone: 'warn' },
    ],
    triggers: [
      { time: 'D3/D6/D9', text: '生成作息建议执行情况回访。' },
      { time: 'D14 18:00', text: '生成睡眠评分阶段复评。' },
      { time: 'D21 09:00', text: '沉淀周期总结并进入续费跟进。' },
    ],
  },
]

const selectedCycle = ref<ServiceCycle>(cycles[0])

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.cycle-page {
  display: grid;
  gap: 18px;
  min-width: 1080px;
}

.cycle-hero {
  display: flex;
  justify-content: space-between;
  gap: 20px;
  padding: 28px;
  border: 1px solid #dbece7;
  border-radius: 20px;
  background:
    radial-gradient(circle at 78% 16%, rgba(45, 177, 139, 0.15), transparent 28%),
    linear-gradient(135deg, #f8fcfb, #edf8f4 58%, #ffffff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.eyebrow {
  margin: 0;
  color: #1f9a78;
  font-size: 13px;
  font-weight: 700;
}

.cycle-hero h1 {
  margin: 8px 0 10px;
  color: #132521;
  font-size: 34px;
}

.cycle-hero p {
  max-width: 880px;
  margin: 0;
  color: #5f7180;
  line-height: 1.8;
}

.hero-action {
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

.cycle-toolbar {
  display: grid;
  grid-template-columns: minmax(320px, 1.8fr) repeat(2, minmax(160px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
  border: 1px solid #e1eae7;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.96);
  box-shadow: 0 14px 36px rgba(31, 45, 43, 0.05);
}

.cycle-layout {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 380px;
  gap: 16px;
  align-items: start;
}

.cycle-list,
.cycle-detail {
  display: grid;
  gap: 16px;
}

.cycle-card,
.detail-card {
  border: 1px solid #e0e9e6;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.98);
  box-shadow: 0 18px 44px rgba(31, 45, 43, 0.06);
}

.cycle-card {
  padding: 22px;
  cursor: pointer;
  transition: 0.18s ease;
}

.cycle-card.active,
.cycle-card:hover {
  border-color: rgba(31, 154, 120, 0.42);
  transform: translateY(-2px);
  box-shadow: 0 22px 52px rgba(31, 154, 120, 0.11);
}

.card-top,
.detail-title,
.panel-head,
.cycle-foot {
  display: flex;
  justify-content: space-between;
  gap: 16px;
}

.card-top span,
.detail-title span,
.panel-head span {
  color: #7c8b96;
  font-size: 13px;
}

.card-top h2,
.detail-title h2 {
  margin: 6px 0 8px;
  color: #152033;
  font-size: 22px;
}

.card-top p,
.detail-card p {
  margin: 0;
  color: #637381;
  line-height: 1.75;
}

.cycle-kpis {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
  margin: 18px 0;
}

.cycle-kpis div,
.scope-grid div {
  padding: 14px;
  border-radius: 14px;
  background: #f6faf8;
}

.cycle-kpis strong,
.scope-grid strong {
  display: block;
  color: #132033;
  font-size: 22px;
}

.cycle-kpis span,
.scope-grid span {
  color: #73818d;
  font-size: 13px;
}

.stage-track {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
  padding: 14px;
  border-radius: 16px;
  background: linear-gradient(135deg, #f7fbfa, #f1f7f4);
}

.stage-track div {
  position: relative;
  min-height: 122px;
  padding: 16px;
  border-radius: 14px;
  background: #fff;
}

.stage-track b {
  display: inline-grid;
  place-items: center;
  min-width: 42px;
  height: 28px;
  border-radius: 999px;
  color: #138966;
  background: #e5f7ef;
  font-size: 12px;
}

.stage-track strong {
  display: block;
  margin: 12px 0 6px;
  color: #172033;
}

.stage-track span {
  color: #657583;
  line-height: 1.55;
  font-size: 13px;
}

.cycle-foot {
  align-items: center;
  margin-top: 16px;
}

.cycle-foot div {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
}

.cycle-foot em {
  padding: 6px 10px;
  border-radius: 999px;
  color: #168664;
  background: #e9f8f2;
  font-style: normal;
  font-size: 12px;
}

.cycle-foot button {
  border: 0;
  border-radius: 10px;
  padding: 9px 14px;
  color: #fff;
  background: #18a879;
  cursor: pointer;
}

.detail-card {
  padding: 20px;
}

.detail-card.selected {
  background: linear-gradient(135deg, #ffffff, #f0faf6);
}

.scope-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
  margin-top: 16px;
}

.panel-head {
  align-items: center;
  margin-bottom: 14px;
}

.panel-head strong {
  color: #172033;
  font-size: 17px;
}

.rule-list,
.trigger-list {
  display: grid;
  gap: 10px;
}

.rule-list p {
  padding: 14px;
  border-radius: 14px;
  background: #f6faf8;
}

.rule-list p.ok {
  border-left: 4px solid #18a879;
}

.rule-list p.warn {
  border-left: 4px solid #f2994a;
}

.rule-list p.info {
  border-left: 4px solid #3b82f6;
}

.rule-list strong {
  display: block;
  margin-bottom: 5px;
  color: #172033;
}

.rule-list span {
  color: #657583;
  line-height: 1.6;
}

.trigger-list div {
  display: grid;
  grid-template-columns: 112px 1fr;
  gap: 12px;
  padding: 13px;
  border-radius: 14px;
  background: #f8faf9;
}

.trigger-list b {
  color: #168664;
}

.trigger-list span {
  color: #5f7080;
  line-height: 1.55;
}
</style>
