<template>
  <section class="extension-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">交易中心 / 套餐延期</p>
        <h1>套餐延期</h1>
        <p>处理客户套餐有效期延长申请，校验剩余次数、未核销余额、延期规则、是否收费、审批流程和账户版本。延期只改变权益有效期，不改变已确认核销收入。</p>
      </div>
      <div class="hero-actions">
        <el-button>到期提醒</el-button>
        <el-button>延期规则</el-button>
        <el-button type="primary" @click="notice('已创建套餐延期申请')">新建延期</el-button>
      </div>
    </header>

    <section class="toolbar-card">
      <el-input placeholder="搜索延期单 / 客户 / 套餐账户 / 订单号" clearable />
      <el-select placeholder="审批状态" clearable>
        <el-option label="待审批" value="pending" />
        <el-option label="已通过" value="approved" />
        <el-option label="已驳回" value="rejected" />
        <el-option label="已生效" value="effective" />
      </el-select>
      <el-select placeholder="到期范围" clearable>
        <el-option label="7天内到期" value="7" />
        <el-option label="30天内到期" value="30" />
        <el-option label="已过期" value="expired" />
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

    <div class="extension-layout">
      <main class="extension-main">
        <section class="extension-list">
          <article v-for="item in extensions" :key="item.no" :class="{ active: selected.no === item.no }" @click="selected = item">
            <div class="extension-head">
              <div class="customer-cell">
                <img :src="item.avatar" :alt="item.customer" />
                <div>
                  <span>{{ item.no }} · {{ item.accountNo }}</span>
                  <h2>{{ item.customer }} · {{ item.packageName }}</h2>
                </div>
              </div>
              <el-tag :type="item.statusType">{{ item.status }}</el-tag>
            </div>
            <div class="date-compare">
              <div>
                <span>原到期日</span>
                <strong>{{ item.oldExpireAt }}</strong>
              </div>
              <b>→</b>
              <div>
                <span>新到期日</span>
                <strong>{{ item.newExpireAt }}</strong>
              </div>
            </div>
            <div class="meta-grid">
              <div>
                <span>延期天数</span>
                <strong>{{ item.days }}</strong>
              </div>
              <div>
                <span>延期费用</span>
                <strong>{{ item.fee }}</strong>
              </div>
              <div>
                <span>剩余次数</span>
                <strong>{{ item.remaining }}</strong>
              </div>
              <div>
                <span>未核销余额</span>
                <strong>{{ item.balance }}</strong>
              </div>
            </div>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前延期</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.packageName }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="days-box">
            <strong>{{ selected.days }}</strong>
            <span>延期天数，审批通过后更新账户有效期和版本号</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>延期校验</strong>
            <span>规则判断</span>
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
            <strong>生效后变更</strong>
            <span>账户日志</span>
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

interface ExtensionItem {
  no: string
  accountNo: string
  customer: string
  avatar: string
  packageName: string
  status: string
  statusType: TagType
  oldExpireAt: string
  newExpireAt: string
  days: string
  fee: string
  remaining: string
  balance: string
  checks: Array<{ title: string; text: string; warn?: boolean }>
  changes: Array<{ title: string; text: string }>
}

const summary = [
  { label: '30天内到期', value: '42', hint: '需提醒客户预约', tone: 'orange' },
  { label: '延期申请', value: '18', hint: '待审批 6 单', tone: 'blue' },
  { label: '已生效', value: '12', hint: '本月累计', tone: 'green' },
  { label: '过期未处理', value: '5', hint: '需顾问跟进', tone: 'red' },
]

