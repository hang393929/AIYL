<template>
  <main class="showcase">
    <section class="hero">
      <div>
        <p class="eyebrow">小程序展示端 / 客户侧 + 员工侧</p>
        <h1>母婴与经络调理服务闭环</h1>
        <p>
          这是浏览器可展示的小程序原型，后台负责配置、审核、经营和结算；客户侧完成授权、评估、看报告、预约和确认；员工侧完成获客、跟进、报告解读、服务记录、核销和回访。
        </p>
      </div>
      <div class="hero-actions">
        <button @click="restartFlow">重置演示</button>
        <button class="primary" @click="advanceFlow">推进下一步</button>
      </div>
    </section>

    <section class="flow-board">
      <article
        v-for="(step, index) in flowSteps"
        :key="step.title"
        :class="{ active: index === currentStep, done: index < currentStep }"
        @click="currentStep = index"
      >
        <b>{{ index + 1 }}</b>
        <span>{{ step.title }}</span>
        <small>{{ step.owner }}</small>
      </article>
    </section>

    <section class="logic-card">
      <div>
        <strong>{{ activeStep.title }}</strong>
        <p>{{ activeStep.desc }}</p>
      </div>
      <div class="logic-tags">
        <span v-for="tag in activeStep.tags" :key="tag">{{ tag }}</span>
      </div>
    </section>

    <section class="phones">
      <article class="phone-card client">
        <div class="phone-title">
          <div>
            <span>客户侧小程序</span>
            <strong>李女士</strong>
          </div>
          <em>{{ clientScreens[clientTab].badge }}</em>
        </div>
        <div class="phone-shell">
          <div class="status-bar">
            <span>9:41</span>
            <span>母婴调理</span>
            <span>•••</span>
          </div>
          <component :is="clientScreens[clientTab].component" />
          <nav class="tabbar">
            <button v-for="(screen, key) in clientScreens" :key="key" :class="{ active: clientTab === key }" @click="clientTab = key">
              <span>{{ screen.icon }}</span>
              {{ screen.title }}
            </button>
          </nav>
        </div>
      </article>

      <article class="center-panel">
        <div class="handoff">
          <span>当前协同节点</span>
          <strong>{{ activeStep.handoff }}</strong>
          <p>{{ activeStep.handoffDesc }}</p>
        </div>
        <div class="integration-list">
          <p v-for="item in integrationPoints" :key="item.title" :class="{ active: item.step === currentStep }">
            <b></b>
            <span>
              <strong>{{ item.title }}</strong>
              <small>{{ item.text }}</small>
            </span>
          </p>
        </div>
      </article>

      <article class="phone-card staff">
        <div class="phone-title">
          <div>
            <span>员工侧小程序</span>
            <strong>张晓丽 · 健康顾问</strong>
          </div>
          <em>{{ staffScreens[staffTab].badge }}</em>
        </div>
        <div class="phone-shell">
          <div class="status-bar">
            <span>9:41</span>
            <span>员工工作台</span>
            <span>•••</span>
          </div>
          <component :is="staffScreens[staffTab].component" />
          <nav class="tabbar">
            <button v-for="(screen, key) in staffScreens" :key="key" :class="{ active: staffTab === key }" @click="staffTab = key">
              <span>{{ screen.icon }}</span>
              {{ screen.title }}
            </button>
          </nav>
        </div>
      </article>
    </section>
  </main>
</template>

<script setup lang="ts">
import { computed, defineComponent, h, ref } from 'vue'

type ClientTab = 'home' | 'profile' | 'report' | 'booking' | 'mine'
type StaffTab = 'workbench' | 'lead' | 'review' | 'service' | 'followup'

interface FlowStep {
  title: string
  owner: string
  desc: string
  handoff: string
  handoffDesc: string
  tags: string[]
}

interface ScreenMeta {
  title: string
  icon: string
  badge: string
  component: ReturnType<typeof defineComponent>
}

const currentStep = ref(0)
const clientTab = ref<ClientTab>('home')
const staffTab = ref<StaffTab>('workbench')

