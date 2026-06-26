<template>
  <section class="approval-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 优惠审批</p>
        <h1>优惠审批</h1>
        <p>管理报价和订单中的折扣、减免、赠送权益和特殊价格。审批必须校验价格底线、权限范围、毛利影响、客户来源和操作审计。</p>
      </div>
      <div class="hero-actions">
        <el-button>审批规则</el-button>
        <el-button>导出审批</el-button>
        <el-button type="primary" @click="notice('已发起优惠审批')">新建审批</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索客户 / 审批编号 / 报价单 / 申请人" clearable />
      <el-select placeholder="审批状态" clearable>
        <el-option label="待审批" value="pending" />
        <el-option label="审批中" value="processing" />
        <el-option label="已通过" value="approved" />
        <el-option label="已驳回" value="rejected" />
      </el-select>
      <el-select placeholder="优惠类型" clearable>
        <el-option label="折扣" value="discount" />
        <el-option label="减免" value="deduct" />
        <el-option label="赠送权益" value="gift" />
        <el-option label="特殊价格" value="special" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="申请开始" end-placeholder="申请结束" />
      <el-button type="primary">查询</el-button>
    </section>

    <section class="summary-row">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="approval-layout">
      <main class="approval-main">
        <section class="approval-list">
          <article v-for="item in approvals" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="approval-head">
              <div class="customer-cell">
                <img :src="item.avatar" :alt="item.customer" />
                <div>
                  <span>{{ item.no }} · {{ item.sourceNo }}</span>
                  <h2>{{ item.customer }} · {{ item.title }}</h2>
                </div>
              </div>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>
            <p>{{ item.reason }}</p>
            <div class="money-row">
              <div>
                <span>原价</span>
                <strong>{{ item.original }}</strong>
              </div>
              <div>
                <span>优惠</span>
                <strong>{{ item.discount }}</strong>
              </div>
              <div>
                <span>成交价</span>
                <strong>{{ item.finalAmount }}</strong>
              </div>
              <div>
                <span>影响</span>
                <strong>{{ item.impact }}</strong>
              </div>
            </div>
            <div class="approval-flow">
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
              <span>当前审批</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.title }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="discount-box">
            <strong>{{ selected.discount }}</strong>
            <span>申请优惠金额，审批通过后才允许转订单或收款</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>审批校验</strong>
            <span>价格底线</span>
          </div>
          <div class="check-list">
            <p v-for="item in selected.checks" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>审批意见</strong>
            <span>操作记录</span>
          </div>
          <div class="comment-list">
            <p v-for="item in selected.comments" :key="item.time">
              <strong>{{ item.operator }}</strong>
              <span>{{ item.time }} · {{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>快捷操作</strong>
            <span>审批处理</span>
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

interface ApprovalItem {
  no: string
  sourceNo: string
  customer: string
  avatar: string
  title: string
  reason: string
  status: string
  statusType: TagType
  original: string
  discount: string
  finalAmount: string
  impact: string
  flow: Array<{ title: string; done: boolean; current?: boolean }>
  checks: Array<{ title: string; text: string; warn?: boolean }>
  comments: Array<{ operator: string; time: string; text: string }>
}

const summary = [
  { label: '待审批', value: '18', hint: '平均等待 2.4h', tone: 'orange' },
  { label: '今日通过', value: '26', hint: '合计优惠 ¥18,600', tone: 'green' },
  { label: '超底价风险', value: '4', hint: '需老板审批', tone: 'red' },
  { label: '审批转化', value: '68%', hint: '通过后转订单', tone: 'blue' },
]

const approvals: ApprovalItem[] = [
  {
    no: 'DA202606230001',
    sourceNo: 'QT202606230002',
    customer: '王女士',
    avatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80',
    title: '孕期肩颈舒缓4次套餐',
    reason: '客户来自医院合作点，顾问申请渠道专属优惠，折扣超过顾问权限。',
    status: '审批中',
    statusType: 'warning',
    original: '¥2,080',
    discount: '¥380',
    finalAmount: '¥1,700',
    impact: '毛利 -8.6%',
    flow: [
      { title: '顾问申请', done: true },
      { title: '门店初审', done: true },
      { title: '运营审批', done: false, current: true },
      { title: '价格生效', done: false },
    ],
    checks: [
      { title: '折扣权限', text: '当前优惠超过健康顾问权限，需运营审批。', warn: true },
      { title: '价格底线', text: '成交价未低于门店最低成交价。' },
      { title: '风险边界', text: '孕期服务报价需保留风险提示和服务边界。', warn: true },
    ],
    comments: [
      { operator: '李佳', time: '今日 10:12', text: '客户来自医院渠道，申请专属优惠。' },
      { operator: '门店负责人', time: '今日 10:40', text: '同意初审，提交运营复核。' },
    ],
  },
  {
    no: 'DA202606230002',
    sourceNo: 'QT202606230006',
    customer: '刘女士',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    title: '经络调理4次观察套餐',
    reason: '客户复购意向较强，顾问申请老客户复购减免。',
    status: '待审批',
    statusType: 'info',
    original: '¥2,980',
    discount: '¥480',
    finalAmount: '¥2,500',
    impact: '毛利 -6.2%',
    flow: [
      { title: '顾问申请', done: true },
      { title: '门店初审', done: false, current: true },
      { title: '运营审批', done: false },
      { title: '价格生效', done: false },
    ],
    checks: [
      { title: '复购客户', text: '客户历史消费良好，可进入复购优惠审批。' },
      { title: '价格底线', text: '成交价接近最低价，需门店负责人确认。', warn: true },
      { title: '核销规则', text: '优惠不改变单次核销次数，只影响套餐实收金额。' },
    ],
    comments: [
      { operator: '陈婷婷', time: '今日 14:18', text: '客户希望今日确认价格并预约下次服务。' },
    ],
  },
]

const selected = ref<ApprovalItem>(approvals[0])
const actions = ['通过审批', '驳回审批', '要求补充说明', '查看报价单']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.approval-page { display: grid; gap: 18px; min-width: 1280px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 22px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 920px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.toolbar-card {
  display: grid; grid-template-columns: minmax(320px,1.6fr) repeat(2,160px) 260px auto; gap: 10px;
  padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.summary-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 12px; }
.summary-row article, .approval-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .blue { box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.approval-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.approval-list, .detail-panel { display: grid; gap: 16px; }
.approval-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.approval-list article.active, .approval-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.approval-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.customer-cell { display: flex; align-items: center; gap: 12px; }
.customer-cell img { width: 54px; height: 54px; border-radius: 18px; object-fit: cover; }
.customer-cell span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.customer-cell h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.approval-list p, .detail-head p { color: #637381; line-height: 1.7; }
.money-row { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin: 14px 0; }
.money-row div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.money-row span, .money-row strong { display: block; }
.money-row span { color: #75838f; font-size: 12px; }
.money-row strong { margin-top: 6px; color: #172033; font-size: 18px; }
.approval-flow { display: grid; grid-template-columns: repeat(4,1fr); gap: 8px; padding: 12px; border-radius: 16px; background: #f8faf9; }
.approval-flow i { font-style: normal; color: #74838f; }
.approval-flow b { display: block; width: 12px; height: 12px; margin-bottom: 8px; border-radius: 50%; background: #cbd6d2; }
.approval-flow .done b { background: #18a879; box-shadow: 0 0 0 6px rgba(24,168,121,.12); }
.approval-flow .current b { background: #f2994a; box-shadow: 0 0 0 6px rgba(242,153,74,.13); }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.discount-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#f2994a); }
.discount-box strong { font-size: 42px; }
.discount-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.check-list, .comment-list, .action-list { display: grid; gap: 10px; }
.check-list p, .comment-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.check-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.check-list strong, .check-list span, .comment-list strong, .comment-list span { display: block; }
.check-list strong, .comment-list strong { margin-bottom: 6px; color: #172033; }
.check-list span, .comment-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
