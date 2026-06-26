<template>
  <section class="churn-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">会员运营 / 流失预警</p>
        <h1>流失预警</h1>
        <p>综合未到店时长、套餐使用停滞、回访响应、预约取消、权益到期和客户反馈识别流失信号，帮助顾问优先处理可挽回客户，并记录每次干预结果。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开预警规则')">预警规则</el-button>
        <el-button @click="notice('已导出预警名单')">导出名单</el-button>
        <el-button type="primary" @click="notice('已批量创建召回任务')">批量创建任务</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input placeholder="搜索客户姓名 / 手机号 / 客户编号 / 归属顾问" clearable />
      <el-select placeholder="预警等级" clearable>
        <el-option label="紧急挽回" value="urgent" />
        <el-option label="高风险" value="high" />
        <el-option label="中风险" value="medium" />
        <el-option label="观察中" value="watch" />
      </el-select>
      <el-select placeholder="流失信号" clearable>
        <el-option label="长期未服务" value="inactive" />
        <el-option label="套餐停滞" value="package" />
        <el-option label="连续取消预约" value="cancel" />
        <el-option label="回访无响应" value="silent" />
      </el-select>
      <el-select placeholder="处理状态" clearable>
        <el-option label="待处理" value="pending" />
        <el-option label="跟进中" value="following" />
        <el-option label="已挽回" value="recovered" />
        <el-option label="确认流失" value="lost" />
      </el-select>
      <el-select placeholder="所属门店" clearable>
        <el-option label="杭州滨江旗舰店" value="hz" />
        <el-option label="上海静安店" value="sh" />
        <el-option label="南京河西店" value="nj" />
      </el-select>
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <div class="summary-top">
          <span>{{ item.label }}</span>
          <em>{{ item.change }}</em>
        </div>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <section class="warning-board">
      <div class="board-title">
        <div>
          <strong>流失风险分布</strong>
          <span>按当前客户池计算，点击等级可快速筛选名单</span>
        </div>
        <span class="updated">更新于 10:30</span>
      </div>
      <div class="risk-lanes">
        <button v-for="lane in riskLanes" :key="lane.name" :class="lane.tone" @click="notice(`已筛选：${lane.name}`)">
          <span>{{ lane.name }}</span>
          <strong>{{ lane.count }}</strong>
          <small>{{ lane.description }}</small>
          <i><b :style="{ width: lane.percent }"></b></i>
        </button>
      </div>
    </section>

    <div class="content-layout">
      <main class="customer-card">
        <div class="card-title">
          <div>
            <strong>预警客户池</strong>
            <span>优先展示预计流失窗口短、剩余权益高且尚未有效触达的客户</span>
          </div>
          <div class="switch-tabs">
            <button class="active">全部 438</button>
            <button>今日必跟 36</button>
            <button>跟进中 92</button>
            <button>已挽回 58</button>
          </div>
        </div>

        <div class="batch-bar">
          <label><input type="checkbox" /> 已选 0 项</label>
          <button @click="notice('已分配归属顾问')">分配顾问</button>
          <button @click="notice('已创建召回任务')">创建召回任务</button>
          <button @click="notice('已加入关怀人群')">加入关怀人群</button>
          <span>预警结果仅用于运营辅助，实际处理需结合客户沟通情况。</span>
        </div>

        <div class="customer-list">
          <article
            v-for="customer in customers"
            :key="customer.no"
            :class="{ active: selected.no === customer.no }"
            @click="selected = customer"
          >
            <div class="customer-main">
              <input type="checkbox" @click.stop />
              <img :src="customer.avatar" :alt="customer.name" />
              <div class="identity">
                <span>{{ customer.no }} · {{ customer.phone }}</span>
                <h2>{{ customer.name }} <small>{{ customer.stage }}</small></h2>
                <div class="tag-row">
                  <span v-for="tag in customer.tags" :key="tag">{{ tag }}</span>
                </div>
              </div>
            </div>

            <div class="risk-score" :class="customer.tone">
              <strong>{{ customer.score }}</strong>
              <span>{{ customer.level }}</span>
            </div>

            <div class="signal">
              <span>核心流失信号</span>
              <strong>{{ customer.mainSignal }}</strong>
              <small>{{ customer.signalDetail }}</small>
            </div>

            <div class="metric">
              <span>未服务</span>
              <strong>{{ customer.inactiveDays }}</strong>
              <small>剩余权益 {{ customer.balance }}</small>
            </div>

            <div class="metric">
              <span>预计流失窗口</span>
              <strong>{{ customer.window }}</strong>
              <small>{{ customer.owner }} · {{ customer.status }}</small>
            </div>

            <button class="detail-btn" @click.stop="selected = customer; notice(`已查看${customer.name}的预警详情`)">查看</button>
          </article>
        </div>

        <div class="pagination">
          <span>共 438 条预警记录</span>
          <div>
            <button>上一页</button>
            <button class="active">1</button>
            <button>2</button>
            <button>3</button>
            <button>下一页</button>
          </div>
        </div>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前预警客户</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.no }} · 归属 {{ selected.owner }}</p>
            </div>
            <el-tag :type="selected.tagType">{{ selected.level }}</el-tag>
          </div>
          <div class="score-area">
            <div class="score-ring">
              <strong>{{ selected.score }}</strong>
              <span>流失风险分</span>
            </div>
            <div>
              <span>预计窗口</span>
              <strong>{{ selected.window }}</strong>
              <small>建议在 {{ selected.deadline }} 前完成有效触达</small>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>风险信号</strong>
            <span>规则与行为依据</span>
          </div>
          <div class="signal-list">
            <p v-for="signal in selected.signals" :key="signal.label" :class="{ danger: signal.danger }">
              <span>{{ signal.label }}</span>
              <strong>{{ signal.value }}</strong>
              <small>{{ signal.text }}</small>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>建议干预方案</strong>
            <span>按优先级执行</span>
          </div>
          <div class="plan-list">
            <p v-for="(plan, index) in selected.plans" :key="plan.title">
              <b>{{ index + 1 }}</b>
              <span>
                <strong>{{ plan.title }}</strong>
                <small>{{ plan.text }}</small>
              </span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>跟进记录</strong>
            <span>{{ selected.status }}</span>
          </div>
          <div class="timeline">
            <p v-for="step in selected.timeline" :key="step.time" :class="{ done: step.done, warn: step.warn }">
              <b></b>
              <span><strong>{{ step.time }}</strong><small>{{ step.text }}</small></span>
            </p>
          </div>
        </section>

        <section class="detail-card action-card">
          <button class="primary" @click="notice('已创建召回任务')">创建召回任务</button>
          <button @click="notice('已记录本次联系结果')">记录联系结果</button>
          <button @click="notice('已调整预警等级')">调整预警</button>
          <button @click="notice('已打开客户详情')">客户详情</button>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface ChurnCustomer {
  no: string
  name: string
  phone: string
  avatar: string
  stage: string
  tags: string[]
  score: string
  level: string
  tone: string
  tagType: TagType
  mainSignal: string
  signalDetail: string
  inactiveDays: string
  balance: string
  window: string
  deadline: string
  owner: string
  status: string
  signals: Array<{ label: string; value: string; text: string; danger?: boolean }>
  plans: Array<{ title: string; text: string }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const summary = [
  { label: '当前预警客户', value: '438人', hint: '占有效会员 4.8%', change: '较昨日 +12', tone: 'red' },
  { label: '今日必须跟进', value: '36人', hint: '其中 8 人预计 3 日内流失', change: '完成率 61%', tone: 'orange' },
  { label: '本月成功挽回', value: '128人', hint: '重新预约或完成复购', change: '挽回率 32.6%', tone: 'green' },
  { label: '预警权益余额', value: '¥386,520', hint: '需优先提醒未使用权益', change: '涉及 246 人', tone: 'blue' },
]

const riskLanes = [
  { name: '紧急挽回', count: '36人', description: '预计 3 日内流失，今日必须触达', percent: '24%', tone: 'urgent' },
  { name: '高风险', count: '126人', description: '连续沉默或服务中断超过 60 天', percent: '58%', tone: 'high' },
  { name: '中风险', count: '184人', description: '活跃度下降，存在可干预信号', percent: '76%', tone: 'medium' },
  { name: '观察中', count: '92人', description: '单项指标异常，持续监测变化', percent: '42%', tone: 'watch' },
]

const customers: ChurnCustomer[] = [
  {
    no: 'KH202605180026',
    name: '王女士',
    phone: '137****4321',
    avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=160&q=80',
    stage: '产后恢复期',
    tags: ['高价值客户', '套餐停滞', '两次未接通'],
    score: '92',
    level: '紧急挽回',
    tone: 'urgent',
    tagType: 'danger',
    mainSignal: '连续 76 天未到店',
    signalDetail: '套餐仍剩 8 次，最近两次回访未接通',
    inactiveDays: '76天',
    balance: '¥4,800',
    window: '预计 3 天',
    deadline: '06月25日 18:00',
    owner: '张晓丽',
    status: '待再次联系',
    signals: [
      { label: '服务间隔', value: '76天', text: '超过同类客户平均周期 43 天', danger: true },
      { label: '套餐停滞', value: '剩余8次', text: '近两个月无核销记录', danger: true },
      { label: '回访响应', value: '连续2次未接', text: '微信关怀消息未读', danger: true },
      { label: '历史价值', value: '¥16,800', text: '高价值客户，建议优先挽回' },
    ],
    plans: [
      { title: '更换触达时间', text: '由归属顾问在今晚 19:00 后再次电话联系。' },
      { title: '权益到期提醒', text: '说明剩余套餐次数和有效期，避免制造紧迫或夸大表达。' },
      { title: '安排状态复评', text: '客户响应后先了解当前状态，再确认后续服务建议。' },
    ],
    timeline: [
      { time: '今天 10:20', text: '第二次电话未接通，已保留联系记录。', warn: true },
      { time: '昨天 16:40', text: '微信关怀消息已发送，暂未阅读。', warn: true },
      { time: '04-09', text: '完成最近一次服务核销。', done: true },
    ],
  },
  {
    no: 'KH202604120118',
    name: '陈女士',
    phone: '138****8765',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=160&q=80',
    stage: '普通成人',
    tags: ['连续取消', '储值客户', '需顾问跟进'],
    score: '84',
    level: '高风险',
    tone: 'high',
    tagType: 'warning',
    mainSignal: '30 天内取消 3 次预约',
    signalDetail: '储值余额充足，但近期预约均未到店',
    inactiveDays: '58天',
    balance: '¥3,260',
    window: '预计 7 天',
    deadline: '06月27日 12:00',
    owner: '李佳',
    status: '跟进中',
    signals: [
      { label: '预约取消', value: '3次', text: '近30天连续取消，需了解真实原因', danger: true },
      { label: '储值余额', value: '¥3,260', text: '账户正常，无退款申请' },
      { label: '服务间隔', value: '58天', text: '较历史平均间隔增加 29 天', danger: true },
      { label: '满意度', value: '4.7分', text: '历史评价良好，具备挽回基础' },
    ],
    plans: [
      { title: '确认时间障碍', text: '了解取消原因，可提供灵活排班或上门服务信息。' },
      { title: '保留常用资源', text: '经客户确认后预留熟悉的调理师与时间段。' },
      { title: '重新激活计划', text: '完成一次服务后进入 7 天服务后回访。' },
    ],
    timeline: [
      { time: '今天 09:15', text: '顾问已添加跟进备注，等待客户回复。', done: true },
      { time: '06-22', text: '客户取消第三次预约。', warn: true },
      { time: '04-27', text: '完成最近一次服务。', done: true },
    ],
  },
  {
    no: 'KH202603260205',
    name: '周女士',
    phone: '136****6789',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=160&q=80',
    stage: '哺乳期',
    tags: ['报告未读', '回访沉默', '权益将到期'],
    score: '73',
    level: '中风险',
    tone: 'medium',
    tagType: 'warning',
    mainSignal: '连续 4 次消息无响应',
    signalDetail: '报告分享版未阅读，体验券 5 天后到期',
    inactiveDays: '42天',
    balance: '2次权益',
    window: '预计 14 天',
    deadline: '06月30日 18:00',
    owner: '陈婷婷',
    status: '待首次联系',
    signals: [
      { label: '消息触达', value: '4次未响应', text: '建议减少自动消息，改由人工关怀', danger: true },
      { label: '报告阅读', value: '未阅读', text: '健康报告已发布 12 天' },
      { label: '权益有效期', value: '剩余5天', text: '体验权益即将到期', danger: true },
      { label: '最近服务', value: '42天前', text: '尚未超过高风险阈值' },
    ],
    plans: [
      { title: '停止重复群发', text: '由归属顾问进行一次个性化关怀沟通。' },
      { title: '提供报告解读', text: '询问是否需要人工讲解报告重点和风险提示。' },
      { title: '尊重客户意愿', text: '客户无需求时降低触达频率并记录偏好。' },
    ],
    timeline: [
      { time: '今天 08:40', text: '系统升级为中风险预警。', warn: true },
      { time: '06-20', text: '第四次关怀消息未读。', warn: true },
      { time: '05-13', text: '完成体验服务。', done: true },
    ],
  },
  {
    no: 'KH202605080312',
    name: '赵女士',
    phone: '139****2233',
    avatar: 'https://images.unsplash.com/photo-1551836022-deb4988cc6c0?auto=format&fit=crop&w=160&q=80',
    stage: '产后 6 个月',
    tags: ['活跃下降', '近期已联系', '观察中'],
    score: '58',
    level: '观察中',
    tone: 'watch',
    tagType: 'info',
    mainSignal: '服务频次环比下降 50%',
    signalDetail: '客户反馈近期工作繁忙，已确认下月再预约',
    inactiveDays: '31天',
    balance: '4次权益',
    window: '预计 30 天',
    deadline: '07月05日 18:00',
    owner: '张伟',
    status: '持续观察',
    signals: [
      { label: '服务频次', value: '下降50%', text: '由每月4次下降至2次' },
      { label: '客户反馈', value: '工作繁忙', text: '已明确表达下月再约' },
      { label: '剩余权益', value: '4次', text: '有效期充足，无需高频提醒' },
      { label: '满意度', value: '4.9分', text: '服务满意度稳定' },
    ],
    plans: [
      { title: '降低打扰', text: '本月不再主动电话触达，保留必要服务提醒。' },
      { title: '预约提醒', text: '在下月初生成一次轻量预约提醒。' },
      { title: '继续观察', text: '若 30 天内仍无预约，再重新评估风险等级。' },
    ],
    timeline: [
      { time: '昨天 17:30', text: '客户回复下月初再安排服务。', done: true },
      { time: '06-21', text: '顾问完成一次电话关怀。', done: true },
      { time: '05-24', text: '完成最近一次服务。', done: true },
    ],
  },
]

const selected = ref(customers[0])

const notice = (message: string) => ElMessage.success(message)
</script>

<style scoped lang="scss">
.churn-page { min-width: 1280px; color: #172338; }
.page-hero { display: flex; justify-content: space-between; gap: 28px; padding: 30px 32px; border: 1px solid #e5eceb; border-radius: 22px; background: radial-gradient(circle at 88% 0, rgba(239, 68, 68, .11), transparent 27%), linear-gradient(135deg, #f5fbf9, #fff 62%, #fff8f6); box-shadow: 0 18px 46px rgba(33, 52, 70, .08); }
.eyebrow { margin: 0 0 8px; color: #e0524d; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 0 0 12px; font-size: 32px; }
.page-hero p:last-child { max-width: 820px; margin: 0; color: #687687; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; white-space: nowrap; }
.toolbar { display: grid; grid-template-columns: 1.45fr repeat(4, .76fr) auto auto; gap: 12px; margin: 18px 0; padding: 18px; border: 1px solid #edf1f5; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26, 42, 68, .05); }
.summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
.summary-grid article { padding: 20px; border: 1px solid #edf1f4; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26, 42, 68, .05); }
.summary-top { display: flex; justify-content: space-between; gap: 12px; color: #778491; }
.summary-top em { padding: 4px 8px; border-radius: 999px; background: #f3f6f7; font-size: 12px; font-style: normal; }
.summary-grid strong { display: block; margin: 12px 0 6px; font-size: 28px; }
.summary-grid small { color: #84909c; }
.summary-grid .red strong { color: #e5484d; } .summary-grid .orange strong { color: #ef9212; } .summary-grid .green strong { color: #12a273; } .summary-grid .blue strong { color: #2563eb; }
.warning-board, .customer-card, .detail-card { border: 1px solid #edf1f5; border-radius: 20px; background: #fff; box-shadow: 0 16px 40px rgba(26, 42, 68, .06); }
.warning-board { margin-bottom: 18px; padding: 22px; }
.board-title, .card-title, .panel-title, .focus-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; }
.board-title strong, .card-title strong, .panel-title strong { display: block; font-size: 18px; }
.board-title span, .card-title span, .panel-title span, .focus-head span { display: block; margin-top: 6px; color: #7b8794; font-size: 13px; }
.updated { padding: 7px 10px; border-radius: 999px; background: #f4f7f7; }
.risk-lanes { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-top: 18px; }
.risk-lanes button { padding: 18px; border: 1px solid transparent; border-radius: 17px; text-align: left; cursor: pointer; }
.risk-lanes span, .risk-lanes strong, .risk-lanes small { display: block; }
.risk-lanes strong { margin: 9px 0 5px; font-size: 27px; }
.risk-lanes small { min-height: 34px; color: #72808d; line-height: 1.45; }
.risk-lanes i { display: block; height: 7px; margin-top: 14px; overflow: hidden; border-radius: 999px; background: rgba(0, 0, 0, .07); }
.risk-lanes b { display: block; height: 100%; border-radius: inherit; }
.risk-lanes .urgent { background: #fff2f1; color: #d93f45; } .risk-lanes .urgent b { background: #ea4d52; }
.risk-lanes .high { background: #fff7ed; color: #d97706; } .risk-lanes .high b { background: #f59e0b; }
.risk-lanes .medium { background: #fffbe9; color: #a87508; } .risk-lanes .medium b { background: #e7b52b; }
.risk-lanes .watch { background: #eff7ff; color: #3372ca; } .risk-lanes .watch b { background: #4b8de5; }
.content-layout { display: grid; grid-template-columns: minmax(0, 1fr) 370px; gap: 18px; align-items: start; }
.customer-card { padding: 22px; }
.switch-tabs { display: flex; gap: 6px; padding: 4px; border-radius: 999px; background: #f3f6f7; }
.switch-tabs button { padding: 7px 12px; border: 0; border-radius: 999px; color: #71808d; background: transparent; cursor: pointer; }
.switch-tabs .active { color: #b53c3f; background: #fff; box-shadow: 0 6px 16px rgba(31, 45, 43, .08); }
.batch-bar { display: flex; align-items: center; gap: 9px; margin-top: 18px; padding: 12px 14px; border-radius: 14px; background: #f7f9fa; }
.batch-bar label { margin-right: 6px; font-weight: 700; }
.batch-bar button { padding: 7px 10px; border: 1px solid #dce5e5; border-radius: 9px; color: #41515f; background: #fff; cursor: pointer; }
.batch-bar span { margin-left: auto; color: #83909c; font-size: 12px; }
.customer-list { display: grid; gap: 12px; margin-top: 14px; }
.customer-list article { display: grid; grid-template-columns: minmax(250px, 1.2fr) 82px minmax(180px, .9fr) 115px 135px auto; gap: 14px; align-items: center; padding: 16px; border: 1px solid #ebf0f2; border-radius: 17px; background: #fbfcfd; cursor: pointer; transition: .2s ease; }
.customer-list article:hover, .customer-list article.active { border-color: rgba(224, 82, 77, .38); background: #fff; box-shadow: 0 16px 32px rgba(41, 54, 70, .08); transform: translateY(-1px); }
.customer-main { display: flex; align-items: center; gap: 11px; min-width: 0; }
.customer-main img { width: 46px; height: 46px; flex: 0 0 auto; border-radius: 14px; object-fit: cover; }
.identity { min-width: 0; }
.identity > span { color: #8995a1; font-size: 12px; }
.identity h2 { margin: 4px 0 0; font-size: 17px; }
.identity h2 small { color: #71808d; font-size: 12px; font-weight: 500; }
.tag-row { display: flex; gap: 5px; margin-top: 7px; overflow: hidden; }
.tag-row span { flex: 0 0 auto; padding: 3px 6px; border-radius: 6px; color: #647381; background: #eef3f3; font-size: 11px; }
.risk-score { display: grid; place-items: center; min-height: 66px; border-radius: 14px; }
.risk-score strong { font-size: 24px; } .risk-score span { font-size: 11px; }
.risk-score.urgent { color: #d63e44; background: #fff0ef; } .risk-score.high { color: #d97706; background: #fff7e8; } .risk-score.medium { color: #9c7608; background: #fffbe7; } .risk-score.watch { color: #3372ca; background: #edf6ff; }
.signal span, .signal strong, .signal small, .metric span, .metric strong, .metric small { display: block; }
.signal span, .metric span { color: #8a96a1; font-size: 11px; }
.signal strong, .metric strong { margin-top: 5px; font-size: 14px; }
.signal small, .metric small { margin-top: 4px; color: #7a8794; line-height: 1.35; }
.detail-btn { padding: 8px 11px; border: 1px solid #dfe7e7; border-radius: 9px; color: #b53c3f; background: #fff; cursor: pointer; }
.pagination { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; color: #7d8995; }
.pagination div { display: flex; gap: 6px; }
.pagination button { min-width: 34px; height: 32px; border: 1px solid #e1e7e9; border-radius: 8px; background: #fff; cursor: pointer; }
.pagination button.active { color: #fff; border-color: #12a273; background: #12a273; }
.detail-panel { position: sticky; top: 84px; display: grid; gap: 16px; }
.detail-card { padding: 20px; }
.detail-card.focus { color: #fff; background: linear-gradient(150deg, #322d3b, #673e4b 60%, #914c50); }
.focus h2 { margin: 8px 0 4px; font-size: 24px; } .focus p { margin: 0; color: rgba(255, 255, 255, .7); }
.score-area { display: grid; grid-template-columns: 128px 1fr; gap: 18px; align-items: center; margin-top: 20px; }
.score-ring { display: grid; place-items: center; width: 118px; height: 118px; border-radius: 50%; background: radial-gradient(circle, #4d3440 0 53%, transparent 54%), conic-gradient(#ff9e95 0 92%, rgba(255,255,255,.16) 92%); }
.score-ring strong, .score-ring span, .score-area > div > span, .score-area > div > strong, .score-area > div > small { display: block; }
.score-ring strong { font-size: 34px; } .score-ring span { margin-top: -24px; color: rgba(255,255,255,.7); font-size: 11px; }
.score-area > div > span, .score-area > div > small { color: rgba(255,255,255,.68); } .score-area > div > strong { margin: 6px 0; font-size: 22px; }
.signal-list, .plan-list, .timeline { display: grid; gap: 10px; margin-top: 15px; }
.signal-list p { display: grid; grid-template-columns: 1fr auto; gap: 5px 12px; margin: 0; padding: 12px; border-radius: 13px; background: #f7faf9; }
.signal-list span, .signal-list small { color: #6e7c89; } .signal-list small { grid-column: 1 / -1; }
.signal-list p.danger { background: #fff4f2; } .signal-list p.danger strong { color: #d94841; }
.plan-list p { display: grid; grid-template-columns: 28px 1fr; gap: 10px; margin: 0; padding: 11px 0; border-bottom: 1px solid #edf1f3; }
.plan-list b { display: grid; place-items: center; width: 26px; height: 26px; border-radius: 9px; color: #fff; background: #12a273; }
.plan-list strong, .plan-list small { display: block; } .plan-list small { margin-top: 5px; color: #71808d; line-height: 1.5; }
.timeline p { display: grid; grid-template-columns: 11px 1fr; gap: 10px; margin: 0; }
.timeline p > b { width: 9px; height: 9px; margin-top: 5px; border-radius: 50%; background: #c9d2d8; }
.timeline .done > b { background: #12a273; } .timeline .warn > b { background: #ef9212; }
.timeline strong, .timeline small { display: block; } .timeline small { margin-top: 3px; color: #6f7d89; line-height: 1.5; }
.action-card { display: grid; grid-template-columns: repeat(2, 1fr); gap: 9px; }
.action-card button { padding: 11px 8px; border: 0; border-radius: 11px; color: #5e6c78; background: #f2f6f5; cursor: pointer; }
.action-card button.primary { color: #fff; background: #12a273; }
</style>
