<template>
  <section class="flow-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">调理服务 / 服务标准流程</p>
        <h1>服务标准流程</h1>
        <p>把服务项目拆成可执行、可检查、可复盘的SOP。流程用于预约前准备、服务中质控、服务后记录、异常拦截和核销前校验。</p>
      </div>
      <div class="hero-actions">
        <el-button>复制流程</el-button>
        <el-button type="primary" @click="notice('已创建SOP流程草稿')">新建流程</el-button>
      </div>
    </header>

    <section class="filter-card">
      <el-input placeholder="搜索流程名称 / 项目 / 分类 / 适用门店" clearable />
      <el-select placeholder="流程状态" clearable>
        <el-option label="启用" value="enabled" />
        <el-option label="需复核" value="review" />
        <el-option label="草稿" value="draft" />
      </el-select>
      <el-select placeholder="服务分类" clearable>
        <el-option label="产后恢复" value="postpartum" />
        <el-option label="经络调理" value="meridian" />
        <el-option label="孕期舒缓" value="pregnancy" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <div class="flow-layout">
      <aside class="flow-sidebar">
        <button v-for="item in flows" :key="item.code" :class="{ active: selected.code === item.code }" @click="selected = item">
          <span>{{ item.code }}</span>
          <strong>{{ item.name }}</strong>
          <em>{{ item.status }}</em>
        </button>
      </aside>

      <main class="flow-main">
        <section class="flow-overview">
          <div>
            <span>{{ selected.code }}</span>
            <h2>{{ selected.name }}</h2>
            <p>{{ selected.summary }}</p>
          </div>
          <div class="flow-meta">
            <article v-for="item in selected.meta" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </article>
          </div>
        </section>

        <section class="step-board">
          <article v-for="step in selected.steps" :key="step.no">
            <div class="step-no">{{ step.no }}</div>
            <div class="step-body">
              <div class="step-title">
                <strong>{{ step.title }}</strong>
                <el-tag :type="step.tagType">{{ step.tag }}</el-tag>
              </div>
              <p>{{ step.desc }}</p>
              <div class="check-list">
                <span v-for="check in step.checks" :key="check">{{ check }}</span>
              </div>
            </div>
          </article>
        </section>

        <section class="quality-grid">
          <article v-for="item in selected.quality" :key="item.title" :class="item.tone">
            <strong>{{ item.title }}</strong>
            <p>{{ item.text }}</p>
          </article>
        </section>
      </main>

      <aside class="flow-detail">
        <section class="detail-card focus">
          <div class="panel-head">
            <strong>核销前必检</strong>
            <span>系统校验</span>
          </div>
          <div class="verify-list">
            <p v-for="item in selected.verify" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>适用范围</strong>
            <span>项目继承</span>
          </div>
          <div class="scope-list">
            <div v-for="item in selected.scope" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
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

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface FlowItem {
  code: string
  name: string
  status: string
  summary: string
  meta: Array<{ label: string; value: string }>
  steps: Array<{ no: string; title: string; tag: string; tagType: TagType; desc: string; checks: string[] }>
  quality: Array<{ title: string; text: string; tone: string }>
  verify: Array<{ title: string; text: string; warn?: boolean }>
  scope: Array<{ label: string; value: string }>
}

const flows: FlowItem[] = [
  {
    code: 'SOP-POST-001',
    name: '产后恢复调理标准流程',
    status: '启用',
    summary: '覆盖服务前确认、标准服务执行、服务后记录、客户确认和套餐核销前检查。',
    meta: [
      { label: '适用项目', value: '6个' },
      { label: '标准时长', value: '60分钟' },
      { label: '记录要求', value: '必填' },
      { label: '版本', value: 'V2.3' },
    ],
    steps: [
      { no: '01', title: '服务前确认', tag: '必做', tagType: 'success', desc: '核对客户身份、健康档案、风险标识、医生特别提醒和本次服务目标。', checks: ['身份确认', '风险确认', '服务禁忌', '目标记录'] },
      { no: '02', title: '环境与物料准备', tag: '质控', tagType: 'info', desc: '检查房间、物料、设备和隐私保护，确保服务过程可追溯。', checks: ['房间清洁', '物料齐备', '隐私确认', '计时开始'] },
      { no: '03', title: '标准服务执行', tag: '核心', tagType: 'warning', desc: '按项目标准动作执行，服务中观察客户反馈，不进行医疗化表达。', checks: ['动作规范', '客户反馈', '强度确认', '异常上报'] },
      { no: '04', title: '服务后评估', tag: '必做', tagType: 'success', desc: '记录服务前后评分、重点部位、客户主观反馈和下一步调理建议。', checks: ['前后评分', '部位记录', '客户反馈', '调理建议'] },
      { no: '05', title: '确认与核销', tag: '闭环', tagType: 'danger', desc: '客户或员工确认服务完成后，进入核销前校验并触发后续回访。', checks: ['客户确认', '记录完整', '核销校验', '回访任务'] },
    ],
    quality: [
      { title: '服务边界', text: '统一使用健康状态分析、调理建议、风险提示等表达。', tone: 'ok' },
      { title: '异常拦截', text: '命中高风险、记录缺失或客户未确认时，限制自动核销。', tone: 'warn' },
      { title: '服务复盘', text: '评价、回访和复评结果回流到客户时间轴。', tone: 'ok' },
    ],
    verify: [
      { title: '服务记录完整', text: '服务过程、客户反馈、前后评估均已填写。' },
      { title: '风险状态闭环', text: '高风险或服务异常未闭环时禁止自动核销。', warn: true },
      { title: '客户确认完成', text: '客户确认或员工确认后才允许扣减套餐权益。' },
    ],
    scope: [
      { label: '适用分类', value: '产后恢复' },
      { label: '适用门店', value: '全部门店' },
      { label: '适用人员', value: '产后恢复资质' },
      { label: '核销口径', value: '服务完成后' },
    ],
  },
  {
    code: 'SOP-MER-002',
    name: '经络调理服务标准流程',
    status: '需复核',
    summary: '强调重点部位确认、服务前后评估、资质校验和异常升级。',
    meta: [
      { label: '适用项目', value: '4个' },
      { label: '标准时长', value: '75分钟' },
      { label: '记录要求', value: '前后评估' },
      { label: '版本', value: 'V1.8' },
    ],
    steps: [
      { no: '01', title: '重点部位确认', tag: '必做', tagType: 'success', desc: '确认肩颈、腰背、下肢等重点部位和客户当前反馈。', checks: ['部位标记', '评分记录', '风险提示'] },
      { no: '02', title: '资质校验', tag: '拦截', tagType: 'danger', desc: '仅允许具备经络调理资质的员工执行。', checks: ['员工资质', '门店授权', '项目授权'] },
      { no: '03', title: '服务执行', tag: '核心', tagType: 'warning', desc: '按标准动作执行，控制服务强度并观察客户反馈。', checks: ['流程动作', '强度确认', '反馈记录'] },
      { no: '04', title: '异常判断', tag: '风险', tagType: 'danger', desc: '客户反馈变差或命中风险词时生成异常单。', checks: ['风险词', '异常单', '主管复核'] },
    ],
    quality: [
      { title: '资质优先', text: '无对应资质员工不可接单。', tone: 'warn' },
      { title: '前后对比', text: '必须记录服务前后评分和部位变化。', tone: 'ok' },
      { title: '风险升级', text: '连续异常反馈进入服务异常流程。', tone: 'warn' },
    ],
    verify: [
      { title: '资质校验通过', text: '调理师资质、项目授权和门店授权均通过。' },
      { title: '前后评估完整', text: '重点部位和评分必须完整。' },
      { title: '异常处理完成', text: '存在异常时必须先完成复核。', warn: true },
    ],
    scope: [
      { label: '适用分类', value: '经络调理' },
      { label: '适用门店', value: '3家门店' },
      { label: '适用人员', value: '经络调理资质' },
      { label: '核销口径', value: '复核后' },
    ],
  },
]

