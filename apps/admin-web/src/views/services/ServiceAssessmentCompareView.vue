<template>
  <section class="compare-page">
    <header class="customer-hero">
      <div class="customer-main">
        <div class="avatar-wrap">
          <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=220&h=220&q=80" alt="客户头像" />
          <span>产后恢复期</span>
        </div>
        <div>
          <p class="eyebrow">调理服务 / 服务前后评估</p>
          <h1>李女士 · 产后恢复调理前后评估</h1>
          <p class="summary">
            本报告用于沉淀本次服务前后的健康状态变化、重点部位反馈、客户主观感受和下一步调理建议。内容用于服务跟进和复评，不作为医疗诊断或处方。
          </p>
          <div class="customer-tags">
            <el-tag type="success">低风险</el-tag>
            <el-tag>产后第42天</el-tag>
            <el-tag type="warning">腰背重点关注</el-tag>
            <el-tag type="info">套餐第3/8次</el-tag>
          </div>
        </div>
      </div>
      <div class="hero-actions">
        <el-button>导出报告</el-button>
        <el-button>发送客户确认</el-button>
        <el-button type="primary" @click="notice('已提交核销前评估校验')">提交核销校验</el-button>
      </div>
    </header>

    <section class="customer-search">
      <div class="search-line">
        <el-input placeholder="搜索客户姓名 / 手机号 / 客户编号 / 服务单号" clearable />
        <el-select placeholder="服务项目" clearable>
          <el-option label="产后恢复调理" value="postpartum" />
          <el-option label="肩颈腰背经络调理" value="meridian" />
          <el-option label="孕期肩颈舒缓" value="pregnancy" />
        </el-select>
        <el-select placeholder="评估状态" clearable>
          <el-option label="已完成" value="done" />
          <el-option label="待客户确认" value="confirm" />
          <el-option label="需复核" value="review" />
        </el-select>
        <el-button type="primary" @click="notice('已按条件查询客户评估报告')">查询</el-button>
      </div>
      <div class="customer-results">
        <button class="active" @click="notice('已切换到李女士的评估报告')">
          <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=96&h=96&q=80" alt="李女士" />
          <span><strong>李女士</strong><em>产后恢复调理 · 已完成</em></span>
        </button>
        <button @click="notice('已切换到王女士的评估报告')">
          <img src="https://images.unsplash.com/photo-1531123897727-8f129e1688ce?auto=format&fit=facearea&w=96&h=96&q=80" alt="王女士" />
          <span><strong>王女士</strong><em>孕期肩颈舒缓 · 需复核</em></span>
        </button>
        <button @click="notice('已切换到赵女士的评估报告')">
          <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=facearea&w=96&h=96&q=80" alt="赵女士" />
          <span><strong>赵女士</strong><em>经络调理 · 待确认</em></span>
        </button>
      </div>
    </section>

    <section class="profile-strip">
      <article v-for="item in profileItems" :key="item.label">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
      </article>
    </section>

    <section class="main-report">
      <div class="comparison-column">
        <section class="score-compare">
          <article class="score-card before">
            <span>服务前综合评分</span>
            <strong>62</strong>
            <p>疲劳感较明显，腰背紧张和睡眠连续性偏弱。</p>
          </article>
          <article class="score-card change">
            <span>本次状态变化</span>
            <strong>+19</strong>
            <p>变化集中在腰背舒适度、情绪放松和疲劳感下降。</p>
          </article>
          <article class="score-card after">
            <span>服务后综合评分</span>
            <strong>81</strong>
            <p>服务后自评舒适度提升，反馈整体更轻松。</p>
          </article>
        </section>

        <section class="body-report">
          <div class="body-card">
            <div class="panel-head">
              <strong>重点部位人像图</strong>
              <span>发光点为本次记录关注部位</span>
            </div>
            <div class="human-stage">
              <div class="human-figure">
                <svg viewBox="0 0 260 520" aria-label="人体重点部位图">
                  <defs>
                    <linearGradient id="skinTone" x1="0" x2="0" y1="0" y2="1">
                      <stop offset="0" stop-color="#f5d0bd" />
                      <stop offset="1" stop-color="#eab398" />
                    </linearGradient>
                    <linearGradient id="bodyShade" x1="0" x2="1">
                      <stop offset="0" stop-color="#efbda6" />
                      <stop offset="0.5" stop-color="#f7d6c7" />
                      <stop offset="1" stop-color="#eeb69d" />
                    </linearGradient>
                    <filter id="softShadow" x="-30%" y="-30%" width="160%" height="160%">
                      <feDropShadow dx="0" dy="18" stdDeviation="12" flood-color="#6b7f78" flood-opacity="0.18" />
                    </filter>
                  </defs>
                  <g filter="url(#softShadow)">
                    <ellipse cx="130" cy="48" rx="38" ry="43" fill="url(#skinTone)" />
                    <path d="M104 86 C112 102 148 102 156 86 L154 116 L106 116 Z" fill="#edb99f" />
                    <path d="M87 118 C101 98 159 98 173 118 C190 146 192 222 176 266 C164 300 156 334 156 382 L104 382 C104 334 96 300 84 266 C68 222 70 146 87 118 Z" fill="url(#bodyShade)" />
                    <path d="M86 128 C58 154 44 205 48 260 C50 286 65 286 70 262 C75 218 84 180 98 148 Z" fill="#efbda6" />
                    <path d="M174 128 C202 154 216 205 212 260 C210 286 195 286 190 262 C185 218 176 180 162 148 Z" fill="#efbda6" />
                    <path d="M104 372 C88 408 79 454 77 500 C77 514 98 514 102 502 C111 458 121 420 130 390 Z" fill="#efbda6" />
                    <path d="M156 372 C172 408 181 454 183 500 C183 514 162 514 158 502 C149 458 139 420 130 390 Z" fill="#efbda6" />
                    <path d="M101 164 C118 176 142 176 159 164" fill="none" stroke="#d99a81" stroke-width="2" opacity=".45" />
                    <path d="M93 252 C112 268 148 268 167 252" fill="none" stroke="#d99a81" stroke-width="2" opacity=".38" />
                    <path d="M130 120 C126 188 126 300 130 382" fill="none" stroke="#ffffff" stroke-width="2" opacity=".35" />
                  </g>
                </svg>
                <i class="glow-point neck"><b></b><span>肩颈</span></i>
                <i class="glow-point waist high"><b></b><span>腰背</span></i>
                <i class="glow-point abdomen"><b></b><span>腹部</span></i>
                <i class="glow-point leg"><b></b><span>下肢</span></i>
              </div>
            </div>
          </div>

          <div class="body-detail">
            <div class="panel-head">
              <strong>部位变化记录</strong>
              <span>服务前后对比</span>
            </div>
            <article v-for="point in bodyPoints" :key="point.name">
              <div>
                <strong>{{ point.name }}</strong>
                <p>{{ point.text }}</p>
              </div>
              <em>{{ point.change }}</em>
            </article>
          </div>
        </section>

        <section class="dimension-panel">
          <article v-for="item in dimensions" :key="item.label">
            <div class="dimension-title">
              <strong>{{ item.label }}</strong>
              <span>{{ item.before }} → {{ item.after }}</span>
            </div>
            <div class="compare-bars">
              <p><span>服务前</span><i><b :style="{ width: `${item.before * 10}%` }"></b></i></p>
              <p><span>服务后</span><i><b :style="{ width: `${item.after * 10}%` }"></b></i></p>
            </div>
            <small>{{ item.note }}</small>
          </article>
        </section>
      </div>

      <aside class="report-column">
        <section class="report-card">
          <div class="panel-head">
            <strong>客户基础信息</strong>
            <span>授权范围内展示</span>
          </div>
          <div class="info-list">
            <p v-for="item in baseInfo" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </p>
          </div>
        </section>

        <section class="report-card">
          <div class="panel-head">
            <strong>本次服务摘要</strong>
            <span>服务记录同步</span>
          </div>
          <p class="paragraph">
            本次服务为产后恢复调理周期第3次，服务前客户主诉腰背紧张、疲劳感较明显，睡眠连续性一般。调理师按产后恢复标准流程完成服务，并记录服务前后状态评分。
          </p>
        </section>

        <section class="report-card">
          <div class="panel-head">
            <strong>客户反馈</strong>
            <span>服务后主观感受</span>
          </div>
          <p class="quote">“服务后身体轻松一些，腰背没有之前那么紧，今晚想继续观察睡眠情况。”</p>
        </section>

        <section class="report-card">
          <div class="panel-head">
            <strong>调理建议</strong>
            <span>下一次服务重点</span>
          </div>
          <div class="suggest-list">
            <p v-for="item in suggestions" :key="item.title">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="report-card">
          <div class="panel-head">
            <strong>风险提示</strong>
            <span>合规边界</span>
          </div>
          <div class="risk-box">
            <p>当前未命中高风险，服务记录完整，可进入核销前校验。</p>
            <p>如客户出现明显不适、持续加重或紧急情况，应建议咨询专业医疗机构。</p>
          </div>
        </section>
      </aside>
    </section>
  </section>
