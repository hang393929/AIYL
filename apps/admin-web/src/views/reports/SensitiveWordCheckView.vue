<template>
  <section class="sensitive-page">
    <header class="page-head">
      <div>
        <p class="eyebrow">AI健康报告 / 敏感词检测</p>
        <h1>敏感词检测</h1>
        <p>检测报告草稿中的医疗敏感表达、承诺性表述和不合规用语，并提供替代表述建议。命中记录必须进入审核日志。</p>
      </div>
      <div class="head-actions">
        <el-button>维护词库</el-button>
        <el-button type="primary" @click="showMessage('已发起批量检测')">批量检测</el-button>
      </div>
    </header>

    <section class="metric-strip">
      <article v-for="item in metrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </section>

    <div class="sensitive-shell">
      <main class="sensitive-main">
        <section class="filter-card">
          <el-input placeholder="搜索报告编号 / 客户 / 命中词" clearable />
          <el-select placeholder="命中类型" clearable>
            <el-option label="禁用词" value="forbidden" />
            <el-option label="需改写" value="rewrite" />
            <el-option label="免责声明缺失" value="disclaimer" />
          </el-select>
          <el-select placeholder="处理状态" clearable>
            <el-option label="待处理" value="pending" />
            <el-option label="已改写" value="rewritten" />
            <el-option label="已忽略" value="ignored" />
          </el-select>
          <el-button type="primary">查询</el-button>
          <el-button>重置</el-button>
        </section>

        <section class="table-card">
          <div class="section-title">
            <div>
              <h2>命中记录</h2>
              <p>检测对象包括报告标题、章节正文、风险提示、服务建议和免责声明。</p>
            </div>
            <el-button>导出检测记录</el-button>
          </div>
          <el-table :data="hitRows" stripe>
            <el-table-column prop="reportNo" label="报告编号" min-width="150" />
            <el-table-column prop="customer" label="客户" min-width="100" />
            <el-table-column prop="section" label="章节" min-width="120" />
            <el-table-column prop="word" label="命中词" min-width="120" />
            <el-table-column label="等级" min-width="90">
              <template #default="{ row }">
                <el-tag :type="row.levelType">{{ row.level }}</el-tag>
              </template>
            </el-table-column>
            <el-table-column prop="status" label="处理状态" min-width="100" />
            <el-table-column prop="owner" label="处理人" min-width="100" />
            <el-table-column prop="time" label="检测时间" min-width="130" />
            <el-table-column label="操作" width="150">
              <template #default="{ row }">
                <el-button link type="primary" @click="selectedHit = row">查看</el-button>
                <el-button link>改写</el-button>
              </template>
            </el-table-column>
          </el-table>
        </section>

        <section class="dictionary-card">
          <div class="section-title compact">
            <h2>词库治理</h2>
            <span>禁用表达统一替换为合规表达</span>
          </div>
          <div class="dictionary-grid">
            <div v-for="item in dictionaryRows" :key="item.type">
              <strong>{{ item.type }}</strong>
              <span>{{ item.examples }}</span>
              <small>{{ item.replace }}</small>
            </div>
          </div>
        </section>
      </main>

      <aside class="side-panel">
        <section class="side-card">
          <div class="detail-head">
            <div>
              <h2>{{ selectedHit.word }}</h2>
              <p>{{ selectedHit.reportNo }} · {{ selectedHit.section }}</p>
            </div>
            <el-tag :type="selectedHit.levelType">{{ selectedHit.level }}</el-tag>
          </div>
          <div class="rewrite-box">
            <span>建议替换</span>
            <strong>{{ selectedHit.rewrite }}</strong>
            <small>替换后仍需人工审核确认。</small>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>上下文片段</strong>
            <span>仅展示必要片段</span>
          </div>
          <div class="context-box">
            <p>{{ selectedHit.context }}</p>
          </div>
        </section>

        <section class="side-card">
          <div class="panel-head">
            <strong>处理动作</strong>
            <span>全部写入审核日志</span>
          </div>
          <div class="action-list">
            <button v-for="item in actions" :key="item" @click="showMessage(`已执行：${item}`)">{{ item }}</button>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { ElMessage } from 'element-plus'

type TagType = 'danger' | 'warning' | 'success'

interface HitRow {
  reportNo: string
  customer: string
  section: string
  word: string
  level: string
  levelType: TagType
  status: string
  owner: string
  time: string
  rewrite: string
  context: string
}

const metrics = [
  { label: '今日检测', value: '96', hint: '报告草稿 72 份', tone: 'green' },
  { label: '命中记录', value: '18', hint: '禁用词 3 条', tone: 'orange' },
  { label: '待处理', value: '9', hint: '高优先级 4 条', tone: 'red' },
  { label: '自动建议', value: '15', hint: '可一键替换后复核', tone: 'blue' },
]

