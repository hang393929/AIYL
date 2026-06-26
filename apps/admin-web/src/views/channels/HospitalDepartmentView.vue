<template>
  <section class="department-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">渠道管理 / 医院科室</p>
        <h1>医院科室协作驾驶舱</h1>
        <p>按医院和科室管理母婴合作执行：科室联系人、合作场景、驻点排班、授权需求登记、首次评估预约、到店服务衔接和院方待确认事项。页面仅处理母婴健康服务协作，不接入诊疗、病历和处方。</p>
      </div>
      <div class="hero-actions">
        <el-button @click="notice('已打开科室合作边界')">合作边界</el-button>
        <el-button @click="notice('已导出科室协作台账')">导出台账</el-button>
        <el-button type="primary" @click="createVisible = true">新增合作科室</el-button>
      </div>
    </header>

    <section class="quality-strip">
      <article v-for="item in qualityStats" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <section class="toolbar">
      <el-input v-model="keyword" placeholder="搜索医院 / 科室 / 联系人 / 驻点人员" clearable />
      <el-select v-model="hospitalFilter" placeholder="所属医院" clearable>
        <el-option label="杭州市妇幼保健院" value="杭州市妇幼保健院" />
        <el-option label="浙江省妇女保健院" value="浙江省妇女保健院" />
        <el-option label="杭州市滨江区妇幼保健院" value="杭州市滨江区妇幼保健院" />
      </el-select>
      <el-select v-model="sceneFilter" placeholder="合作场景" clearable>
        <el-option label="孕产健康宣教" value="孕产健康宣教" />
        <el-option label="产后恢复需求登记" value="产后恢复需求登记" />
        <el-option label="出院后健康管理" value="出院后健康管理" />
        <el-option label="母婴主题活动" value="母婴主题活动" />
      </el-select>
      <el-select placeholder="执行状态" clearable>
        <el-option label="运行中" value="running" />
        <el-option label="待院方确认" value="waiting" />
        <el-option label="试运行" value="trial" />
        <el-option label="暂停" value="paused" />
      </el-select>
      <el-button type="primary" @click="notice('已按科室条件查询')">查询</el-button>
      <el-button @click="resetFilters">重置</el-button>
    </section>

    <div class="workspace-grid">
      <aside class="hospital-tree">
        <div class="tree-head">
          <strong>医院与科室</strong>
          <span>母婴合作范围</span>
        </div>
        <div v-for="group in hospitalTree" :key="group.hospital" class="tree-group">
          <button :class="{ active: selected.hospital === group.hospital }" @click="selectHospital(group.hospital)">
            <b>{{ group.shortName }}</b>
            <span>
              <strong>{{ group.hospital }}</strong>
              <small>{{ group.count }} 个合作科室 · {{ group.status }}</small>
            </span>
          </button>
          <div class="tree-children">
            <button v-for="name in group.departments" :key="name" :class="{ active: selected.department === name }" @click="selectDepartment(group.hospital, name)">
              {{ name }}
            </button>
          </div>
        </div>
      </aside>

      <main class="department-main">
        <section class="matrix-card">
          <div class="card-title">
            <div>
              <strong>母婴协作矩阵</strong>
              <span>不同科室承接不同服务协作，所有客户信息传递均以授权为前提</span>
            </div>
            <el-tag type="success">边界清晰</el-tag>
          </div>
          <div class="matrix-grid">
            <article v-for="item in matrix" :key="item.department">
              <div class="matrix-icon">{{ item.shortName }}</div>
              <strong>{{ item.department }}</strong>
              <span>{{ item.scene }}</span>
              <p>{{ item.scope }}</p>
            </article>
          </div>
        </section>

        <section class="department-card">
          <div class="card-title">
            <div>
              <strong>合作科室卡片</strong>
              <span>按授权需求、评估衔接、驻点履约和待确认事项排序</span>
            </div>
            <div class="view-tabs">
              <button class="active">全部</button>
              <button>运行中</button>
              <button>待确认</button>
              <button>试运行</button>
            </div>
          </div>

          <div class="department-list">
            <article
              v-for="department in filteredDepartments"
              :key="department.no"
              :class="{ active: selected.no === department.no }"
              @click="selected = department"
            >
              <div class="department-head">
                <div>
                  <span>{{ department.no }} · {{ department.hospital }}</span>
                  <h2>{{ department.department }}</h2>
                  <p>{{ department.scene }} · 院方 {{ department.contact }} · 我方 {{ department.owner }}</p>
                </div>
                <el-tag :type="department.statusType">{{ department.status }}</el-tag>
              </div>

              <div class="tag-row">
                <span v-for="tag in department.tags" :key="tag">{{ tag }}</span>
              </div>

              <div class="metrics-grid">
                <div>
                  <span>授权登记</span>
                  <strong>{{ department.authorized }}</strong>
                  <small>{{ department.authRate }}</small>
                </div>
                <div>
                  <span>首次评估预约</span>
                  <strong>{{ department.assessment }}</strong>
                  <small>{{ department.assessmentRate }}</small>
                </div>
                <div>
                  <span>到店服务衔接</span>
                  <strong>{{ department.arrival }}</strong>
                  <small>{{ department.arrivalRate }}</small>
                </div>
                <div>
                  <span>驻点履约</span>
                  <strong>{{ department.station }}</strong>
                  <small>{{ department.stationText }}</small>
                </div>
              </div>

              <div class="department-foot">
                <span :class="{ warn: department.issueCount > 0 }">{{ department.execution }}</span>
                <div>
                  <button @click.stop="selected = department; notice('已查看科室详情')">详情</button>
                  <button @click.stop="notice('已打开驻点排班')">排班</button>
                  <button @click.stop="notice('已创建科室跟进')">跟进</button>
                </div>
              </div>
            </article>
          </div>
        </section>
      </main>

      <aside class="detail-panel">
        <section class="detail-card focus">
          <div class="focus-head">
            <div>
              <span>当前科室</span>
              <h2>{{ selected.department }}</h2>
              <p>{{ selected.hospital }} · {{ selected.owner }}</p>
            </div>
            <el-tag :type="selected.statusType">{{ selected.status }}</el-tag>
          </div>
          <div class="focus-metrics">
            <div>
              <strong>{{ selected.authorized }}</strong>
              <span>授权需求登记</span>
            </div>
            <div>
              <strong>{{ selected.arrivalRate }}</strong>
              <span>服务衔接率</span>
            </div>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>合作边界</strong>
            <span>科室场景</span>
          </div>
          <div class="scope-list">
            <p v-for="item in selected.scopes" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>服务衔接流程</strong>
            <span>授权后执行</span>
          </div>
          <div class="flow-list">
            <p v-for="flow in selected.flows" :key="flow.label">
              <span>{{ flow.label }}</span>
              <strong>{{ flow.value }}</strong>
              <i><b :style="{ width: flow.percent }"></b></i>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>驻点与负责人</strong>
            <span>执行配置</span>
          </div>
          <div class="staff-list">
            <p v-for="staff in selected.staffRows" :key="staff.label">
              <span>{{ staff.label }}</span>
              <strong>{{ staff.value }}</strong>
            </p>
          </div>
        </section>

        <section class="detail-card">
          <div class="panel-title">
            <strong>待处理事项</strong>
            <span>协作风险</span>
          </div>
          <div class="todo-list">
            <p v-for="todo in selected.todos" :key="todo.title" :class="{ warn: todo.warn }">
              <strong>{{ todo.title }}</strong>
              <span>{{ todo.text }}</span>
            </p>
          </div>
        </section>

        <section class="detail-card action-card">
          <button class="primary" @click="notice('已打开科室档案')">科室档案</button>
          <button @click="notice('已打开授权客户')">授权客户</button>
          <button @click="notice('已打开排班记录')">驻点排班</button>
          <button @click="notice('已打开协作日志')">协作日志</button>
        </section>
      </aside>
    </div>

    <el-dialog v-model="createVisible" title="新增合作科室" width="660px">
      <el-alert title="科室合作仅登记母婴健康服务协作场景，不录入病历、诊断和处方信息。" type="info" :closable="false" />
      <el-form label-position="top" class="create-form">
        <div class="form-grid">
          <el-form-item label="所属医院">
            <el-select placeholder="请选择医院">
              <el-option label="杭州市妇幼保健院" value="hzfy" />
              <el-option label="浙江省妇女保健院" value="zjsfb" />
            </el-select>
          </el-form-item>
          <el-form-item label="科室名称"><el-input placeholder="例如：产后健康门诊" /></el-form-item>
          <el-form-item label="院方联系人"><el-input placeholder="请输入联系人" /></el-form-item>
          <el-form-item label="我方负责人"><el-select placeholder="请选择负责人"><el-option label="王海" value="wang" /><el-option label="李佳" value="li" /></el-select></el-form-item>
          <el-form-item label="合作场景"><el-select placeholder="请选择"><el-option label="产后恢复需求登记" value="postpartum" /><el-option label="孕产健康宣教" value="education" /><el-option label="出院后健康管理" value="discharge" /></el-select></el-form-item>
          <el-form-item label="驻点频次"><el-select placeholder="请选择"><el-option label="每周5天" value="5" /><el-option label="每周3天" value="3" /><el-option label="活动日驻点" value="campaign" /></el-select></el-form-item>
        </div>
      </el-form>
      <template #footer>
        <el-button @click="createVisible = false">取消</el-button>
        <el-button type="primary" @click="saveDepartment">保存科室</el-button>
      </template>
    </el-dialog>
  </section>
