<template>
  <section class="rule-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">AI健康报告 / 人工审核规则</p>
        <h1>人工审核规则</h1>
        <p>定义哪些报告必须人工审核、由谁审核、审核时限、通过/驳回/撤回动作，以及高风险客户的发布限制。</p>
      </div>
      <div class="head-actions">
        <el-button>复制规则</el-button>
        <el-button type="primary" @click="showMessage('已创建审核规则草稿')">新建规则</el-button>
      </div>
    </header>

    <div class="rule-shell">
      <main class="rule-main">
        <section class="toolbar-card">
          <el-input placeholder="搜索规则名称 / 角色 / 触发条件" clearable />
          <el-select placeholder="规则状态" clearable>
            <el-option label="启用" value="enabled" />
            <el-option label="草稿" value="draft" />
            <el-option label="待审核" value="review" />
          </el-select>
          <el-select placeholder="适用场景" clearable>
            <el-option label="高风险报告" value="risk" />
            <el-option label="敏感词命中" value="sensitive" />
            <el-option label="首次发布" value="first" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="rule-list-card">
          <div class="section-title">
            <div>
              <h2>审核规则列表</h2>
              <p>规则决定报告是否能发布、是否需要复审、超时后如何升级。</p>
            </div>
            <el-button>导出规则</el-button>
          </div>
          <el-table :data="ruleRows" stripe>
            <el-table-column prop="name" label="规则名称" min-width="170" />
            <el-table-column prop="trigger" label="触发条件" min-width="220" />
            <el-table-column prop="role" label="审核角色" min-width="130" />
            <el-table-column prop="sla" label="SLA" min-width="90" />
            <el-table-column label="状态" min-width="90">
              <template #default="{ row }">
                <el-tag :type="row.statusType">{{ row.status }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="action" label="限制动作" min-width="180" />
            <el-table-column label="操作" width="140">
              <template #default="{ row }">
                <el-button link type="primary" @click="selectedRule = row">查看</el-button>
                <el-button link>编辑</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="matrix-card">
          <div class="section-title compact">
            <h2>审核动作矩阵</h2>
            <span>不同命中类型对应不同动作边界</span>
          </div>
          <div class="matrix-grid">
            <div v-for="item in matrixRows" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.role }}</span>
              <small>{{ item.action }}</small>
            </div>
          </div>
        </section>
      </main>

      <aside class="side-panel">
        <section class="side-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedRule.name }}</h2>
              <p>{{ selectedRule.role }} · {{ selectedRule.sla }}</p>
            </div>
            <el-tag :type="selectedRule.statusType">{{ selectedRule.status }}</el-tag>
          </div>
          <div class="trigger-box">
            <span>触发条件</span>
            <strong>{{ selectedRule.trigger }}</strong>
            <small>{{ selectedRule.action }}</small>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>审核要求</strong>
            <span>发布前检查项</span>
          </div>
          <div class="require-list">
            <p v-for="item in selectedRule.requires" :key="item">{{ item }}</p>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>升级策略</strong>
            <span>超时或驳回后</span>
          </div>
          <div class="upgrade-list">
            <div v-for="item in upgradeRows" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.desc }}</span>
            </div>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'success' | 'warning'

interface ReviewRule {
  name: string
  trigger: string
  role: string
  sla: string
  status: string
  statusType: TagType
  action: string
  requires: string[]
}

const ruleRows: ReviewRule[] = [
  {
    name: '高风险报告复审',
    trigger: '风险等级为高风险或紧急',
    role: '专业审核人员 + 客服主管',
    sla: '2小时',
    status: '启用',
    statusType: 'success',
    action: '限制自动发布，要求双人复核',
    requires: ['必须查看风险触发来源。', '必须确认建议咨询专业医疗机构表述。', '必须记录处理结论后才能发布或撤回。'],
  },
  {
    name: '敏感表达命中审核',
    trigger: '禁用词或承诺性表述命中',
    role: '专业审核人员',
    sla: '4小时',
    status: '启用',
    statusType: 'success',
    action: '驳回改写或一键替换后复核',
    requires: ['不得保留禁用医疗表达。', '替代表述需符合健康评估和风险提示边界。', '处理结果写入审核日志。'],
  },
  {
    name: '首次发布审核',
    trigger: '客户首次收到AI报告',
    role: '健康顾问 + 专业审核人员',
    sla: '8小时',
    status: '待审核',
    statusType: 'warning',
    action: '通过后生成分享版',
    requires: ['确认客户授权有效。', '确认报告版本和引用来源。', '确认复评计划和免责声明。'],
  },
]

