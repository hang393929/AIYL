<template>
  <main class="login-page">
    <div class="ambient ambient-a"></div>
    <div class="ambient ambient-b"></div>

    <section class="brand-visual">
      <div class="brand-badge">
        <span>海</span>
        <div>
          <strong>海康母婴护理</strong>
          <small>专业、温和、可信赖</small>
        </div>
      </div>

      <div class="brand-copy">
        <p>HAIKANG MATERNAL CARE</p>
        <h2>让母婴护理服务，从获客到复评都有清晰闭环</h2>
        <span>客户授权、健康评估、报告审核、预约服务、套餐核销、回访复评和会员运营统一协同。</span>
      </div>

      <div class="flow-panel">
        <div v-for="item in flowItems" :key="item.title">
          <b>{{ item.index }}</b>
          <span>
            <strong>{{ item.title }}</strong>
            <small>{{ item.text }}</small>
          </span>
        </div>
      </div>

      <div class="metric-strip">
        <div>
          <strong>98.6%</strong>
          <span>隐私授权留痕</span>
        </div>
        <div>
          <strong>24h</strong>
          <span>服务后回访</span>
        </div>
        <div>
          <strong>8类</strong>
          <span>风险提醒规则</span>
        </div>
      </div>
    </section>

    <section class="login-panel">
      <div class="login-heading">
        <div class="login-logo">海</div>
        <p class="eyebrow">海康母婴护理</p>
        <h1>海康母婴护理智慧服务运营平台</h1>
        <p class="intro">用于客户授权、健康评估、报告审核、调理服务、预约核销、回访复评和门店经营协同。</p>
      </div>

      <el-form :model="form" label-position="top" @submit.prevent="handleLogin">
        <el-form-item label="邮箱">
          <el-input v-model="form.email" autocomplete="username" size="large" />
        </el-form-item>
        <el-form-item label="密码">
          <el-input v-model="form.password" type="password" autocomplete="current-password" size="large" show-password />
        </el-form-item>
        <el-alert v-if="error" :title="error" type="error" show-icon :closable="false" />
        <div class="form-meta">
          <span>默认管理员账号已填充</span>
          <a>安全登录</a>
        </div>
        <el-button class="login-button" type="primary" size="large" :loading="loading" @click="handleLogin">
          进入工作台
        </el-button>
      </el-form>

      <div class="safe-note">
        <span>合规提示</span>
        <p>系统用于健康评估、服务建议和经营管理，不提供自动诊断、处方或保证效果承诺。</p>
      </div>
    </section>
  </main>
</template>