const hitRows: HitRow[] = [
  {
    reportNo: 'HR202606230002',
    customer: '王女士',
    section: '推荐方向',
    word: '治疗',
    level: '禁用词',
    levelType: 'danger',
    status: '待处理',
    owner: '李佳',
    time: '今日 14:20',
    rewrite: '调理建议',
    context: '原文包含“治疗相关问题”的表达，建议改为“提供阶段性调理建议”。',
  },
  {
    reportNo: 'HR202606230006',
    customer: '周女士',
    section: '健康状态分析',
    word: '确诊',
    level: '禁用词',
    levelType: 'danger',
    status: '待处理',
    owner: '专业审核人员',
    time: '今日 13:40',
    rewrite: '健康状态分析提示',
    context: '原文出现“可确诊为”的表达，必须改为“健康状态分析提示”。',
  },
  {
    reportNo: 'HR202606220018',
    customer: '陈女士',
    section: '注意事项',
    word: '效果保证',
    level: '需改写',
    levelType: 'warning',
    status: '已改写',
    owner: '客服主管',
    time: '昨日 18:10',
    rewrite: '个体情况存在差异',
    context: '原文存在承诺性表达，已改为“个体情况存在差异，建议按计划复评”。',
  },
]

const selectedHit = ref<HitRow>(hitRows[0])

const dictionaryRows = [
  { type: '禁用医疗表达', examples: '诊断、确诊、治疗、处方', replace: '健康评估、健康状态分析、调理建议' },
  { type: '承诺性表达', examples: '保证、根治、治愈、一定有效', replace: '阶段性建议、个体情况存在差异' },
  { type: '风险提示表达', examples: '必须、无需就医、无需检查', replace: '风险提示、建议咨询专业医疗机构' },
  { type: '服务边界表达', examples: '治疗项目、医疗服务', replace: '调理服务、服务建议、生活方式建议' },
]

const actions = ['一键替换并复核', '标记误报', '退回报告修改', '加入词库规则']

function showMessage(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.sensitive-page {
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
  background: linear-gradient(135deg, #fffafa, #eef8f5 58%, #fff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.eyebrow { margin: 0; color: #c95353; font-size: 13px; font-weight: 700; }
.page-head h1 { margin: 8px 0 10px; color: #132521; font-size: 32px; }
.page-head p { max-width: 820px; margin: 0; color: #5d6d78; line-height: 1.8; }
.head-actions { display: flex; align-items: flex-start; gap: 10px; }

.metric-strip {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.metric-strip article,
.filter-card,
.table-card,
.dictionary-card,
.side-card {
  border: 1px solid #e2e9e6;
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.06);
}

.metric-strip article { position: relative; overflow: hidden; padding: 18px; }
.metric-strip article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 82px;
  height: 82px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}
.metric-strip span,
.metric-strip small { color: #6d7b88; }
.metric-strip strong { display: block; margin: 9px 0 5px; color: #152033; font-size: 26px; }
.green { color: #20a36b; }
.blue { color: #4b8fd8; }
.orange { color: #f09a2a; }
.red { color: #e65a5a; }

.sensitive-shell {
  display: grid;
  grid-template-columns: minmax(660px, 1fr) 350px;
  gap: 16px;
}
.sensitive-main,
.side-panel { display: grid; align-content: start; gap: 16px; }

.filter-card {
  display: grid;
  grid-template-columns: minmax(220px, 1.6fr) repeat(2, minmax(130px, 1fr)) auto auto;
  gap: 10px;
  padding: 16px;
}

.table-card,
.dictionary-card,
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

.dictionary-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}
.dictionary-grid div,
.context-box,
.action-list button {
  border-radius: 12px;
  background: #f7faf9;
}
.dictionary-grid div { min-height: 122px; padding: 14px; }
.dictionary-grid strong,
.dictionary-grid span,
.dictionary-grid small { display: block; }
.dictionary-grid strong { color: #152033; }
.dictionary-grid span,
.dictionary-grid small { margin-top: 6px; color: #6d7b88; line-height: 1.55; }

.rewrite-box {
  display: grid;
  gap: 6px;
  padding: 18px;
  border-radius: 14px;
  background: #fff8ed;
}
.rewrite-box span,
.rewrite-box small { color: #6d7b88; }
.rewrite-box strong { color: #b45309; font-size: 24px; }

.context-box { padding: 14px; }
.context-box p { margin: 0; color: #51626f; line-height: 1.7; }

.action-list { display: grid; gap: 10px; }
.action-list button {
  padding: 12px;
  border: 0;
  color: #b42323;
  text-align: left;
  cursor: pointer;
}

.panel-head { margin-bottom: 12px; }
.panel-head strong,
.panel-head span { display: block; }
.panel-head strong { color: #152033; }
.panel-head span { margin-top: 4px; color: #6d7b88; }
</style>
