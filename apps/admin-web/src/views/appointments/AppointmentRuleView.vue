<template>
  <section class="rule-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">预约排班 / 预约规则</p>
        <h1>预约规则</h1>
        <p>配置预约创建、改期、取消、爽约、资源冲突、风险拦截和提醒策略。规则会影响预约日历、员工排班、房间资源、上门服务和服务核销前检查。</p>
      </div>
      <div class="hero-actions">
        <el-button>发布记录</el-button>
        <el-button>复制规则</el-button>
        <el-button type="primary" @click="notice('已发布预约规则版本')">发布规则</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索规则名称 / 适用门店 / 服务项目" clearable />
      <el-select placeholder="规则类型" clearable>
        <el-option label="预约创建" value="create" />
        <el-option label="资源冲突" value="resource" />
        <el-option label="风险拦截" value="risk" />
        <el-option label="取消爽约" value="cancel" />
      </el-select>
      <el-select placeholder="状态" clearable>
        <el-option label="启用" value="enabled" />
        <el-option label="草稿" value="draft" />
        <el-option label="需复核" value="review" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="rule-layout">
      <aside class="rule-tabs">
        <button v-for="item in ruleGroups" :key="item.key" :class="{ active: item.active }">
          <strong>{{ item.name }}</strong>
          <span>{{ item.desc }}</span>
          <em>{{ item.count }}条</em>
        </button>
      </aside>

      <main class="rule-main">
        <section class="rule-list">
          <article v-for="rule in rules" :key="rule.code" :class="{ active: selected.code === rule.code }" @click="selected = rule">
            <div class="rule-head">
              <div>
                <span>{{ rule.code }} · {{ rule.category }}</span>
                <h2>{{ rule.name }}</h2>
              </div>
              <el-tag :type="rule.statusType">{{ rule.status }}</el-tag>
            </div>
            <p>{{ rule.desc }}</p>
            <div class="condition-grid">
              <div v-for="item in rule.conditions" :key="item.label">
                <span>{{ item.label }}</span>
                <strong>{{ item.value }}</strong>
              </div>
            </div>
            <div class="effect-row">
              <em v-for="effect in rule.effects" :key="effect">{{ effect }}</em>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前规则</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.code }} · {{ selected.version }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="scope-box">
            <strong>{{ selected.scopeTitle }}</strong>
            <span>{{ selected.scopeText }}</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>触发条件</strong>
            <span>系统判断</span>
          </div>
          <div class="check-list">
            <p v-for="item in selected.triggers" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>执行动作</strong>
            <span>命中后处理</span>
          </div>
          <div class="action-list">
            <button v-for="action in selected.actions" :key="action" @click="notice(`已配置：${action}`)">{{ action }}</button>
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

interface RuleItem {
  code: string
  category: string
  name: string
  desc: string
  version: string
  status: string
  statusType: TagType
  scopeTitle: string
  scopeText: string
  conditions: Array<{ label: string; value: string }>
  effects: string[]
  triggers: Array<{ title: string; text: string; warn?: boolean }>
  actions: string[]
}

const summary = [
  { label: '启用规则', value: '36', hint: '覆盖9类预约场景', tone: 'blue' },
  { label: '风险拦截', value: '8', hint: '高风险服务前确认', tone: 'red' },
  { label: '提醒策略', value: '12', hint: '微信/短信/电话', tone: 'green' },
  { label: '待复核', value: '5', hint: '影响跨门店预约', tone: 'orange' },
]

const ruleGroups = [
  { key: 'create', name: '预约创建', desc: '客户、权益、项目、时间', count: 9, active: true },
  { key: 'resource', name: '资源冲突', desc: '员工、房间、上门路线', count: 7, active: false },
  { key: 'risk', name: '风险拦截', desc: '高风险、禁忌、孕期确认', count: 8, active: false },
  { key: 'remind', name: '提醒通知', desc: '到店、改期、爽约预警', count: 12, active: false },
]

const rules: RuleItem[] = [
  {
    code: 'AR-CREATE-001',
    category: '预约创建',
    name: '套餐权益可预约校验',
    desc: '创建预约时必须校验客户套餐账户、剩余次数、有效期、可用门店和可用项目。',
    version: 'V2.1',
    status: '启用',
    statusType: 'success',
    scopeTitle: '适用于套餐预约和复购服务预约',
    scopeText: '覆盖全部门店，储值单次服务按项目规则校验。',
    conditions: [
      { label: '客户权益', value: '剩余次数>0' },
      { label: '有效期', value: '未过期' },
      { label: '门店范围', value: '可用门店' },
      { label: '项目范围', value: '套餐包含' },
    ],
    effects: ['允许创建预约', '占用服务权益', '写入客户时间轴'],
    triggers: [
      { title: '剩余次数不足', text: '不允许创建套餐预约，提示续费或单次购买。', warn: true },
      { title: '套餐已过期', text: '提示办理延期或重新购买。', warn: true },
      { title: '跨门店预约', text: '校验套餐可用门店范围。' },
    ],
    actions: ['拦截创建', '提示续费', '触发延期审批', '记录操作日志'],
  },
  {
    code: 'AR-RISK-003',
    category: '风险拦截',
    name: '高风险客户服务前确认',
    desc: '高风险客户创建预约、开始服务和核销前必须完成专业人员确认。',
    version: 'V1.7',
    status: '启用',
    statusType: 'warning',
    scopeTitle: '适用于高风险客户和风险服务项目',
    scopeText: '覆盖孕期舒缓、经络调理、高风险标识客户和医生特别提醒客户。',
    conditions: [
      { label: '风险等级', value: '高风险/紧急' },
      { label: '服务项目', value: '高风险限制' },
      { label: '确认状态', value: '未确认' },
      { label: '执行动作', value: '预约/开始/核销' },
    ],
    effects: ['限制自动预约', '要求人工确认', '显示风险标识'],
    triggers: [
      { title: '客户高风险', text: '预约页、服务记录页和客户详情显示风险标识。', warn: true },
      { title: '专业确认缺失', text: '不允许开始服务和自动核销。', warn: true },
      { title: '处理结果闭环', text: '风险处理完成后可解除限制。' },
    ],
    actions: ['弹出二次确认', '生成风险处理任务', '限制核销', '建议咨询专业医疗机构'],
  },
  {
    code: 'AR-REMIND-005',
    category: '提醒通知',
    name: '预约到店提醒策略',
    desc: '根据客户预约时间、历史爽约、服务类型自动发送微信、短信或电话提醒任务。',
    version: 'V3.0',
    status: '启用',
    statusType: 'success',
    scopeTitle: '适用于到店服务和上门服务',
    scopeText: '默认覆盖全部门店，高价值客户和爽约风险客户提升提醒频次。',
    conditions: [
      { label: '提前提醒', value: '24h/2h' },
      { label: '爽约风险', value: '增加电话' },
      { label: '上门服务', value: '地址确认' },
      { label: '客户授权', value: '按授权渠道' },
    ],
    effects: ['发送提醒', '生成确认任务', '降低爽约风险'],
    triggers: [
      { title: '预约前24小时', text: '发送微信或短信提醒。' },
      { title: '预约前2小时', text: '未确认客户生成电话确认任务。' },
      { title: '上门服务', text: '额外确认地址授权和预计到达时间。' },
    ],
    actions: ['发送微信提醒', '发送短信提醒', '生成电话任务', '写入客户时间轴'],
  },
]

const selected = ref<RuleItem>(rules[0])

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.rule-page { display: grid; gap: 18px; min-width: 1240px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 900px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.toolbar-card {
  display: grid; grid-template-columns: minmax(320px,1.7fr) repeat(2, 160px) auto auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .rule-tabs button, .rule-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.rule-layout { display: grid; grid-template-columns: 260px minmax(0,1fr) 360px; gap: 16px; align-items: start; }
.rule-tabs, .rule-main, .detail-panel, .rule-list { display: grid; gap: 14px; }
.rule-tabs button { display: grid; gap: 6px; padding: 18px; text-align: left; cursor: pointer; }
.rule-tabs button.active { border-color: rgba(31,154,120,.45); background: #eefaf5; }
.rule-tabs strong { color: #172033; font-size: 18px; }
.rule-tabs span, .rule-tabs em { color: #71818d; font-style: normal; font-size: 13px; }
.rule-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.rule-list article.active, .rule-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.rule-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.rule-head span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.rule-head h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 23px; }
.rule-list p, .detail-head p { color: #637381; line-height: 1.7; }
.condition-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin: 14px 0; }
.condition-grid div { padding: 12px; border-radius: 14px; background: #f8faf9; }
.condition-grid span, .condition-grid strong { display: block; }
.condition-grid span { color: #75838f; font-size: 12px; }
.condition-grid strong { margin-top: 6px; color: #172033; }
.effect-row { display: flex; flex-wrap: wrap; gap: 8px; }
.effect-row em { padding: 6px 10px; border-radius: 999px; color: #168664; background: #e9f8f2; font-style: normal; font-size: 12px; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.scope-box { margin-top: 16px; padding: 18px; border-radius: 16px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.scope-box strong, .scope-box span { display: block; }
.scope-box span { margin-top: 8px; color: rgba(255,255,255,.82); line-height: 1.6; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.check-list, .action-list { display: grid; gap: 10px; }
.check-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.check-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.check-list strong, .check-list span { display: block; }
.check-list strong { margin-bottom: 6px; color: #172033; }
.check-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
