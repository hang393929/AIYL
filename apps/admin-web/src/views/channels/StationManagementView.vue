<template>
  <section class="station-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">渠道管理 / 驻点管理</p>
        <h1>医院母婴驻点管理</h1>
        <p>管理医院母婴合作驻点的排班、签到、点位、授权登记、现场咨询、物料、交接和合规检查。驻点人员只做健康服务咨询与授权衔接，不接触医院诊疗系统。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开驻点规范')">驻点规范</el-button>
        <el-button @click="notice('已导出驻点日报')">导出日报</el-button>
        <el-button type="primary" @click="dialogVisible = true">新增驻点排班</el-button>
      </div>
    </header>

    <section class="today-board">
      <article v-for="item in todayStats" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <section class="toolbar">
      <el-input v-model="keyword" placeholder="搜索医院 / 点位 / 驻点人员 / 科室" clearable />
      <el-select v-model="hospitalFilter" placeholder="所属医院" clearable>
        <el-option label="杭州市妇幼保健院" value="杭州市妇幼保健院" />
        <el-option label="浙江省妇女保健院" value="浙江省妇女保健院" />
        <el-option label="杭州市滨江区妇幼保健院" value="杭州市滨江区妇幼保健院" />
      </el-select>
      <el-select v-model="statusFilter" placeholder="驻点状态" clearable>
        <el-option label="驻点中" value="驻点中" />
        <el-option label="待签到" value="待签到" />
        <el-option label="已结束" value="已结束" />
        <el-option label="异常" value="异常" />
      </el-select>
      <el-date-picker v-model="dateValue" type="date" placeholder="驻点日期" />
      <el-button type="primary" @click="notice('已查询驻点排班')">查询</el-button>
      <el-button @click="resetFilters">重置</el-button>
    </section>

    <div class="station-layout">
      <aside class="site-map">
        <div class="map-title">
          <strong>今日点位</strong>
          <span>按医院与楼层看执行状态</span>
        </div>
        <div v-for="site in siteGroups" :key="site.hospital" class="site-group">
          <div class="site-head">
            <b>{{ site.shortName }}</b>
            <span>
              <strong>{{ site.hospital }}</strong>
              <small>{{ site.active }} 个点位进行中</small>
            </span>
          </div>
          <button v-for="point in site.points" :key="point.name" :class="{ active: selected.point === point.name }" @click="selectPoint(site.hospital, point.name)">
            <span>{{ point.name }}</span>
            <el-tag :type="point.type" size="small">{{ point.status }}</el-tag>
          </button>
        </div>
      </aside>

      <main class="schedule-area">
        <section class="shift-overview">
          <div class="card-title">
            <div>
              <strong>今日驻点排班</strong>
              <span>按签到状态、现场咨询、授权登记和交接完成度排序</span>
            </div>
            <div class="view-tabs">
              <button class="active">全部</button>
              <button>驻点中</button>
              <button>待签到</button>
              <button>异常</button>
            </div>
          </div>

          <div class="shift-list">
            <article v-for="shift in filteredShifts" :key="shift.no" :class="{ active: selected.no === shift.no }" @click="selected = shift">
              <div class="shift-time">
                <strong>{{ shift.time }}</strong>
                <span>{{ shift.duration }}</span>
              </div>
              <div class="shift-main">
                <div class="avatar-row">
                  <img :src="shift.avatar" :alt="shift.staff" />
                  <div>
                    <span>{{ shift.no }} · {{ shift.hospital }}</span>
                    <h2>{{ shift.point }} · {{ shift.staff }}</h2>
                    <p>{{ shift.department }} · {{ shift.scene }}</p>
                  </div>
                </div>
                <div class="tag-row">
                  <span v-for="tag in shift.tags" :key="tag">{{ tag }}</span>
                </div>
              </div>
              <div class="metric">
                <span>现场咨询</span>
                <strong>{{ shift.consults }}</strong>
                <small>{{ shift.consultText }}</small>
              </div>
              <div class="metric">
                <span>授权登记</span>
                <strong>{{ shift.authorized }}</strong>
                <small>{{ shift.authText }}</small>
              </div>
              <div class="metric">
                <span>交接事项</span>
                <strong>{{ shift.handover }}</strong>
                <small :class="{ warn: shift.issueCount > 0 }">{{ shift.handoverText }}</small>
              </div>
              <div class="status-cell">
                <el-tag :type="shift.statusType">{{ shift.status }}</el-tag>
                <small>{{ shift.checkText }}</small>
              </div>
            </article>
          </div>
        </section>

        <section class="execution-grid">
          <article v-for="item in executionCards" :key="item.title" :class="{ warn: item.warn }">
            <strong>{{ item.value }}</strong>
            <span>{{ item.title }}</span>
            <small>{{ item.text }}</small>
          </article>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前驻点</span>
              <h2>{{ selected.point }}</h2>
              <p>{{ selected.hospital }} · {{ selected.staff }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="focus-metrics">
            <div><strong>{{ selected.consults }}</strong><span>现场咨询</span></div>
            <div><strong>{{ selected.authorized }}</strong><span>授权登记</span></div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>签到与点位</strong>
            <span>执行定位</span>
          </div>
          <div class="info-list">
            <p v-for="row in selected.locationRows" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>现场任务</strong>
            <span>今日目标</span>
          </div>
          <div class="task-list">
            <p v-for="task in selected.tasks" :key="task.title" :class="{ done: task.done, warn: task.warn }">
              <b></b>
              <span><strong>{{ task.title }}</strong><small>{{ task.text }}</small></span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>合规检查</strong>
            <span>驻点边界</span>
          </div>
          <div class="compliance-list">
            <p v-for="item in selected.compliance" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>交接记录</strong>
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
          <button class="primary" @click="notice('已打开驻点详情')">驻点详情</button>
          <button @click="notice('已记录现场咨询')">记录咨询</button>
          <button @click="notice('已提交交接')">提交交接</button>
          <button @click="notice('已上报异常')">上报异常</button>
        </section>
      </aside>
    </div>

    <el-dialog v-model="dialogVisible" title="新增驻点排班" width="660px">
      <el-form label-position="top">
        <div class="form-grid">
          <el-form-item label="合作医院">
            <el-select placeholder="请选择医院">
              <el-option label="杭州市妇幼保健院" value="hzfy" />
              <el-option label="浙江省妇女保健院" value="zjsfb" />
            </el-select>
          </el-form-item>
          <el-form-item label="驻点点位"><el-input placeholder="例如：产后门诊咨询台" /></el-form-item>
          <el-form-item label="驻点人员">
            <el-select placeholder="请选择人员">
              <el-option label="张晓丽" value="zhang" />
              <el-option label="李佳" value="li" />
            </el-select>
          </el-form-item>
          <el-form-item label="关联科室"><el-input placeholder="例如：产后健康门诊" /></el-form-item>
          <el-form-item label="开始时间"><el-time-picker placeholder="开始时间" /></el-form-item>
          <el-form-item label="结束时间"><el-time-picker placeholder="结束时间" /></el-form-item>
        </div>
      </el-form>
      <template #footer>
        <el-button @click="dialogVisible = false">取消</el-button>
        <el-button type="primary" @click="saveShift">保存排班</el-button>
      </template>
    </el-dialog>
  </section>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface StationShift {
  no: string
  hospital: string
  point: string
  department: string
  staff: string
  avatar: string
  scene: string
  time: string
  duration: string
  status: string
  statusType: TagType
  tags: string[]
  consults: string
  consultText: string
  authorized: string
  authText: string
  handover: string
  handoverText: string
  issueCount: number
  checkText: string
  locationRows: Array<{ label: string; value: string }>
  tasks: Array<{ title: string; text: string; done?: boolean; warn?: boolean }>
  compliance: Array<{ title: string; text: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const keyword = ref('')
const hospitalFilter = ref('')
const statusFilter = ref('')
const dateValue = ref('')
const dialogVisible = ref(false)

const todayStats = [
  { label: '今日驻点', value: '18场', hint: '13场进行中 · 3场待签到', tone: 'blue' },
  { label: '驻点人员', value: '12人', hint: '含医院渠道与健康顾问', tone: 'green' },
  { label: '现场咨询', value: '126人', hint: '母婴健康服务咨询', tone: 'purple' },
  { label: '授权登记', value: '84人', hint: '授权完成率 91.3%', tone: 'orange' },
  { label: '交接待办', value: '9项', hint: '含客户跟进与院方确认', tone: 'red' },
]

const siteGroups = [
  {
    hospital: '杭州市妇幼保健院',
    shortName: '市妇幼',
    active: 4,
    points: [
      { name: '产后门诊咨询台', status: '驻点中', type: 'success' as TagType },
      { name: '产科住院部宣教点', status: '驻点中', type: 'success' as TagType },
      { name: '母婴健康中心活动区', status: '待签到', type: 'warning' as TagType },
    ],
  },
  {
    hospital: '浙江省妇女保健院',
    shortName: '省妇保',
    active: 3,
    points: [
      { name: '产科门诊咨询位', status: '驻点中', type: 'success' as TagType },
      { name: '健康宣教室', status: '异常', type: 'danger' as TagType },
    ],
  },
  {
    hospital: '杭州市滨江区妇幼保健院',
    shortName: '滨江',
    active: 2,
    points: [
      { name: '孕产健康宣教室', status: '试运行', type: 'info' as TagType },
      { name: '产科门诊入口', status: '已结束', type: 'info' as TagType },
    ],
  },
]

const shifts: StationShift[] = [
  {
    no: 'ST202606240001',
    hospital: '杭州市妇幼保健院',
    point: '产后门诊咨询台',
    department: '产后健康门诊',
    staff: '张晓丽',
    avatar: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=120&q=80',
    scene: '产后恢复需求登记',
    time: '09:00-16:00',
    duration: '7小时',
    status: '驻点中',
    statusType: 'success',
    tags: ['重点点位', '每周5天', '授权稳定'],
    consults: '38人',
    consultText: '较昨日 +12%',
    authorized: '29人',
    authText: '授权率 92%',
    handover: '2项',
    handoverText: '待顾问跟进',
    issueCount: 0,
    checkText: '已签到 08:52',
    locationRows: [
      { label: '签到位置', value: '产后门诊2楼咨询台' },
      { label: '院方联系人', value: '王主任' },
      { label: '物料状态', value: '宣教手册 36 份' },
      { label: '结束交接', value: '16:20 前提交' },
    ],
    tasks: [
      { title: '完成现场咨询登记', text: '咨询客户需区分已授权与未授权。', done: true },
      { title: '首次评估预约', text: '对授权客户确认门店和时间。', done: true },
      { title: '服务后续交接', text: '2名客户需交给归属顾问继续跟进。' },
    ],
    compliance: [
      { title: '话术边界正常', text: '未使用诊断、治疗、保证效果等敏感表达。' },
      { title: '授权留痕完整', text: '已授权客户均有授权时间和来源记录。' },
    ],
    timeline: [
      { time: '08:52', text: '张晓丽完成到院签到。', done: true },
      { time: '10:30', text: '完成首批咨询客户登记 16 人。', done: true },
      { time: '13:40', text: '新增2条顾问跟进事项。' },
    ],
  },
  {
    no: 'ST202606240002',
    hospital: '杭州市妇幼保健院',
    point: '产科住院部宣教点',
    department: '产科住院部',
    staff: '李佳',
    avatar: 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=120&q=80',
    scene: '出院后健康管理',
    time: '10:00-15:00',
    duration: '5小时',
    status: '驻点中',
    statusType: 'success',
    tags: ['出院宣教', '回访任务', '风险提示'],
    consults: '24人',
    consultText: '出院咨询为主',
    authorized: '17人',
    authText: '授权率 89%',
    handover: '3项',
    handoverText: '含1条风险提醒',
    issueCount: 1,
    checkText: '已签到 09:48',
    locationRows: [
      { label: '签到位置', value: '住院部7楼宣教角' },
      { label: '院方联系人', value: '李护士长' },
      { label: '物料状态', value: '出院后健康管理卡 18 份' },
      { label: '结束交接', value: '15:20 前提交' },
    ],
    tasks: [
      { title: '出院后回访建档', text: '授权客户生成24小时内回访任务。', done: true },
      { title: '高风险提示交接', text: '1名客户需专业人员人工确认后再服务建议。', warn: true },
      { title: '宣教物料补充', text: '剩余物料不足，明日需补充。' },
    ],
    compliance: [
      { title: '风险客户已限制自动推荐', text: '待人工确认，不自动发布报告或预约高风险项目。', warn: true },
      { title: '未接触病历信息', text: '仅记录客户自主填写的授权资料。' },
    ],
    timeline: [
      { time: '09:48', text: '李佳完成到院签到。', done: true },
      { time: '11:10', text: '登记出院后回访客户 9 人。', done: true },
      { time: '12:25', text: '上报1条风险提示，待审核人员确认。', warn: true },
    ],
  },
  {
    no: 'ST202606240003',
    hospital: '浙江省妇女保健院',
    point: '健康宣教室',
    department: '母婴健康中心',
    staff: '陈婷婷',
    avatar: 'https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&w=120&q=80',
    scene: '母婴主题活动',
    time: '14:00-17:30',
    duration: '3.5小时',
    status: '异常',
    statusType: 'danger',
    tags: ['活动点位', '物料待审', '院方确认'],
    consults: '0人',
    consultText: '活动暂缓',
    authorized: '0人',
    authText: '未开始',
    handover: '2项',
    handoverText: '物料与场地待确认',
    issueCount: 2,
    checkText: '未签到',
    locationRows: [
      { label: '计划位置', value: '健康宣教室A区' },
      { label: '院方联系人', value: '赵老师' },
      { label: '物料状态', value: '海报文案待院方审核' },
      { label: '异常原因', value: '场地临时占用' },
    ],
    tasks: [
      { title: '确认活动场地', text: '需院方确认是否调整到B区。', warn: true },
      { title: '物料合规审核', text: '活动文案需去除夸大效果表达。', warn: true },
      { title: '通知报名客户', text: '确认延期后发送活动调整通知。' },
    ],
    compliance: [
      { title: '活动暂停执行', text: '未通过院方场地和物料确认前不得开展。', warn: true },
      { title: '外宣内容待审', text: '需完成院方和内部合规审核。', warn: true },
    ],
    timeline: [
      { time: '12:05', text: '院方通知宣教室场地临时占用。', warn: true },
      { time: '12:20', text: '已通知渠道负责人协调。', warn: true },
      { time: '13:00', text: '待确认是否调整活动时间。' },
    ],
  },
  {
    no: 'ST202606240004',
    hospital: '杭州市滨江区妇幼保健院',
    point: '孕产健康宣教室',
    department: '孕产健康宣教室',
    staff: '周敏',
    avatar: 'https://images.unsplash.com/photo-1551836022-deb4988cc6c0?auto=format&fit=crop&w=120&q=80',
    scene: '孕产健康宣教',
    time: '09:30-12:00',
    duration: '2.5小时',
    status: '已结束',
    statusType: 'info',
    tags: ['试运行', '宣教课', '低打扰'],
    consults: '18人',
    consultText: '试运行点位',
    authorized: '11人',
    authText: '授权率 86%',
    handover: '1项',
    handoverText: '待预约确认',
    issueCount: 0,
    checkText: '已签退 12:12',
    locationRows: [
      { label: '签到位置', value: '孕产健康宣教室' },
      { label: '院方联系人', value: '陈老师' },
      { label: '物料状态', value: '宣教单页 22 份' },
      { label: '结束交接', value: '已提交' },
    ],
    tasks: [
      { title: '宣教课签到', text: '18名客户完成现场签到。', done: true },
      { title: '授权客户登记', text: '11名客户完成授权。', done: true },
      { title: '预约确认', text: '1名客户需要明日上午再次确认。' },
    ],
    compliance: [
      { title: '内容表达合规', text: '宣教内容为生活方式建议和服务说明。' },
      { title: '签退交接完整', text: '现场记录、物料剩余和客户清单均已提交。' },
    ],
    timeline: [
      { time: '09:21', text: '周敏完成签到并准备物料。', done: true },
      { time: '10:00', text: '开始孕产健康宣教。', done: true },
      { time: '12:12', text: '完成签退和交接。', done: true },
    ],
  },
]

const selected = ref(shifts[0])

const filteredShifts = computed(() => shifts.filter((item) => {
  const text = `${item.hospital}${item.point}${item.staff}${item.department}`
  const matchesKeyword = !keyword.value || text.includes(keyword.value)
  const matchesHospital = !hospitalFilter.value || item.hospital === hospitalFilter.value
  const matchesStatus = !statusFilter.value || item.status === statusFilter.value
  return matchesKeyword && matchesHospital && matchesStatus
}))

const executionCards = [
  { title: '签到准时率', value: '94.7%', text: '1场未签到，已转异常处理' },
  { title: '授权完成率', value: '91.3%', text: '仅统计客户明确授权记录' },
  { title: '物料充足率', value: '88.0%', text: '2个点位需补充宣教物料', warn: true },
  { title: '交接完成率', value: '82.4%', text: '9项待顾问或院方确认', warn: true },
]

const notice = (message: string) => ElMessage.success(message)

const selectPoint = (hospital: string, point: string) => {
  const target = shifts.find((shift) => shift.hospital === hospital && shift.point === point)
  if (target) selected.value = target
}

const resetFilters = () => {
  keyword.value = ''
  hospitalFilter.value = ''
  statusFilter.value = ''
  dateValue.value = ''
  notice('筛选条件已重置')
}

const saveShift = () => {
  dialogVisible.value = false
  notice('驻点排班已保存，待人员确认')
}
</script>

<style scoped lang="scss">
.station-page { min-width: 1280px; color: #172338; }
.page-hero { display: flex; justify-content: space-between; gap: 28px; padding: 30px 32px; border: 1px solid #dfe9e7; border-radius: 22px; background: radial-gradient(circle at 90% 0, rgba(31,167,123,.16), transparent 31%), linear-gradient(135deg, #f0faf7, #fff 60%, #f4f8ff); box-shadow: 0 18px 46px rgba(33,52,70,.08); }
.eyebrow { margin: 0 0 8px; color: #15956d; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 0 0 12px; font-size: 32px; }
.page-hero p:last-child { max-width: 860px; margin: 0; color: #667586; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; white-space: nowrap; }
.today-board { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; margin: 18px 0; }
.today-board article { padding: 18px; border: 1px solid #edf1f4; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26,42,68,.05); }
.today-board span, .today-board small { display: block; color: #7b8794; } .today-board strong { display: block; margin: 9px 0 5px; font-size: 25px; }
.today-board .blue strong { color: #2563eb; } .today-board .green strong { color: #15956d; } .today-board .purple strong { color: #7c3aed; } .today-board .orange strong { color: #e98b13; } .today-board .red strong { color: #e34b4b; }
.toolbar { display: grid; grid-template-columns: 1.5fr repeat(3, .86fr) auto auto; gap: 12px; margin-bottom: 18px; padding: 18px; border: 1px solid #edf1f5; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26,42,68,.05); }
.station-layout { display: grid; grid-template-columns: 260px minmax(0, 1fr) 370px; gap: 18px; align-items: start; }
.site-map, .shift-overview, .detail-card { border: 1px solid #edf1f5; border-radius: 20px; background: #fff; box-shadow: 0 16px 40px rgba(26,42,68,.06); }
.site-map { position: sticky; top: 84px; padding: 18px; }
.map-title strong, .map-title span { display: block; } .map-title strong { font-size: 18px; } .map-title span { margin-top: 6px; color: #7b8794; font-size: 13px; }
.site-group { margin-top: 16px; }
.site-head { display: grid; grid-template-columns: 42px 1fr; gap: 10px; align-items: center; margin-bottom: 8px; }
.site-head b { display: grid; place-items: center; width: 38px; height: 38px; border-radius: 13px; color: #fff; background: linear-gradient(135deg,#157e61,#45c79b); }
.site-head strong, .site-head small { display: block; } .site-head small { margin-top: 3px; color: #7c8995; }
.site-group button { width: 100%; display: flex; justify-content: space-between; gap: 8px; align-items: center; margin-top: 7px; padding: 10px; border: 0; border-radius: 11px; color: #61707e; background: #f7faf9; text-align: left; cursor: pointer; }
.site-group button.active { color: #117c5d; background: #edf8f3; }
.schedule-area { display: grid; gap: 18px; }
.shift-overview, .detail-card { padding: 20px; }
.card-title, .panel-title, .focus-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; }
.card-title strong, .panel-title strong { display: block; font-size: 18px; }
.card-title span, .panel-title span, .focus-head span { display: block; margin-top: 6px; color: #7b8794; font-size: 13px; }
.view-tabs { display: flex; gap: 6px; padding: 4px; border-radius: 999px; background: #f3f6f7; }
.view-tabs button { padding: 7px 12px; border: 0; border-radius: 999px; color: #71808d; background: transparent; cursor: pointer; }
.view-tabs .active { color: #117c5d; background: #fff; box-shadow: 0 6px 16px rgba(31,45,43,.08); }
.shift-list { display: grid; gap: 13px; margin-top: 18px; }
.shift-list article { display: grid; grid-template-columns: 96px minmax(250px, 1.25fr) repeat(3, minmax(100px, .65fr)) 92px; gap: 13px; align-items: center; padding: 16px; border: 1px solid #eaf0f1; border-radius: 18px; background: #fbfcfd; cursor: pointer; transition: .2s ease; }
.shift-list article:hover, .shift-list article.active { border-color: rgba(21,149,109,.38); background: #fff; box-shadow: 0 17px 34px rgba(41,54,70,.08); transform: translateY(-1px); }
.shift-time { display: grid; place-items: center; min-height: 78px; border-radius: 15px; color: #117c5d; background: #edf8f3; text-align: center; }
.shift-time strong, .shift-time span { display: block; } .shift-time span { color: #71808d; font-size: 12px; }
.avatar-row { display: flex; gap: 11px; align-items: center; }
.avatar-row img { width: 48px; height: 48px; border-radius: 15px; object-fit: cover; }
.avatar-row span, .avatar-row p { color: #84909c; font-size: 12px; } .avatar-row h2 { margin: 4px 0; font-size: 17px; } .avatar-row p { margin: 0; }
.tag-row { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 9px; }
.tag-row span { padding: 4px 8px; border-radius: 999px; color: #147c5e; background: #eaf8f3; font-size: 12px; }
.metric span, .metric strong, .metric small, .status-cell small { display: block; }
.metric span { color: #8995a1; font-size: 11px; } .metric strong { margin: 5px 0; font-size: 16px; } .metric small, .status-cell small { color: #778591; line-height: 1.35; }
.metric small.warn { color: #d97b08; }
.status-cell { text-align: center; }
.execution-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
.execution-grid article { padding: 18px; border-radius: 17px; background: #fff; border: 1px solid #edf1f5; box-shadow: 0 14px 34px rgba(26,42,68,.05); }
.execution-grid article.warn { background: #fff8ef; }
.execution-grid strong, .execution-grid span, .execution-grid small { display: block; }
.execution-grid strong { font-size: 25px; color: #15956d; } .execution-grid span { margin-top: 8px; font-weight: 700; } .execution-grid small { margin-top: 5px; color: #7b8794; line-height: 1.4; }
.detail-panel { position: sticky; top: 84px; display: grid; gap: 16px; }
.detail-card.focus { color: #fff; background: linear-gradient(150deg,#173e36,#1f6855 58%,#27866c); }
.focus h2 { margin: 8px 0 4px; font-size: 22px; } .focus p { margin: 0; color: rgba(255,255,255,.7); }
.focus-metrics { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 20px; }
.focus-metrics div { padding: 14px; border-radius: 14px; background: rgba(255,255,255,.1); } .focus-metrics strong, .focus-metrics span { display: block; } .focus-metrics strong { font-size: 22px; } .focus-metrics span { margin-top: 5px; color: rgba(255,255,255,.68); font-size: 12px; }
.info-list, .task-list, .compliance-list, .timeline { display: grid; gap: 10px; margin-top: 15px; }
.info-list p { display: flex; justify-content: space-between; gap: 12px; margin: 0; padding-bottom: 10px; border-bottom: 1px solid #edf1f3; } .info-list span { color: #73818e; }
.task-list p, .timeline p { display: grid; grid-template-columns: 11px 1fr; gap: 10px; margin: 0; }
.task-list p > b, .timeline p > b { width: 9px; height: 9px; margin-top: 6px; border-radius: 50%; background: #cbd5dd; }
.task-list .done > b, .timeline .done > b { background: #12a273; } .task-list .warn > b, .timeline .warn > b { background: #ef9212; }
.task-list strong, .task-list small, .timeline strong, .timeline small { display: block; } .task-list small, .timeline small { margin-top: 3px; color: #6f7d89; line-height: 1.5; }
.compliance-list p { margin: 0; padding: 12px; border-radius: 13px; background: #f7faf9; }
.compliance-list p.warn { background: #fff6ec; } .compliance-list p.warn strong { color: #d97b08; }
.compliance-list strong, .compliance-list span { display: block; } .compliance-list span { margin-top: 5px; color: #71808d; line-height: 1.5; }
.action-card { display: grid; grid-template-columns: repeat(2, 1fr); gap: 9px; } .action-card button { padding: 11px 8px; border: 0; border-radius: 11px; color: #53636f; background: #f2f6f5; cursor: pointer; } .action-card button.primary { color: #fff; background: #15956d; }
.form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0 16px; } .form-grid :deep(.el-select) { width: 100%; }
</style>
