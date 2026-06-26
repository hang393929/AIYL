<template>
  <section class="hospital-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">渠道管理 / 医院合作</p>
        <h1>医院母婴合作</h1>
        <p>管理医院母婴健康服务合作，覆盖孕产健康宣教、产后恢复需求登记、客户授权转介、到店服务衔接和复评回访。本平台不接入诊疗、处方和医院HIS业务。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开合作边界说明')">合作边界</el-button>
        <el-button @click="notice('已导出医院合作台账')">导出台账</el-button>
        <el-button type="primary" @click="createVisible = true">新增医院合作</el-button>
      </div>
    </header>

    <section class="boundary-strip">
      <strong>业务边界</strong>
      <span>仅承接经客户明确授权的母婴健康服务需求，不同步病历，不提供自动诊断，不干预医院诊疗决策。</span>
      <el-tag type="success">合规运行</el-tag>
    </section>

    <section class="toolbar">
      <el-input v-model="keyword" placeholder="搜索医院名称 / 合作编号 / 联系人" clearable />
      <el-select v-model="statusFilter" placeholder="合作状态" clearable>
        <el-option label="正式合作" value="正式合作" />
        <el-option label="试运行" value="试运行" />
        <el-option label="洽谈中" value="洽谈中" />
        <el-option label="待续签" value="待续签" />
      </el-select>
      <el-select placeholder="母婴合作方向" clearable>
        <el-option label="孕产健康宣教" value="education" />
        <el-option label="产后恢复衔接" value="postpartum" />
        <el-option label="出院后健康管理" value="followup" />
        <el-option label="母婴主题活动" value="campaign" />
      </el-select>
      <el-select placeholder="归属区域" clearable>
        <el-option label="华东一区" value="east-1" />
        <el-option label="华东二区" value="east-2" />
      </el-select>
      <el-button type="primary" @click="notice('已按当前条件查询')">查询</el-button>
      <el-button @click="resetFilters">重置</el-button>
    </section>

    <section class="summary-grid">
      <article v-for="item in summary" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <section class="cooperation-board">
      <div class="card-title">
        <div>
          <strong>母婴合作业务闭环</strong>
          <span>从院内需求登记到服务后回访，所有转介均需客户授权</span>
        </div>
        <span class="period">近30天整体转化 48.6%</span>
      </div>
      <div class="flow-grid">
        <article v-for="(step, index) in flowSteps" :key="step.title">
          <b>{{ index + 1 }}</b>
          <div>
            <span>{{ step.title }}</span>
            <strong>{{ step.value }}</strong>
            <small>{{ step.text }}</small>
          </div>
          <i v-if="index < flowSteps.length - 1">→</i>
        </article>
      </div>
    </section>

    <div class="main-layout">
      <main class="hospital-card">
        <div class="card-title">
          <div>
            <strong>合作医院</strong>
            <span>重点查看母婴业务覆盖、授权转介质量和合作执行状态</span>
          </div>
          <div class="view-tabs">
            <button class="active">全部</button>
            <button>正式合作</button>
            <button>试运行</button>
            <button>待续签</button>
          </div>
        </div>

        <div class="hospital-list">
          <article
            v-for="hospital in filteredHospitals"
            :key="hospital.no"
            :class="{ active: selected.no === hospital.no }"
            @click="selected = hospital"
          >
            <div class="hospital-head">
              <div class="identity">
                <div class="hospital-mark">{{ hospital.shortName }}</div>
                <div>
                  <span>{{ hospital.no }} · {{ hospital.level }} · {{ hospital.region }}</span>
                  <h2>{{ hospital.name }}</h2>
                  <p>院方联系人 {{ hospital.contact }} · 我方负责人 {{ hospital.owner }}</p>
                </div>
              </div>
              <el-tag :type="hospital.statusType">{{ hospital.status }}</el-tag>
            </div>

            <div class="directions">
              <span v-for="direction in hospital.directions" :key="direction">{{ direction }}</span>
            </div>

            <div class="hospital-metrics">
              <div>
                <span>合作科室</span>
                <strong>{{ hospital.departments }}</strong>
                <small>{{ hospital.departmentNames }}</small>
              </div>
              <div>
                <span>授权需求登记</span>
                <strong>{{ hospital.referrals }}</strong>
                <small>近30天</small>
              </div>
              <div>
                <span>完成首次评估</span>
                <strong>{{ hospital.assessed }}</strong>
                <small>{{ hospital.assessmentRate }}</small>
              </div>
              <div>
                <span>到店服务转化</span>
                <strong>{{ hospital.conversion }}</strong>
                <small>实收 {{ hospital.receipts }}</small>
              </div>
              <div>
                <span>合作期限</span>
                <strong>{{ hospital.contract }}</strong>
                <small :class="{ warn: hospital.contractWarn }">{{ hospital.expiry }}</small>
              </div>
            </div>

            <div class="hospital-foot">
              <span><i :class="{ warning: hospital.issueCount > 0 }"></i>{{ hospital.execution }}</span>
              <div>
                <button @click.stop="selected = hospital; notice('已查看医院合作详情')">合作详情</button>
                <button @click.stop="notice('已打开院内科室')">合作科室</button>
                <button @click.stop="notice('已创建医院跟进任务')">创建跟进</button>
              </div>
            </div>
          </article>
        </div>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前合作医院</span>
              <h2>{{ selected.name }}</h2>
              <p>{{ selected.no }} · {{ selected.owner }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="focus-metrics">
            <div><strong>{{ selected.referrals }}</strong><span>授权需求登记</span></div>
            <div><strong>{{ selected.conversion }}</strong><span>到店服务转化</span></div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title"><strong>院内合作配置</strong><span>母婴业务</span></div>
          <div class="department-list">
            <p v-for="department in selected.departmentRows" :key="department.name">
              <span>
                <strong>{{ department.name }}</strong>
                <small>{{ department.scene }}</small>
              </span>
              <el-tag :type="department.type" size="small">{{ department.status }}</el-tag>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title"><strong>本月执行</strong><span>服务衔接</span></div>
          <div class="execution-list">
            <p v-for="row in selected.executionRows" :key="row.label">
              <span>{{ row.label }}</span>
              <strong>{{ row.value }}</strong>
              <i><b :style="{ width: row.percent }"></b></i>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title"><strong>合作事项</strong><span>待办与风险</span></div>
          <div class="todo-list">
            <p v-for="todo in selected.todos" :key="todo.title" :class="{ warn: todo.warn }">
              <strong>{{ todo.title }}</strong>
              <span>{{ todo.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title"><strong>合作里程碑</strong><span>过程留痕</span></div>
          <div class="timeline">
            <p v-for="step in selected.timeline" :key="step.time" :class="{ done: step.done, warn: step.warn }">
              <b></b>
              <span><strong>{{ step.time }}</strong><small>{{ step.text }}</small></span>
            </p>
          </div>
        </section>

        <section class="detail-card action-card">
          <button class="primary" @click="notice('已打开合作档案')">合作档案</button>
          <button @click="notice('已打开授权客户')">授权客户</button>
          <button @click="notice('已打开合同与结算')">合同结算</button>
          <button @click="notice('已打开操作日志')">操作日志</button>
        </section>
      </aside>
    </div>

    <el-dialog v-model="createVisible" title="新增医院母婴合作" width="680px">
      <el-alert title="仅登记母婴健康服务合作，不录入诊疗病历和处方信息。" type="info" :closable="false" />
      <el-form label-position="top" class="create-form">
        <div class="form-grid">
          <el-form-item label="医院名称"><el-input placeholder="请输入医院全称" /></el-form-item>
          <el-form-item label="医院等级"><el-select placeholder="请选择"><el-option label="三级甲等" value="3a" /><el-option label="三级乙等" value="3b" /><el-option label="二级甲等" value="2a" /></el-select></el-form-item>
          <el-form-item label="院方联系人"><el-input placeholder="请输入姓名" /></el-form-item>
          <el-form-item label="联系电话"><el-input placeholder="请输入联系电话" /></el-form-item>
          <el-form-item label="我方负责人"><el-select placeholder="请选择负责人"><el-option label="王海" value="wang" /><el-option label="周敏" value="zhou" /></el-select></el-form-item>
          <el-form-item label="归属门店"><el-select placeholder="请选择门店"><el-option label="滨江旗舰店" value="binjiang" /><el-option label="城西服务中心" value="chengxi" /></el-select></el-form-item>
        </div>
        <el-form-item label="母婴合作方向">
          <el-checkbox-group v-model="newDirections">
            <el-checkbox label="孕产健康宣教" value="孕产健康宣教" />
            <el-checkbox label="产后恢复衔接" value="产后恢复衔接" />
            <el-checkbox label="出院后健康管理" value="出院后健康管理" />
            <el-checkbox label="母婴主题活动" value="母婴主题活动" />
          </el-checkbox-group>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="createVisible = false">取消</el-button>
        <el-button type="primary" @click="saveHospital">保存合作档案</el-button>
      </template>
    </el-dialog>
  </section>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface HospitalItem {
  no: string
  name: string
  shortName: string
  level: string
  region: string
  contact: string
  owner: string
  status: string
  statusType: TagType
  directions: string[]
  departments: string
  departmentNames: string
  referrals: string
  assessed: string
  assessmentRate: string
  conversion: string
  receipts: string
  contract: string
  expiry: string
  contractWarn?: boolean
  issueCount: number
  execution: string
  departmentRows: Array<{ name: string; scene: string; status: string; type: TagType }>
  executionRows: Array<{ label: string; value: string; percent: string }>
  todos: Array<{ title: string; text: string; warn?: boolean }>
  timeline: Array<{ time: string; text: string; done?: boolean; warn?: boolean }>
}

const keyword = ref('')
const statusFilter = ref('')
const createVisible = ref(false)
const newDirections = ref<string[]>(['产后恢复衔接'])

const summary = [
  { label: '合作医院', value: '12家', hint: '正式合作 8 · 试运行 2 · 洽谈 2', tone: 'blue' },
  { label: '合作母婴科室', value: '36个', hint: '产科、产后门诊、母婴健康相关科室', tone: 'green' },
  { label: '授权需求登记', value: '428人', hint: '近30天，授权完成率 92.6%', tone: 'purple' },
  { label: '到店服务转化', value: '48.6%', hint: '完成首次评估后预约到店', tone: 'orange' },
]

const flowSteps = [
  { title: '母婴需求登记', value: '462人', text: '院内宣教或客户主动咨询' },
  { title: '隐私授权确认', value: '428人', text: '仅传递授权范围内信息' },
  { title: '健康评估预约', value: '356人', text: '由顾问确认时间与门店' },
  { title: '完成首次评估', value: '286人', text: '形成健康状态分析' },
  { title: '到店服务衔接', value: '208人', text: '人工确认后安排服务' },
]

const hospitals: HospitalItem[] = [
  {
    no: 'HOS20260001', name: '杭州市妇幼保健院', shortName: '市妇幼', level: '三级甲等', region: '华东一区',
    contact: '王主任 138****2218', owner: '王海', status: '正式合作', statusType: 'success',
    directions: ['孕产健康宣教', '产后恢复衔接', '出院后健康管理'],
    departments: '5个', departmentNames: '产科 · 产后门诊 · 母婴健康中心', referrals: '186人', assessed: '154人',
    assessmentRate: '完成率 82.8%', conversion: '62.8%', receipts: '¥286,800', contract: '2026-V2', expiry: '有效至 2026-12-31',
    issueCount: 0, execution: '驻点与转介流程运行正常',
    departmentRows: [
      { name: '产后健康门诊', scene: '产后恢复需求登记与复评衔接', status: '运行中', type: 'success' },
      { name: '产科住院部', scene: '出院健康宣教与授权咨询', status: '运行中', type: 'success' },
      { name: '母婴健康中心', scene: '母婴主题活动与健康内容', status: '运行中', type: 'success' },
    ],
    executionRows: [
      { label: '授权完成', value: '186 / 201', percent: '93%' },
      { label: '首次评估', value: '154 / 186', percent: '83%' },
      { label: '预约到店', value: '117 / 154', percent: '76%' },
    ],
    todos: [
      { title: '7月母婴健康宣教活动', text: '活动方案已确认，待院方最终确定场地。' },
      { title: '本期结算资料齐全', text: '渠道分成预计 7 月 5 日进入结算审批。' },
    ],
    timeline: [
      { time: '今天 09:20', text: '院方确认本周驻点排班。', done: true },
      { time: '06-20', text: '完成6月合作数据对账。', done: true },
      { time: '05-28', text: '合同版本升级为 2026-V2。', done: true },
    ],
  },
  {
    no: 'HOS20260002', name: '浙江省妇女保健院', shortName: '省妇保', level: '三级甲等', region: '华东二区',
    contact: '赵老师 139****7632', owner: '周敏', status: '正式合作', statusType: 'success',
    directions: ['产后恢复衔接', '母婴主题活动'],
    departments: '3个', departmentNames: '产科门诊 · 产后健康中心', referrals: '98人', assessed: '82人',
    assessmentRate: '完成率 83.7%', conversion: '48.6%', receipts: '¥156,200', contract: '2026-V1', expiry: '有效至 2027-02-28',
    issueCount: 1, execution: '2笔客户归属待院方确认',
    departmentRows: [
      { name: '产科门诊', scene: '产后健康服务需求咨询', status: '运行中', type: 'success' },
      { name: '产后健康中心', scene: '产后阶段健康评估衔接', status: '运行中', type: 'success' },
      { name: '健康宣教室', scene: '月度母婴健康活动', status: '筹备中', type: 'warning' },
    ],
    executionRows: [
      { label: '授权完成', value: '98 / 112', percent: '88%' },
      { label: '首次评估', value: '82 / 98', percent: '84%' },
      { label: '预约到店', value: '48 / 82', percent: '59%' },
    ],
    todos: [
      { title: '客户归属待确认', text: '2笔登记来源存在差异，暂缓分成计算。', warn: true },
      { title: '活动物料待审核', text: '宣传文本需完成院方合规审核后发布。' },
    ],
    timeline: [
      { time: '今天 10:10', text: '提交2笔客户归属核对资料。', warn: true },
      { time: '06-18', text: '完成母婴健康活动方案初审。', done: true },
      { time: '06-01', text: '更新院内合作联系人。', done: true },
    ],
  },
  {
    no: 'HOS20260003', name: '杭州市滨江区妇幼保健院', shortName: '滨江妇幼', level: '二级甲等', region: '华东一区',
    contact: '李主任 137****1836', owner: '李佳', status: '试运行', statusType: 'warning',
    directions: ['孕产健康宣教', '产后恢复衔接'],
    departments: '2个', departmentNames: '产科 · 孕产健康宣教室', referrals: '56人', assessed: '38人',
    assessmentRate: '完成率 67.9%', conversion: '31.6%', receipts: '¥48,600', contract: '试运行协议', expiry: '试运行至 2026-08-31',
    issueCount: 1, execution: '首次评估预约到达率偏低',
    departmentRows: [
      { name: '产科门诊', scene: '孕产健康宣教与授权咨询', status: '试运行', type: 'warning' },
      { name: '健康宣教室', scene: '每周一次母婴主题活动', status: '试运行', type: 'warning' },
    ],
    executionRows: [
      { label: '授权完成', value: '56 / 68', percent: '82%' },
      { label: '首次评估', value: '38 / 56', percent: '68%' },
      { label: '预约到店', value: '12 / 38', percent: '32%' },
    ],
    todos: [
      { title: '预约到达率偏低', text: '需调整首次联系时效和预约提醒策略。', warn: true },
      { title: '试运行复盘', text: '计划 7 月 8 日与院方完成首月复盘。' },
    ],
    timeline: [
      { time: '今天 11:30', text: '生成试运行阶段转化分析。', warn: true },
      { time: '06-15', text: '启动院内母婴合作试运行。', done: true },
      { time: '06-08', text: '完成驻点人员合规培训。', done: true },
    ],
  },
  {
    no: 'HOS20260004', name: '上海静安妇幼保健中心', shortName: '静安妇幼', level: '二级甲等', region: '华东二区',
    contact: '陈老师 136****0928', owner: '张伟', status: '待续签', statusType: 'warning',
    directions: ['出院后健康管理', '母婴主题活动'],
    departments: '2个', departmentNames: '产后门诊 · 健康教育科', referrals: '72人', assessed: '61人',
    assessmentRate: '完成率 84.7%', conversion: '45.9%', receipts: '¥92,400', contract: '2025-V3', expiry: '21天后到期', contractWarn: true,
    issueCount: 1, execution: '续签方案等待院方确认',
    departmentRows: [
      { name: '产后门诊', scene: '出院后健康管理需求衔接', status: '运行中', type: 'success' },
      { name: '健康教育科', scene: '母婴健康内容与活动审核', status: '运行中', type: 'success' },
    ],
    executionRows: [
      { label: '授权完成', value: '72 / 76', percent: '95%' },
      { label: '首次评估', value: '61 / 72', percent: '85%' },
      { label: '预约到店', value: '28 / 61', percent: '46%' },
    ],
    todos: [
      { title: '合同21天后到期', text: '续签方案已提交，需院方确认合作期限和活动频次。', warn: true },
      { title: '6月结算已完成', text: '对账无异常，付款记录已归档。' },
    ],
    timeline: [
      { time: '昨天 15:40', text: '续签方案提交院方审核。', warn: true },
      { time: '06-20', text: '完成6月渠道对账。', done: true },
      { time: '05-16', text: '开展母婴健康主题活动。', done: true },
    ],
  },
]

const selected = ref(hospitals[0])
const filteredHospitals = computed(() => hospitals.filter((item) => {
  const matchesKeyword = !keyword.value || `${item.name}${item.no}${item.contact}`.includes(keyword.value)
  const matchesStatus = !statusFilter.value || item.status === statusFilter.value
  return matchesKeyword && matchesStatus
}))

const notice = (message: string) => ElMessage.success(message)
const resetFilters = () => { keyword.value = ''; statusFilter.value = ''; notice('筛选条件已重置') }
const saveHospital = () => { createVisible.value = false; notice('医院合作档案已保存，下一步完善科室与合同信息') }
</script>

<style scoped lang="scss">
.hospital-page { min-width: 1280px; color: #172338; }
.page-hero { display: flex; justify-content: space-between; gap: 28px; padding: 30px 32px; border: 1px solid #dfe9e7; border-radius: 22px; background: radial-gradient(circle at 88% 0, rgba(31,167,123,.16), transparent 30%), linear-gradient(135deg, #f0faf7, #fff 60%, #f4f8ff); box-shadow: 0 18px 46px rgba(33,52,70,.08); }
.eyebrow { margin: 0 0 8px; color: #15956d; font-size: 13px; font-weight: 700; }
.page-hero h1 { margin: 0 0 12px; font-size: 32px; }
.page-hero p:last-child { max-width: 820px; margin: 0; color: #667586; line-height: 1.8; }
.hero-actions { display: flex; align-items: flex-start; gap: 10px; white-space: nowrap; }
.boundary-strip { display: grid; grid-template-columns: auto 1fr auto; gap: 14px; align-items: center; margin: 16px 0; padding: 13px 18px; border: 1px solid #dcece6; border-radius: 15px; color: #50625f; background: #f1faf6; }
.boundary-strip strong { color: #137b5c; } .boundary-strip span { font-size: 13px; }
.toolbar { display: grid; grid-template-columns: 1.5fr repeat(3, .82fr) auto auto; gap: 12px; margin-bottom: 18px; padding: 18px; border: 1px solid #edf1f5; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26,42,68,.05); }
.summary-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 18px; }
.summary-grid article { padding: 20px; border: 1px solid #edf1f4; border-radius: 18px; background: #fff; box-shadow: 0 14px 34px rgba(26,42,68,.05); }
.summary-grid span, .summary-grid small { display: block; color: #7b8794; } .summary-grid strong { display: block; margin: 10px 0 6px; font-size: 28px; }
.summary-grid .blue strong { color: #2563eb; } .summary-grid .green strong { color: #15956d; } .summary-grid .purple strong { color: #7c3aed; } .summary-grid .orange strong { color: #e98b13; }
.cooperation-board, .hospital-card, .detail-card { border: 1px solid #edf1f5; border-radius: 20px; background: #fff; box-shadow: 0 16px 40px rgba(26,42,68,.06); }
.cooperation-board { margin-bottom: 18px; padding: 22px; }
.card-title, .panel-title, .focus-head { display: flex; justify-content: space-between; gap: 16px; align-items: flex-start; }
.card-title strong, .panel-title strong { display: block; font-size: 18px; }
.card-title span, .panel-title span, .focus-head span { display: block; margin-top: 6px; color: #7b8794; font-size: 13px; }
.period { padding: 7px 11px; border-radius: 999px; color: #167b5e !important; background: #eaf8f3; }
.flow-grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 12px; margin-top: 20px; }
.flow-grid article { position: relative; display: grid; grid-template-columns: 34px 1fr; gap: 11px; min-height: 104px; padding: 16px; border-radius: 16px; background: #f7faf9; }
.flow-grid article > b { display: grid; place-items: center; width: 32px; height: 32px; border-radius: 11px; color: #fff; background: #15956d; }
.flow-grid span, .flow-grid strong, .flow-grid small { display: block; } .flow-grid strong { margin: 6px 0; font-size: 22px; } .flow-grid small { color: #768490; line-height: 1.4; }
.flow-grid i { position: absolute; right: -11px; top: 42px; z-index: 2; color: #74aa9a; font-style: normal; font-size: 18px; }
.main-layout { display: grid; grid-template-columns: minmax(0, 1fr) 370px; gap: 18px; align-items: start; }
.hospital-card { padding: 22px; }
.view-tabs { display: flex; gap: 6px; padding: 4px; border-radius: 999px; background: #f3f6f7; }
.view-tabs button { padding: 7px 12px; border: 0; border-radius: 999px; color: #71808d; background: transparent; cursor: pointer; } .view-tabs .active { color: #117c5d; background: #fff; box-shadow: 0 6px 16px rgba(31,45,43,.08); }
.hospital-list { display: grid; gap: 14px; margin-top: 18px; }
.hospital-list article { padding: 18px; border: 1px solid #eaf0f1; border-radius: 18px; background: #fbfcfd; cursor: pointer; transition: .2s ease; }
.hospital-list article:hover, .hospital-list article.active { border-color: rgba(21,149,109,.38); background: #fff; box-shadow: 0 17px 34px rgba(41,54,70,.08); transform: translateY(-1px); }
.hospital-head, .hospital-foot { display: flex; justify-content: space-between; gap: 16px; align-items: center; }
.identity { display: flex; gap: 12px; align-items: center; }
.hospital-mark { display: grid; place-items: center; width: 54px; height: 54px; border-radius: 17px; color: #fff; background: linear-gradient(135deg, #157e61, #45c79b); font-weight: 800; }
.identity span, .identity p { color: #82909c; font-size: 12px; } .identity h2 { margin: 4px 0; font-size: 18px; } .identity p { margin: 0; }
.directions { display: flex; gap: 7px; margin: 14px 0; } .directions span { padding: 5px 9px; border-radius: 999px; color: #147c5e; background: #eaf8f3; font-size: 12px; }
.hospital-metrics { display: grid; grid-template-columns: repeat(5, 1fr); gap: 10px; }
.hospital-metrics div { padding: 12px; border-radius: 13px; background: #f5f8f8; }
.hospital-metrics span, .hospital-metrics strong, .hospital-metrics small { display: block; } .hospital-metrics span { color: #8995a1; font-size: 11px; } .hospital-metrics strong { margin: 5px 0; font-size: 15px; } .hospital-metrics small { color: #778591; line-height: 1.35; }
.hospital-metrics small.warn { color: #db7908; }
.hospital-foot { margin-top: 14px; padding-top: 13px; border-top: 1px solid #edf1f3; }
.hospital-foot > span { color: #667582; font-size: 13px; } .hospital-foot i { display: inline-block; width: 8px; height: 8px; margin-right: 7px; border-radius: 50%; background: #16a674; } .hospital-foot i.warning { background: #f59e0b; }
.hospital-foot div { display: flex; gap: 7px; } .hospital-foot button { padding: 7px 10px; border: 1px solid #dfe7e7; border-radius: 9px; color: #53636f; background: #fff; cursor: pointer; }
.detail-panel { position: sticky; top: 84px; display: grid; gap: 16px; }
.detail-card { padding: 20px; }
.detail-card.focus { color: #fff; background: linear-gradient(150deg, #173e36, #1f6855 58%, #27866c); }
.focus h2 { margin: 8px 0 4px; font-size: 22px; } .focus p { margin: 0; color: rgba(255,255,255,.7); }
.focus-metrics { display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; margin-top: 20px; }
.focus-metrics div { padding: 14px; border-radius: 14px; background: rgba(255,255,255,.1); } .focus-metrics strong, .focus-metrics span { display: block; } .focus-metrics strong { font-size: 22px; } .focus-metrics span { margin-top: 5px; color: rgba(255,255,255,.68); font-size: 12px; }
.department-list, .execution-list, .todo-list, .timeline { display: grid; gap: 10px; margin-top: 15px; }
.department-list p { display: flex; justify-content: space-between; gap: 12px; align-items: center; margin: 0; padding: 11px; border-radius: 13px; background: #f7faf9; }
.department-list strong, .department-list small { display: block; } .department-list small { margin-top: 4px; color: #73818e; }
.execution-list p { display: grid; grid-template-columns: 1fr auto; gap: 7px 12px; margin: 0; } .execution-list span { color: #73818e; } .execution-list i { grid-column: 1 / -1; height: 7px; overflow: hidden; border-radius: 999px; background: #edf2f1; } .execution-list b { display: block; height: 100%; border-radius: inherit; background: linear-gradient(90deg, #20a77d, #5acdb0); }
.todo-list p { margin: 0; padding: 12px; border-radius: 13px; background: #f7faf9; } .todo-list strong, .todo-list span { display: block; } .todo-list span { margin-top: 5px; color: #71808d; line-height: 1.5; } .todo-list p.warn { background: #fff6ec; } .todo-list p.warn strong { color: #d97b08; }
.timeline p { display: grid; grid-template-columns: 11px 1fr; gap: 10px; margin: 0; } .timeline p > b { width: 9px; height: 9px; margin-top: 5px; border-radius: 50%; background: #c9d2d8; } .timeline .done > b { background: #12a273; } .timeline .warn > b { background: #ef9212; }
.timeline strong, .timeline small { display: block; } .timeline small { margin-top: 3px; color: #6f7d89; line-height: 1.5; }
.action-card { display: grid; grid-template-columns: repeat(2, 1fr); gap: 9px; } .action-card button { padding: 11px 8px; border: 0; border-radius: 11px; color: #53636f; background: #f2f6f5; cursor: pointer; } .action-card button.primary { color: #fff; background: #15956d; }
.create-form { margin-top: 18px; } .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 0 16px; } .form-grid :deep(.el-select) { width: 100%; }
</style>