const selectedRule = ref<ReviewRule>(ruleRows[0])

const matrixRows = [
  { title: '低风险报告', role: '专业审核人员', action: '单人审核后发布' },
  { title: '中风险报告', role: '专业审核人员', action: '审核服务建议和风险提示' },
  { title: '高风险报告', role: '双人复核', action: '限制发布，记录处理结果' },
  { title: '敏感词命中', role: '专业审核人员', action: '改写后复核' },
  { title: '客户撤回授权', role: '客服主管', action: '停止发布并记录撤回' },
  { title: '报告撤回', role: '总部运营', action: '填写原因并生成版本记录' },
]

const upgradeRows = [
  { title: 'SLA超时', desc: '自动升级给客服主管并进入今日待办。' },
  { title: '连续驳回', desc: '超过2次驳回后要求专业审核人员介入。' },
  { title: '高风险未闭环', desc: '禁止发布客户可见版本，并同步风险管理。' },
]

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.rule-page {
  display: grid;
  gap: 18px;
  min-width: 1080px;
}

.page-head {
  display: flex;
  justify-content: space-between;
  gap: 18px;
  padding: 26px 28px;
  border: 1px solid #deebe7;
  border-radius: 18px;
  background: linear-gradient(135deg, #f8fcfb, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.eyebrow { margin: 0; color: #1f9a78; font-size: 13px; font-weight: 700; }
.page-head h1 { margin: 8px 0 10px; color: #132521; font-size: 32px; }
.page-head p { max-width: 820px; margin: 0; color: #5d6d78; line-height: 1.8; }
.head-actions { display: flex; align-items: flex-start; gap: 10px; }

.rule-shell {
  display: grid;
  grid-template-columns: minmax(680px, 1fr) 360px;
  gap: 16px;
}
.rule-main,
.side-panel { display: grid; align-content: start; gap: 16px; }

.toolbar-card,
.rule-list-card,
.matrix-card,
.side-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.toolbar-card {
  display: grid;
  grid-template-columns: minmax(220px, 1.6fr) repeat(2, minmax(130px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.rule-list-card,
.matrix-card,
.side-card { padding: 18px; overflow: hidden; }

.section-title,
.detail-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 14px;
}
.section-title.compact { align-items: center; }
.section-title h2,
.detail-head h2 { margin: 0; color: #152033; font-size: 18px; }
.section-title p,
.section-title span,
.detail-head p { margin: 6px 0 0; color: #6d7b88; }

.matrix-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12px;
}
.matrix-grid div,
.require-list p,
.upgrade-list div {
  border-radius: 12px;
  background: #f7faf9;
}
.matrix-grid div { min-height: 112px; padding: 14px; }
.matrix-grid strong,
.matrix-grid span,
.matrix-grid small,
.upgrade-list strong,
.upgrade-list span { display: block; }
.matrix-grid strong,
.upgrade-list strong { color: #152033; }
.matrix-grid span,
.matrix-grid small,
.upgrade-list span { margin-top: 6px; color: #6d7b88; line-height: 1.55; }

.trigger-box {
  display: grid;
  gap: 6px;
  padding: 18px;
  border-radius: 14px;
  background: #eefaf6;
}
.trigger-box span,
.trigger-box small { color: #6d7b88; }
.trigger-box strong { color: #0f766e; line-height: 1.5; }

.require-list,
.upgrade-list { display: grid; gap: 10px; }
.require-list p,
.upgrade-list div { margin: 0; padding: 13px; color: #51626f; line-height: 1.65; }

.panel-head { margin-bottom: 12px; }
.panel-head strong,
.panel-head span { display: block; }
.panel-head strong { color: #152033; }
.panel-head span { margin-top: 4px; color: #6d7b88; }
</style>
