<template>
  <section class="list-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">预约排班 / 预约列表</p>
        <h1>预约列表</h1>
        <p>集中管理预约创建、到店签到、服务开始、爽约、取消、上门服务和风险确认，帮助前台快速处理当天和未来预约。</p>
      </div>
      <div class="hero-actions">
        <el-button>批量导入</el-button>
        <el-button>批量提醒</el-button>
        <el-button type="primary" @click="notice('已打开新建预约')">新建预约</el-button>
      </div>
    </header>

    <section class="filter-card">
      <el-input placeholder="搜索客户 / 手机号 / 预约编号 / 调理师" clearable />
      <el-select placeholder="预约状态" clearable>
        <el-option label="待确认" value="pending" />
        <el-option label="待签到" value="checkin" />
        <el-option label="服务中" value="serving" />
        <el-option label="已完成" value="done" />
        <el-option label="已爽约" value="missed" />
      </el-select>
      <el-select placeholder="所属门店" clearable>
        <el-option label="上海静安产后恢复中心" value="shanghai" />
        <el-option label="杭州西湖健康调理中心" value="hangzhou" />
      </el-select>
      <el-date-picker type="daterange" start-placeholder="预约开始" end-placeholder="预约结束" />
      <el-button type="primary">查询</el-button>
      <el-button>重置</el-button>
    </section>

    <section class="status-row">
      <article v-for="item in statusCards" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="list-layout">
      <main class="table-card">
        <div class="table-actions">
          <div>
            <el-button>批量发送提醒</el-button>
            <el-button>批量分配调理师</el-button>
            <el-button>导出列表</el-button>
          </div>
          <span>共 428 条预约记录</span>
        </div>

        <el-table :data="appointments" row-key="no" @row-click="selectRow">
          <el-table-column type="selection" width="44" />
          <el-table-column label="预约信息" min-width="230">
            <template #default="{ row }">
              <div class="appointment-cell">
                <strong>{{ row.no }}</strong>
                <span>{{ row.time }} · {{ row.store }}</span>
              </div>
            </template>
          </el-table-column>
          <el-table-column label="客户" min-width="170">
            <template #default="{ row }">
              <div class="customer-cell">
                <img :src="row.avatar" :alt="row.customer" />
                <div>
                  <strong>{{ row.customer }}</strong>
                  <span>{{ row.phone }}</span>
                </div>
              </div>
            </template>
          </el-table-column>
          <el-table-column prop="project" label="服务项目" min-width="170" />
          <el-table-column prop="staff" label="调理师" width="110" />
          <el-table-column prop="room" label="房间/地址" min-width="120" />
          <el-table-column label="风险" width="110">
            <template #default="{ row }">
              <el-tag :type="row.riskType">{{ row.risk }}</el-tag>
            </template>
          </el-table-column>
          <el-table-column label="状态" width="110">
            <template #default="{ row }">
              <el-tag :type="row.statusType">{{ row.status }}</el-tag>
            </template>
          </el-table-column>
          <el-table-column label="操作" width="210">
            <template #default="{ row }">
              <el-button link type="primary" @click.stop="notice(`已查看 ${row.no}`)">查看</el-button>
              <el-button link type="primary" @click.stop="notice(`已为 ${row.customer} 签到`)">签到</el-button>
              <el-button link type="primary" @click.stop="notice('已发送预约提醒')">提醒</el-button>
            </template>
          </el-table-column>
        </el-table>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="detail-head">
            <div>
              <span>当前预约</span>
              <h2>{{ selected.customer }}</h2>
              <p>{{ selected.no }} · {{ selected.project }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="time-box">
            <strong>{{ selected.time }}</strong>
            <span>{{ selected.store }} · {{ selected.room }}</span>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-head">
            <strong>预约检查</strong>
            <span>开始服务前</span>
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
            <strong>下一步动作</strong>
            <span>状态流转</span>
          </div>
          <div class="action-list">
            <button v-for="action in selected.actions" :key="action" @click="notice(`已处理：${action}`)">{{ action }}</button>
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

interface AppointmentRow {
  no: string
  time: string
  store: string
  customer: string
  phone: string
  avatar: string
  project: string
  staff: string
  room: string
  risk: string
  riskType: TagType
  status: string
  statusType: TagType
  checks: Array<{ title: string; text: string; warn?: boolean }>
  actions: string[]
}

const statusCards = [
  { label: '今日预约', value: '42', hint: '待签到 8', tone: 'blue' },
  { label: '待确认', value: '16', hint: '需电话或微信确认', tone: 'orange' },
  { label: '服务中', value: '9', hint: '正在履约', tone: 'green' },
  { label: '风险确认', value: '4', hint: '限制开始服务', tone: 'red' },
]

const appointments: AppointmentRow[] = [
  {
    no: 'AP202606230001',
    time: '今日 09:30-10:30',
    store: '上海静安产后恢复中心',
    customer: '李女士',
    phone: '138****5678',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80',
    project: '产后恢复调理',
    staff: '张晓丽',
    room: 'A01',
    risk: '低风险',
    riskType: 'success',
    status: '已到店',
    statusType: 'success',
    checks: [
      { title: '健康档案', text: '已完成，产后阶段信息完整。' },
      { title: '套餐账户', text: '剩余5次，本次可核销。' },
      { title: '服务禁忌', text: '未命中高风险禁忌。' },
    ],
    actions: ['开始服务', '查看健康档案', '打开服务记录'],
  },
  {
    no: 'AP202606230002',
    time: '今日 11:00-12:00',
    store: '杭州西湖健康调理中心',
    customer: '王女士',
    phone: '139****2210',
    avatar: 'https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80',
    project: '孕期肩颈舒缓',
    staff: '李佳',
    room: 'VIP1',
    risk: '需确认',
    riskType: 'warning',
    status: '待签到',
    statusType: 'warning',
    checks: [
      { title: '孕期确认', text: '需主管确认服务边界后开始。', warn: true },
      { title: '客户提醒', text: '已发送到店提醒，客户未回复。', warn: true },
      { title: '套餐账户', text: '剩余3次，复核后可核销。' },
    ],
    actions: ['电话确认', '主管复核', '发送提醒'],
  },
  {
    no: 'AP202606230003',
    time: '今日 13:30-15:00',
    store: '上海静安产后恢复中心',
    customer: '陈女士',
    phone: '136****8765',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80',
    project: '上门产后回访',
    staff: '王敏',
    room: '浦东新区',
    risk: '低风险',
    riskType: 'success',
    status: '上门中',
    statusType: 'info',
    checks: [
      { title: '路线规划', text: '已规划上门路线。' },
      { title: '客户授权', text: '已确认隐私授权和上门地址。' },
      { title: '回访任务', text: '服务后自动生成回访记录。' },
    ],
    actions: ['查看路线', '联系客户', '填写上门记录'],
  },
]

const selected = ref<AppointmentRow>(appointments[0])

function selectRow(row: AppointmentRow) {
  selected.value = row
}

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.list-page { display: grid; gap: 18px; min-width: 1180px; }
.page-hero {
  display: flex; justify-content: space-between; gap: 18px; padding: 28px;
  border: 1px solid #dcebe7; border-radius: 20px;
  background: linear-gradient(135deg, #f9fcfb, #eef8f5 60%, #fff);
  box-shadow: 0 18px 48px rgba(31,45,43,.07);
}
.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 8px 0 10px; color: #132521; font-size: 34px; }
.page-hero p { max-width: 860px; margin: 0; color: #5f7180; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; }
.filter-card {
  display: grid; grid-template-columns: minmax(300px, 1.6fr) repeat(2, minmax(150px, .8fr)) 260px auto auto;
  gap: 10px; padding: 16px; border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 14px 36px rgba(31,45,43,.05);
}
.status-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
.status-row article, .table-card, .detail-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.status-row article { padding: 18px; box-shadow: inset 0 4px 0 #3b82f6, 0 18px 44px rgba(31,45,43,.05); }
.status-row .orange { box-shadow: inset 0 4px 0 #f2994a, 0 18px 44px rgba(31,45,43,.05); }
.status-row .green { box-shadow: inset 0 4px 0 #18a879, 0 18px 44px rgba(31,45,43,.05); }
.status-row .red { box-shadow: inset 0 4px 0 #ef6b73, 0 18px 44px rgba(31,45,43,.05); }
.status-row span, .status-row small { color: #71818d; }
.status-row strong { display: block; margin: 8px 0; color: #172033; font-size: 30px; }
.list-layout { display: grid; grid-template-columns: minmax(0,1fr) 360px; gap: 16px; align-items: start; }
.table-card { padding: 16px; overflow: hidden; }
.table-actions { display: flex; justify-content: space-between; align-items: center; gap: 14px; margin-bottom: 14px; }
.table-actions span { color: #71818d; }
.appointment-cell strong, .appointment-cell span, .customer-cell strong, .customer-cell span { display: block; }
.appointment-cell strong, .customer-cell strong { color: #172033; }
.appointment-cell span, .customer-cell span { margin-top: 5px; color: #71818d; font-size: 12px; }
.customer-cell { display: flex; align-items: center; gap: 10px; }
.customer-cell img { width: 40px; height: 40px; border-radius: 14px; object-fit: cover; }
.detail-panel { display: grid; gap: 16px; }
.detail-card { padding: 20px; }
.detail-card.focus { background: linear-gradient(135deg, #fff, #f3fbf7); }
.detail-head, .panel-head { display: flex; justify-content: space-between; gap: 12px; }
.detail-head span, .panel-head span { color: #75838f; font-size: 13px; }
.detail-head h2 { margin: 6px 0 8px; color: #152033; font-size: 23px; }
.detail-head p { margin: 0; color: #657583; }
.time-box { margin-top: 16px; padding: 18px; border-radius: 16px; color: #fff; background: linear-gradient(135deg, #172033, #18a879); }
.time-box strong, .time-box span { display: block; }
.time-box span { margin-top: 8px; color: rgba(255,255,255,.82); }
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
