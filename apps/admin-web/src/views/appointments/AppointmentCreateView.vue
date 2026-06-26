<template>
  <section class="create-page">
    <header class="page-hero">
      <div>
        <p class="eyebrow">预约排班 / 新建预约</p>
        <h1>新建预约</h1>
        <p>从客户、套餐权益、服务项目、调理师、房间和风险校验出发创建预约，确保预约生成前就完成服务边界、资源占用和客户提醒。</p>
      </div>
      <div class="hero-actions">
        <el-button>保存草稿</el-button>
        <el-button type="primary" @click="notice('预约已创建，并发送客户提醒')">确认预约</el-button>
      </div>
    </header>

    <section class="step-strip">
      <article v-for="step in steps" :key="step.no" :class="{ active: step.active, done: step.done }">
        <b>{{ step.no }}</b>
        <div>
          <strong>{{ step.title }}</strong>
          <span>{{ step.desc }}</span>
        </div>
      </article>
    </section>

    <div class="create-layout">
      <main class="form-board">
        <section class="form-card">
          <div class="section-head">
            <strong>客户与权益</strong>
            <span>先确认客户是否具备可预约权益</span>
          </div>
          <div class="customer-picker">
            <el-input placeholder="搜索客户姓名 / 手机号 / 客户编号" model-value="李女士 138****5678" clearable />
            <el-button type="primary">选择客户</el-button>
          </div>
          <div class="customer-card">
            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=facearea&w=120&h=120&q=80" alt="李女士" />
            <div>
              <h2>李女士</h2>
              <p>KH20240520001 · 产后恢复期 · 上海静安店</p>
              <div>
                <el-tag type="success">低风险</el-tag>
                <el-tag>产后第42天</el-tag>
                <el-tag type="info">产后恢复8次卡</el-tag>
              </div>
            </div>
          </div>
          <div class="rights-grid">
            <article v-for="item in rights" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </article>
          </div>
        </section>

        <section class="form-card">
          <div class="section-head">
            <strong>预约服务</strong>
            <span>服务项目会联动周期、SOP、核销价值和资质要求</span>
          </div>
          <div class="field-grid">
            <label>
              <span>服务项目</span>
              <el-select model-value="产后恢复调理" placeholder="请选择服务项目">
                <el-option label="产后恢复调理" value="产后恢复调理" />
                <el-option label="肩颈腰背经络调理" value="肩颈腰背经络调理" />
              </el-select>
            </label>
            <label>
              <span>服务周期</span>
              <el-select model-value="产后28天标准调理周期" placeholder="请选择周期">
                <el-option label="产后28天标准调理周期" value="产后28天标准调理周期" />
              </el-select>
            </label>
            <label>
              <span>预约门店</span>
              <el-select model-value="上海静安产后恢复中心" placeholder="请选择门店">
                <el-option label="上海静安产后恢复中心" value="上海静安产后恢复中心" />
              </el-select>
            </label>
            <label>
              <span>预约类型</span>
              <el-segmented :model-value="'到店服务'" :options="['到店服务', '上门服务']" />
            </label>
          </div>
        </section>

        <section class="form-card">
          <div class="section-head">
            <strong>时间与资源</strong>
            <span>选择时间后自动占用调理师和房间资源</span>
          </div>
          <div class="resource-grid">
            <article v-for="slot in slots" :key="slot.time" :class="{ active: slot.active, disabled: slot.disabled }">
              <strong>{{ slot.time }}</strong>
              <span>{{ slot.text }}</span>
              <em>{{ slot.room }}</em>
            </article>
          </div>
          <div class="field-grid two">
            <label>
              <span>调理师</span>
              <el-select model-value="张晓丽" placeholder="请选择调理师">
                <el-option label="张晓丽 · 产后恢复" value="张晓丽" />
                <el-option label="陈婷婷 · 经络调理" value="陈婷婷" />
              </el-select>
            </label>
            <label>
              <span>房间资源</span>
              <el-select model-value="A01 调理室" placeholder="请选择房间">
                <el-option label="A01 调理室" value="A01" />
                <el-option label="VIP1 独立调理室" value="VIP1" />
              </el-select>
            </label>
          </div>
        </section>

        <section class="form-card">
          <div class="section-head">
            <strong>客户提醒与备注</strong>
            <span>确认后可自动发送微信或短信提醒</span>
          </div>
          <div class="field-grid two">
            <label>
              <span>提醒方式</span>
              <el-checkbox-group model-value="微信通知">
                <el-checkbox label="微信通知" />
                <el-checkbox label="短信通知" />
                <el-checkbox label="电话确认" />
              </el-checkbox-group>
            </label>
            <label>
              <span>预约备注</span>
              <el-input type="textarea" :rows="3" model-value="客户本次为套餐第3次服务，服务前复核腰背状态和睡眠反馈。" />
            </label>
          </div>
        </section>
      </main>

      <aside class="summary-panel">
        <section class="summary-card focus">
          <div class="section-head">
            <strong>预约摘要</strong>
            <span>提交前预览</span>
          </div>
          <div class="summary-list">
            <p v-for="item in summary" :key="item.label">
              <span>{{ item.label }}</span>
              <strong>{{ item.value }}</strong>
            </p>
          </div>
        </section>

        <section class="summary-card">
          <div class="section-head">
            <strong>风险与规则校验</strong>
            <span>预约前检查</span>
          </div>
          <div class="check-list">
            <p v-for="item in checks" :key="item.title" :class="{ warn: item.warn }">
              <strong>{{ item.title }}</strong>
              <span>{{ item.text }}</span>
            </p>
          </div>
        </section>

        <section class="summary-card">
          <div class="section-head">
            <strong>提交后动作</strong>
            <span>自动触发</span>
          </div>
          <div class="action-list">
            <button v-for="action in actions" :key="action" @click="notice(`已处理：${action}`)">{{ action }}</button>
          </div>
        </section>
      </aside>
    </div>
  </section>