</template>

<script setup lang="ts">
import { ElMessage } from 'element-plus'

const profileItems = [
  { label: '客户编号', value: 'KH20240520001' },
  { label: '服务单号', value: 'SR202606230001' },
  { label: '调理师', value: '张晓丽' },
  { label: '服务门店', value: '上海静安店' },
  { label: '服务时长', value: '57分钟' },
  { label: '下次建议', value: '2-3天后' },
]

const baseInfo = [
  { label: '手机号', value: '138****5678' },
  { label: '客户阶段', value: '产后恢复期' },
  { label: '产后天数', value: '42天' },
  { label: '分娩方式', value: '顺产' },
  { label: '套餐账户', value: 'PA202606010012' },
  { label: '剩余次数', value: '5次' },
]

const bodyPoints = [
  { name: '肩颈', change: '-2分', text: '服务前轻微紧张，服务后反馈放松度提升，但仍建议保持拉伸和姿势管理。' },
  { name: '腰背', change: '-4分', text: '本次重点关注部位，服务前紧张感明显，服务后客户反馈更轻松。' },
  { name: '腹部', change: '+2分', text: '腹部舒适度略有提升，建议结合产后阶段继续温和观察。' },
  { name: '下肢', change: '-1分', text: '下肢水肿感无明显加重，建议继续关注饮水、休息和轻活动。' },
]

