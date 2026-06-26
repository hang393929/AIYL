<template>
  <div class="health-file">
    <section class="health-hero">
      <div>
        <h2>李女士健康档案</h2>
        <p>档案仅用于健康评估、服务建议、生活方式建议和风险提示。高风险信息需人工确认。</p>
      </div>
      <div class="score-ring">
        <strong>86%</strong>
        <span>档案完整度</span>
      </div>
    </section>

    <div class="health-layout">
      <el-card class="body-card" shadow="never">
        <template #header>
          <div class="panel-title">
            <strong>身体关注点</strong>
            <span>点击发光点查看记录</span>
          </div>
        </template>

        <div class="body-map">
          <svg viewBox="0 0 260 520" role="img" aria-label="身体关注点示意图">
            <defs>
              <linearGradient id="bodyGlow" x1="0" x2="1">
                <stop offset="0%" stop-color="#dff8f1" />
                <stop offset="100%" stop-color="#f5fbff" />
              </linearGradient>
              <filter id="pointGlow">
                <feGaussianBlur stdDeviation="4" result="blur" />
                <feMerge>
                  <feMergeNode in="blur" />
                  <feMergeNode in="SourceGraphic" />
                </feMerge>
              </filter>
            </defs>
            <circle cx="130" cy="54" r="35" fill="url(#bodyGlow)" stroke="#8dddc8" stroke-width="3" />
            <path d="M83 132 C91 92 169 92 177 132 L190 266 C195 318 169 335 155 294 L145 458 C143 487 117 487 115 458 L105 294 C91 335 65 318 70 266 Z" fill="url(#bodyGlow)" stroke="#8dddc8" stroke-width="3" />
            <path d="M90 150 C55 190 48 240 62 286" fill="none" stroke="#8dddc8" stroke-width="14" stroke-linecap="round" opacity="0.75" />
            <path d="M170 150 C205 190 212 240 198 286" fill="none" stroke="#8dddc8" stroke-width="14" stroke-linecap="round" opacity="0.75" />
            <path d="M107 284 C96 346 82 405 80 476" fill="none" stroke="#8dddc8" stroke-width="16" stroke-linecap="round" opacity="0.75" />
            <path d="M153 284 C164 346 178 405 180 476" fill="none" stroke="#8dddc8" stroke-width="16" stroke-linecap="round" opacity="0.75" />

          </svg>
          <button
            v-for="point in bodyPoints"
            :key="point.key"
            class="body-point"
            :class="{ active: activePoint.key === point.key, risk: point.level === '中风险' }"
            :style="{ left: `${point.x}%`, top: `${point.y}%` }"
            type="button"
            @click="activePoint = point"
          >
            <span></span>
          </button>
        </div>
      </el-card>

      <el-card class="point-card" shadow="never">
        <template #header>
          <div class="panel-title">
            <strong>{{ activePoint.name }}</strong>
            <el-tag :type="activePoint.level === '中风险' ? 'warning' : 'success'">{{ activePoint.level }}</el-tag>
          </div>
        </template>
        <div class="point-detail">
          <p>{{ activePoint.summary }}</p>
          <div class="detail-list">
            <div v-for="item in activePoint.items" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </div>
          </div>
          <el-alert :title="activePoint.notice" type="info" show-icon :closable="false" />
        </div>
      </el-card>

      <el-card class="panel-card" shadow="never">
        <template #header>
          <div class="panel-title">
            <strong>生活方式画像</strong>
            <span>用于服务建议和复评计划</span>
          </div>
        </template>
        <div class="lifestyle-grid">
          <div v-for="item in lifestyle" :key="item.label">
            <span>{{ item.label }}</span>
            <strong>{{ item.value }}</strong>
            <el-progress :percentage="item.score" :show-text="false" />
          </div>
        </div>
      </el-card>

      <el-card class="panel-card" shadow="never">
        <template #header>
          <div class="panel-title">
            <strong>风险与禁忌</strong>
            <span>服务前二次确认</span>
          </div>
        </template>
        <div class="risk-list">
          <div v-for="risk in risks" :key="risk.title">
            <el-tag :type="risk.type">{{ risk.level }}</el-tag>
            <strong>{{ risk.title }}</strong>
            <p>{{ risk.desc }}</p>
          </div>
        </div>
      </el-card>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