const flowSteps: FlowStep[] = [
  {
    title: '扫码获客',
    owner: '员工侧',
    desc: '员工、医院合作点或门店活动二维码带入来源信息，客户进入小程序后先看到授权和服务边界。',
    handoff: '来源归因写入客户线索',
    handoffDesc: '后台记录二维码、渠道、门店、员工和活动来源，后续用于客户归属、转化分析和提成计算。',
    tags: ['员工二维码', '活动二维码', '渠道归因'],
  },
  {
    title: '授权建档',
    owner: '客户侧',
    desc: '客户完成手机号授权、隐私授权和基础资料填写，健康信息只在授权范围内使用。',
    handoff: '客户档案进入后台',
    handoffDesc: '客户中心生成档案、授权记录和时间轴，敏感字段默认脱敏显示。',
    tags: ['手机号授权', '隐私协议', '客户档案'],
  },
  {
    title: '健康评估',
    owner: '客户侧',
    desc: '客户填写母婴和经络调理相关问卷，系统形成健康状态评估记录、评分和风险提示。',
    handoff: '评估记录触发报告任务',
    handoffDesc: '后台根据评估模板、评分规则和风险规则生成 AI 报告任务。',
    tags: ['问卷评估', '风险提示', '复评计划'],
  },
  {
    title: '报告审核',
    owner: '专业人员',
    desc: 'AI生成健康状态分析报告草稿，专业审核人员审核后发布。必要时可由合作医生或专业人员补充风险提示。',
    handoff: '审核通过后发布客户侧',
    handoffDesc: 'AI内容保存版本，敏感词检测和人工审核通过后才进入客户小程序。',
    tags: ['AI草稿', '人工审核', '报告版本'],
  },
  {
    title: '报告解读',
    owner: '员工侧',
    desc: '员工侧生成报告解读任务，顾问联系客户解释健康状态分析、生活方式建议和服务建议。',
    handoff: '顾问确认客户意向',
    handoffDesc: '解读记录进入客户时间轴，并可转为服务预约或复评计划。',
    tags: ['解读任务', '顾问跟进', '服务建议'],
  },
  {
    title: '预约支付',
    owner: '客户侧',
    desc: '客户选择门店、服务项目、调理师和时间；可展示套餐、优惠券和储值权益。',
    handoff: '预约进入员工工作台',
    handoffDesc: '预约排班校验门店、人员和房间资源，订单付款后生成套餐账户。',
    tags: ['预约排班', '套餐权益', '订单支付'],
  },
  {
    title: '到店服务',
    owner: '员工侧',
    desc: '客户到店签到，调理师开始服务、填写服务记录、上传服务前后信息并提交客户确认。',
    handoff: '服务记录等待核销',
    handoffDesc: '服务结束后进入套餐核销流程，所有重要状态变化写入日志。',
    tags: ['签到', '服务记录', '客户确认'],
  },
  {
    title: '核销回访',
    owner: '双端协同',
    desc: '员工侧核销套餐权益，客户侧查看余额和服务记录；系统触发服务后回访、复评计划和会员运营。',
    handoff: '闭环进入复购和转介绍',
    handoffDesc: '核销收入、提成、渠道分成和回访任务分别进入后台对应模块。',
    tags: ['套餐核销', '服务后回访', '会员复购'],
  },
]

const activeStep = computed(() => flowSteps[currentStep.value])

const customer = {
  name: '李女士',
  phone: '138****5678',
  stage: '产后恢复期',
  score: 82,
  risk: '低风险',
  packageBalance: '8次',
  amountBalance: '¥4,800',
  appointment: '明天 10:30 · 滨江旗舰店',
}

const integrationPoints = [
  { step: 0, title: '二维码来源', text: '员工码、活动码、医院合作点和门店码统一归因。' },
  { step: 1, title: '隐私授权', text: '客户授权后才建立健康档案和评估记录。' },
  { step: 3, title: '报告审核', text: 'AI报告草稿必须人工审核后才能发布。' },
  { step: 5, title: '预约订单', text: '支付后生成套餐账户，收款不等于核销收入。' },
  { step: 7, title: '核销结算', text: '服务完成后确认核销收入，并触发回访和复评。' },
]

const SectionTitle = (title: string, sub: string) => h('div', { class: 'mini-section-title' }, [h('strong', title), h('span', sub)])

const ClientHome = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      h('section', { class: 'client-hero' }, [
        h('span', '早上好，' + customer.name),
        h('h2', '健康状态评分 ' + customer.score),
        h('p', '有 1 份健康报告待查看，明天有一次服务预约。'),
      ]),
      h('section', { class: 'quick-grid' }, [
        h('div', [h('strong', customer.risk), h('span', '当前风险')]),
        h('div', [h('strong', customer.packageBalance), h('span', '套餐剩余')]),
        h('div', [h('strong', customer.amountBalance), h('span', '未核销余额')]),
      ]),
      SectionTitle('今日待办', '客户侧关键动作'),
      h('div', { class: 'todo-card' }, [
        h('b', '报告解读预约'),
        h('span', '张晓丽顾问将在 16:30 联系你，说明健康状态分析和服务建议。'),
        h('button', '查看报告'),
      ]),
      SectionTitle('推荐服务', '基于评估结果和人工审核建议'),
      h('div', { class: 'service-list' }, [
        h('p', [h('strong', '产后肩颈舒缓'), h('span', '45分钟 · 可用套餐权益')]),
        h('p', [h('strong', '骨盆稳定调理'), h('span', '60分钟 · 需专业人员确认')]),
      ]),
    ])
  },
})

