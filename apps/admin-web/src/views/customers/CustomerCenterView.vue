<template>
  <CustomerListView v-if="sectionId === '1'" />

  <section v-else class="prototype-page">
    <div class="page-head">
      <div>
        <h1>{{ page.title }}</h1>
        <p>{{ page.description }}</p>
      </div>
      <div class="head-actions">
        <el-button v-for="action in page.actions" :key="action" :type="action === page.primaryAction ? 'primary' : 'default'">
          {{ action }}
        </el-button>
      </div>
    </div>

    <div class="stat-grid">
      <div v-for="item in page.stats" :key="item.label" class="stat-card">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </div>
    </div>

    <component :is="page.component" :page="page" />
  </section>
</template>

<script setup lang="ts">
import { computed, h } from 'vue'
import { ElCard, ElForm, ElFormItem, ElInput, ElOption, ElSelect, ElSteps, ElStep, ElTable, ElTableColumn } from 'element-plus'
import { useRoute } from 'vue-router'
import CustomerListView from './CustomerListView.vue'
import CustomerDetailPrototype from './components/CustomerDetailPrototype.vue'
import CustomerHealthFilePrototype from './components/CustomerHealthFilePrototype.vue'
import CustomerTimelinePrototype from './components/CustomerTimelinePrototype.vue'

interface StatItem {
  label: string
  value: string
  hint: string
}

interface PageConfig {
  title: string
  description: string
  actions: string[]
  primaryAction: string
  stats: StatItem[]
  component: unknown
  table?: Record<string, string>[]
  fields?: string[]
}

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const customerRows = [
  { 编号: 'KH20240520001', 客户: '李女士', 手机: '138****5678', 阶段: '产后恢复期', 门店: '上海静安调理中心', 风险: '低风险', 状态: '服务中' },
  { 编号: 'KH20240520002', 客户: '王女士', 手机: '139****5678', 阶段: '孕期（28周）', 门店: '杭州西湖产后恢复中心', 风险: '低风险', 状态: '服务中' },
  { 编号: 'KH20240520005', 客户: '陈女士', 手机: '138****1234', 阶段: '普通成人', 门店: '深圳南山母婴护理中心', 风险: '高风险', 状态: '流失预警' },
]

const tagRows = [
  { 标签: '产后恢复', 类型: '健康阶段', 客户数: '1,268', 自动规则: '产后阶段字段触发', 状态: '启用' },
  { 标签: '高价值', 类型: '运营分层', 客户数: '586', 自动规则: '累计消费 >= 8000', 状态: '启用' },
  { 标签: '流失预警', 类型: '风险运营', 客户数: '321', 自动规则: '45 天未服务', 状态: '启用' },
]

const groupRows = [
  { 分组: '产后黄金恢复期', 客户数: '836', 条件: '产后 0-180 天', 负责人: '张晓丽', 更新时间: '2024-05-20' },
  { 分组: '医院渠道新客', 客户数: '428', 条件: '来源为医院合作点', 负责人: '李佳', 更新时间: '2024-05-19' },
  { 分组: '高风险待确认', 客户数: '56', 条件: '风险等级为高风险', 负责人: '陈婷婷', 更新时间: '2024-05-18' },
]

const ownershipRows = [
  { 客户: '李女士', 当前归属: '张晓丽', 门店: '上海静安调理中心', 健康顾问: '张晓丽', 调理师: '陈婷婷', 最近变更: '2024-05-18' },
  { 客户: '王女士', 当前归属: '李佳', 门店: '杭州西湖产后恢复中心', 健康顾问: '李佳', 调理师: '赵敏', 最近变更: '2024-05-17' },
  { 客户: '陈女士', 当前归属: '公海', 门店: '深圳南山母婴护理中心', 健康顾问: '待分配', 调理师: '待分配', 最近变更: '2024-05-10' },
]