interface BodyPoint {
  key: string
  name: string
  level: string
  x: number
  y: number
  summary: string
  notice: string
  items: { label: string; value: string }[]
}

const bodyPoints: BodyPoint[] = [
  {
    key: 'neck',
    name: '肩颈关注点',
    level: '中风险',
    x: 50,
    y: 24,
    summary: '近期肩颈紧张感较明显，久坐和睡眠姿势可能相关，建议优先安排轻柔放松类服务并记录服务前后感受。',
    notice: '如出现明显疼痛、麻木或持续不适，建议咨询专业医疗机构。',
    items: [
      { label: '紧张程度', value: '中度' },
      { label: '久坐时间', value: '6.5 小时/天' },
      { label: '建议复评', value: '14 天后' },
    ],
  },
  {
    key: 'waist',
    name: '腰背关注点',
    level: '低风险',
    x: 50,
    y: 52,
    summary: '腰背疲劳偶发，服务记录显示热敷和轻柔放松后反馈较好，可纳入阶段性调理计划。',
    notice: '服务前需再次确认是否存在近期手术史、急性不适或医生特别提醒。',
    items: [
      { label: '疲劳评分', value: '58/100' },
      { label: '服务反馈', value: '良好' },
      { label: '推荐频次', value: '每周 1 次' },
    ],
  },
  {
    key: 'abdomen',
    name: '腹部与产后阶段',
    level: '低风险',
    x: 50,
    y: 42,
    summary: '当前处于产后第 86 天，建议结合睡眠、饮食、疲劳和哺乳阶段做复评，不做自动医疗判断。',
    notice: '涉及异常不适、出血、发热等情况时，应暂停相关服务并建议咨询专业医疗机构。',
    items: [
      { label: '产后天数', value: '86 天' },
      { label: '哺乳阶段', value: '部分哺乳' },
      { label: '复评计划', value: '2024-06-18' },
    ],
  },
  {
    key: 'leg',
    name: '下肢循环关注点',
    level: '低风险',
    x: 60,
    y: 75,
    summary: '偶有水肿反馈，饮水和睡眠不稳定时更明显，建议结合生活方式建议做持续观察。',
    notice: '如水肿明显加重或伴随其他不适，建议咨询专业医疗机构。',
    items: [
      { label: '水肿反馈', value: '轻度偶发' },
      { label: '饮水习惯', value: '偏少' },
      { label: '跟进方式', value: '服务后回访' },
    ],
  },
]

const activePoint = ref(bodyPoints[0])

const lifestyle = [
  { label: '睡眠', value: '6.2 小时 / 易醒', score: 62 },
  { label: '饮水', value: '约 1200ml / 天', score: 54 },
  { label: '运动', value: '低频轻活动', score: 48 },
  { label: '情绪', value: '偶有焦虑', score: 68 },
  { label: '饮食', value: '蛋白摄入一般', score: 70 },
  { label: '疲劳', value: '下午明显', score: 58 },
]

const risks = [
  { level: '提示', title: '服务前确认', desc: '服务前确认手术史、过敏史、用药情况和医生特别提醒。', type: 'warning' },
  { level: '合规', title: 'AI报告审核', desc: 'AI生成内容仅作辅助，发布前必须由专业人员审核。', type: 'success' },
  { level: '隐私', title: '敏感数据访问', desc: '手机号和健康信息默认脱敏，查看明文需权限和审计记录。', type: 'info' },
]
</script>

<style scoped lang="scss">
.health-file {
  display: grid;
  gap: 16px;
}