const ClientProfile = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      SectionTitle('授权与健康档案', '只展示客户授权范围内的信息'),
      h('section', { class: 'profile-card' }, [
        h('div', { class: 'avatar' }, '李'),
        h('div', [h('h2', customer.name), h('p', customer.phone + ' · ' + customer.stage)]),
        h('em', '已授权'),
      ]),
      h('div', { class: 'file-grid' }, [
        ['睡眠', '6.5小时', '轻度不足'],
        ['饮食', '规律', '需补充饮水'],
        ['疲劳', '中等', '注意休息'],
        ['肩颈', '紧张', '建议拉伸'],
        ['腰背', '酸胀', '服务前确认'],
        ['哺乳', '是', '注意事项已记录'],
      ].map(([a, b, c]) => h('div', [h('span', a), h('strong', b), h('small', c)])),
      ),
      SectionTitle('健康评估进度', '产后阶段评估'),
      h('div', { class: 'progress-card' }, [
        h('div', [h('span', '基础问卷'), h('strong', '已完成')]),
        h('div', [h('span', '风险触发'), h('strong', '无高风险')]),
        h('div', [h('span', '复评计划'), h('strong', '14天后')]),
      ]),
    ])
  },
})

const ClientReport = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      SectionTitle('健康状态分析报告', '已通过人工审核'),
      h('section', { class: 'report-card' }, [
        h('div', { class: 'score-ring' }, [h('strong', String(customer.score)), h('span', '综合评分')]),
        h('div', [h('h2', '产后恢复阶段关注'), h('p', '睡眠恢复、肩颈紧张和腰背酸胀是本阶段重点关注项。')]),
      ]),
      h('div', { class: 'report-sections' }, [
        h('p', [h('strong', '生活方式建议'), h('span', '保持规律休息，增加温和拉伸，避免长时间低头。')]),
        h('p', [h('strong', '调理建议'), h('span', '可优先安排肩颈舒缓与骨盆稳定相关服务，服务前由调理师再次确认。')]),
        h('p', [h('strong', '风险提示'), h('span', '如出现明显不适或异常情况，建议咨询专业医疗机构。')]),
      ]),
      h('button', { class: 'wide-button' }, '预约报告解读'),
    ])
  },
})

const ClientBooking = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      SectionTitle('预约服务', '选择门店、项目、时间和调理师'),
      h('div', { class: 'booking-card' }, [
        h('strong', '产后肩颈舒缓'),
        h('span', '滨江旗舰店 · 明天 10:30'),
        h('small', '调理师：陈婷婷 · 房间：舒缓室 2'),
      ]),
      h('div', { class: 'booking-options' }, [
        h('button', '更换门店'),
        h('button', '更换时间'),
        h('button', '使用套餐'),
      ]),
      SectionTitle('到店后流程', '客户可见的服务状态'),
      h('div', { class: 'status-steps' }, [
        h('p', [h('b'), h('span', '预约已确认')]),
        h('p', [h('b'), h('span', '到店签到')]),
        h('p', [h('b'), h('span', '服务完成后确认')]),
        h('p', [h('b'), h('span', '查看核销与回访')]),
      ]),
    ])
  },
})

const ClientMine = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      SectionTitle('我的账户', '套餐、权益、订单和转介绍'),
      h('div', { class: 'account-card' }, [
        h('div', [h('span', '套餐账户'), h('strong', '产后恢复 20 次卡')]),
        h('div', [h('span', '剩余次数'), h('strong', customer.packageBalance)]),
        h('div', [h('span', '未核销余额'), h('strong', customer.amountBalance)]),
      ]),
      h('div', { class: 'menu-list' }, [
        '订单与支付',
        '服务记录',
        '优惠券与积分',
        '家庭账户',
        '转介绍奖励',
        '隐私授权记录',
      ].map((item) => h('button', item)),
      ),
    ])
  },
})

const StaffWorkbench = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      h('section', { class: 'staff-hero' }, [
        h('span', '今日工作台'),
        h('h2', '待办 18 项'),
        h('p', '预约确认 6 · 报告解读 4 · 风险回访 2 · 服务记录 6'),
      ]),
      h('div', { class: 'quick-grid' }, [
        h('div', [h('strong', '6'), h('span', '今日预约')]),
        h('div', [h('strong', '4'), h('span', '待解读报告')]),
        h('div', [h('strong', '2'), h('span', '风险客户')]),
      ]),
      SectionTitle('优先处理', '按风险和预约时间排序'),
      h('div', { class: 'task-card warn' }, [h('strong', '李女士报告解读'), h('span', '产后阶段评估报告已发布，16:30 联系客户。')]),
      h('div', { class: 'task-card' }, [h('strong', '陈女士到店确认'), h('span', '10:30 肩颈舒缓服务，需提前确认套餐权益。')]),
    ])
  },
})