const publicRows = [
  { 客户: '周女士', 手机: '136****6789', 来源: '活动二维码', 入池原因: '60 天未跟进', 入池时间: '2024-05-16', 可领取门店: '全部门店' },
  { 客户: '吴女士', 手机: '139****4321', 来源: '推荐人', 入池原因: '员工离职交接', 入池时间: '2024-05-15', 可领取门店: '华东一区' },
  { 客户: '孙女士', 手机: '137****0008', 来源: '医院合作', 入池原因: '无有效归属', 入池时间: '2024-05-14', 可领取门店: '上海静安调理中心' },
]

const mergeRows = [
  { 主客户: '李女士 KH20240520001', 疑似重复: '李某某 KH20240518009', 匹配项: '手机号、姓名相似', 置信度: '96%', 状态: '待确认' },
  { 主客户: '王女士 KH20240520002', 疑似重复: '王某 KH20240516011', 匹配项: '手机号、医院来源', 置信度: '91%', 状态: '待确认' },
]

const blacklistRows = [
  { 客户: '赵某', 手机: '137****0101', 原因: '恶意投诉', 加入人: '客服主管', 加入时间: '2024-05-12', 状态: '生效中' },
  { 客户: '钱某', 手机: '136****0202', 原因: '拒绝隐私授权', 加入人: '系统管理员', 加入时间: '2024-05-10', 状态: '待复核' },
]

const consentRows = [
  { 客户: '李女士', 授权类型: '健康档案使用授权', 授权范围: '评估、报告、回访', 授权时间: '2024-05-18 10:20', 状态: '已授权' },
  { 客户: '王女士', 授权类型: 'AI报告辅助生成授权', 授权范围: '脱敏评估数据', 授权时间: '2024-05-17 14:08', 状态: '已授权' },
  { 客户: '陈女士', 授权类型: '营销触达授权', 授权范围: '短信、微信通知', 授权时间: '2024-05-10 09:40', 状态: '已撤回' },
]

function TableSection(props: { page: PageConfig }) {
  const rows = props.page.table || []
  const columns = Object.keys(rows[0] || {})

  return h(ElCard, { class: 'content-card', shadow: 'never' }, () => [
    h('div', { class: 'card-title' }, [
      h('strong', props.page.title),
      h('span', '以下为原型假数据，后续接入核心 API。'),
    ]),
    h(ElTable, { data: rows, stripe: true }, () =>
      columns.map((column) =>
        h(ElTableColumn, {
          prop: column,
          label: column,
          minWidth: column.length > 4 ? 150 : 110,
        }),
      ),
    ),
  ])
}

function CreateCustomerSection() {
  const fields = ['客户姓名', '手机号', '客户来源', '所属门店', '健康顾问', '客户阶段', '风险等级', '隐私授权']

  return h('div', { class: 'form-grid-layout' }, [
    h(ElCard, { class: 'content-card', shadow: 'never' }, () => [
      h('div', { class: 'card-title' }, [h('strong', '基础资料'), h('span', '创建客户时先完成最小必要信息和授权。')]),
      h(ElForm, { labelPosition: 'top' }, () =>
        fields.map((field) =>
          h(ElFormItem, { label: field }, () =>
            field.includes('门店') || field.includes('阶段') || field.includes('风险') || field.includes('授权')
              ? h(ElSelect, { placeholder: '请选择', style: 'width: 100%' }, () => [h(ElOption, { label: '请选择', value: 'demo' })])
              : h(ElInput, { placeholder: `请输入${field}` }),
          ),
        ),
      ),
    ]),
    h(ElCard, { class: 'content-card side-card', shadow: 'never' }, () => [
      h('div', { class: 'card-title' }, [h('strong', '建档流程')]),
      h(ElSteps, { direction: 'vertical', active: 1 }, () => [
        h(ElStep, { title: '登记基础资料', description: '手机号默认脱敏展示' }),
        h(ElStep, { title: '确认隐私授权', description: '授权记录进入客户时间轴' }),
        h(ElStep, { title: '建立健康档案', description: '高风险信息需要人工确认' }),
      ]),
    ]),
  ])
}