<script setup lang="ts">
import { reactive, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '@/stores/auth'

const router = useRouter()
const route = useRoute()
const auth = useAuthStore()
const loading = ref(false)
const error = ref('')

const form = reactive({
  email: 'admin@example.com',
  password: 'Admin@123456',
})

const flowItems = [
  { index: '01', title: '客户授权建档', text: '手机号、隐私授权和健康档案留痕' },
  { index: '02', title: '健康评估与报告', text: 'AI草稿进入人工审核后发布' },
  { index: '03', title: '预约服务与核销', text: '收款与核销收入分开管理' },
  { index: '04', title: '回访复评与复购', text: '服务后回访、复评和会员运营闭环' },
]

async function handleLogin() {
  loading.value = true
  error.value = ''
  try {
    await auth.login(form.email, form.password)
    await auth.loadMenus()
    await router.push((route.query.redirect as string) || '/dashboard')
  } catch (err) {
    error.value = err instanceof Error ? err.message : '登录失败'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped lang="scss">
.login-page {
  position: relative;
  overflow: hidden;
  min-height: 100vh;
  display: grid;
  grid-template-columns: minmax(620px, 1fr) minmax(420px, 520px);
  gap: 36px;
  align-items: center;
  padding: 44px;
  background:
    linear-gradient(120deg, rgba(10, 55, 47, 0.96) 0%, rgba(18, 84, 70, 0.92) 38%, rgba(238, 248, 245, 0.96) 38%, #f8fbff 100%),
    #f3f8f6;
}

.ambient {
  position: absolute;
  pointer-events: none;
  border-radius: 999px;
  filter: blur(4px);
}

.ambient-a {
  width: 420px;
  height: 420px;
  left: -120px;
  top: -100px;
  background: rgba(70, 218, 164, 0.2);
}

.ambient-b {
  width: 520px;
  height: 520px;
  right: -160px;
  bottom: -180px;
  background: rgba(91, 151, 255, 0.16);
}

.brand-visual {
  position: relative;
  z-index: 1;
  min-height: 620px;
  display: grid;
  align-content: space-between;
  padding: 18px 20px 18px 8px;
}

.brand-badge {
  position: relative;
  z-index: 1;
  display: inline-flex;
  gap: 14px;
  align-items: center;
  padding: 14px 18px;
  border: 1px solid rgba(255, 255, 255, 0.22);
  border-radius: 20px;
  color: #fff;
  background: rgba(255, 255, 255, 0.13);
  backdrop-filter: blur(18px);
}

.brand-badge > span {
  display: grid;
  place-items: center;
  width: 46px;
  height: 46px;
  border-radius: 15px;
  color: #16785d;
  background: #fff;
  font-size: 22px;
  font-weight: 900;
}

.brand-badge strong,
.brand-badge small {
  display: block;
}

.brand-badge strong {
  font-size: 20px;
}

.brand-badge small {
  margin-top: 4px;
  color: rgba(255, 255, 255, 0.72);
}

.brand-copy {
  max-width: 720px;
  color: #fff;
}

.brand-copy p {
  margin: 0 0 14px;
  color: rgba(255, 255, 255, 0.68);
  font-weight: 800;
  letter-spacing: 0.12em;
}

.brand-copy h2 {
  max-width: 660px;
  margin: 0;
  font-size: 50px;
  line-height: 1.12;
  letter-spacing: 0;
}

.brand-copy span {
  display: block;
  max-width: 620px;
  margin-top: 22px;
  color: rgba(255, 255, 255, 0.76);
  font-size: 17px;
  line-height: 1.8;
}

.flow-panel {
  display: grid;
  grid-template-columns: repeat(2, minmax(220px, 1fr));
  gap: 12px;
}

.flow-panel div {
  display: grid;
  grid-template-columns: 42px 1fr;
  gap: 12px;
  padding: 16px;
  border: 1px solid rgba(255, 255, 255, 0.16);
  border-radius: 18px;
  color: #fff;
  background: rgba(255, 255, 255, 0.1);
  backdrop-filter: blur(18px);
}

.flow-panel b {
  display: grid;
  place-items: center;
  width: 38px;
  height: 38px;
  border-radius: 13px;
  color: #0f6c52;
  background: #fff;
}

.flow-panel strong,
.flow-panel small {
  display: block;
}

.flow-panel small {
  margin-top: 5px;
  color: rgba(255, 255, 255, 0.7);
  line-height: 1.45;
}

.metric-strip {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
  max-width: 680px;
}

.metric-strip div {
  padding: 18px;
  border-radius: 18px;
  color: #173e36;
  background: rgba(255, 255, 255, 0.9);
  box-shadow: 0 18px 42px rgba(18, 59, 49, 0.14);
}

.metric-strip strong,
.metric-strip span {
  display: block;
}

.metric-strip strong {
  font-size: 28px;
}

.metric-strip span {
  margin-top: 5px;
  color: #667586;
  font-size: 13px;
}

.login-panel {
  position: relative;
  z-index: 1;
  width: 100%;
  min-height: 640px;
  display: grid;
  align-content: center;
  padding: 54px;
  border: 1px solid rgba(255, 255, 255, 0.84);
  border-radius: 32px;
  background: rgba(255, 255, 255, 0.82);
  box-shadow: 0 32px 90px rgba(38, 68, 62, 0.16);
  backdrop-filter: blur(28px);
}

.login-heading {
  margin-bottom: 26px;
}

.login-logo {
  display: grid;
  place-items: center;
  width: 58px;
  height: 58px;
  margin-bottom: 18px;
  border-radius: 18px;
  color: #fff;
  background: linear-gradient(135deg, #117c5d, #32bf8f);
  box-shadow: 0 16px 32px rgba(21, 149, 109, 0.24);
  font-size: 26px;
  font-weight: 900;
}

.eyebrow {
  color: var(--app-primary-dark);
  font-weight: 700;
  letter-spacing: 0;
}

h1 {
  margin: 12px 0;
  font-size: 32px;
  line-height: 1.28;
}

.intro {
  color: var(--app-muted);
  font-size: 16px;
  line-height: 1.8;
}

:deep(.el-form-item__label) {
  color: #42515d;
  font-weight: 700;
}

:deep(.el-input__wrapper) {
  min-height: 48px;
  border-radius: 14px;
  box-shadow: 0 0 0 1px #dce7e4 inset;
}

.form-meta {
  display: flex;
  justify-content: space-between;
  margin: 4px 0 16px;
  color: #7b8794;
  font-size: 13px;
}

.form-meta a {
  color: #117c5d;
}

.login-button {
  width: 100%;
  height: 48px;
  border-radius: 14px;
  background: linear-gradient(135deg, #117c5d, #32bf8f);
}

.safe-note {
  margin-top: 22px;
  padding: 14px 16px;
  border-radius: 16px;
  color: #586673;
  background: #f1f7f5;
}

.safe-note span,
.safe-note p {
  display: block;
  margin: 0;
}

.safe-note span {
  color: #117c5d;
  font-weight: 800;
}

.safe-note p {
  margin-top: 5px;
  line-height: 1.55;
  font-size: 13px;
}

@media (max-width: 780px) {
  .login-page {
    grid-template-columns: 1fr;
  }

  .brand-visual {
    display: none;
  }

  .login-panel {
    padding: 32px;
  }
}
</style>