const StaffLead = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      SectionTitle('扫码获客', '员工二维码和活动二维码'),
      h('section', { class: 'qr-card' }, [
        h('div', { class: 'fake-qr' }, [h('i'), h('i'), h('i'), h('i')]),
        h('div', [h('h2', '张晓丽专属二维码'), h('p', '扫码后自动记录员工来源、门店和活动。'), h('button', '分享二维码')]),
      ]),
      h('div', { class: 'lead-list' }, [
        h('p', [h('strong', '王女士'), h('span', '已授权 · 待首次评估')]),
        h('p', [h('strong', '李女士'), h('span', '已评估 · 报告待解读')]),
        h('p', [h('strong', '周女士'), h('span', '高风险提示 · 需人工确认')]),
      ]),
    ])
  },
})

const StaffReview = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      SectionTitle('报告审核与解读', 'AI草稿进入人工审核'),
      h('section', { class: 'review-card' }, [
        h('span', '报告状态'),
        h('strong', '已审核通过'),
        h('p', '专业审核人员已确认敏感表达和风险提示，报告可发布给客户。'),
      ]),
      h('div', { class: 'review-chain' }, [
        h('p', [h('b', '1'), h('span', 'AI生成健康状态分析草稿')]),
        h('p', [h('b', '2'), h('span', '敏感词与风险检测')]),
        h('p', [h('b', '3'), h('span', '专业审核人员审核')]),
        h('p', [h('b', '4'), h('span', '顾问执行报告解读任务')]),
      ]),
      h('button', { class: 'wide-button' }, '记录解读结果'),
    ])
  },
})

const StaffService = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      SectionTitle('服务执行', '签到、服务记录、核销'),
      h('section', { class: 'service-run' }, [
        h('h2', customer.appointment),
        h('p', '项目：产后肩颈舒缓 · 套餐可核销 1 次'),
        h('div', [h('button', '客户签到'), h('button', '开始服务'), h('button', '提交记录')]),
      ]),
      h('div', { class: 'writeoff-card' }, [
        h('strong', '本次核销'),
        h('span', '次数 1 次 · 金额 ¥600'),
        h('small', '核销后剩余 7 次，未核销余额 ¥4,200'),
      ]),
      h('button', { class: 'wide-button' }, '确认核销'),
    ])
  },
})

const StaffFollowup = defineComponent({
  setup() {
    return () => h('div', { class: 'mini-page' }, [
      SectionTitle('回访与复评', '服务后闭环'),
      h('div', { class: 'follow-list' }, [
        h('p', [h('strong', '服务后24小时回访'), h('span', '询问服务感受，记录客户反馈。')]),
        h('p', [h('strong', '14天复评提醒'), h('span', '复评结果回流到健康报告和服务建议。')]),
        h('p', [h('strong', '会员运营'), h('span', '根据客户分层进入复购或转介绍任务。')]),
      ]),
      h('button', { class: 'wide-button' }, '创建回访记录'),
    ])
  },
})

const clientScreens: Record<ClientTab, ScreenMeta> = {
  home: { title: '首页', icon: '⌂', badge: '客户触达', component: ClientHome },
  profile: { title: '档案', icon: '□', badge: '授权建档', component: ClientProfile },
  report: { title: '报告', icon: '◇', badge: '已审核', component: ClientReport },
  booking: { title: '预约', icon: '+', badge: '待到店', component: ClientBooking },
  mine: { title: '我的', icon: '●', badge: '会员权益', component: ClientMine },
}

const staffScreens: Record<StaffTab, ScreenMeta> = {
  workbench: { title: '工作台', icon: '⌂', badge: '今日待办', component: StaffWorkbench },
  lead: { title: '获客', icon: '□', badge: '二维码', component: StaffLead },
  review: { title: '报告', icon: '◇', badge: '审核解读', component: StaffReview },
  service: { title: '服务', icon: '+', badge: '核销', component: StaffService },
  followup: { title: '回访', icon: '●', badge: '复评', component: StaffFollowup },
}

const advanceFlow = () => {
  currentStep.value = currentStep.value >= flowSteps.length - 1 ? 0 : currentStep.value + 1
  if (currentStep.value <= 1) {
    clientTab.value = 'profile'
    staffTab.value = 'lead'
  } else if (currentStep.value <= 3) {
    clientTab.value = 'report'
    staffTab.value = 'review'
  } else if (currentStep.value <= 5) {
    clientTab.value = 'booking'
    staffTab.value = 'workbench'
  } else if (currentStep.value === 6) {
    clientTab.value = 'booking'
    staffTab.value = 'service'
  } else {
    clientTab.value = 'mine'
    staffTab.value = 'followup'
  }
}

const restartFlow = () => {
  currentStep.value = 0
  clientTab.value = 'home'
  staffTab.value = 'workbench'
}
</script>