const pages: Record<string, PageConfig> = {
  '2': {
    title: '新建客户',
    description: '登记客户基础资料、来源归属、隐私授权和初始健康阶段。',
    actions: ['保存草稿', '保存并建档'],
    primaryAction: '保存并建档',
    stats: [
      { label: '今日新增', value: '18', hint: '医院渠道 7 人' },
      { label: '待授权', value: '6', hint: '需要补全隐私授权' },
      { label: '高风险待确认', value: '2', hint: '保存前需人工确认' },
    ],
    component: CreateCustomerSection,
  },
  '3': {
    title: '客户详情',
    description: '展示客户概要、快捷操作、风险标识、最近服务和消费情况。',
    actions: ['新建评估', '创建预约', '发起回访'],
    primaryAction: '新建评估',
    stats: [
      { label: '健康评分', value: '82', hint: '较上次 +6' },
      { label: '剩余套餐', value: '8 次', hint: '到期 2024-09-18' },
      { label: '累计消费', value: '¥8,960', hint: '核销收入 ¥1,000' },
    ],
    component: CustomerDetailPrototype,
  },
  '4': {
    title: '客户健康档案',
    description: '沉淀基础资料、生活习惯、产后阶段、服务禁忌和附件资料。',
    actions: ['编辑档案', '新增附件', '生成评估'],
    primaryAction: '编辑档案',
    stats: [
      { label: '档案完整度', value: '86%', hint: '缺少运动习惯' },
      { label: '服务禁忌', value: '1 条', hint: '需要服务前确认' },
      { label: '附件资料', value: '4 份', hint: '最近上传 05-18' },
    ],
    component: CustomerHealthFilePrototype,
  },
  '5': {
    title: '客户标签',
    description: '管理客户标签、自动打标规则、标签客户数和运营分层。',
    actions: ['新建标签', '自动打标规则', '导出标签客户'],
    primaryAction: '新建标签',
    stats: [
      { label: '标签总数', value: '42', hint: '自动标签 18 个' },
      { label: '高价值客户', value: '586', hint: '较上月 +9.4%' },
      { label: '流失预警', value: '321', hint: '需客服跟进' },
    ],
    component: TableSection,
    table: tagRows,
  },
  '6': {
    title: '客户分组',
    description: '按阶段、渠道、风险、消费和复购条件维护动态客户分组。',
    actions: ['新建分组', '刷新分组', '保存筛选方案'],
    primaryAction: '新建分组',
    stats: [
      { label: '动态分组', value: '16', hint: '每日自动刷新' },
      { label: '静态分组', value: '9', hint: '人工维护' },
      { label: '待运营客户', value: '1,264', hint: '覆盖 5 个活动' },
    ],
    component: TableSection,
    table: groupRows,
  },
  '7': {
    title: '客户归属',
    description: '维护客户所属员工、健康顾问、调理师、门店与渠道责任关系。',
    actions: ['批量分配', '归属调整', '查看变更记录'],
    primaryAction: '批量分配',
    stats: [
      { label: '本人负责客户', value: '268', hint: '服务中 126 人' },
      { label: '待分配客户', value: '43', hint: '今日新增 8 人' },
      { label: '本月转移', value: '19', hint: '离职交接 6 人' },
    ],
    component: TableSection,
    table: ownershipRows,
  },
  '8': {
    title: '客户公海',
    description: '集中管理无归属、超期未跟进和离职交接客户的领取与分配。',
    actions: ['领取客户', '批量分配', '公海规则'],
    primaryAction: '领取客户',
    stats: [
      { label: '公海客户', value: '214', hint: '可领取 186 人' },
      { label: '今日入池', value: '12', hint: '超期未跟进 7 人' },
      { label: '今日领取', value: '8', hint: '转化中 3 人' },
    ],
    component: TableSection,
    table: publicRows,
  },
  '9': {
    title: '客户合并',
    description: '识别疑似重复客户，合并档案、授权、时间轴和业务归属。',
    actions: ['扫描重复客户', '批量忽略', '合并记录'],
    primaryAction: '扫描重复客户',
    stats: [
      { label: '疑似重复', value: '18', hint: '高置信 6 组' },
      { label: '待确认', value: '11', hint: '需人工审核' },
      { label: '已合并', value: '72', hint: '本月 9 组' },
    ],
    component: TableSection,
    table: mergeRows,
  },
  '10': {
    title: '黑名单',
    description: '管理黑名单客户、限制服务和操作原因，保留完整审计记录。',
    actions: ['加入黑名单', '解除申请', '导出记录'],
    primaryAction: '加入黑名单',
    stats: [
      { label: '黑名单客户', value: '26', hint: '生效中 22 人' },
      { label: '待复核', value: '4', hint: '需主管审核' },
      { label: '本月解除', value: '2', hint: '已留痕' },
    ],
    component: TableSection,
    table: blacklistRows,
  },
  '11': {
    title: '隐私授权记录',
    description: '查看客户健康档案、AI报告辅助、营销触达等授权和撤回记录。',
    actions: ['补发授权', '导出授权记录', '查看协议版本'],
    primaryAction: '补发授权',
    stats: [
      { label: '有效授权', value: '9,682', hint: '覆盖率 95.6%' },
      { label: '待补充', value: '118', hint: '影响 AI 报告生成' },
      { label: '本月撤回', value: '7', hint: '已同步限制' },
    ],
    component: TableSection,
    table: consentRows,
  },
  '12': {
    title: '客户时间轴',
    description: '按时间线聚合客户授权、评估、报告、服务、交易和回访事件。',
    actions: ['添加事件', '筛选事件', '导出时间轴'],
    primaryAction: '添加事件',
    stats: [
      { label: '今日事件', value: '286', hint: '服务事件 76 条' },
      { label: '风险事件', value: '14', hint: '高风险 2 条' },
      { label: '待回访事件', value: '39', hint: '自动任务生成' },
    ],
    component: CustomerTimelinePrototype,
  },
}

