<template>
  <section class="transfer-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 套餐转赠</p>
        <h1>套餐转赠</h1>
        <p>处理客户套餐权益转赠申请，校验剩余次数、未核销金额、可转赠规则、转入客户档案、门店范围和审批状态。转赠不删除原账户记录，必须生成账户变更日志。</p>
      </div>
      <div class="hero-actions">
        <el-button>导出转赠</el-button>
        <el-button>转赠规则</el-button>
        <el-button type="primary" @click="notice('已创建套餐转赠申请')">新建转赠</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索转赠单 / 转出客户 / 转入客户 / 套餐账户" clearable />
      <el-select placeholder="审批状态" clearable>
        <el-option label="待审批" value="pending" />
        <el-option label="审批中" value="review" />
        <el-option label="已通过" value="approved" />
        <el-option label="已驳回" value="rejected" />
      </el-select>
      <el-select placeholder="转赠范围" clearable>
        <el-option label="全部权益" value="all" />
        <el-option label="部分次数" value="partial" />
        <el-option label="家庭账户" value="family" />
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

    <div class="transfer-layout">
      <main class="transfer-main">
        <section class="transfer-list">
          <article v-for="item in transfers" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="transfer-head">
              <div>
                <span>{{ item.no }} · {{ item.accountNo }}</span>
                <h2>{{ item.packageName }}</h2>
              </div>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>

            <div class="people-flow">
              <div class="person">
                <img :src="item.fromAvatar" :alt="item.fromCustomer" />
                <span>转出客户</span>
                <strong>{{ item.fromCustomer }}</strong>
              </div>
              <div class="arrow">→</div>
              <div class="person">
                <img :src="item.toAvatar" :alt="item.toCustomer" />
                <span>转入客户</span>
                <strong>{{ item.toCustomer }}</strong>
              </div>
            </div>

            <div class="rights-grid">
              <div>
                <span>转赠次数</span>
                <strong>{{ item.transferTimes }}</strong>
              </div>
              <div>
                <span>权益金额</span>
                <strong>{{ item.transferAmount }}</strong>
              </div>
              <div>
                <span>转出后剩余</span>
                <strong>{{ item.afterRemaining }}</strong>
              </div>
              <div>
                <span>审批人</span>
                <strong>{{ item.approver }}</strong>
              </div>
            </div>

            <div class="flow-line">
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
              <span>当前转赠</span>
              <h2>{{ selected.fromCustomer }} → {{ selected.toCustomer }}</h2>
              <p>{{ selected.no }} · {{ selected.packageName }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="amount-box">
            <strong>{{ selected.transferAmount }}</strong>
            <span>转赠权益金额，仅转移未核销余额，不确认收入</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>转赠校验</strong>
            <span>提交前必检</span>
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
            <strong>账户变更</strong>
            <span>审批通过后</span>
          </div>
          <div class="change-list">
            <p v-for="item in selected.changes" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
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

interface TransferItem {
  no: string
  accountNo: string
  packageName: string
  fromCustomer: string
  toCustomer: string
  fromAvatar: string
  toAvatar: string
  status: string
  statusType: TagType
  transferTimes: string
  transferAmount: string
  afterRemaining: string
  approver: string
  flow: Array<{ title: string; done: boolean; current?: boolean }>
  checks: Array<{ title: string; text: string; warn?: boolean }>
  changes: Array<{ title: string; text: string }>
}

const summary = [
  { label: '本月转赠', value: '28', hint: '家庭账户 9 单', tone: 'blue' },
  { label: '待审批', value: '6', hint: '需门店负责人确认', tone: 'orange' },
  { label: '已通过', value: '19', hint: '权益已转移', tone: 'green' },
  { label: '风险拦截', value: '3', hint: '客户档案或规则不匹配', tone: 'red' },
]

const transfers: TransferItem[] = [
  {
    no: 'TR202606230001',
    accountNo: 'PA202606010012',
    packageName: '产后恢复8次标准套餐',
    fromCustomer: '李女士',
    toCustomer: '周女士',
    fromAvatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    toAvatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=facearea&w=96&h=96&q=80',
    status: '审批中',
    statusType: 'warning',
    transferTimes: '2次',
    transferAmount: '¥2,240',
    afterRemaining: '5次',
    approver: '门店负责人',
    flow: [
      { title: '客户申请', done: true },
      { title: '规则校验', done: true },
      { title: '审批中', done: false, current: true },
      { title: '账户变更', done: false },
    ],
    checks: [
      { title: '可转赠规则', text: '该套餐支持审批后转赠，当前申请为部分次数转赠。' },
      { title: '转入客户档案', text: '转入客户已完成基础档案，但需补充健康档案。', warn: true },
      { title: '未核销余额', text: '仅转赠未核销权益，不影响已确认核销收入。' },
    ],
    changes: [
      { title: '转出账户', text: '剩余次数从7次扣减到5次，未核销余额同步减少¥2,240。' },
      { title: '转入账户', text: '生成新套餐账户，继承有效期与可用门店范围。' },
      { title: '操作日志', text: '记录申请人、审批人、变更前后权益和业务编号。' },
    ],
  },
  {
    no: 'TR202606230002',
    accountNo: 'PA202606120009',
    packageName: '经络调理4次观察套餐',
    fromCustomer: '刘女士',
    toCustomer: '王女士',
    fromAvatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    toAvatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80',
    status: '风险拦截',
    statusType: 'danger',
    transferTimes: '1次',
    transferAmount: '¥745',
    afterRemaining: '1次',
    approver: '专业审核人员',
    flow: [
      { title: '客户申请', done: true },
      { title: '规则校验', done: false, current: true },
      { title: '审批中', done: false },
      { title: '账户变更', done: false },
    ],
    checks: [
      { title: '套餐规则', text: '该经络调理套餐默认不可转赠。', warn: true },
      { title: '转入客户风险', text: '转入客户为孕期阶段，不匹配经络调理服务范围。', warn: true },
      { title: '处理建议', text: '建议驳回或改为退款/换购审批。' },
    ],
    changes: [
      { title: '转赠暂停', text: '当前未执行账户权益变更。' },
      { title: '风险记录', text: '已生成风险拦截日志并提示专业审核。' },
      { title: '客户沟通', text: '建议客服解释套餐规则并提供换购方案。' },
    ],
  },
]

const selected = ref<TransferItem>(transfers[0])
const actions = ['通过审批', '驳回申请', '补充转入档案', '查看账户变更']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.transfer-page { display: grid; gap: 18px; min-width: 1280px; }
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
.summary-row article, .transfer-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.transfer-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.transfer-list, .detail-panel { display: grid; gap: 16px; }
.transfer-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.transfer-list article.active, .transfer-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.transfer-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.transfer-head span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.transfer-head h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.people-flow { display: grid; grid-template-columns: 1fr 60px 1fr; align-items: center; gap: 12px; margin: 18px 0; }
.person { display: flex; align-items: center; gap: 12px; padding: 14px; border-radius: 16px; background: #f8faf9; }
.person img { width: 52px; height: 52px; border-radius: 17px; object-fit: cover; }
.person span, .person strong { display: block; }
.person span { color: #75838f; font-size: 12px; }
.person strong { margin-top: 4px; color: #172033; }
.arrow { display: grid; place-items: center; width: 48px; height: 48px; border-radius: 50%; color: #fff; background: #18a879; font-size: 24px; }
.rights-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; }
.rights-grid div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.rights-grid span, .rights-grid strong { display: block; }
.rights-grid span { color: #75838f; font-size: 12px; }
.rights-grid strong { margin-top: 6px; color: #172033; }
.flow-line { display: grid; grid-template-columns: repeat(4,1fr); gap: 8px; margin-top: 14px; padding: 12px; border-radius: 16px; background: #f8faf9; }
.flow-line i { font-style: normal; color: #74838f; }
.flow-line b { display: block; width: 12px; height: 12px; margin-bottom: 8px; border-radius: 50%; background: #cbd6d2; }
.flow-line .done b { background: #18a879; box-shadow: 0 0 0 6px rgba(24,168,121,.12); }
.flow-line .current b { background: #f2994a; box-shadow: 0 0 0 6px rgba(242,153,74,.13); }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.detail-head p { margin: 6px 0 0; color: #657583; }
.amount-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.amount-box strong { font-size: 42px; }
.amount-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
.panel-head { margin-bottom: 14px; }
.panel-head strong { color: #172033; font-size: 17px; }
.check-list, .change-list, .action-list { display: grid; gap: 10px; }
.check-list p, .change-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.check-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.check-list strong, .check-list span, .change-list strong, .change-list span { display: block; }
.check-list strong, .change-list strong { margin-bottom: 6px; color: #172033; }
.check-list span, .change-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