const dimensions = [
  { label: '疲劳感', before: 7, after: 4, note: '疲劳主观评分下降，建议24小时后回访确认持续性。' },
  { label: '睡眠连续性', before: 5, after: 6, note: '短时改善有限，需要结合今晚睡眠反馈继续观察。' },
  { label: '腰背舒适度', before: 4, after: 8, note: '本次改善较明显，可纳入下一次服务重点。' },
  { label: '情绪放松度', before: 5, after: 8, note: '服务后情绪反馈较好，适合安排轻回访。' },
]

const suggestions = [
  { title: '下一次服务重点', text: '继续关注腰背舒适度和睡眠连续性，服务前复核疲劳评分。' },
  { title: '生活方式建议', text: '保持规律作息，避免久坐，晚间可做低强度舒展。' },
  { title: '回访安排', text: '24小时内完成服务后回访，记录睡眠反馈和腰背状态。' },
  { title: '复评计划', text: '建议在本周期第4次服务后做阶段复评，并同步调理方案。' },
]

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.compare-page {
  display: grid;
  gap: 18px;
  min-width: 1120px;
}

.customer-hero {
  display: flex;
  justify-content: space-between;
  gap: 20px;
  padding: 28px;
  border: 1px solid #dcebe7;
  border-radius: 22px;
  background:
    radial-gradient(circle at 86% 18%, rgba(31, 154, 120, 0.15), transparent 30%),
    linear-gradient(135deg, #f9fcfb, #eff8f5 60%, #ffffff);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.customer-main {
  display: flex;
  gap: 20px;
  min-width: 0;
}

.avatar-wrap {
  display: grid;
  justify-items: center;
  align-content: start;
  gap: 10px;
}

.avatar-wrap img {
  width: 96px;
  height: 96px;
  border: 4px solid #fff;
  border-radius: 28px;
  object-fit: cover;
  box-shadow: 0 18px 36px rgba(31, 45, 43, 0.18);
}

.avatar-wrap span {
  padding: 6px 10px;
  border-radius: 999px;
  color: #168664;
  background: #e8f7f1;
  font-size: 12px;
  font-weight: 700;
}

.eyebrow {
  margin: 0;
  color: #1f9a78;
  font-size: 13px;
  font-weight: 700;
}

.customer-hero h1 {
  margin: 8px 0 10px;
  color: #132521;
  font-size: 32px;
}

.summary {
  max-width: 840px;
  margin: 0;
  color: #5f7180;
  line-height: 1.8;
}

.customer-tags {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-top: 14px;
}

.hero-actions {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  white-space: nowrap;
}

.customer-search {
  display: grid;
  gap: 12px;
  padding: 16px;
  border: 1px solid #e0e9e6;
  border-radius: 18px;
  background: #fff;
  box-shadow: 0 16px 38px rgba(31, 45, 43, 0.05);
}

.search-line {
  display: grid;
  grid-template-columns: minmax(320px, 1.8fr) repeat(2, minmax(160px, 1fr)) auto;
  gap: 10px;
}

.customer-results {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
}

.customer-results button {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 12px;
  border: 1px solid #e1e9e6;
  border-radius: 16px;
  background: #f8fbfa;
  text-align: left;
  cursor: pointer;
}

.customer-results button.active {
  border-color: rgba(31, 154, 120, 0.45);
  background: #eefaf5;
}

.customer-results img {
  width: 42px;
  height: 42px;
  border-radius: 14px;
  object-fit: cover;
}

.customer-results strong,
.customer-results em {
  display: block;
}

.customer-results strong {
  color: #172033;
}

.customer-results em {
  margin-top: 4px;
  color: #6d7d88;
  font-style: normal;
  font-size: 12px;
}

.profile-strip {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  gap: 12px;
}

.profile-strip article,
.score-card,
.body-card,
.body-detail,
.dimension-panel,
.report-card {
  border: 1px solid #e0e9e6;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.98);
  box-shadow: 0 18px 44px rgba(31, 45, 43, 0.06);
}

.profile-strip article {
  padding: 16px;
}

.profile-strip span {
  display: block;
  color: #75838f;
  font-size: 13px;
}

.profile-strip strong {
  display: block;
  margin-top: 8px;
  color: #172033;
  font-size: 17px;
}

.main-report {
  display: grid;
  grid-template-columns: minmax(0, 1fr) 390px;
  gap: 16px;
  align-items: start;
}

.comparison-column,
.report-column {
  display: grid;
  gap: 16px;
}

.score-compare {
  display: grid;
  grid-template-columns: 1fr 0.9fr 1fr;
  gap: 12px;
}

.score-card {
  min-height: 180px;
  padding: 24px;
}

.score-card span {
  color: #70808c;
}

.score-card strong {
  display: block;
  margin: 12px 0;
  color: #132033;
  font-size: 54px;
}

.score-card p {
  margin: 0;
  color: #637381;
  line-height: 1.7;
}

.score-card.change {
  background: linear-gradient(135deg, #142521, #1fa87a);
}

.score-card.change span,
.score-card.change strong,
.score-card.change p {
  color: #fff;
}

.body-report {
  display: grid;
  grid-template-columns: 430px minmax(0, 1fr);
  gap: 16px;
}

.body-card,
.body-detail,
.dimension-panel,
.report-card {
  padding: 20px;
}

.panel-head {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 16px;
}

.panel-head strong {
  color: #172033;
  font-size: 17px;
}

.panel-head span {
  color: #7a8995;
  font-size: 13px;
}

.human-stage {
  display: grid;
  place-items: center;
  min-height: 560px;
  border-radius: 22px;
  background:
    radial-gradient(circle at 50% 32%, rgba(255, 255, 255, 0.95), transparent 32%),
    linear-gradient(180deg, #f3fbf8, #eaf4f0);
}

.human-figure {
  position: relative;
  width: 260px;
  height: 520px;
}

.human-figure svg {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
}

.glow-point {
  position: absolute;
  z-index: 3;
  display: flex;
  align-items: center;
  gap: 8px;
  color: #162433;
  font-style: normal;
  font-weight: 800;
  white-space: nowrap;
}

.glow-point b {
  width: 16px;
  height: 16px;
  border: 3px solid #fff;
  border-radius: 50%;
  background: #18a879;
  box-shadow: 0 0 0 9px rgba(24, 168, 121, 0.16), 0 0 26px rgba(24, 168, 121, 0.62);
}

.glow-point.high b {
  background: #ef6b73;
  box-shadow: 0 0 0 9px rgba(239, 107, 115, 0.16), 0 0 28px rgba(239, 107, 115, 0.65);
}

.glow-point.neck { left: 156px; top: 124px; }
.glow-point.waist { left: 156px; top: 262px; }
.glow-point.abdomen { left: 16px; top: 214px; flex-direction: row-reverse; }
.glow-point.leg { left: 156px; top: 404px; }

.body-detail {
  display: grid;
  align-content: start;
  gap: 12px;
}

.body-detail article {
  display: flex;
  justify-content: space-between;
  gap: 16px;
  padding: 16px;
  border-radius: 16px;
  background: #f8faf9;
}

.body-detail strong {
  color: #172033;
}

.body-detail p {
  margin: 6px 0 0;
  color: #637381;
  line-height: 1.65;
}

.body-detail em {
  color: #18a879;
  font-style: normal;
  font-weight: 900;
}

.dimension-panel {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 12px;
}

.dimension-panel article {
  padding: 16px;
  border-radius: 16px;
  background: #f8faf9;
}

.dimension-title {
  display: flex;
  justify-content: space-between;
  color: #172033;
}

.dimension-title span {
  color: #18a879;
  font-weight: 900;
}

.compare-bars {
  display: grid;
  gap: 9px;
  margin: 14px 0 10px;
}

.compare-bars p {
  display: grid;
  grid-template-columns: 52px 1fr;
  gap: 10px;
  align-items: center;
  margin: 0;
}

.compare-bars span {
  color: #71818d;
  font-size: 12px;
}

.compare-bars i {
  height: 9px;
  overflow: hidden;
  border-radius: 999px;
  background: #e6efeb;
}

.compare-bars b {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #18a879, #64caaa);
}

.dimension-panel small {
  color: #637381;
  line-height: 1.6;
}

.info-list {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
}

.info-list p {
  margin: 0;
  padding: 12px;
  border-radius: 14px;
  background: #f8faf9;
}

.info-list span,
.info-list strong {
  display: block;
}

.info-list span {
  color: #75838f;
  font-size: 12px;
}

.info-list strong {
  margin-top: 6px;
  color: #172033;
}

.paragraph,
.quote {
  margin: 0;
  color: #4f6170;
  line-height: 1.85;
}

.quote {
  padding: 18px;
  border-radius: 16px;
  background: #f8faf9;
}

.suggest-list,
.risk-box {
  display: grid;
  gap: 10px;
}

.suggest-list p,
.risk-box p {
  margin: 0;
  padding: 14px;
  border-radius: 14px;
  background: #f8faf9;
}

.suggest-list strong,
.suggest-list span {
  display: block;
}

.suggest-list strong {
  margin-bottom: 6px;
  color: #172033;
}

.suggest-list span,
.risk-box p {
  color: #637381;
  line-height: 1.65;
}

.risk-box p:first-child {
  border-left: 4px solid #18a879;
}

.risk-box p:last-child {
  border-left: 4px solid #f2994a;
  background: #fffaf2;
}
</style>