</template>

<script setup lang="ts">
import { ElMessage } from 'element-plus'

interface CheckItem {
  title: string
  text: string
  warn?: boolean
}

const steps = [
  { no: '01', title: '选择客户', desc: '确认客户档案与权益', done: true, active: false },
  { no: '02', title: '选择服务', desc: '项目、周期和门店', done: true, active: false },
  { no: '03', title: '安排资源', desc: '时间、员工和房间', done: false, active: true },
  { no: '04', title: '校验提交', desc: '风险和提醒闭环', done: false, active: false },
]

const rights = [
  { label: '套餐账户', value: 'PA202606010012' },
  { label: '剩余次数', value: '5次' },
  { label: '本次核销价值', value: '¥680' },
  { label: '有效期', value: '2026-12-31' },
]

const slots = [
  { time: '09:30', text: '张晓丽可约', room: 'A01', active: true, disabled: false },
  { time: '10:30', text: '房间紧张', room: 'A02', active: false, disabled: false },
  { time: '14:00', text: '风险客户预留', room: 'VIP1', active: false, disabled: true },
  { time: '15:30', text: '可预约', room: 'B03', active: false, disabled: false },
]

const summary = [
  { label: '客户', value: '李女士 · 138****5678' },
  { label: '服务项目', value: '产后恢复调理' },
  { label: '预约时间', value: '2026-06-23 09:30-10:30' },
  { label: '调理师', value: '张晓丽' },
  { label: '房间', value: 'A01 调理室' },
  { label: '预约来源', value: '客户套餐预约' },
]

const checks: CheckItem[] = [
  { title: '客户授权', text: '隐私授权有效，允许使用健康档案和服务记录。' },
  { title: '服务禁忌', text: '未命中高风险禁忌，可创建预约。' },
  { title: '资源冲突', text: '调理师和房间在该时段可用。' },
  { title: '服务间隔', text: '距离上次服务已超过48小时。' },
]

