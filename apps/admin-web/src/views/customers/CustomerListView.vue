<template>
  <section class="customer-page">
    <div class="page-head">
      <h1>客户列表</h1>
      <div class="head-actions">
        <el-button type="primary">+ 新建客户</el-button>
        <el-button>批量导入</el-button>
        <el-button>导出</el-button>
      </div>
    </div>

    <div class="stat-grid">
      <div v-for="item in stats" :key="item.label" class="stat-card">
        <div class="stat-icon" :class="item.tone">{{ item.icon }}</div>
        <div>
          <p>{{ item.label }}</p>
          <strong>{{ item.value }}</strong>
          <span :class="{ down: item.down }">较上月 {{ item.trend }}</span>
        </div>
      </div>
    </div>

    <section class="filter-panel">
      <div v-for="field in filters" :key="field.label" class="filter-field">
        <label>{{ field.label }}</label>
        <el-input v-if="field.type === 'input'" :placeholder="field.placeholder" />
        <el-select v-else :placeholder="field.placeholder" clearable>
          <el-option label="全部" value="all" />
          <el-option label="低风险" value="low" />
          <el-option label="中风险" value="middle" />
          <el-option label="高风险" value="high" />
        </el-select>
      </div>
      <div class="filter-field date-field">
        <label>最近服务时间</label>
        <el-date-picker type="daterange" start-placeholder="开始日期" end-placeholder="结束日期" />
      </div>
      <div class="filter-field date-field">
        <label>创建时间</label>
        <el-date-picker type="daterange" start-placeholder="开始日期" end-placeholder="结束日期" />
      </div>
      <div class="filter-actions">
        <el-button type="primary">查询</el-button>
        <el-button>重置</el-button>
        <el-button text>展开</el-button>
      </div>
    </section>

    <section class="table-panel">
      <div class="table-toolbar">
        <div>
          <el-button>批量分配</el-button>
          <el-button>批量设置标签</el-button>
          <el-button type="danger" plain>批量加入黑名单</el-button>
          <el-button>更多操作</el-button>
        </div>
        <div>
          <el-button>自定义列</el-button>
          <el-button>排序</el-button>
          <el-button>刷新</el-button>
        </div>
      </div>

      <el-table :data="customers" class="customer-table" row-key="code">
        <el-table-column type="selection" width="48" />
        <el-table-column prop="code" label="客户编号" min-width="150" />
        <el-table-column label="客户信息" min-width="160">
          <template #default="{ row }">
            <div class="customer-cell">
              <img :src="row.avatar" alt="" />
              <div>
                <strong>{{ row.name }}</strong>
                <span>{{ row.phone }}</span>
              </div>
            </div>
          </template>
        </el-table-column>
        <el-table-column label="客户标签" min-width="160">
          <template #default="{ row }">
            <el-tag v-for="tag in row.tags" :key="tag" class="soft-tag">{{ tag }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="stage" label="客户阶段" min-width="110" />
        <el-table-column prop="owner" label="所属员工" min-width="100" />
        <el-table-column prop="lastService" label="最近服务时间" min-width="130" />
        <el-table-column prop="remaining" label="剩余套餐次数" min-width="120" align="center" />
        <el-table-column prop="amount" label="累计消费(元)" min-width="120" align="right" />
        <el-table-column label="风险等级" min-width="100">
          <template #default="{ row }">
            <el-tag :type="riskType(row.risk)" effect="light">{{ row.risk }}</el-tag>
          </template>
        </el-table-column>
        <el-table-column prop="followTime" label="最近跟进时间" min-width="150" />
        <el-table-column label="客户状态" min-width="100">
          <template #default="{ row }">
            <el-tag :type="row.status === '服务中' ? 'success' : row.status === '已完成' ? 'primary' : 'warning'">
              {{ row.status }}
            </el-tag>
          </template>
        </el-table-column>
        <el-table-column label="操作" fixed="right" width="150">
          <template #default="{ row }">
            <el-button text @click="openCustomerPanel('view', row)">查看</el-button>
            <el-button text @click="openCustomerPanel('edit', row)">编辑</el-button>
            <el-button text @click="openCustomerPanel('more', row)">...</el-button>
          </template>
        </el-table-column>
      </el-table>

      <div class="pagination-row">
        <span>共 10,128 条</span>
        <el-pagination background layout="prev, pager, next, sizes, jumper" :total="10128" :page-size="20" />
      </div>
    </section>

    <el-drawer v-model="detailVisible" size="520px" :with-header="false">
      <div v-if="selectedCustomer" class="detail-drawer">
        <div class="drawer-hero">
          <img :src="selectedCustomer.avatar" alt="" />
          <div>
            <h2>{{ selectedCustomer.name }}</h2>
            <p>{{ selectedCustomer.code }} / {{ selectedCustomer.phone }}</p>
            <el-tag :type="riskType(selectedCustomer.risk)">{{ selectedCustomer.risk }}</el-tag>
          </div>
        </div>

        <div class="drawer-metrics">
          <div>
            <span>客户阶段</span>
            <strong>{{ selectedCustomer.stage }}</strong>
          </div>
          <div>
            <span>剩余套餐</span>
            <strong>{{ selectedCustomer.remaining }} 次</strong>
          </div>
          <div>
            <span>累计消费</span>
            <strong>¥{{ selectedCustomer.amount }}</strong>
          </div>
        </div>

        <section class="drawer-card">
          <h3>健康与服务摘要</h3>
          <p>最近一次服务为 {{ selectedCustomer.lastService }}，由 {{ selectedCustomer.owner }} 跟进。当前建议优先关注睡眠、肩颈状态和阶段性复评。</p>
          <div class="drawer-tags">
            <el-tag v-for="tag in selectedCustomer.tags" :key="tag" effect="light">{{ tag }}</el-tag>
          </div>
        </section>

        <section class="drawer-card">
          <h3>快捷操作</h3>
          <div class="drawer-actions">
            <el-button type="primary" @click="showActionResult('已创建健康评估草稿')">新建评估</el-button>
            <el-button @click="showActionResult('已加入报告生成队列')">生成报告</el-button>
            <el-button @click="showActionResult('已打开预约草稿')">预约服务</el-button>
            <el-button @click="showActionResult('已生成回访任务')">回访任务</el-button>
          </div>
        </section>

        <section class="drawer-card">
          <h3>最近动态</h3>
          <el-timeline>
            <el-timeline-item timestamp="2024-05-19 10:30" type="success">完成服务跟进，客户状态保持服务中</el-timeline-item>
            <el-timeline-item timestamp="2024-05-18 14:20" type="primary">健康报告已通过人工审核</el-timeline-item>
            <el-timeline-item timestamp="2024-05-18 11:40">完成健康评估并保存版本</el-timeline-item>
          </el-timeline>
        </section>
      </div>
    </el-drawer>

    <el-dialog v-model="editVisible" title="编辑客户资料" width="680px">
      <el-form v-if="selectedCustomer" label-position="top" class="edit-grid">
        <el-form-item label="客户姓名">
          <el-input v-model="selectedCustomer.name" />
        </el-form-item>
        <el-form-item label="手机号">
          <el-input v-model="selectedCustomer.phone" />
        </el-form-item>
        <el-form-item label="客户阶段">
          <el-select v-model="selectedCustomer.stage">
            <el-option label="产后恢复期" value="产后恢复期" />
            <el-option label="孕期（28周）" value="孕期（28周）" />
            <el-option label="普通成人" value="普通成人" />
          </el-select>
        </el-form-item>
        <el-form-item label="风险等级">
          <el-select v-model="selectedCustomer.risk">
            <el-option label="低风险" value="低风险" />
            <el-option label="中风险" value="中风险" />
            <el-option label="高风险" value="高风险" />
          </el-select>
        </el-form-item>
      </el-form>
      <template #footer>
        <el-button @click="editVisible = false">取消</el-button>
        <el-button type="primary" @click="saveEdit">保存原型数据</el-button>
      </template>
    </el-dialog>

    <el-dialog v-model="moreVisible" title="更多客户操作" width="560px">
      <div v-if="selectedCustomer" class="more-grid">
        <button v-for="action in moreActions" :key="action.title" @click="showActionResult(`${selectedCustomer.name}：${action.result}`)">
          <strong>{{ action.title }}</strong>
          <span>{{ action.desc }}</span>
        </button>
      </div>
    </el-dialog>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

interface CustomerRow {
  code: string
  name: string
  phone: string
  tags: string[]
  stage: string
  owner: string
  lastService: string
  remaining: string | number
  amount: string | number
  risk: string
  followTime: string
  status: string
  avatar: string
}

const stats = [
  { label: '客户总数', value: '10,128', trend: '↑ 8.3%', icon: '👥', tone: 'green' },
  { label: '本月新增客户', value: '320', trend: '↑ 12.5%', icon: '+', tone: 'blue' },
  { label: '本月成交客户', value: '186', trend: '↑ 15.2%', icon: '¥', tone: 'purple' },
  { label: '活跃客户', value: '2,385', trend: '↑ 6.8%', icon: '✦', tone: 'orange' },
  { label: '风险客户', value: '56', trend: '↓ 3.4%', icon: '!', tone: 'red', down: true },
  { label: '流失客户', value: '321', trend: '↑ 9.1%', icon: '○', tone: 'cyan' },
]

const filters = [
  { label: '客户姓名', type: 'input', placeholder: '请输入客户姓名' },
  { label: '手机号', type: 'input', placeholder: '请输入手机号' },
  { label: '客户来源', type: 'select', placeholder: '请选择' },
  { label: '所属门店', type: 'select', placeholder: '请选择' },
  { label: '所属医院', type: 'select', placeholder: '请选择' },
  { label: '所属员工', type: 'select', placeholder: '请选择' },
  { label: '所属健康顾问', type: 'select', placeholder: '请选择' },
  { label: '所属调理师', type: 'select', placeholder: '请选择' },
  { label: '客户阶段', type: 'select', placeholder: '请选择' },
  { label: '客户标签', type: 'select', placeholder: '请选择' },
  { label: '风险等级', type: 'select', placeholder: '请选择' },
  { label: '是否复购', type: 'select', placeholder: '请选择' },
]

const avatars = [
  'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=80&q=80',
  'https://images.unsplash.com/photo-1544723795-3fb6469f5b39?auto=format&fit=crop&w=80&q=80',
  'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=80&q=80',
  'https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?auto=format&fit=crop&w=80&q=80',
]

const customers: CustomerRow[] = [
  { code: 'KH20240520001', name: '李女士', phone: '138****5678', tags: ['产后恢复', '高价值'], stage: '产后恢复期', owner: '张晓丽', lastService: '2024-05-18', remaining: 8, amount: '8,960', risk: '低风险', followTime: '2024-05-19 10:30', status: '服务中', avatar: avatars[0] },
  { code: 'KH20240520002', name: '王女士', phone: '139****5678', tags: ['孕期护理', '新客户'], stage: '孕期（28周）', owner: '李佳', lastService: '2024-05-17', remaining: 5, amount: '6,800', risk: '低风险', followTime: '2024-05-18 15:20', status: '服务中', avatar: avatars[1] },
  { code: 'KH20240520003', name: '刘女士', phone: '137****4321', tags: ['肩颈调理', '老客户'], stage: '普通成人', owner: '陈婷婷', lastService: '2024-05-16', remaining: 0, amount: '3,200', risk: '中风险', followTime: '2024-05-17 09:15', status: '已完成', avatar: avatars[2] },
  { code: 'KH20240520004', name: '张女士', phone: '136****8765', tags: ['产后恢复', '高价值'], stage: '哺乳期', owner: '张晓丽', lastService: '2024-05-15', remaining: 12, amount: '12,560', risk: '低风险', followTime: '2024-05-15 16:45', status: '服务中', avatar: avatars[3] },
  { code: 'KH20240520005', name: '陈女士', phone: '138****1234', tags: ['腰背调理', '流失预警'], stage: '普通成人', owner: '李佳', lastService: '2024-04-28', remaining: 0, amount: '1,980', risk: '高风险', followTime: '2024-05-10 11:20', status: '流失预警', avatar: avatars[0] },
  { code: 'KH20240520006', name: '赵女士', phone: '137****5678', tags: ['经络调理', '新客户'], stage: '普通成人', owner: '陈婷婷', lastService: '2024-05-19', remaining: 3, amount: '2,580', risk: '低风险', followTime: '2024-05-19 14:30', status: '服务中', avatar: avatars[1] },
  { code: 'KH20240520007', name: '吴女士', phone: '139****4321', tags: ['体质调理', '老客户'], stage: '中老年', owner: '张伟', lastService: '2024-05-14', remaining: 6, amount: '5,600', risk: '低风险', followTime: '2024-05-15 10:00', status: '服务中', avatar: avatars[2] },
  { code: 'KH20240520008', name: '周女士', phone: '136****6789', tags: ['睡眠改善', '高价值'], stage: '普通成人', owner: '张伟', lastService: '2024-05-13', remaining: 9, amount: '7,200', risk: '中风险', followTime: '2024-05-14 09:40', status: '暂停服务', avatar: avatars[3] },
]

const selectedCustomer = ref<CustomerRow | null>(null)
const detailVisible = ref(false)
const editVisible = ref(false)
const moreVisible = ref(false)

const moreActions = [
  { title: '分配顾问', desc: '调整客户归属和健康顾问', result: '已打开分配顾问面板' },
  { title: '设置标签', desc: '添加运营标签和风险标签', result: '已打开标签设置' },
  { title: '加入黑名单', desc: '限制服务和营销触达', result: '已进入黑名单审核流程' },
  { title: '隐私授权', desc: '补发或查看授权记录', result: '已打开隐私授权记录' },
  { title: '导出水印档案', desc: '导出需记录审计日志', result: '已生成带水印导出任务' },
  { title: '创建回访', desc: '生成客服跟进任务', result: '已创建回访任务' },
]

function openCustomerPanel(type: 'view' | 'edit' | 'more', customer: CustomerRow) {
  selectedCustomer.value = customer
  detailVisible.value = type === 'view'
  editVisible.value = type === 'edit'
  moreVisible.value = type === 'more'
}

function showActionResult(message: string) {
  ElMessage.success(message)
}

function saveEdit() {
  editVisible.value = false
  ElMessage.success('原型数据已保存，后续将接入真实客户接口')
}

function riskType(risk: string) {
  if (risk === '高风险') return 'danger'
  if (risk === '中风险') return 'warning'
  return 'success'
}
</script>

<style scoped lang="scss">
.customer-page {
  display: grid;
  gap: 16px;
}

.page-head,
.table-toolbar,
.pagination-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.page-head h1 {
  margin: 0;
  font-size: 22px;
}

.head-actions {
  display: flex;
  gap: 10px;
}

.stat-grid {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 12px;
}

.stat-card {
  display: flex;
  align-items: center;
  gap: 16px;
  min-height: 118px;
  padding: 22px;
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 8px;
  background: #fff;
  box-shadow: 0 12px 34px rgba(31, 45, 43, 0.05);
}

.stat-icon {
  width: 48px;
  height: 48px;
  display: grid;
  place-items: center;
  border-radius: 10px;
  font-weight: 800;
}

.green { color: #13a66b; background: #e8f8ef; }
.blue { color: #2f72e8; background: #eaf2ff; }
.purple { color: #8d5ce6; background: #f1eaff; }
.orange { color: #f08a1a; background: #fff1dd; }
.red { color: #e34e4e; background: #ffe9e9; }
.cyan { color: #09aeb3; background: #e6f9fa; }

.stat-card p {
  margin: 0 0 8px;
  color: #6d7b88;
}

.stat-card strong {
  display: block;
  font-size: 24px;
  color: #152033;
}

.stat-card span {
  color: #20a36b;
  font-size: 13px;
}

.stat-card .down {
  color: #e34e4e;
}

.filter-panel,
.table-panel {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 8px;
  background: #fff;
  box-shadow: 0 12px 34px rgba(31, 45, 43, 0.05);
}

.filter-panel {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 18px;
  padding: 18px;
}

.filter-field label {
  display: block;
  margin-bottom: 8px;
  color: #40515d;
  font-size: 13px;
}

.date-field {
  grid-column: span 1;
}

.filter-actions {
  display: flex;
  align-items: end;
  gap: 8px;
}

.table-panel {
  overflow: hidden;
}

.table-toolbar {
  padding: 14px 16px;
  border-bottom: 1px solid #edf1f0;
}

.customer-cell {
  display: flex;
  align-items: center;
  gap: 10px;
}

.customer-cell img {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  object-fit: cover;
}

.customer-cell span {
  display: block;
  margin-top: 2px;
  color: #6d7b88;
  font-size: 12px;
}

.soft-tag {
  margin-right: 6px;
  border: 0;
}

.pagination-row {
  padding: 14px 16px;
  color: #60717d;
}

.detail-drawer {
  padding: 26px;
}

.drawer-hero {
  display: flex;
  align-items: center;
  gap: 18px;
  padding: 22px;
  border-radius: 12px;
  color: #fff;
  background:
    radial-gradient(circle at 85% 20%, rgba(255, 255, 255, 0.28), transparent 26%),
    linear-gradient(135deg, #167966, #1f9f82 48%, #2b8fd7);

  img {
    width: 72px;
    height: 72px;
    border: 3px solid rgba(255, 255, 255, 0.72);
    border-radius: 50%;
    object-fit: cover;
  }

  h2 {
    margin: 0 0 6px;
  }

  p {
    margin: 0 0 10px;
    color: rgba(255, 255, 255, 0.82);
  }
}

.drawer-metrics {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
  margin: 16px 0;

  div {
    padding: 14px;
    border: 1px solid #edf1f0;
    border-radius: 8px;
    background: #fbfcfd;
  }

  span {
    display: block;
    color: #71808c;
    font-size: 12px;
  }

  strong {
    display: block;
    margin-top: 7px;
    color: #152033;
    font-size: 18px;
  }
}

.drawer-card {
  margin-top: 14px;
  padding: 16px;
  border: 1px solid #edf1f0;
  border-radius: 8px;
  background: #fff;

  h3 {
    margin: 0 0 10px;
    color: #152033;
  }

  p {
    margin: 0;
    color: #51626f;
    line-height: 1.7;
  }
}

.drawer-tags,
.drawer-actions {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 14px;
}

.edit-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 2px 18px;
}

.more-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;

  button {
    min-height: 86px;
    padding: 16px;
    border: 1px solid #e4ebe8;
    border-radius: 8px;
    background: #fbfcfd;
    text-align: left;
    cursor: pointer;
    transition: all 0.2s ease;
  }

  button:hover {
    border-color: #36b58d;
    box-shadow: 0 12px 28px rgba(31, 45, 43, 0.08);
    transform: translateY(-1px);
  }

  strong,
  span {
    display: block;
  }

  strong {
    margin-bottom: 8px;
    color: #152033;
  }

  span {
    color: #6d7b88;
  }
}

@media (max-width: 1280px) {
  .stat-grid {
    grid-template-columns: repeat(3, 1fr);
  }

  .filter-panel {
    grid-template-columns: repeat(3, 1fr);
  }
}
</style>