const selected = ref<FlowItem>(flows[0])

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.flow-page { display: grid; gap: 18px; min-width: 1120px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 20px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 60%, #fff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, .07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 880px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.filter-card {
  display: grid; grid-template-columns: minmax(320px, 1.8fr) repeat(2, minmax(160px, 1fr)) auto auto;
  gap: 10px; padding: 16px; border: 1px solid #e1eae7; border-radius: 16px; background: #fff;
  box-shadow: 0 14px 36px rgba(31, 45, 43, .05);
}
.flow-layout { display: grid; grid-template-columns: 270px minmax(0, 1fr) 330px; gap: 16px; align-items: start; }
.flow-sidebar, .flow-main, .flow-detail { display: grid; gap: 16px; }
.flow-sidebar button, .flow-overview, .step-board, .quality-grid article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31, 45, 43, .06);
}
.flow-sidebar button { display: grid; gap: 7px; padding: 18px; text-align: left; cursor: pointer; }
.flow-sidebar button.active { border-color: rgba(31,154,120,.45); background: #eefaf5; }
.flow-sidebar span, .flow-sidebar em { color: #73818d; font-size: 13px; font-style: normal; }
.flow-sidebar strong { color: #172033; font-size: 18px; }
.flow-overview { display: grid; grid-template-columns: minmax(0, 1fr) 460px; gap: 18px; padding: 22px; }
.flow-overview span { color: #75838f; }
.flow-overview h2 { margin: 6px 0 8px; color: #152033; font-size: 25px; }
.flow-overview p { margin: 0; color: #637381; line-height: 1.75; }
.flow-meta { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; }
.flow-meta article, .scope-list div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.flow-meta strong, .scope-list strong { display: block; margin-top: 6px; color: #172033; }
.step-board { display: grid; gap: 0; padding: 10px 20px; }
.step-board article { display: grid; grid-template-columns: 70px 1fr; gap: 18px; padding: 20px 0; border-bottom: 1px solid #edf2ef; }
.step-board article:last-child { border-bottom: 0; }
.step-no {
  display: grid; place-items: center; width: 52px; height: 52px; border-radius: 18px;
  color: #fff; background: linear-gradient(135deg, #18a879, #62c9aa); font-weight: 900;
}
.step-title { display: flex; justify-content: space-between; gap: 12px; align-items: center; }
.step-title strong { color: #172033; font-size: 19px; }
.step-body p { margin: 10px 0 12px; color: #637381; line-height: 1.7; }
.check-list { display: flex; flex-wrap: wrap; gap: 8px; }
.check-list span { padding: 6px 10px; border-radius: 999px; color: #168664; background: #e9f8f2; font-size: 12px; }
.quality-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; }
.quality-grid article { padding: 18px; border-left: 4px solid #18a879; }
.quality-grid article.warn { border-left-color: #f2994a; }
.quality-grid strong { color: #172033; }
.quality-grid p { margin: 8px 0 0; color: #657583; line-height: 1.65; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg, #fff, #f3fbf7); }
.panel-head { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.panel-head span, .scope-list span { color: #75838f; font-size: 13px; }
.verify-list, .scope-list { display: grid; gap: 10px; }
.verify-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.verify-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.verify-list strong, .verify-list span { display: block; }
.verify-list strong { margin-bottom: 6px; color: #172033; }
.verify-list span { color: #657583; line-height: 1.6; }
</style>