.health-hero {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 28px;
  border-radius: 12px;
  color: #fff;
  background:
    radial-gradient(circle at 16% 20%, rgba(255, 255, 255, 0.22), transparent 24%),
    linear-gradient(135deg, #16342e, #218c75 54%, #4b8fd8);
  box-shadow: 0 22px 54px rgba(23, 35, 49, 0.15);

  h2 {
    margin: 0 0 10px;
    font-size: 26px;
  }

  p {
    max-width: 720px;
    margin: 0;
    color: rgba(255, 255, 255, 0.78);
    line-height: 1.8;
  }
}

.score-ring {
  width: 118px;
  height: 118px;
  display: grid;
  place-items: center;
  border: 10px solid rgba(255, 255, 255, 0.24);
  border-top-color: #fff;
  border-radius: 50%;

  strong,
  span {
    display: block;
    text-align: center;
  }

  strong {
    font-size: 24px;
  }

  span {
    font-size: 12px;
    color: rgba(255, 255, 255, 0.75);
  }
}

.health-layout {
  display: grid;
  grid-template-columns: 420px minmax(0, 1fr);
  gap: 16px;
}

.body-card,
.point-card,
.panel-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 8px;
  box-shadow: 0 12px 34px rgba(31, 45, 43, 0.05);
}

.body-card {
  grid-row: span 2;
}

.panel-title {
  display: flex;
  align-items: baseline;
  justify-content: space-between;

  span {
    color: #7a8794;
    font-size: 13px;
  }
}

.body-map {
  position: relative;
  display: grid;
  place-items: center;
  min-height: 560px;
}

svg {
  width: 320px;
  max-width: 100%;
}

.body-point {
  position: absolute;
  width: 24px;
  height: 24px;
  border: 0;
  border-radius: 50%;
  background: rgba(42, 187, 143, 0.18);
  cursor: pointer;
  filter: drop-shadow(0 0 12px rgba(42, 187, 143, 0.65));
  transform: translate(-50%, -50%);
}

.body-point span {
  position: absolute;
  inset: 6px;
  border-radius: 50%;
  background: #20b982;
  box-shadow: 0 0 0 8px rgba(32, 185, 130, 0.16);
}

.body-point::after {
  content: '';
  position: absolute;
  inset: 0;
  border: 1px solid rgba(32, 185, 130, 0.7);
  border-radius: 50%;
  animation: pulse 1.8s infinite;
}

.body-point.risk span {
  background: #f09a2a;
  box-shadow: 0 0 0 8px rgba(240, 154, 42, 0.18);
}

.body-point.risk::after {
  border-color: rgba(240, 154, 42, 0.7);
}

.body-point.active {
  width: 34px;
  height: 34px;
  background: rgba(75, 143, 216, 0.16);
}

@keyframes pulse {
  to {
    opacity: 0;
    transform: scale(2.4);
  }
}

.point-detail p {
  margin: 0 0 16px;
  color: #51626f;
  line-height: 1.8;
}

.detail-list,
.lifestyle-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 10px;
  margin-bottom: 16px;
}

.detail-list div,
.lifestyle-grid div {
  padding: 14px;
  border: 1px solid #edf1f0;
  border-radius: 8px;
  background: #fbfcfd;
}

.detail-list span,
.lifestyle-grid span {
  display: block;
  color: #71808c;
  font-size: 12px;
}

.detail-list strong,
.lifestyle-grid strong {
  display: block;
  margin: 8px 0;
  color: #152033;
}

.risk-list {
  display: grid;
  gap: 12px;
}

.risk-list div {
  padding: 14px;
  border: 1px solid #edf1f0;
  border-radius: 8px;
  background: #fbfcfd;
}

.risk-list strong {
  margin-left: 10px;
  color: #152033;
}

.risk-list p {
  margin: 10px 0 0;
  color: #51626f;
}

@media (max-width: 1280px) {
  .health-layout {
    grid-template-columns: 1fr;
  }

  .body-card {
    grid-row: auto;
  }
}
</style>