const actions = ['发送客户预约提醒', '占用房间资源', '生成服务前检查', '写入客户时间轴']

function notice(message: string) {
  ElMessage.success(message)
}
</script>

<style scoped lang="scss">
.create-page { display: grid; gap: 18px; min-width: 1180px; }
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
.step-strip { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
.step-strip article, .form-card, .summary-card {
  border: 1px solid #e0e9e6; border-radius: 18px; background: #fff;
  box-shadow: 0 18px 44px rgba(31,45,43,.06);
}
.step-strip article { display: flex; gap: 12px; padding: 16px; }
.step-strip b { display: grid; place-items: center; width: 38px; height: 38px; border-radius: 14px; color: #75838f; background: #f3f6f5; }
.step-strip article.done b, .step-strip article.active b { color: #fff; background: #18a879; }
.step-strip article.active { border-color: rgba(31,154,120,.45); background: #eefaf5; }
.step-strip strong, .step-strip span { display: block; }
.step-strip strong { color: #172033; }
.step-strip span { margin-top: 5px; color: #71818d; font-size: 12px; }
.create-layout { display: grid; grid-template-columns: minmax(0,1fr) 370px; gap: 16px; align-items: start; }
.form-board, .summary-panel { display: grid; gap: 16px; }
.form-card, .summary-card { padding: 20px; }
.summary-card.focus { background: linear-gradient(135deg, #fff, #f3fbf7); }
.section-head { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
.section-head strong { color: #172033; font-size: 18px; }
.section-head span { color: #75838f; font-size: 13px; }
.customer-picker { display: grid; grid-template-columns: 1fr auto; gap: 10px; }
.customer-card { display: flex; gap: 14px; margin-top: 14px; padding: 16px; border-radius: 16px; background: #f8faf9; }
.customer-card img { width: 72px; height: 72px; border-radius: 22px; object-fit: cover; }
.customer-card h2 { margin: 0 0 6px; color: #172033; }
.customer-card p { margin: 0 0 10px; color: #657583; }
.rights-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-top: 14px; }
.rights-grid article, .summary-list p { padding: 13px; border-radius: 14px; background: #f8faf9; }
.rights-grid span, .summary-list span { display: block; color: #75838f; font-size: 12px; }
.rights-grid strong, .summary-list strong { display: block; margin-top: 6px; color: #172033; }
.field-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
.field-grid.two { grid-template-columns: repeat(2, 1fr); }
label > span { display: block; margin-bottom: 8px; color: #5f7180; font-weight: 700; }
.resource-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; margin-bottom: 16px; }
.resource-grid article { padding: 16px; border: 1px solid #e4ece8; border-radius: 16px; background: #f8faf9; cursor: pointer; }
.resource-grid article.active { border-color: rgba(31,154,120,.45); background: #eefaf5; }
.resource-grid article.disabled { opacity: .55; cursor: not-allowed; background: #f1f3f2; }
.resource-grid strong, .resource-grid span, .resource-grid em { display: block; }
.resource-grid strong { color: #172033; font-size: 20px; }
.resource-grid span { margin: 7px 0; color: #657583; }
.resource-grid em { color: #168664; font-style: normal; font-size: 12px; }
.summary-list, .check-list, .action-list { display: grid; gap: 10px; }
.summary-list p { margin: 0; }
.check-list p { margin: 0; padding: 14px; border-left: 4px solid #18a879; border-radius: 14px; background: #f8faf9; }
.check-list p.warn { border-left-color: #f2994a; background: #fffaf2; }
.check-list strong, .check-list span { display: block; }
.check-list strong { margin-bottom: 6px; color: #172033; }
.check-list span { color: #657583; line-height: 1.6; }
.action-list button { border: 1px solid #dbe8e4; border-radius: 12px; padding: 12px; color: #168664; background: #f7fbf9; text-align: left; cursor: pointer; }
</style>
