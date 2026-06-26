<template>
  <section class="writeoff-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 服务核销</p>
        <h1>服务核销</h1>
        <p>服务完成后，核销套餐权益并确认本次核销收入。核销必须校验服务记录、客户确认、套餐账户余额、风险状态和幂等键，防止重复核销和负数扣减。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出核销</el-button>
        <el-button>批量复核</el-button>
        <el-button type="primary" @click="notice('已创建核销单')">新建核销</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索核销单 / 服务记录 / 客户 / 套餐账户" clearable />
      <el-select placeholder="核销状态" clearable>
        <el-option label="待核销" value="pending" />
        <el-option label="已核销" value="done" />
        <el-option label="需复核" value="review" />
        <el-option label="已冲销" value="reversed" />
      </el-select>
      <el-select placeholder="风险状态" clearable>
        <el-option label="低风险" value="low" />
        <el-option label="需确认" value="confirm" />
        <el-option label="高风险" value="high" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="服务开始" end-placeholder="服务结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="writeoff-layout">
      <main class="writeoff-main">
        <section class="writeoff-list">
          <article v-for="item in writeoffs" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="writeoff-head">
              <div class="customer-cell">
                <img :src="item.avatar" :alt="item.customer" />
                <div>
                  <span>{{ item.no }} · {{ item.serviceNo }}</span>
                  <h2>{{ item.customer }} · {{ item.service }}</h2>
                </div>
              </div>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>
            <div class="amount-row">
              <div>
                <span>本次核销</span>
                <strong>{{ item.amount }}</strong>
              </div>
              <div>
                <span>扣减次数</span>
                <strong>{{ item.times }}</strong>
              </div>
              <div>
                <span>剩余次数</span>
                <strong>{{ item.remaining }}</strong>
              </div>
              <div>
                <span>风险</span>
                <strong>{{ item.risk }}</strong>
              </div>
            </div>
            <div class="check-flow">
              <i v-for="step in item.flow" :key="step.title" :class="{ done: step.done, current: step.current }">
                <b></b>
                <span>{{ step.title }}</span>
              </i>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前核销单</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.accountNo }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="income-box">
            <strong>{{ selected.amount }}</strong>
            <span>本次核销收入，服务完成后确认</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>核销校验</strong>
            <span>事务内执行</span>
          </div>
          <div class="verify-list">
            <p v-for="item in selected.verifies" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>触发业务</strong>
            <span>核销后</span>
          </div>
          <div class="trigger-list">
            <p v-for="item in selected.triggers" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>幂等处理</span>
          </div>
          <div class="action-list">
            <button v-for="action in actions" :key="action" @click="notice(`已处理：${action}`)">{{ action }}</button>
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

interface WriteoffItem {
  no: string
  serviceNo: string
  accountNo: string
  customer: string
  avatar: string
  service: string
  status: string
  statusType: TagType
  amount: string
  times: string
  remaining: string
  risk: string
  flow: Array<{ title: string; done: boolean; current?: boolean }>
  verifies: Array<{ title: string; text: string; warn?: boolean }>
  triggers: Array<{ title: string; text: string }>
}

const summary = [
  { label: '今日核销', value: '¥42,600', hint: '36笔服务', tone: 'green' },
  { label: '待核销', value: '18', hint: '服务完成待确认', tone: 'orange' },
  { label: '需复核', value: '5', hint: '风险或记录缺失', tone: 'red' },
  { label: '服务提成', value: '¥6,380', hint: '核销后触发', tone: 'blue' },
]