</template>

<script setup lang="ts">
import { computed, ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning' | 'danger' | 'info'

interface DepartmentItem {
  no: string
  hospital: string
  department: string
  scene: string
  contact: string
  owner: string
  status: string
  statusType: TagType
  tags: string[]
  authorized: string
  authRate: string
  assessment: string
  assessmentRate: string
  arrival: string
  arrivalRate: string
  station: string
  stationText: string
  issueCount: number
  execution: string
  scopes: Array<{ title: string; text: string }>
  flows: Array<{ label: string; value: string; percent: string }>
  staffRows: Array<{ label: string; value: string }>
  todos: Array<{ title: string; text: string; warn?: boolean }>
}

const keyword = ref('')
const hospitalFilter = ref('')
const sceneFilter = ref('')
const createVisible = ref(false)

const qualityStats = [
  { label: '合作科室', value: '36个', hint: '正式运行 28 · 试运行 5', tone: 'blue' },
  { label: '授权需求登记', value: '428人', hint: '近30天授权完成率 92.6%', tone: 'green' },
  { label: '首次评估完成率', value: '78.4%', hint: '评估后进入人工服务建议', tone: 'purple' },
  { label: '到店衔接率', value: '48.6%', hint: '预约到店并完成服务确认', tone: 'orange' },
  { label: '驻点履约率', value: '96.2%', hint: '按院方排班完成驻点', tone: 'cyan' },
  { label: '待院方确认', value: '9项', hint: '客户归属、活动物料、排班调整', tone: 'red' },
]

const hospitalTree = [
  { hospital: '杭州市妇幼保健院', shortName: '市妇幼', count: 5, status: '正式合作', departments: ['产后健康门诊', '产科住院部', '母婴健康中心', '健康宣教室'] },
  { hospital: '浙江省妇女保健院', shortName: '省妇保', count: 3, status: '正式合作', departments: ['产科门诊', '产后健康中心', '健康宣教室'] },
  { hospital: '杭州市滨江区妇幼保健院', shortName: '滨江', count: 2, status: '试运行', departments: ['产科门诊', '孕产健康宣教室'] },
]

const matrix = [
  { department: '产科门诊', shortName: '产', scene: '孕产健康宣教', scope: '健康内容宣教、授权咨询、首次评估预约提醒。' },
  { department: '产后门诊', shortName: '后', scene: '产后恢复需求登记', scope: '记录客户授权后的服务需求，衔接门店评估。' },
  { department: '母婴健康中心', shortName: '母', scene: '母婴主题活动', scope: '活动报名、内容发放、报告解读预约。' },
  { department: '住院部出院指导', shortName: '出', scene: '出院后健康管理', scope: '出院后回访任务、复评提醒和生活方式建议。' },
  { department: '健康宣教室', shortName: '宣', scene: '科普与活动', scope: '宣教课、体验活动、客户授权与跟进。' },
]

const departments: DepartmentItem[] = [
  {
    no: 'DEP20260001',
    hospital: '杭州市妇幼保健院',
    department: '产后健康门诊',
    scene: '产后恢复需求登记',
    contact: '王主任',
    owner: '王海',
    status: '运行中',
    statusType: 'success',
    tags: ['重点科室', '每周5天驻点', '转化稳定'],
    authorized: '96人',
    authRate: '授权率 94.1%',
    assessment: '82人',
    assessmentRate: '完成率 85.4%',
    arrival: '61人',
    arrivalRate: '74.4%',
    station: '20/20天',
    stationText: '本月履约完整',
    issueCount: 0,
    execution: '驻点履约和服务衔接运行正常',
    scopes: [
      { title: '可承接', text: '产后恢复需求登记、客户授权确认、首次健康评估预约。' },
      { title: '不可承接', text: '不记录诊疗信息，不解释检查结果，不给出医疗结论。' },
    ],
    flows: [
      { label: '授权登记', value: '96 / 102', percent: '94%' },
      { label: '首次评估', value: '82 / 96', percent: '85%' },
      { label: '到店服务', value: '61 / 82', percent: '74%' },
    ],
    staffRows: [
      { label: '院方联系人', value: '王主任 · 产后门诊' },
      { label: '我方负责人', value: '王海 · 渠道经理' },
      { label: '驻点人员', value: '张晓丽 / 李佳' },
      { label: '驻点频次', value: '周一至周五 09:00-16:00' },
    ],
    todos: [
      { title: '7月排班确认', text: '待院方确认7月第一周驻点房间。' },
      { title: '月度数据正常', text: '客户授权、预约、到店数据均已完成对账。' },
    ],
  },
  {
    no: 'DEP20260002',
    hospital: '杭州市妇幼保健院',
    department: '产科住院部',
    scene: '出院后健康管理',
    contact: '李护士长',
    owner: '李佳',
    status: '运行中',
    statusType: 'success',
    tags: ['出院指导', '回访任务', '授权严格'],
    authorized: '54人',
    authRate: '授权率 90.0%',
    assessment: '38人',
    assessmentRate: '完成率 70.4%',
    arrival: '19人',
    arrivalRate: '50.0%',
    station: '12/12天',
    stationText: '双休日不驻点',
    issueCount: 1,
    execution: '首次评估预约完成率需提升',
    scopes: [
      { title: '可承接', text: '出院后回访任务、复评提醒、授权后的服务咨询衔接。' },
      { title: '注意事项', text: '高风险提示客户需人工确认，必要时建议咨询专业医疗机构。' },
    ],
    flows: [
      { label: '授权登记', value: '54 / 60', percent: '90%' },
      { label: '首次评估', value: '38 / 54', percent: '70%' },
      { label: '到店服务', value: '19 / 38', percent: '50%' },
    ],
    staffRows: [
      { label: '院方联系人', value: '李护士长 · 产科住院部' },
      { label: '我方负责人', value: '李佳 · 渠道运营' },
      { label: '驻点人员', value: '陈婷婷' },
      { label: '驻点频次', value: '周二 / 周四 / 周六' },
    ],
    todos: [
      { title: '评估预约偏低', text: '建议缩短首次联系时效，出院后24小时内完成电话确认。', warn: true },
      { title: '回访话术复核', text: '出院场景话术需再次确认风险提示表达。' },
    ],
  },
  {
    no: 'DEP20260003',
    hospital: '浙江省妇女保健院',
    department: '母婴健康中心',
    scene: '母婴主题活动',
    contact: '赵老师',
    owner: '周敏',
    status: '待院方确认',
    statusType: 'warning',
    tags: ['活动科室', '物料待审', '客户归属核对'],
    authorized: '48人',
    authRate: '授权率 88.9%',
    assessment: '36人',
    assessmentRate: '完成率 75.0%',
    arrival: '18人',
    arrivalRate: '50.0%',
    station: '6/8天',
    stationText: '2天因活动调整',
    issueCount: 2,
    execution: '活动物料和客户归属待院方确认',
    scopes: [
      { title: '可承接', text: '母婴活动报名、活动后回访、健康报告解读预约。' },
      { title: '不可承接', text: '活动内容不得出现保证效果、疾病治疗或处方相关表达。' },
    ],
    flows: [
      { label: '活动报名', value: '72 / 86', percent: '84%' },
      { label: '授权登记', value: '48 / 54', percent: '89%' },
      { label: '到店服务', value: '18 / 36', percent: '50%' },
    ],
    staffRows: [
      { label: '院方联系人', value: '赵老师 · 母婴健康中心' },
      { label: '我方负责人', value: '周敏 · 医院渠道' },
      { label: '驻点人员', value: '张伟 / 陈婷婷' },
      { label: '驻点频次', value: '活动日驻点 + 每周三' },
    ],
    todos: [
      { title: '活动物料待审核', text: '7月母婴宣教海报需院方确认后发布。', warn: true },
      { title: '2笔客户归属核对', text: '暂缓渠道分成计算，等待院方回复。', warn: true },
    ],
  },
  {
    no: 'DEP20260004',
    hospital: '杭州市滨江区妇幼保健院',
    department: '孕产健康宣教室',
    scene: '孕产健康宣教',
    contact: '陈老师',
    owner: '张伟',
    status: '试运行',
    statusType: 'info',
    tags: ['试运行', '宣教活动', '转化待提升'],
    authorized: '32人',
    authRate: '授权率 82.1%',
    assessment: '21人',
    assessmentRate: '完成率 65.6%',
    arrival: '7人',
    arrivalRate: '33.3%',
    station: '4/6天',
    stationText: '排班磨合中',
    issueCount: 1,
    execution: '试运行阶段，到店衔接率偏低',
    scopes: [
      { title: '可承接', text: '孕产健康宣教、客户授权、健康评估预约。' },
      { title: '试运行规则', text: '每周复盘客户授权、预约到店和内容审核情况。' },
    ],
    flows: [
      { label: '宣教触达', value: '58 / 72', percent: '81%' },
      { label: '授权登记', value: '32 / 39', percent: '82%' },
      { label: '到店服务', value: '7 / 21', percent: '33%' },
    ],
    staffRows: [
      { label: '院方联系人', value: '陈老师 · 宣教室' },
      { label: '我方负责人', value: '张伟 · 渠道运营' },
      { label: '驻点人员', value: '李佳' },
      { label: '驻点频次', value: '每周二 / 周五' },
    ],
    todos: [
      { title: '试运行复盘', text: '需与院方确认宣教后预约提醒方式。', warn: true },
      { title: '优化首次联系', text: '建议宣教结束后2小时内完成首次电话确认。' },
    ],
  },
]

const selected = ref(departments[0])

const filteredDepartments = computed(() => departments.filter((item) => {
  const matchesKeyword = !keyword.value || `${item.hospital}${item.department}${item.contact}${item.owner}`.includes(keyword.value)
  const matchesHospital = !hospitalFilter.value || item.hospital === hospitalFilter.value
  const matchesScene = !sceneFilter.value || item.scene === sceneFilter.value
  return matchesKeyword && matchesHospital && matchesScene
}))

const notice = (message: string) => ElMessage.success(message)

const resetFilters = () => {
  keyword.value = ''
  hospitalFilter.value = ''
  sceneFilter.value = ''
  notice('筛选条件已重置')
}

const selectHospital = (hospital: string) => {
  const target = departments.find((item) => item.hospital === hospital)
  if (target) selected.value = target
}

const selectDepartment = (hospital: string, department: string) => {
  const target = departments.find((item) => item.hospital === hospital && item.department === department)
  if (target) selected.value = target
}

const saveDepartment = () => {
  createVisible.value = false
  notice('合作科室已保存，下一步完善驻点排班与授权规则')
}
</script>

<style scoped lang="scss">
.department-page {
  min-width: 1280px;
  color: #172338;
}

.page-hero {
  display: flex;
  justify-content: space-between;
  gap: 28px;
  padding: 30px 32px;
  border: 1px solid #dfe9e7;
  border-radius: 22px;
  background:
    radial-gradient(circle at 90% 0, rgba(31, 167, 123, 0.16), transparent 31%),
    linear-gradient(135deg, #f0faf7, #fff 60%, #f4f8ff);
  box-shadow: 0 18px 46px rgba(33, 52, 70, 0.08);
}

.eyebrow {
  margin: 0 0 8px;
  color: #15956d;
  font-size: 13px;
  font-weight: 700;
}

.page-hero h1 {
  margin: 0 0 12px;
  font-size: 32px;
}

.page-hero p:last-child {
  max-width: 860px;
  margin: 0;
  color: #667586;
  line-height: 1.8;
}

.hero-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  white-space: nowrap;
}

.quality-strip {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 12px;
  margin: 18px 0;
}

.quality-strip article {
  padding: 18px;
  border: 1px solid #edf1f4;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 14px 34px rgba(26, 42, 68, 0.05);
}

.quality-strip span,
.quality-strip small {
  display: block;
  color: #7b8794;
}

.quality-strip strong {
  display: block;
  margin: 9px 0 5px;
  font-size: 24px;
}

.quality-strip .blue strong { color: #2563eb; }
.quality-strip .green strong { color: #15956d; }
.quality-strip .purple strong { color: #7c3aed; }
.quality-strip .orange strong { color: #e98b13; }
.quality-strip .cyan strong { color: #0ea5a5; }
.quality-strip .red strong { color: #e34b4b; }

.toolbar {
  display: grid;
  grid-template-columns: 1.5fr repeat(3, 0.9fr) auto auto;
  gap: 12px;
  margin-bottom: 18px;
  padding: 18px;
  border: 1px solid #edf1f5;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 14px 34px rgba(26, 42, 68, 0.05);
}

.workspace-grid {
  display: grid;
  grid-template-columns: 260px minmax(0, 1fr) 370px;
  gap: 18px;
  align-items: start;
}

.hospital-tree,
.matrix-card,
.department-card,
.detail-card {
  border: 1px solid #edf1f5;
  border-radius: 20px;
  background: #fff;
  box-shadow: 0 16px 40px rgba(26, 42, 68, 0.06);
}

.hospital-tree {
  position: sticky;
  top: 84px;
  padding: 18px;
}

.tree-head strong,
.tree-head span {
  display: block;
}

.tree-head strong {
  font-size: 18px;
}

.tree-head span {
  margin-top: 6px;
  color: #7b8794;
  font-size: 13px;
}

.tree-group {
  margin-top: 16px;
}

.tree-group > button {
  width: 100%;
  display: grid;
  grid-template-columns: 42px 1fr;
  gap: 10px;
  align-items: center;
  padding: 11px;
  border: 1px solid #edf1f3;
  border-radius: 15px;
  background: #f8faf9;
  text-align: left;
  cursor: pointer;
}

.tree-group > button.active {
  border-color: rgba(21, 149, 109, 0.36);
  background: #eefaf5;
}

.tree-group b {
  display: grid;
  place-items: center;
  width: 38px;
  height: 38px;
  border-radius: 13px;
  color: #fff;
  background: linear-gradient(135deg, #157e61, #45c79b);
}

.tree-group span strong,
.tree-group span small {
  display: block;
}

.tree-group span small {
  margin-top: 3px;
  color: #7c8995;
}

.tree-children {
  display: grid;
  gap: 7px;
  margin: 9px 0 0 17px;
  padding-left: 13px;
  border-left: 1px solid #e3ecea;
}

.tree-children button {
  border: 0;
  border-radius: 10px;
  padding: 8px 10px;
  color: #61707e;
  background: transparent;
  text-align: left;
  cursor: pointer;
}

.tree-children button.active {
  color: #117c5d;
  background: #edf8f3;
}

.department-main {
  display: grid;
  gap: 18px;
}

.matrix-card,
.department-card,
.detail-card {
  padding: 20px;
}

.card-title,
.panel-title,
.focus-head {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  align-items: flex-start;
}

.card-title strong,
.panel-title strong {
  display: block;
  font-size: 18px;
}

.card-title span,
.panel-title span,
.focus-head span {
  display: block;
  margin-top: 6px;
  color: #7b8794;
  font-size: 13px;
}

.matrix-grid {
  display: grid;
  grid-template-columns: repeat(5, 1fr);
  gap: 12px;
  margin-top: 18px;
}

.matrix-grid article {
  min-height: 160px;
  padding: 16px;
  border-radius: 16px;
  background: linear-gradient(180deg, #f7fbfa, #f3f8f7);
}

.matrix-icon {
  display: grid;
  place-items: center;
  width: 38px;
  height: 38px;
  border-radius: 13px;
  color: #fff;
  background: #15956d;
  font-weight: 800;
}

.matrix-grid strong,
.matrix-grid span {
  display: block;
}

.matrix-grid strong {
  margin-top: 12px;
}

.matrix-grid span {
  margin-top: 6px;
  color: #15956d;
  font-size: 13px;
}

.matrix-grid p {
  margin: 9px 0 0;
  color: #6e7d89;
  line-height: 1.55;
}

.view-tabs {
  display: flex;
  gap: 6px;
  padding: 4px;
  border-radius: 999px;
  background: #f3f6f7;
}

.view-tabs button {
  padding: 7px 12px;
  border: 0;
  border-radius: 999px;
  color: #71808d;
  background: transparent;
  cursor: pointer;
}

.view-tabs .active {
  color: #117c5d;
  background: #fff;
  box-shadow: 0 6px 16px rgba(31, 45, 43, 0.08);
}

.department-list {
  display: grid;
  gap: 14px;
  margin-top: 18px;
}

.department-list article {
  padding: 18px;
  border: 1px solid #eaf0f1;
  border-radius: 18px;
  background: #fbfcfd;
  cursor: pointer;
  transition: 0.2s ease;
}

.department-list article:hover,
.department-list article.active {
  border-color: rgba(21, 149, 109, 0.38);
  background: #fff;
  box-shadow: 0 17px 34px rgba(41, 54, 70, 0.08);
  transform: translateY(-1px);
}

.department-head,
.department-foot {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  align-items: center;
}

.department-head span,
.department-head p {
  color: #83909c;
  font-size: 12px;
}

.department-head h2 {
  margin: 5px 0;
  font-size: 20px;
}

.department-head p {
  margin: 0;
}

.tag-row {
  display: flex;
  flex-wrap: wrap;
  gap: 7px;
  margin: 14px 0;
}

.tag-row span {
  padding: 5px 9px;
  border-radius: 999px;
  color: #147c5e;
  background: #eaf8f3;
  font-size: 12px;
}

.metrics-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 10px;
}

.metrics-grid div {
  padding: 12px;
  border-radius: 13px;
  background: #f5f8f8;
}

.metrics-grid span,
.metrics-grid strong,
.metrics-grid small {
  display: block;
}

.metrics-grid span {
  color: #8995a1;
  font-size: 11px;
}

.metrics-grid strong {
  margin: 5px 0;
  font-size: 16px;
}

.metrics-grid small {
  color: #778591;
}

.department-foot {
  margin-top: 14px;
  padding-top: 13px;
  border-top: 1px solid #edf1f3;
}

.department-foot > span {
  color: #667582;
  font-size: 13px;
}

.department-foot > span.warn {
  color: #d97b08;
}

.department-foot div {
  display: flex;
  gap: 7px;
}

.department-foot button {
  padding: 7px 10px;
  border: 1px solid #dfe7e7;
  border-radius: 9px;
  color: #53636f;
  background: #fff;
  cursor: pointer;
}

.detail-panel {
  position: sticky;
  top: 84px;
  display: grid;
  gap: 16px;
}

.detail-card.focus {
  color: #fff;
  background: linear-gradient(150deg, #173e36, #1f6855 58%, #27866c);
}

.focus h2 {
  margin: 8px 0 4px;
  font-size: 22px;
}

.focus p {
  margin: 0;
  color: rgba(255, 255, 255, 0.7);
}

.focus-metrics {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
  margin-top: 20px;
}

.focus-metrics div {
  padding: 14px;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.1);
}

.focus-metrics strong,
.focus-metrics span {
  display: block;
}

.focus-metrics strong {
  font-size: 22px;
}

.focus-metrics span {
  margin-top: 5px;
  color: rgba(255, 255, 255, 0.68);
  font-size: 12px;
}

.scope-list,
.flow-list,
.staff-list,
.todo-list {
  display: grid;
  gap: 10px;
  margin-top: 15px;
}

.scope-list p,
.todo-list p {
  margin: 0;
  padding: 12px;
  border-radius: 13px;
  background: #f7faf9;
}

.scope-list strong,
.scope-list span,
.todo-list strong,
.todo-list span {
  display: block;
}

.scope-list span,
.todo-list span {
  margin-top: 5px;
  color: #71808d;
  line-height: 1.5;
}

.todo-list p.warn {
  background: #fff6ec;
}

.todo-list p.warn strong {
  color: #d97b08;
}

.flow-list p {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 7px 12px;
  margin: 0;
}

.flow-list span,
.staff-list span {
  color: #73818e;
}

.flow-list i {
  grid-column: 1 / -1;
  height: 7px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf2f1;
}

.flow-list b {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #20a77d, #5acdb0);
}

.staff-list p {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin: 0;
  padding-bottom: 10px;
  border-bottom: 1px solid #edf1f3;
}

.action-card {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 9px;
}

.action-card button {
  padding: 11px 8px;
  border: 0;
  border-radius: 11px;
  color: #53636f;
  background: #f2f6f5;
  cursor: pointer;
}

.action-card button.primary {
  color: #fff;
  background: #15956d;
}

.create-form {
  margin-top: 18px;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 0 16px;
}

.form-grid :deep(.el-select) {
  width: 100%;
}
</style>
