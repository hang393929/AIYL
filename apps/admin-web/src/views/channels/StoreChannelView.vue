<template>
  <section class="store-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">渠道管理 / 门店渠道</p>
        <h1>门店渠道经营</h1>
        <p>管理门店自有获客渠道：自然到店、门店二维码、社区活动、老客转介绍、周边异业合作和跨店协同。重点看客户授权、首次评估、到店服务、核销收入与客户归属。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开门店渠道规则')">渠道规则</el-button>
        <el-button @click="notice('已导出门店渠道数据')">导出</el-button>
        <el-button type="primary" @click="dialogVisible = true">新增门店渠道</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input v-model="keyword" placeholder="搜索门店 / 渠道 / 负责人 / 活动" clearable />
      <el-select v-model="storeFilter" placeholder="所属门店" clearable>
        <el-option label="滨江旗舰店" value="滨江旗舰店" />
        <el-option label="上海静安店" value="上海静安店" />
        <el-option label="南京河西店" value="南京河西店" />
      </el-select>
      <el-select v-model="typeFilter" placeholder="渠道类型" clearable>
        <el-option label="自然到店" value="自然到店" />
        <el-option label="门店二维码" value="门店二维码" />
        <el-option label="社区活动" value="社区活动" />
        <el-option label="异业合作" value="异业合作" />
        <el-option label="跨店协同" value="跨店协同" />
      </el-select>
      <el-select placeholder="经营状态" clearable>
        <el-option label="增长中" value="growth" />
        <el-option label="稳定" value="stable" />
        <el-option label="待优化" value="optimize" />
        <el-option label="暂停" value="paused" />
      </el-select>
      <el-button type="primary" @click="notice('已查询门店渠道')">查询</el-button>
      <el-button @click="resetFilters">重置</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <section class="store-board">
      <div class="card-title">
        <div>
          <strong>门店渠道作战图</strong>
          <span>按门店看渠道贡献、客户质量、核销收入和待处理事项</span>
        </div>
        <el-radio-group v-model="period" size="small">
          <el-radio-button label="本月" value="本月" />
          <el-radio-button label="近90天" value="近90天" />
        </el-radio-group>
      </div>

      <div class="store-cards">
        <article v-for="store in stores" :key="store.name" :class="{ active: selected.store === store.name }" @click="selectStore(store.name)">
          <div class="store-head">
            <b>{{ store.shortName }}</b>
            <div>
              <strong>{{ store.name }}</strong>
              <span>{{ store.region }} · {{ store.manager }}</span>
            </div>
          </div>
          <div class="store-metrics">
            <p><span>渠道客户</span><strong>{{ store.customers }}</strong></p>
            <p><span>首单转化</span><strong>{{ store.conversion }}</strong></p>
            <p><span>核销收入</span><strong>{{ store.writeoffIncome }}</strong></p>
          </div>
          <div class="store-bar"><i :style="{ width: store.score }"></i></div>
          <small>{{ store.note }}</small>
        </article>
      </div>
    </section>

    <div class="main-layout">
      <main class="channel-card">
        <div class="card-title">
          <div>
            <strong>门店渠道池</strong>
            <span>按获客质量、到店转化、复购潜力和归属清晰度排序</span>
          </div>
          <div class="view-tabs">
            <button class="active">全部</button>
            <button>增长中</button>
            <button>待优化</button>
            <button>跨店协同</button>
          </div>
        </div>

        <div class="batch-bar">
          <label><input type="checkbox" /> 已选 0 项</label>
          <button @click="notice('已批量分配负责人')">分配负责人</button>
          <button @click="notice('已创建活动复盘')">活动复盘</button>
          <button @click="notice('已生成客户归属核对')">归属核对</button>
          <span>跨店客户归属、核销收入和提成归因需保留操作日志。</span>
        </div>

        <div class="channel-list">
          <article
            v-for="channel in filteredChannels"
            :key="channel.no"
            :class="{ active: selected.no === channel.no }"
            @click="selected = channel"
          >
            <div class="channel-head">
              <div class="channel-icon" :class="channel.tone">{{ channel.shortName }}</div>
              <div>
                <span>{{ channel.no }} · {{ channel.store }} · {{ channel.type }}</span>
                <h2>{{ channel.name }}</h2>
                <p>{{ channel.owner }} · {{ channel.scene }}</p>
              </div>
              <el-tag :type="channel.statusType">{{ channel.status }}</el-tag>
            </div>

            <div class="metrics-grid">
              <div>
                <span>留资客户</span>
                <strong>{{ channel.leads }}</strong>
                <small>{{ channel.authText }}</small>
              </div>
              <div>
                <span>首次评估</span>
                <strong>{{ channel.assessment }}</strong>
                <small>{{ channel.assessmentRate }}</small>
              </div>
              <div>
                <span>到店服务</span>
                <strong>{{ channel.arrival }}</strong>
                <small>{{ channel.arrivalRate }}</small>
              </div>
              <div>
                <span>实收 / 核销</span>
                <strong>{{ channel.receipts }}</strong>
                <small>{{ channel.writeoff }}</small>
              </div>
              <div>
                <span>归属状态</span>
                <strong>{{ channel.ownership }}</strong>
                <small :class="{ warn: channel.issueCount > 0 }">{{ channel.issueText }}</small>
              </div>
            </div>

            <div class="tag-row">
              <span v-for="tag in channel.tags" :key="tag">{{ tag }}</span>
            </div>
          </article>
        </div>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前门店渠道</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.store }} · {{ selected.owner }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="focus-metrics">
            <div><strong>{{ selected.arrivalRate }}</strong><span>到店转化</span></div>
            <div><strong>{{ selected.writeoff }}</strong><span>核销收入</span></div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>渠道闭环</strong>
            <span>从获客到核销</span>
          </div>
          <div class="funnel-list">
            <p v-for="step in selected.funnel" :key="step.label">
              <span>{{ step.label }}</span>
              <strong>{{ step.value }}</strong>
              <i><b :style="{ width: step.percent }"></b></i>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>经营策略</strong>
            <span>门店动作</span>
          </div>
          <div class="strategy-list">
            <p v-for="item in selected.strategies" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>归属与协同</strong>
            <span>数据边界</span>
          </div>
          <div class="info-list">
            <p v-for="row in selected.ownershipRows" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>最近动态</strong>
            <span>过程留痕</span>
          </div>
          <div class="timeline">
            <p v-for="step in selected.timeline" :key="step.time" :class="{ done: step.done, warn: step.warn }">
              <b></b>
              <span><strong>{{ step.time }}</strong><small>{{ step.text }}</small></span>
            </p>
          </div>
        </section>

        <section class="detail-card action-card">
          <button class="primary" @click="notice('已打开渠道详情')">渠道详情</button>
          <button @click="notice('已打开客户名单')">客户名单</button>
          <button @click="notice('已创建运营任务')">运营任务</button>
          <button @click="notice('已打开归属核对')">归属核对</button>
        </section>
      </aside>
    </div>

    <el-dialog v-model="dialogVisible" title="新增门店渠道" width="660px">
      <el-form label-position="top">
        <div class="form-grid">
          <el-form-item label="所属门店">
            <el-select placeholder="请选择门店">
              <el-option label="滨江旗舰店" value="binjiang" />
              <el-option label="上海静安店" value="shanghai" />
              <el-option label="南京河西店" value="nanjing" />
            </el-select>
          </el-form-item>
          <el-form-item label="渠道名称"><el-input placeholder="请输入渠道名称" /></el-form-item>
          <el-form-item label="渠道类型">
            <el-select placeholder="请选择类型">
              <el-option label="自然到店" value="walkin" />
              <el-option label="社区活动" value="community" />
              <el-option label="异业合作" value="partner" />
              <el-option label="跨店协同" value="cross" />
            </el-select>
          </el-form-item>
          <el-form-item label="负责人"><el-select placeholder="请选择负责人"><el-option label="李佳" value="li" /><el-option label="张晓丽" value="zhang" /></el-select></el-form-item>
          <el-form-item label="开始日期"><el-date-picker type="date" placeholder="开始日期" /></el-form-item>
          <el-form-item label="客户归属规则"><el-select placeholder="请选择"><el-option label="当前门店归属" value="store" /><el-option label="首次建档门店" value="profile" /><el-option label="人工审核归属" value="manual" /></el-select></el-form-item>
        </div>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="saveChannel">保存渠道</el-button>
      </template>
    </el-dialog>
  </section>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface StoreChannel {
  no: string
  store: string
  name: string
  shortName: string
  type: string
  tone: string
  owner: string
  scene: string
  status: string
  statusType: TagType
  leads: string
  authText: string
  assessment: string
  assessmentRate: string
  arrival: string
  arrivalRate: string
  receipts: string
  writeoff: string
  ownership: string
  issueText: string
  issueCount: number
  tags: string[]
  funnel: Array<{ label: string; value: string; percent: string }>
  strategies: Array<{ title: string; text: string; warn?: boolean }>
  ownershipRows: Array<{ label: string; value: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const keyword = ref('')
const storeFilter = ref('')
const typeFilter = ref('')
const period = ref('本月')
const dialogVisible = ref(false)

const summary = [
  { label: '门店渠道', value: '42个', hint: '增长中 16 · 待优化 8', tone: 'blue' },
  { label: '授权客户', value: '1,086人', hint: '本月门店自有渠道', tone: 'green' },
  { label: '首单实收', value: '¥628,400', hint: '门店渠道首笔有效收款', tone: 'purple' },
  { label: '核销收入', value: '¥286,900', hint: '已完成服务后确认', tone: 'orange' },
]

const stores = [
  { name: '滨江旗舰店', shortName: '滨江', region: '华东一区', manager: '店长 张伟', customers: '486', conversion: '52.8%', writeoffIncome: '¥126,800', score: '86%', note: '社区活动和自然到店贡献稳定' },
  { name: '上海静安店', shortName: '静安', region: '华东二区', manager: '店长 周敏', customers: '328', conversion: '46.2%', writeoffIncome: '¥94,600', score: '74%', note: '老客转介绍表现突出' },
  { name: '南京河西店', shortName: '河西', region: '华东二区', manager: '店长 李佳', customers: '272', conversion: '39.8%', writeoffIncome: '¥65,500', score: '62%', note: '异业合作需提升首次评估到达率' },
]

const channels: StoreChannel[] = [
  {
    no: 'SC202606240001',
    store: '滨江旗舰店',
    name: '滨江门店自然到店',
    shortName: '到',
    type: '自然到店',
    tone: 'green',
    owner: '李佳',
    scene: '门店咨询台与前台登记',
    status: '增长中',
    statusType: 'success',
    leads: '218人',
    authText: '授权 196 人',
    assessment: '168人',
    assessmentRate: '完成率 85.7%',
    arrival: '118人',
    arrivalRate: '70.2%',
    receipts: '¥186,800',
    writeoff: '¥82,400',
    ownership: '清晰',
    issueText: '无待核对',
    issueCount: 0,
    tags: ['门店咨询', '高转化', '归属清晰'],
    funnel: [
      { label: '门店留资', value: '218', percent: '100%' },
      { label: '完成授权', value: '196', percent: '90%' },
      { label: '首次评估', value: '168', percent: '77%' },
      { label: '到店服务', value: '118', percent: '54%' },
    ],
    strategies: [
      { title: '保持前台承接', text: '继续使用前台咨询登记和顾问即时分配。' },
      { title: '提升复购承接', text: '服务完成后自动生成7天回访与复评提醒。' },
    ],
    ownershipRows: [
      { label: '归属门店', value: '滨江旗舰店' },
      { label: '客户归属规则', value: '首次建档门店' },
      { label: '提成归因', value: '前台接待 + 归属顾问' },
      { label: '数据权限', value: '门店负责人可见' },
    ],
    timeline: [
      { time: '今天 10:20', text: '新增自然到店客户 12 人。', done: true },
      { time: '昨天 16:30', text: '完成服务后回访任务 18 条。', done: true },
      { time: '06-20', text: '门店渠道周报已生成。', done: true },
    ],
  },
  {
    no: 'SC202606240002',
    store: '滨江旗舰店',
    name: '滨江妈妈课堂社区活动',
    shortName: '活',
    type: '社区活动',
    tone: 'blue',
    owner: '张晓丽',
    scene: '社区母婴课堂与活动报名',
    status: '增长中',
    statusType: 'success',
    leads: '156人',
    authText: '授权 132 人',
    assessment: '98人',
    assessmentRate: '完成率 74.2%',
    arrival: '62人',
    arrivalRate: '63.3%',
    receipts: '¥112,600',
    writeoff: '¥46,800',
    ownership: '清晰',
    issueText: '活动复盘待完成',
    issueCount: 1,
    tags: ['社区活动', '妈妈课堂', '内容触达'],
    funnel: [
      { label: '活动报名', value: '156', percent: '100%' },
      { label: '完成授权', value: '132', percent: '85%' },
      { label: '首次评估', value: '98', percent: '63%' },
      { label: '到店服务', value: '62', percent: '40%' },
    ],
    strategies: [
      { title: '活动后24小时跟进', text: '活动客户需在24小时内完成首次评估邀约。' },
      { title: '内容合规复核', text: '社区宣教内容只使用生活方式建议和服务说明。' },
      { title: '活动复盘', text: '待完成本周活动转化复盘。', warn: true },
    ],
    ownershipRows: [
      { label: '归属门店', value: '滨江旗舰店' },
      { label: '活动负责人', value: '张晓丽' },
      { label: '客户归属规则', value: '活动报名门店优先' },
      { label: '跨店协同', value: '无' },
    ],
    timeline: [
      { time: '今天 09:00', text: '活动报名客户导入 28 人。', done: true },
      { time: '昨天 18:20', text: '还有 6 人未完成首次评估邀约。', warn: true },
      { time: '06-21', text: '完成社区妈妈课堂活动。', done: true },
    ],
  },
  {
    no: 'SC202606240003',
    store: '上海静安店',
    name: '静安老客转介绍',
    shortName: '荐',
    type: '门店二维码',
    tone: 'purple',
    owner: '周敏',
    scene: '老客分享门店专属二维码',
    status: '稳定',
    statusType: 'info',
    leads: '126人',
    authText: '授权 116 人',
    assessment: '86人',
    assessmentRate: '完成率 74.1%',
    arrival: '49人',
    arrivalRate: '57.0%',
    receipts: '¥98,200',
    writeoff: '¥38,600',
    ownership: '需核对',
    issueText: '3笔推荐关系待确认',
    issueCount: 3,
    tags: ['老带新', '门店码', '奖励待审'],
    funnel: [
      { label: '扫码留资', value: '126', percent: '100%' },
      { label: '完成授权', value: '116', percent: '92%' },
      { label: '首次评估', value: '86', percent: '68%' },
      { label: '到店服务', value: '49', percent: '39%' },
    ],
    strategies: [
      { title: '推荐关系核对', text: '3笔推荐关系需确认来源，避免重复奖励。', warn: true },
      { title: '奖励审核', text: '首单有效收款后发放推荐权益。' },
      { title: '复购承接', text: '推荐客户服务完成后进入新客激活分层。' },
    ],
    ownershipRows: [
      { label: '归属门店', value: '上海静安店' },
      { label: '推荐奖励', value: '首单有效收款后' },
      { label: '待核对关系', value: '3笔' },
      { label: '数据权限', value: '门店负责人 + 渠道运营' },
    ],
    timeline: [
      { time: '今天 13:10', text: '新增2笔推荐关系待审核。', warn: true },
      { time: '昨天 15:30', text: '完成推荐客户首次评估 11 人。', done: true },
      { time: '06-18', text: '发放推荐权益 18 笔。', done: true },
    ],
  },
  {
    no: 'SC202606240004',
    store: '南京河西店',
    name: '河西月子餐品牌异业合作',
    shortName: '异',
    type: '异业合作',
    tone: 'orange',
    owner: '陈婷婷',
    scene: '周边母婴品牌联合活动',
    status: '待优化',
    statusType: 'warning',
    leads: '88人',
    authText: '授权 62 人',
    assessment: '38人',
    assessmentRate: '完成率 61.3%',
    arrival: '14人',
    arrivalRate: '36.8%',
    receipts: '¥36,800',
    writeoff: '¥12,600',
    ownership: '需审核',
    issueText: '跨店客户 6 人',
    issueCount: 6,
    tags: ['异业合作', '跨店协同', '到店偏低'],
    funnel: [
      { label: '联合活动留资', value: '88', percent: '100%' },
      { label: '完成授权', value: '62', percent: '70%' },
      { label: '首次评估', value: '38', percent: '43%' },
      { label: '到店服务', value: '14', percent: '16%' },
    ],
    strategies: [
      { title: '优化客户承接', text: '授权后2小时内完成顾问首次联系。', warn: true },
      { title: '跨店归属审核', text: '6名客户常住地址与登记门店不一致，需人工确认。', warn: true },
      { title: '活动合作复盘', text: '复盘活动人群匹配度和首次评估到达率。' },
    ],
    ownershipRows: [
      { label: '归属门店', value: '南京河西店' },
      { label: '合作方', value: '月子餐品牌' },
      { label: '跨店客户', value: '6人待审核' },
      { label: '结算方式', value: '有效客户固定权益' },
    ],
    timeline: [
      { time: '今天 11:40', text: '生成跨店归属核对任务。', warn: true },
      { time: '昨天 17:00', text: '首次评估到达率低于预期。', warn: true },
      { time: '06-19', text: '完成联合活动第一场。', done: true },
    ],
  },
]

const selected = ref(channels[0])

const filteredChannels = computed(() => channels.filter((item) => {
  const text = `${item.store}${item.name}${item.owner}${item.type}`
  const matchesKeyword = !keyword.value || text.includes(keyword.value)
  const matchesStore = !storeFilter.value || item.store === storeFilter.value
  const matchesType = !typeFilter.value || item.type === typeFilter.value
  return matchesKeyword && matchesStore && matchesType
}))

const notice = (message: string) => ElMessage.success(message)

const selectStore = (store: string) => {
  const target = channels.find((item) => item.store === store)
  if (target) selected.value = target
}

const resetFilters = () => {
  keyword.value = ''
  storeFilter.value = ''
  typeFilter.value = ''
  notice('筛选条件已重置')
}

const saveChannel = () => {
  dialogVisible.value = false
  notice('门店渠道已保存，后续可配置二维码与归属规则')
}
</script>

<style scoped lang="scss">
.store-page { min-width: 1280px; color: #172338; }
.page-hero { display: flex; justify-content: space-between; gap: 28px; padding: 30px 32px; border: 1px solid #dfe9e7; border-radius: 22px; background: radial-gradient(circle at 90% 0, rgba(31,167,123,.16), transparent 31%), linear-gradient(135deg, #f0faf7, #fff 60%, #f4f8ff); box-shadow: 0 18px 46px rgba(33,52,70,.08); }
.eyebrow { margin: 0 0 8px; color: #15956d; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 0 0 12px; font-size: 32px; }
.page-hero p:last-child { max-width: 860px; margin: 0; color: #667586; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; white-space: nowrap; }
.toolbar { display: grid; grid-template-columns: 1.5fr repeat(3, .86fr) auto auto; gap: 12px; margin: 18px 0; padding: 18px; border: 1px solid #edf1f5; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26,42,68,.05); }
.summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 18px; }
.summary-grid article { padding: 20px; border: 1px solid #edf1f4; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26,42,68,.05); }
.summary-grid span, .summary-grid small { display: block; color: #7b8794; } .summary-grid strong { display: block; margin: 10px 0 6px; font-size: 28px; }
.summary-grid .blue strong { color: #2563eb; } .summary-grid .green strong { color: #15956d; } .summary-grid .purple strong { color: #7c3aed; } .summary-grid .orange strong { color: #e98b13; }
.store-board, .channel-card, .detail-card { border: 1px solid #edf1f5; border-radius: 20px; background: #fff; box-shadow: 0 16px 40px rgba(26,42,68,.06); }
.store-board { margin-bottom: 18px; padding: 22px; }
.card-title, .panel-title, .focus-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; }
.card-title strong, .panel-title strong { display: block; font-size: 18px; }
.card-title span, .panel-title span, .focus-head span { display: block; margin-top: 6px; color: #7b8794; font-size: 13px; }
.store-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 18px; }
.store-cards article { padding: 18px; border: 1px solid #edf1f3; border-radius: 17px; background: #f8fbfa; cursor: pointer; transition: .2s ease; }
.store-cards article:hover, .store-cards article.active { border-color: rgba(21,149,109,.38); background: #fff; box-shadow: 0 16px 32px rgba(41,54,70,.08); transform: translateY(-1px); }
.store-head { display: flex; gap: 12px; align-items: center; }
.store-head b { display: grid; place-items: center; width: 48px; height: 48px; border-radius: 15px; color: #fff; background: linear-gradient(135deg,#157e61,#45c79b); }
.store-head strong, .store-head span { display: block; } .store-head span { margin-top: 4px; color: #7b8794; font-size: 12px; }
.store-metrics { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin: 16px 0; }
.store-metrics p { margin: 0; padding: 10px; border-radius: 12px; background: #f2f7f6; } .store-metrics span, .store-metrics strong { display: block; } .store-metrics span { color: #87939f; font-size: 11px; } .store-metrics strong { margin-top: 4px; }
.store-bar { height: 7px; border-radius: 999px; background: #edf2f1; overflow: hidden; } .store-bar i { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg,#20a77d,#5acdb0); }
.store-cards small { display: block; margin-top: 10px; color: #71808d; }
.main-layout { display: grid; grid-template-columns: minmax(0, 1fr) 370px; gap: 18px; align-items: start; }
.channel-card, .detail-card { padding: 20px; }
.view-tabs { display: flex; gap: 6px; padding: 4px; border-radius: 999px; background: #f3f6f7; }
.view-tabs button { padding: 7px 12px; border: 0; border-radius: 999px; color: #71808d; background: transparent; cursor: pointer; }
.view-tabs .active { color: #117c5d; background: #fff; box-shadow: 0 6px 16px rgba(31,45,43,.08); }
.batch-bar { display: flex; align-items: center; gap: 9px; margin-top: 18px; padding: 12px 14px; border-radius: 14px; background: #f7f9fa; }
.batch-bar label { font-weight: 700; } .batch-bar button { padding: 7px 10px; border: 1px solid #dce5e5; border-radius: 9px; background: #fff; cursor: pointer; }
.batch-bar span { margin-left: auto; color: #83909c; font-size: 12px; }
.channel-list { display: grid; gap: 14px; margin-top: 16px; }
.channel-list article { padding: 18px; border: 1px solid #eaf0f1; border-radius: 18px; background: #fbfcfd; cursor: pointer; transition: .2s ease; }
.channel-list article:hover, .channel-list article.active { border-color: rgba(21,149,109,.38); background: #fff; box-shadow: 0 17px 34px rgba(41,54,70,.08); transform: translateY(-1px); }
.channel-head { display: grid; grid-template-columns: 52px 1fr auto; gap: 12px; align-items: center; }
.channel-icon { display: grid; place-items: center; width: 50px; height: 50px; border-radius: 16px; color: #fff; font-weight: 800; }
.channel-icon.green { background: linear-gradient(135deg,#157e61,#45c79b); } .channel-icon.blue { background: linear-gradient(135deg,#2863d6,#6ca7ff); } .channel-icon.purple { background: linear-gradient(135deg,#7246c8,#af82f2); } .channel-icon.orange { background: linear-gradient(135deg,#e78a12,#f6be55); }
.channel-head span, .channel-head p { color: #83909c; font-size: 12px; } .channel-head h2 { margin: 4px 0; font-size: 18px; } .channel-head p { margin: 0; }
.metrics-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; margin-top: 15px; }
.metrics-grid div { padding: 12px; border-radius: 13px; background: #f5f8f8; }
.metrics-grid span, .metrics-grid strong, .metrics-grid small { display: block; } .metrics-grid span { color: #8995a1; font-size: 11px; } .metrics-grid strong { margin: 5px 0; font-size: 15px; } .metrics-grid small { color: #778591; line-height: 1.35; } .metrics-grid small.warn { color: #d97b08; }
.tag-row { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 14px; } .tag-row span { padding: 5px 9px; border-radius: 999px; color: #147c5e; background: #eaf8f3; font-size: 12px; }
.detail-panel { position: sticky; top: 84px; display: grid; gap: 16px; }
.detail-card.focus { color: #fff; background: linear-gradient(150deg,#173e36,#1f6855 58%,#27866c); }
.focus h2 { margin: 8px 0 4px; font-size: 22px; } .focus p { margin: 0; color: rgba(255,255,255,.7); }
.focus-metrics { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 20px; }
.focus-metrics div { padding: 14px; border-radius: 14px; background: rgba(255,255,255,.1); } .focus-metrics strong, .focus-metrics span { display: block; } .focus-metrics strong { font-size: 22px; } .focus-metrics span { margin-top: 5px; color: rgba(255,255,255,.68); font-size: 12px; }
.funnel-list, .strategy-list, .info-list, .timeline { display: grid; gap: 10px; margin-top: 15px; }
.funnel-list p { display: grid; grid-template-columns: 1fr auto; gap: 7px 12px; margin: 0; } .funnel-list span { color: #73818e; } .funnel-list i { grid-column: 1 / -1; height: 7px; overflow: hidden; border-radius: 999px; background: #edf2f1; } .funnel-list b { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg,#20a77d,#5acdb0); }
.strategy-list p { margin: 0; padding: 12px; border-radius: 13px; background: #f7faf9; } .strategy-list p.warn { background: #fff6ec; } .strategy-list p.warn strong { color: #d97b08; } .strategy-list strong, .strategy-list span { display: block; } .strategy-list span { margin-top: 5px; color: #71808d; line-height: 1.5; }
.info-list p { display: flex; justify-content: space-between; gap: 12px; margin: 0; padding-bottom: 10px; border-bottom: 1px solid #edf1f3; } .info-list span { color: #73818e; }
.timeline p { display: grid; grid-template-columns: 11px 1fr; gap: 10px; margin: 0; } .timeline p > b { width: 9px; height: 9px; margin-top: 6px; border-radius: 50%; background: #cbd5dd; } .timeline .done > b { background: #12a273; } .timeline .warn > b { background: #ef9212; }
.timeline strong, .timeline small { display: block; } .timeline small { margin-top: 3px; color: #6f7d89; line-height: 1.5; }
.action-card { display: grid; grid-template-columns: repeat(2, 1fr); gap: 9px; } .action-card button { padding: 11px 8px; border: 0; border-radius: 11px; color: #53636f; background: #f2f6f5; cursor: pointer; } .action-card button.primary { color: #fff; background: #15956d; }
.form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0 16px; } .form-grid :deep(.el-select) { width: 100%; }
</style>