const extensions: ExtensionItem[] = [
  {
    no: 'EXD202606230001',
    accountNo: 'PA202606120009',
    customer: '刘女士',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '经络调理4次观察套餐',
    status: '待审批',
    statusType: 'warning',
    oldExpireAt: '2026-07-18',
    newExpireAt: '2026-08-17',
    days: '30天',
    fee: '¥0',
    remaining: '2次',
    balance: '¥1,490',
    checks: [
      { title: '延期次数', text: '该账户本周期首次延期，符合免费延期规则。' },
      { title: '剩余权益', text: '剩余2次，未核销余额¥1,490。' },
      { title: '服务周期', text: '延期后需同步复评计划。' },
    ],
    changes: [
      { title: '有效期更新', text: '账户到期日从2026-07-18更新至2026-08-17。' },
      { title: '版本号增加', text: '账户版本号+1，用于防止并发更新覆盖。' },
      { title: '操作日志', text: '记录审批人、延期前后日期和延期原因。' },
    ],
  },
  {
    no: 'EXD202606230002',
    accountNo: 'PA202606010012',
    customer: '李女士',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    packageName: '产后恢复8次标准套餐',
    status: '需收费',
    statusType: 'info',
    oldExpireAt: '2026-12-31',
    newExpireAt: '2027-03-01',
    days: '60天',
    fee: '¥300',
    remaining: '7次',
    balance: '¥7,840',
    checks: [
      { title: '延期规则', text: '超过免费延期天数，需生成延期费用订单。', warn: true },
      { title: '客户确认', text: '客户需确认延期费用后再生效。', warn: true },
      { title: '权益状态', text: '账户正常，无冻结或退款中状态。' },
    ],
    changes: [
      { title: '延期订单', text: '审批通过后生成¥300延期费用订单。' },
      { title: '有效期更新', text: '收款完成后更新账户有效期。' },
      { title: '客户提醒', text: '自动发送延期结果和新到期日通知。' },
    ],
  },
]

const selected = ref<ExtensionItem>(extensions[0])
const actions = ['通过审批', '驳回申请', '生成延期费用订单', '发送到期提醒']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.extension-page { display: grid; gap: 18px; min-width: 1280px; }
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
.summary-row article, .extension-list article, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.summary-row article { padding: 18px; box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .blue { box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.summary-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.summary-row span, .summary-row small { color: #71818d; }
.summary-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.extension-layout { display: grid; grid-template-columns: minmax(0,1fr) 380px; gap: 16px; align-items: start; }
.extension-list, .detail-panel { display: grid; gap: 16px; }
.extension-list article { padding: 20px; cursor: pointer; transition: .18s ease; }
.extension-list article.active, .extension-list article:hover { border-color: rgba(31,154,120,.45); transform: translateY(-2px); }
.extension-head, .detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.customer-cell { display: flex; align-items: center; gap: 12px; }
.customer-cell img { width: 54px; height: 54px; border-radius: 18px; object-fit: cover; }
.customer-cell span, .detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.customer-cell h2, .detail-head h2 { margin: 6px 0 0; color: #172033; font-size: 22px; }
.date-compare { display: grid; grid-template-columns: 1fr 44px 1fr; gap: 12px; align-items: center; margin: 18px 0; }
.date-compare div { padding: 16px; border-radius: 16px; background: #f8faf9; }
.date-compare b { display: grid; place-items: center; width: 42px; height: 42px; border-radius: 50%; color: #fff; background: #18a879; }
.date-compare span, .date-compare strong { display: block; }
.date-compare span { color: #75838f; font-size: 12px; }
.date-compare strong { margin-top: 7px; color: #172033; font-size: 18px; }
.meta-grid { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; }
.meta-grid div { padding: 13px; border-radius: 14px; background: #f8faf9; }
.meta-grid span, .meta-grid strong { display: block; }
.meta-grid span { color: #75838f; font-size: 12px; }
.meta-grid strong { margin-top: 6px; color: #172033; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg,#fff,#f3fbf7); }
.detail-head p { margin: 6px 0 0; color: #657583; }
.days-box { display: grid; place-items: center; margin-top: 16px; padding: 24px; border-radius: 18px; color: #fff; background: linear-gradient(135deg,#172033,#18a879); }
.days-box strong { font-size: 42px; }
.days-box span { margin-top: 8px; color: rgba(255,255,255,.82); text-align: center; line-height: 1.5; }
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
