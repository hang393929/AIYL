<template>
  <section class="channel-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">渠道管理 / 渠道列表</p>
        <h1>渠道经营总览</h1>
        <p>统一管理医院、科室、月子中心、门店、员工二维码、活动二维码和推荐人渠道，持续跟踪合作关系、获客质量、转化效率、合同期限与结算风险。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开渠道分组配置')">渠道分组</el-button>
        <el-button @click="notice('已导出渠道经营数据')">导出</el-button>
        <el-button type="primary" @click="openCreate">新增渠道</el-button>
      </div>
    </header>

    <section class="toolbar">
      <el-input v-model="keyword" placeholder="搜索渠道名称 / 编号 / 联系人 / 医院" clearable />
      <el-select v-model="channelType" placeholder="渠道类型" clearable>
        <el-option label="医院" value="医院" />
        <el-option label="医院科室" value="医院科室" />
        <el-option label="月子中心" value="月子中心" />
        <el-option label="员工二维码" value="员工二维码" />
        <el-option label="推荐人" value="推荐人" />
      </el-select>
      <el-select placeholder="合作状态" clearable>
        <el-option label="合作中" value="active" />
        <el-option label="待签约" value="pending" />
        <el-option label="即将到期" value="expiring" />
        <el-option label="已暂停" value="paused" />
      </el-select>
      <el-select placeholder="归属区域" clearable>
        <el-option label="华东一区" value="east-1" />
        <el-option label="华东二区" value="east-2" />
        <el-option label="总部直营" value="headquarters" />
      </el-select>
      <el-select placeholder="结算风险" clearable>
        <el-option label="正常" value="normal" />
        <el-option label="待对账" value="reconcile" />
        <el-option label="存在异常" value="risk" />
      </el-select>
      <el-button type="primary" @click="notice('已按当前条件查询')">查询</el-button>
      <el-button @click="resetFilters">重置</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <div>
          <span>{{ item.label }}</span>
          <em>{{ item.change }}</em>
        </div>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <section class="performance-board">
      <div class="board-title">
        <div>
          <strong>渠道结构与经营质量</strong>
          <span>近30天有效获客与首单转化，不以单纯客户数量评价渠道</span>
        </div>
        <el-radio-group v-model="period" size="small">
          <el-radio-button label="近30天" value="近30天" />
          <el-radio-button label="本季度" value="本季度" />
        </el-radio-group>
      </div>
      <div class="performance-content">
        <div class="type-distribution">
          <div class="donut">
            <div>
              <strong>126</strong>
              <span>有效渠道</span>
            </div>
          </div>
          <div class="legend">
            <p v-for="item in distribution" :key="item.name">
              <i :style="{ background: item.color }"></i>
              <span>{{ item.name }}</span>
              <strong>{{ item.count }}</strong>
              <small>{{ item.percent }}</small>
            </p>
          </div>
        </div>
        <div class="ranking">
          <div v-for="(item, index) in ranking" :key="item.name">
            <b>{{ index + 1 }}</b>
            <span>
              <strong>{{ item.name }}</strong>
              <small>{{ item.type }} · 有效客户 {{ item.customers }} 人</small>
            </span>
            <div><i :style="{ width: item.rate }"></i></div>
            <em>{{ item.rate }}</em>
          </div>
        </div>
        <div class="alerts">
          <strong>经营提醒</strong>
          <p v-for="alert in alerts" :key="alert.title" :class="{ danger: alert.danger }">
            <b>{{ alert.value }}</b>
            <span><strong>{{ alert.title }}</strong><small>{{ alert.text }}</small></span>
          </p>
        </div>
      </div>
    </section>

    <div class="content-layout">
      <main class="list-card">
        <div class="card-title">
          <div>
            <strong>渠道档案</strong>
            <span>共 168 个渠道，当前显示重点合作与待处理渠道</span>
          </div>
          <div class="view-tabs">
            <button class="active">全部</button>
            <button>重点渠道</button>
            <button>待续签</button>
            <button>异常渠道</button>
          </div>
        </div>

        <div class="batch-bar">
          <label><input type="checkbox" /> 已选 0 项</label>
          <button @click="notice('已批量分配负责人')">分配负责人</button>
          <button @click="notice('已设置渠道分组')">设置分组</button>
          <button @click="notice('已发起合同续签提醒')">合同提醒</button>
          <span>字段涉及合同和结算信息，导出与查看需对应权限。</span>
        </div>

        <div class="channel-list">
          <article
            v-for="channel in filteredChannels"
            :key="channel.no"
            :class="{ active: selected.no === channel.no }"
            @click="selected = channel"
          >
            <input type="checkbox" @click.stop />
            <div class="channel-identity">
              <div class="channel-logo" :class="channel.tone">{{ channel.shortName }}</div>
              <div>
                <span>{{ channel.no }} · {{ channel.region }}</span>
                <h2>{{ channel.name }}</h2>
                <p>{{ channel.type }} · 联系人 {{ channel.contact }}</p>
              </div>
            </div>
            <div class="metric">
              <span>近30天获客</span>
              <strong>{{ channel.leads }}</strong>
              <small>有效 {{ channel.validLeads }}</small>
            </div>
            <div class="metric">
              <span>首单转化</span>
              <strong>{{ channel.conversion }}</strong>
              <small>实收 {{ channel.receipts }}</small>
            </div>
            <div class="metric">
              <span>合作合同</span>
              <strong>{{ channel.contract }}</strong>
              <small :class="{ warn: channel.contractWarn }">{{ channel.expiry }}</small>
            </div>
            <div class="metric">
              <span>归属负责人</span>
              <strong>{{ channel.owner }}</strong>
              <small>{{ channel.store }}</small>
            </div>
            <div class="state-cell">
              <el-tag :type="channel.statusType">{{ channel.status }}</el-tag>
              <small :class="{ warn: channel.risk !== '正常' }">{{ channel.risk }}</small>
            </div>
            <el-dropdown trigger="click" @click.stop>
              <button class="more-btn">•••</button>
              <template #dropdown>
                <el-dropdown-menu>
                  <el-dropdown-item @click="notice('已打开渠道详情')">查看详情</el-dropdown-item>
                  <el-dropdown-item @click="notice('已打开编辑渠道')">编辑渠道</el-dropdown-item>
                  <el-dropdown-item @click="notice('已打开渠道客户')">渠道客户</el-dropdown-item>
                </el-dropdown-menu>
              </template>
            </el-dropdown>
          </article>
        </div>

        <div class="pagination">
          <span>共 168 条渠道记录</span>
          <div><button>上一页</button><button class="active">1</button><button>2</button><button>3</button><button>下一页</button></div>
        </div>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前渠道</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.no }} · {{ selected.type }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="focus-metrics">
            <div><strong>{{ selected.conversion }}</strong><span>首单转化率</span></div>
            <div><strong>{{ selected.receipts }}</strong><span>近30天实收</span></div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title"><strong>合作档案</strong><span>基础关系</span></div>
          <div class="info-list">
            <p v-for="row in selected.profile" :key="row.label"><span>{{ row.label }}</span><strong>{{ row.value }}</strong></p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title"><strong>转化漏斗</strong><span>近30天</span></div>
          <div class="funnel">
            <div v-for="row in selected.funnel" :key="row.label">
              <span>{{ row.label }}</span><strong>{{ row.value }}</strong>
              <i><b :style="{ width: row.percent }"></b></i>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title"><strong>合同与结算</strong><span>风险检查</span></div>
          <div class="risk-list">
            <p v-for="row in selected.finance" :key="row.title" :class="{ warn: row.warn }">
              <strong>{{ row.title }}</strong><span>{{ row.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card action-card">
          <button class="primary" @click="notice('已打开渠道详情')">渠道详情</button>
          <button @click="notice('已打开渠道客户')">渠道客户</button>
          <button @click="notice('已创建渠道跟进任务')">创建跟进</button>
          <button @click="notice('已打开合同档案')">合同档案</button>
        </section>
      </aside>
    </div>

    <el-dialog v-model="createVisible" title="新增渠道" width="620px">
      <el-form label-position="top">
        <div class="dialog-grid">
          <el-form-item label="渠道名称"><el-input placeholder="请输入渠道名称" /></el-form-item>
          <el-form-item label="渠道类型"><el-select placeholder="请选择"><el-option label="医院" value="hospital" /><el-option label="医院科室" value="department" /><el-option label="推荐人" value="referrer" /></el-select></el-form-item>
          <el-form-item label="联系人"><el-input placeholder="请输入联系人" /></el-form-item>
          <el-form-item label="联系电话"><el-input placeholder="请输入联系电话" /></el-form-item>
          <el-form-item label="归属负责人"><el-select placeholder="请选择负责人"><el-option label="王海" value="wang" /><el-option label="李佳" value="li" /></el-select></el-form-item>
          <el-form-item label="归属区域"><el-select placeholder="请选择区域"><el-option label="华东一区" value="east1" /><el-option label="华东二区" value="east2" /></el-select></el-form-item>
        </div>
      </el-form>
      <template #footer>
        <el-button @click="createVisible = false">取消</el-button>
        <el-button type="primary" @click="saveChannel">保存渠道</el-button>
      </template>
    </el-dialog>
  </section>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface ChannelItem {
  no: string
  name: string
  shortName: string
  type: string
  tone: string
  region: string
  contact: string
  leads: string
  validLeads: string
  conversion: string
  receipts: string
  contract: string
  expiry: string
  contractWarn?: boolean
  owner: string
  store: string
  status: string
  statusType: TagType
  risk: string
  profile: Array<{ label: string; value: string }>
  funnel: Array<{ label: string; value: string; percent: string }>
  finance: Array<{ title: string; text: string; warn?: boolean }>
}

const keyword = ref('')
const channelType = ref('')
const period = ref('近30天')
const createVisible = ref(false)

const summary = [
  { label: '全部渠道', value: '168个', hint: '有效合作渠道 126 个', change: '本月新增 12', tone: 'blue' },
  { label: '近30天有效获客', value: '1,286人', hint: '完成授权且已建立客户档案', change: '环比 +18.6%', tone: 'green' },
  { label: '首单实收', value: '¥862,400', hint: '渠道客户有效首笔收款', change: '转化率 36.8%', tone: 'purple' },
  { label: '待处理事项', value: '19项', hint: '合同续签 7 · 对账异常 4', change: '今日新增 3', tone: 'orange' },
]

const distribution = [
  { name: '医院及科室', count: '42', percent: '33.3%', color: '#1fa77b' },
  { name: '月子中心', count: '18', percent: '14.3%', color: '#3b82f6' },
  { name: '员工及推荐人', count: '48', percent: '38.1%', color: '#8b5cf6' },
  { name: '活动及其他', count: '18', percent: '14.3%', color: '#f59e0b' },
]

const ranking = [
  { name: '市妇幼产后康复科', type: '医院科室', customers: '186', rate: '62.8%' },
  { name: '滨江悦子月子中心', type: '月子中心', customers: '142', rate: '54.2%' },
  { name: '省妇保乳腺健康中心', type: '医院', customers: '98', rate: '48.6%' },
  { name: '张晓丽专属二维码', type: '员工二维码', customers: '76', rate: '43.5%' },
]

const alerts = [
  { value: '7', title: '合同即将到期', text: '未来30天内需完成续签确认' },
  { value: '4', title: '结算数据异常', text: '分成金额与合同规则不一致', danger: true },
  { value: '8', title: '渠道活跃下降', text: '连续两周有效获客下降超过30%' },
]

const channels: ChannelItem[] = [
  {
    no: 'QD20260018', name: '市妇幼产后康复科', shortName: '妇幼', type: '医院科室', tone: 'green', region: '华东一区', contact: '王主任 138****2218',
    leads: '218人', validLeads: '186人', conversion: '62.8%', receipts: '¥286,800', contract: '2026-V2', expiry: '有效至 2026-12-31',
    owner: '王海', store: '滨江旗舰店', status: '合作中', statusType: 'success', risk: '正常',
    profile: [{ label: '合作医院', value: '杭州市妇幼保健院' }, { label: '合作起始', value: '2024-03-18' }, { label: '驻点配置', value: '2名 · 每周5天' }, { label: '客户归属', value: '滨江旗舰店' }],
    funnel: [{ label: '渠道留资', value: '218', percent: '100%' }, { label: '完成授权', value: '186', percent: '85%' }, { label: '完成评估', value: '154', percent: '71%' }, { label: '首单支付', value: '117', percent: '54%' }],
    finance: [{ title: '分成规则正常', text: '按有效实收金额 12%，合同版本 2026-V2。' }, { title: '本期待结算 ¥34,416', text: '预计 7 月 5 日进入医院结算单。' }],
  },
  {
    no: 'QD20260026', name: '滨江悦子月子中心', shortName: '悦子', type: '月子中心', tone: 'blue', region: '华东一区', contact: '陈经理 137****0912',
    leads: '174人', validLeads: '142人', conversion: '54.2%', receipts: '¥198,600', contract: '2025-V3', expiry: '28天后到期', contractWarn: true,
    owner: '李佳', store: '滨江旗舰店', status: '即将到期', statusType: 'warning', risk: '待续签',
    profile: [{ label: '合作机构', value: '滨江悦子母婴护理中心' }, { label: '合作起始', value: '2023-08-10' }, { label: '合作方式', value: '驻点咨询 + 活动' }, { label: '客户归属', value: '滨江旗舰店' }],
    funnel: [{ label: '渠道留资', value: '174', percent: '100%' }, { label: '完成授权', value: '142', percent: '82%' }, { label: '完成评估', value: '106', percent: '61%' }, { label: '首单支付', value: '77', percent: '44%' }],
    finance: [{ title: '合同即将到期', text: '当前合同将在 2026-07-22 到期，请尽快确认续签。', warn: true }, { title: '结算状态正常', text: '本期对账已完成，待结算 ¥19,860。' }],
  },
  {
    no: 'QD20260031', name: '省妇保乳腺健康中心', shortName: '省保', type: '医院', tone: 'purple', region: '华东二区', contact: '赵老师 139****7632',
    leads: '126人', validLeads: '98人', conversion: '48.6%', receipts: '¥156,200', contract: '2026-V1', expiry: '有效至 2027-02-28',
    owner: '周敏', store: '城西服务中心', status: '合作中', statusType: 'success', risk: '待对账',
    profile: [{ label: '合作医院', value: '浙江省妇女保健院' }, { label: '合作起始', value: '2025-01-12' }, { label: '合作方式', value: '转介合作' }, { label: '客户归属', value: '城西服务中心' }],
    funnel: [{ label: '渠道留资', value: '126', percent: '100%' }, { label: '完成授权', value: '98', percent: '78%' }, { label: '完成评估', value: '82', percent: '65%' }, { label: '首单支付', value: '48', percent: '38%' }],
    finance: [{ title: '6月对账待确认', text: '存在 2 笔客户归属待医院渠道负责人确认。', warn: true }, { title: '分成暂缓计算', text: '确认客户归属后自动进入分成计算。' }],
  },
  {
    no: 'QD20260108', name: '张晓丽专属二维码', shortName: '张', type: '员工二维码', tone: 'orange', region: '总部直营', contact: '张晓丽 136****9821',
    leads: '92人', validLeads: '76人', conversion: '43.5%', receipts: '¥86,800', contract: '内部渠道', expiry: '长期有效',
    owner: '张晓丽', store: '上海静安店', status: '合作中', statusType: 'success', risk: '正常',
    profile: [{ label: '所属员工', value: '张晓丽 · 健康顾问' }, { label: '启用时间', value: '2025-11-20' }, { label: '二维码场景', value: '线下活动及转介绍' }, { label: '客户归属', value: '上海静安店' }],
    funnel: [{ label: '扫码留资', value: '92', percent: '100%' }, { label: '完成授权', value: '76', percent: '83%' }, { label: '完成评估', value: '58', percent: '63%' }, { label: '首单支付', value: '33', percent: '36%' }],
    finance: [{ title: '获客奖励规则正常', text: '首笔有效收款后计算获客奖励。' }, { title: '本月奖励待审核', text: '共 18 笔，合计 ¥3,600。' }],
  },
]

const selected = ref(channels[0])

const filteredChannels = computed(() => channels.filter((item) => {
  const matchesKeyword = !keyword.value || `${item.name}${item.no}${item.contact}`.includes(keyword.value)
  const matchesType = !channelType.value || item.type === channelType.value
  return matchesKeyword && matchesType
}))

const notice = (message: string) => ElMessage.success(message)
const openCreate = () => { createVisible.value = true }
const saveChannel = () => { createVisible.value = false; notice('渠道已保存，等待完善合同与分成规则') }
const resetFilters = () => { keyword.value = ''; channelType.value = ''; notice('筛选条件已重置') }
</script>

<style scoped lang="scss">
.channel-page { min-width: 1280px; color: #172338; }
.page-hero { display: flex; justify-content: space-between; gap: 28px; padding: 30px 32px; border: 1px solid #dde9e6; border-radius: 22px; background: radial-gradient(circle at 89% 0, rgba(33, 165, 122, .15), transparent 30%), linear-gradient(135deg, #f0faf7, #fff 58%, #f4f8ff); box-shadow: 0 18px 46px rgba(33, 52, 70, .08); }
.eyebrow { margin: 0 0 8px; color: #15956d; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 0 0 12px; font-size: 32px; }
.page-hero p:last-child { max-width: 820px; margin: 0; color: #667586; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; white-space: nowrap; }
.toolbar { display: grid; grid-template-columns: 1.5fr repeat(4, .76fr) auto auto; gap: 12px; margin: 18px 0; padding: 18px; border: 1px solid #edf1f5; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26, 42, 68, .05); }
.summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
.summary-grid article { padding: 20px; border: 1px solid #edf1f4; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26, 42, 68, .05); }
.summary-grid article > div { display: flex; justify-content: space-between; color: #778491; }
.summary-grid em { padding: 4px 8px; border-radius: 999px; background: #f3f6f7; font-size: 12px; font-style: normal; }
.summary-grid strong { display: block; margin: 12px 0 6px; font-size: 28px; }
.summary-grid small { color: #84909c; }
.summary-grid .blue strong { color: #2563eb; } .summary-grid .green strong { color: #15956d; } .summary-grid .purple strong { color: #7c3aed; } .summary-grid .orange strong { color: #e98b13; }
.performance-board, .list-card, .detail-card { border: 1px solid #edf1f5; border-radius: 20px; background: #fff; box-shadow: 0 16px 40px rgba(26, 42, 68, .06); }
.performance-board { margin-bottom: 18px; padding: 22px; }
.board-title, .card-title, .panel-title, .focus-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; }
.board-title strong, .card-title strong, .panel-title strong { display: block; font-size: 18px; }
.board-title span, .card-title span, .panel-title span, .focus-head span { display: block; margin-top: 6px; color: #7b8794; font-size: 13px; }
.performance-content { display: grid; grid-template-columns: 330px minmax(420px, 1fr) 290px; gap: 24px; margin-top: 20px; }
.type-distribution { display: grid; grid-template-columns: 148px 1fr; gap: 16px; align-items: center; }
.donut { display: grid; place-items: center; width: 140px; height: 140px; border-radius: 50%; background: radial-gradient(circle, #fff 0 51%, transparent 52%), conic-gradient(#1fa77b 0 33%, #3b82f6 33% 47%, #8b5cf6 47% 85%, #f59e0b 85%); }
.donut strong, .donut span { display: block; text-align: center; } .donut strong { font-size: 27px; } .donut span { color: #7b8794; font-size: 12px; }
.legend { display: grid; gap: 9px; }
.legend p { display: grid; grid-template-columns: 8px 1fr auto; gap: 7px; align-items: center; margin: 0; font-size: 12px; }
.legend i { width: 7px; height: 7px; border-radius: 50%; } .legend small { grid-column: 2 / -1; color: #8995a1; }
.ranking { display: grid; gap: 10px; }
.ranking > div { display: grid; grid-template-columns: 26px minmax(180px, 1fr) 120px 45px; gap: 10px; align-items: center; }
.ranking b { display: grid; place-items: center; width: 24px; height: 24px; border-radius: 8px; color: #15956d; background: #eaf8f3; }
.ranking span strong, .ranking span small { display: block; } .ranking span small { margin-top: 3px; color: #84909c; }
.ranking > div > div { height: 7px; border-radius: 999px; background: #edf2f1; overflow: hidden; } .ranking i { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #22aa7f, #55c9ae); }
.ranking em { color: #15956d; font-style: normal; font-weight: 700; }
.alerts { padding: 16px; border-radius: 16px; background: #f7faf9; }
.alerts > strong { font-size: 15px; }
.alerts p { display: grid; grid-template-columns: 38px 1fr; gap: 10px; margin: 12px 0 0; }
.alerts p > b { display: grid; place-items: center; height: 38px; border-radius: 12px; color: #d7800e; background: #fff4df; font-size: 18px; }
.alerts p.danger > b { color: #d94b4b; background: #fff0ef; }
.alerts span strong, .alerts span small { display: block; } .alerts span small { margin-top: 3px; color: #7b8794; line-height: 1.4; }
.content-layout { display: grid; grid-template-columns: minmax(0, 1fr) 365px; gap: 18px; align-items: start; }
.list-card { padding: 22px; }
.view-tabs { display: flex; gap: 6px; padding: 4px; border-radius: 999px; background: #f3f6f7; }
.view-tabs button { padding: 7px 12px; border: 0; border-radius: 999px; color: #71808d; background: transparent; cursor: pointer; } .view-tabs .active { color: #117c5d; background: #fff; box-shadow: 0 6px 16px rgba(31,45,43,.08); }
.batch-bar { display: flex; align-items: center; gap: 9px; margin-top: 18px; padding: 12px 14px; border-radius: 14px; background: #f7f9fa; }
.batch-bar label { font-weight: 700; } .batch-bar button { padding: 7px 10px; border: 1px solid #dce5e5; border-radius: 9px; background: #fff; cursor: pointer; }
.batch-bar span { margin-left: auto; color: #83909c; font-size: 12px; }
.channel-list { display: grid; gap: 11px; margin-top: 14px; }
.channel-list article { display: grid; grid-template-columns: 18px minmax(260px, 1.3fr) repeat(4, minmax(105px, .62fr)) 90px auto; gap: 12px; align-items: center; padding: 15px; border: 1px solid #ebf0f2; border-radius: 17px; background: #fbfcfd; cursor: pointer; transition: .2s ease; }
.channel-list article:hover, .channel-list article.active { border-color: rgba(21,149,109,.38); background: #fff; box-shadow: 0 16px 32px rgba(41,54,70,.08); transform: translateY(-1px); }
.channel-identity { display: flex; gap: 11px; align-items: center; min-width: 0; }
.channel-logo { display: grid; place-items: center; width: 48px; height: 48px; flex: 0 0 auto; border-radius: 15px; color: #fff; font-weight: 800; }
.channel-logo.green { background: linear-gradient(135deg, #138a66, #44c99d); } .channel-logo.blue { background: linear-gradient(135deg, #2c64d8, #65a7ff); } .channel-logo.purple { background: linear-gradient(135deg, #7444c6, #ad7cf0); } .channel-logo.orange { background: linear-gradient(135deg, #e78a12, #f6be55); }
.channel-identity span, .channel-identity p { color: #84909c; font-size: 12px; } .channel-identity h2 { margin: 4px 0; font-size: 16px; } .channel-identity p { margin: 0; }
.metric span, .metric strong, .metric small, .state-cell small { display: block; } .metric span { color: #8a96a1; font-size: 11px; } .metric strong { margin-top: 5px; font-size: 14px; } .metric small, .state-cell small { margin-top: 4px; color: #7a8794; line-height: 1.35; }
.metric small.warn, .state-cell small.warn { color: #df7f0a; }
.state-cell { text-align: center; }
.more-btn { width: 32px; height: 32px; border: 1px solid #e0e7e8; border-radius: 9px; background: #fff; cursor: pointer; }
.pagination { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; color: #7d8995; } .pagination div { display: flex; gap: 6px; }
.pagination button { min-width: 34px; height: 32px; border: 1px solid #e1e7e9; border-radius: 8px; background: #fff; cursor: pointer; } .pagination button.active { color: #fff; border-color: #15956d; background: #15956d; }
.detail-panel { position: sticky; top: 84px; display: grid; gap: 16px; }
.detail-card { padding: 20px; }
.detail-card.focus { color: #fff; background: linear-gradient(150deg, #173e36, #1f6855 58%, #27866c); }
.focus h2 { margin: 8px 0 4px; font-size: 23px; } .focus p { margin: 0; color: rgba(255,255,255,.7); }
.focus-metrics { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 20px; }
.focus-metrics div { padding: 14px; border-radius: 14px; background: rgba(255,255,255,.1); } .focus-metrics strong, .focus-metrics span { display: block; } .focus-metrics strong { font-size: 22px; } .focus-metrics span { margin-top: 5px; color: rgba(255,255,255,.68); font-size: 12px; }
.info-list, .funnel, .risk-list { display: grid; gap: 10px; margin-top: 15px; }
.info-list p { display: flex; justify-content: space-between; gap: 12px; margin: 0; padding: 10px 0; border-bottom: 1px solid #edf1f3; } .info-list span { color: #788692; }
.funnel > div { display: grid; grid-template-columns: 1fr auto; gap: 7px 12px; } .funnel span { color: #73818e; } .funnel i { grid-column: 1 / -1; height: 7px; overflow: hidden; border-radius: 999px; background: #edf2f1; } .funnel b { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #20a77d, #5acdb0); }
.risk-list p { margin: 0; padding: 12px; border-radius: 13px; background: #f7faf9; } .risk-list strong, .risk-list span { display: block; } .risk-list span { margin-top: 5px; color: #71808d; line-height: 1.5; } .risk-list p.warn { background: #fff6ec; } .risk-list p.warn strong { color: #d97b08; }
.action-card { display: grid; grid-template-columns: repeat(2, 1fr); gap: 9px; } .action-card button { padding: 11px 8px; border: 0; border-radius: 11px; color: #53636f; background: #f2f6f5; cursor: pointer; } .action-card button.primary { color: #fff; background: #15956d; }
.dialog-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0 16px; }
.dialog-grid :deep(.el-select) { width: 100%; }
</style>