const fallbackPage: PageConfig = {
  title: '客户中心',
  description: '客户中心原型页面。',
  actions: ['返回客户列表'],
  primaryAction: '返回客户列表',
  stats: [{ label: '客户总数', value: '10,128', hint: '原型数据' }],
  component: TableSection,
  table: customerRows,
}

const page = computed(() => pages[sectionId.value] || fallbackPage)
</script>

<style scoped lang="scss">
.prototype-page {
  display: grid;
  gap: 16px;
}

.page-head {
  display: flex;
  align-items: center;
  justify-content: space-between;

  h1 {
    margin: 0;
    color: #152033;
    font-size: 22px;
  }

  p {
    margin: 8px 0 0;
    color: #6d7b88;
  }
}

.head-actions {
  display: flex;
  gap: 10px;
}

.stat-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12px;
}

.stat-card,
.content-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 8px;
  background: #fff;
  box-shadow: 0 12px 34px rgba(31, 45, 43, 0.05);
}

.stat-card {
  padding: 22px;

  span {
    color: #6d7b88;
  }

  strong {
    display: block;
    margin: 10px 0 6px;
    color: #152033;
    font-size: 28px;
  }

  small {
    color: #20a36b;
  }
}

.card-title {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  margin-bottom: 16px;

  strong {
    color: #152033;
    font-size: 17px;
  }

  span {
    color: #7a8794;
    font-size: 13px;
  }
}

.form-grid-layout,
.detail-grid {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 360px;
  gap: 16px;
}

.side-card {
  min-height: 420px;
}

.profile-card {
  min-height: 260px;
}

.profile-head {
  display: flex;
  align-items: center;
  gap: 18px;
  margin-bottom: 18px;

  img {
    width: 76px;
    height: 76px;
    border-radius: 50%;
    object-fit: cover;
  }

  h2 {
    margin: 0 0 6px;
  }

  p {
    margin: 0 0 8px;
    color: #6d7b88;
  }
}

.quick-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
}

.health-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 16px;
}

.health-card {
  min-height: 170px;

  span {
    color: #6d7b88;
  }

  strong {
    display: block;
    margin: 16px 0 8px;
    color: #152033;
    font-size: 28px;
  }

  p {
    margin: 0;
    color: #51626f;
  }
}

@media (max-width: 1280px) {
  .stat-grid,
  .health-grid {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .form-grid-layout,
  .detail-grid {
    grid-template-columns: 1fr;
  }
}
</style>