const writeoffs: WriteoffItem[] = [
  {
    no: 'WO202606230001',
    serviceNo: 'SR202606230001',
    accountNo: 'PA202606010012',
    customer: '李女士',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    service: '产后恢复调理',
    status: '已核销',
    statusType: 'success',
    amount: '¥1,120',
    times: '1次',
    remaining: '7次',
    risk: '低风险',
    flow: [
      { title: '服务完成', done: true },
      { title: '客户确认', done: true },
      { title: '记录完整', done: true },
      { title: '权益扣减', done: true },
      { title: '收入确认', done: true, current: true },
    ],
    verifies: [
      { title: '幂等键', text: 'WRITE_OFF_SR202606230001_PA202606010012 已记录。' },
      { title: '账户锁定', text: '事务内锁定套餐账户，剩余次数从8扣减到7。' },
      { title: '金额确认', text: '本次核销金额¥1,120，未核销余额更新为¥7,840。' },
    ],
    triggers: [
      { title: '服务提成', text: '核销后生成调理师服务提成待审核记录。' },
      { title: '渠道分成', text: '按核销收入口径生成渠道分成明细。' },
      { title: '回访任务', text: '自动生成24小时服务后回访。' },
    ],
  },
  {
    no: 'WO202606230002',
    serviceNo: 'SR202606230002',
    accountNo: 'PA202606080006',
    customer: '王女士',
    avatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80',
    service: '孕期肩颈舒缓',
    status: '需复核',
    statusType: 'warning',
    amount: '¥520',
    times: '1次',
    remaining: '3次',
    risk: '需确认',
    flow: [
      { title: '服务完成', done: true },
      { title: '客户确认', done: false, current: true },
      { title: '记录完整', done: false },
      { title: '权益扣减', done: false },
      { title: '收入确认', done: false },
    ],
    verifies: [
      { title: '客户确认缺失', text: '客户尚未确认本次服务，不允许核销。', warn: true },
      { title: '风险复核', text: '孕期服务需主管复核后继续。', warn: true },
      { title: '权益状态', text: '账户可用，但核销动作暂未执行。' },
    ],
    triggers: [
      { title: '复核任务', text: '生成主管复核任务。' },
      { title: '风险回访', text: '生成服务后风险回访。' },
      { title: '提成限制', text: '复核通过并核销前不触发提成。' },
    ],
  },
]

const selected = ref<WriteoffItem>(writeoffs[0])
const actions = ['执行核销', '提交复核', '查看服务记录', '冲销核销']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.writeoff-page { display: grid; gap: 18px; min-width: 1280px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 940px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.toolbar-card {
  display: grid; grid-template-columns: minmax(320px,1.6fr) repeat(2,160px) 260px auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .writeoff-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .blue { box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.writeoff-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.writeoff-list, .detail-panel { display: grid; gap: 16px; }
.writeoff-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.writeoff-list article.active, .writeoff-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.writeoff-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.customer-cell { display: flex; align-items: center; gap: 12px; }
.customer-cell img { width: 54px; height: 54px; border-radius: 18px; object-fit: cover; }
.customer-cell span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.customer-cell h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.amount-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin: 16px 0; }
.amount-row div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.amount-row span, .amount-row strong { display: block; }
.amount-row span { color: #75838f; font-size: 12px; }
.amount-row strong { margin-top: 6px; color: #172033; font-size: 18px; }
.check-flow { display: grid; grid-template-columns: repeat(5,1fr); gap: 8px; padding: 12px; border-radius: 16px; background: #f8faf9; }
.check-flow i { font-style: normal; color: #74838f; }
.check-flow b { display: block; width: 12px; height: 12px; margin-bottom: 8px; border-radius: 50%; background: #cbd6d2; }
.check-flow .done b { background: #18a879; box-shadow: 0 0 0 6px rgba(24,168,121,.12); }
.check-flow .current b { background: #3b82f6; box-shadow: 0 0 0 6px rgba(59,130,246,.13); }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.detail-head p { margin: 6px 0 0; color: #657583; }
.income-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.income-box strong { font-size: 42px; }
.income-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.verify-list, .trigger-list, .action-list { display: grid; gap: 10px; }
.verify-list p, .trigger-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.verify-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.verify-list strong, .verify-list span, .trigger-list strong, .trigger-list span { display: block; }
.verify-list strong, .trigger-list strong { margin-bottom: 6px; color: #172033; }
.verify-list span, .trigger-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
