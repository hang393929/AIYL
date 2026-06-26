<template>
  <section v-if="sectionId === '1'" class="command-page">
    <header class="hero">
      <div>
        <p class="eyebrow">总部经营指挥中心</p>
        <h1>经营总览</h1>
        <p class="hero-copy">
          统一观察客户增长、预约履约、实际收款、服务核销、风险预警、AI报告审核、员工绩效和医院渠道转化。
        </p>
      </div>
      <div class="hero-score">
        <span>经营健康指数</span>
        <strong>86</strong>
        <small>较昨日 +4.2</small>
      </div>
    </header>

    <div class="metric-grid">
      <article v-for="item in metrics" :key="item.label" class="metric-card" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="main-grid">
      <section class="card span-2">
        <div class="card-head">
          <div>
            <h2>收款与核销收入</h2>
            <p>预收款和服务核销收入分开看，避免把套餐预收直接计入当期收入。</p>
          </div>
          <el-tag type="success">财务口径</el-tag>
        </div>
        <div class="finance-split">
          <div>
            <span>今日实际收款</span>
            <strong>¥126,800</strong>
            <p>客户真实支付资金，含微信、支付宝、银行卡、储值组合支付。</p>
          </div>
          <div>
            <span>今日核销收入</span>
            <strong>¥38,600</strong>
            <p>客户完成服务并核销后确认收入，今日服务完成 76 次。</p>
          </div>
          <div>
            <span>未核销余额</span>
            <strong>¥1,286,400</strong>
            <p>代表未来服务交付压力，需关注预约履约和调理师产能。</p>
          </div>
        </div>
        <div class="bar-board">
          <div v-for="bar in trendBars" :key="bar.day" class="bar-group">
            <div class="bar payment" :style="{ height: `${bar.payment}px` }"></div>
            <div class="bar writeoff" :style="{ height: `${bar.writeoff}px` }"></div>
            <span>{{ bar.day }}</span>
          </div>
        </div>
      </section>

      <section class="card">
        <div class="card-head compact">
          <h2>今日待处理</h2>
          <el-tag type="warning">18 项</el-tag>
        </div>
        <div class="task-list">
          <div v-for="task in tasks" :key="task.title">
            <strong>{{ task.title }}</strong>
            <span>{{ task.owner }} / {{ task.time }}</span>
          </div>
        </div>
      </section>

      <section class="card">
        <div class="card-head compact">
          <h2>风险预警</h2>
          <el-tag type="danger">高优先级</el-tag>
        </div>
        <div class="risk-list">
          <div v-for="risk in risks" :key="risk.customer">
            <span :class="risk.level">{{ risk.level }}</span>
            <strong>{{ risk.customer }}</strong>
            <p>{{ risk.reason }}</p>
          </div>
        </div>
      </section>

      <section class="card">
        <div class="card-head compact">
          <h2>客户转化漏斗</h2>
          <span class="muted">获客到成交</span>
        </div>
        <div class="funnel">
          <div v-for="step in funnel" :key="step.label">
            <span>{{ step.label }}</span>
            <div><i :style="{ width: `${step.rate}%` }"></i></div>
            <strong>{{ step.value }}</strong>
          </div>
        </div>
      </section>

      <section class="card">
        <div class="card-head compact">
          <h2>预约与产能</h2>
          <span class="muted">门店交付</span>
        </div>
        <div class="capacity">
          <div v-for="item in capacity" :key="item.label">
            <strong>{{ item.value }}</strong>
            <span>{{ item.label }}</span>
            <el-progress :percentage="item.percent" :show-text="false" />
          </div>
        </div>
      </section>

      <section class="card span-2">
        <div class="card-head">
          <div>
            <h2>门店经营矩阵</h2>
            <p>同时看收款、核销、风险和服务交付，帮助总部判断哪家门店需要支援。</p>
          </div>
          <el-button>查看门店详情</el-button>
        </div>
        <el-table :data="storeRows" stripe>
          <el-table-column prop="store" label="门店" min-width="170" />
          <el-table-column prop="customers" label="新增客户" min-width="100" />
          <el-table-column prop="payment" label="实际收款" min-width="120" />
          <el-table-column prop="writeoff" label="核销收入" min-width="120" />
          <el-table-column prop="risk" label="风险客户" min-width="100" />
          <el-table-column prop="delivery" label="履约率" min-width="100" />
          <el-table-column prop="focus" label="今日重点" min-width="180" />
        </el-table>
      </section>

      <section class="card">
        <div class="card-head compact">
          <h2>医院渠道排行</h2>
          <span class="muted">转化质量</span>
        </div>
        <div class="rank-list">
          <div v-for="item in channels" :key="item.name">
            <b>{{ item.rank }}</b>
            <span>{{ item.name }}</span>
            <strong>{{ item.rate }}</strong>
          </div>
        </div>
      </section>

      <section class="card">
        <div class="card-head compact">
          <h2>员工贡献排行</h2>
          <span class="muted">综合表现</span>
        </div>
        <div class="rank-list">
          <div v-for="item in staff" :key="item.name">
            <b>{{ item.rank }}</b>
            <span>{{ item.name }}</span>
            <strong>{{ item.score }}</strong>
          </div>
        </div>
      </section>
    </div>
  </section>


  <section v-else-if="sectionId === '2'" class="todo-page">
    <header class="todo-hero">
      <div>
        <p class="eyebrow">今日运营任务指挥台</p>
        <h1>今日待办</h1>
        <p>把报告审核、风险回访、预约异常、财务日结、渠道转化和服务交付集中到一个任务中心，按优先级和角色推进。</p>
      </div>
      <div class="todo-clock">
        <strong>18</strong>
        <span>待处理任务</span>
        <small>高优先级 5 项</small>
      </div>
    </header>

    <div class="todo-metrics">
      <article v-for="item in todoMetrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="todo-layout">
      <section class="todo-board span-2">
        <div class="card-head">
          <div>
            <h2>优先任务队列</h2>
            <p>以风险、审核、财务和客户体验为优先级排序，避免关键事项遗漏。</p>
          </div>
          <el-button type="primary">批量指派</el-button>
        </div>
        <div class="task-cards">
          <article v-for="task in todoCards" :key="task.title" :class="task.level">
            <div class="task-top">
              <el-tag :type="task.tagType">{{ task.priority }}</el-tag>
              <span>{{ task.time }}</span>
            </div>
            <h3>{{ task.title }}</h3>
            <p>{{ task.desc }}</p>
            <div class="task-meta">
              <span>负责人：{{ task.owner }}</span>
              <span>来源：{{ task.source }}</span>
              <span>状态：{{ task.status }}</span>
            </div>
          </article>
        </div>
      </section>

      <section class="todo-board">
        <div class="card-head compact">
          <h2>角色负载</h2>
          <span class="muted">今日任务分布</span>
        </div>
        <div class="role-load">
          <div v-for="role in roleLoads" :key="role.name">
            <strong>{{ role.count }}</strong>
            <span>{{ role.name }}</span>
            <el-progress :percentage="role.percent" :show-text="false" />
          </div>
        </div>
      </section>

      <section class="todo-board">
        <div class="card-head compact">
          <h2>处理时效</h2>
          <span class="muted">SLA 监控</span>
        </div>
        <div class="sla-ring">
          <strong>91%</strong>
          <span>按时处理率</span>
          <p>超时任务 2 项，均为风险回访。</p>
        </div>
      </section>

      <section class="todo-board span-2">
        <div class="card-head">
          <div>
            <h2>今日任务明细</h2>
            <p>原型数据覆盖客户、角色、业务域、风险等级和下一步动作。</p>
          </div>
          <el-button>配置任务规则</el-button>
        </div>
        <el-table :data="todoRows" stripe>
          <el-table-column prop="time" label="时间" min-width="90" />
          <el-table-column prop="domain" label="业务域" min-width="110" />
          <el-table-column prop="customer" label="关联客户" min-width="110" />
          <el-table-column prop="task" label="任务内容" min-width="220" />
          <el-table-column prop="owner" label="负责人" min-width="120" />
          <el-table-column prop="risk" label="优先级" min-width="100" />
          <el-table-column prop="next" label="下一步动作" min-width="180" />
        </el-table>
      </section>

      <section class="todo-board">
        <div class="card-head compact">
          <h2>智能提醒</h2>
          <span class="muted">运营建议</span>
        </div>
        <div class="insight-list">
          <p>高风险客户回访建议在 2 小时内完成，并暂停自动推荐服务项目。</p>
          <p>待审核 AI 报告中有 3 份关联高风险客户，建议优先处理。</p>
          <p>今日预约待签到 8 人，可提前发送到店提醒降低爽约率。</p>
        </div>
      </section>
    </div>
  </section>


  <section v-else-if="sectionId === '3'" class="appointment-page">
    <header class="appointment-hero">
      <div>
        <p class="eyebrow">今日服务交付调度台</p>
        <h1>今日预约</h1>
        <p>统一查看到店、上门、房间、调理师、签到、爽约风险和服务禁忌确认，帮助门店稳定交付。</p>
      </div>
      <div class="appointment-pulse">
        <strong>42</strong>
        <span>今日预约</span>
        <small>服务中 9 / 待签到 8</small>
      </div>
    </header>

    <div class="appointment-metrics">
      <article v-for="item in appointmentMetrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="appointment-layout">
      <section class="schedule-board span-2">
        <div class="card-head">
          <div>
            <h2>预约时间轴</h2>
            <p>按时间组织客户、项目、调理师、房间和服务状态，异常预约自动高亮。</p>
          </div>
          <el-button type="primary">新建预约</el-button>
        </div>
        <div class="schedule-line">
          <article v-for="item in scheduleItems" :key="item.time" :class="item.statusClass">
            <time>{{ item.time }}</time>
            <div>
              <strong>{{ item.customer }} · {{ item.project }}</strong>
              <span>{{ item.staff }} / {{ item.room }} / {{ item.status }}</span>
              <p>{{ item.note }}</p>
            </div>
          </article>
        </div>
      </section>

      <section class="schedule-board">
        <div class="card-head compact">
          <h2>房间资源</h2>
          <span class="muted">实时占用</span>
        </div>
        <div class="room-grid">
          <div v-for="room in rooms" :key="room.name" :class="room.state">
            <strong>{{ room.name }}</strong>
            <span>{{ room.status }}</span>
            <small>{{ room.time }}</small>
          </div>
        </div>
      </section>

      <section class="schedule-board">
        <div class="card-head compact">
          <h2>调理师产能</h2>
          <span class="muted">排班负载</span>
        </div>
        <div class="therapist-load">
          <div v-for="staff in therapistLoads" :key="staff.name">
            <strong>{{ staff.name }}</strong>
            <span>{{ staff.count }} 单 / {{ staff.hours }} 小时</span>
            <el-progress :percentage="staff.percent" :show-text="false" />
          </div>
        </div>
      </section>

      <section class="schedule-board span-2">
        <div class="card-head">
          <div>
            <h2>今日预约明细</h2>
            <p>覆盖门店、客户阶段、服务禁忌、签到状态和下一步动作。</p>
          </div>
          <el-button>发送到店提醒</el-button>
        </div>
        <el-table :data="appointmentRows" stripe>
          <el-table-column prop="time" label="时间" min-width="90" />
          <el-table-column prop="customer" label="客户" min-width="110" />
          <el-table-column prop="stage" label="客户阶段" min-width="130" />
          <el-table-column prop="project" label="服务项目" min-width="170" />
          <el-table-column prop="staff" label="调理师" min-width="100" />
          <el-table-column prop="room" label="房间/方式" min-width="120" />
          <el-table-column prop="risk" label="风险/禁忌" min-width="120" />
          <el-table-column prop="status" label="状态" min-width="100" />
          <el-table-column prop="next" label="下一步" min-width="160" />
        </el-table>
      </section>

      <section class="schedule-board">
        <div class="card-head compact">
          <h2>异常与提醒</h2>
          <span class="muted">需优先处理</span>
        </div>
        <div class="appointment-alerts">
          <p>陈女士 15:00 预约涉及服务前风险确认，未完成前不建议开始服务。</p>
          <p>周女士 13:30 到店概率偏低，建议提前发送微信和短信提醒。</p>
          <p>上门服务 3 单中 1 单未确认路线，需客服在 30 分钟内跟进。</p>
        </div>
      </section>
    </div>
  </section>


  <section v-else-if="sectionId === '4'" class="payment-page">
    <header class="payment-hero">
      <div>
        <p class="eyebrow">现金流实时监控台</p>
        <h1>实时收款</h1>
        <p>只统计客户实际支付给公司的资金，和服务核销收入严格区分；支持组合支付、部分付款、欠款、退款和对账异常追踪。</p>
      </div>
      <div class="payment-total">
        <span>今日实收</span>
        <strong>¥126,800</strong>
        <small>32 笔 / 组合支付 9 笔</small>
      </div>
    </header>

    <div class="payment-metrics">
      <article v-for="item in paymentMetrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="payment-layout">
      <section class="payment-card span-2">
        <div class="card-head">
          <div>
            <h2>支付方式构成</h2>
            <p>观察微信、支付宝、银行卡、现金、储值和组合支付占比，支撑财务对账。</p>
          </div>
          <el-tag type="success">实收口径</el-tag>
        </div>
        <div class="pay-methods">
          <div v-for="method in paymentMethods" :key="method.name">
            <span>{{ method.name }}</span>
            <strong>{{ method.amount }}</strong>
            <el-progress :percentage="method.percent" :show-text="false" />
            <small>{{ method.count }} 笔 · {{ method.percent }}%</small>
          </div>
        </div>
      </section>

      <section class="payment-card">
        <div class="card-head compact">
          <h2>对账状态</h2>
          <span class="muted">今日批次</span>
        </div>
        <div class="reconcile-ring">
          <strong>96%</strong>
          <span>自动匹配率</span>
          <p>异常 3 笔，涉及现金差异和支付回调延迟。</p>
        </div>
      </section>

      <section class="payment-card span-2">
        <div class="card-head">
          <div>
            <h2>实时收款流水</h2>
            <p>支付回调需幂等，重复回调不得重复入账。</p>
          </div>
          <el-button type="primary">新增收款</el-button>
        </div>
        <el-table :data="paymentRows" stripe>
          <el-table-column prop="time" label="时间" min-width="90" />
          <el-table-column prop="order" label="支付单号" min-width="160" />
          <el-table-column prop="customer" label="客户" min-width="100" />
          <el-table-column prop="scene" label="业务场景" min-width="120" />
          <el-table-column prop="amount" label="实收金额" min-width="120" />
          <el-table-column prop="method" label="支付方式" min-width="120" />
          <el-table-column prop="store" label="门店" min-width="120" />
          <el-table-column prop="status" label="状态" min-width="100" />
          <el-table-column prop="reconcile" label="对账" min-width="100" />
        </el-table>
      </section>

      <section class="payment-card">
        <div class="card-head compact">
          <h2>异常提醒</h2>
          <span class="muted">需财务处理</span>
        </div>
        <div class="payment-alerts">
          <p>银行卡支付 1 笔回调延迟，订单已标记“待确认”。</p>
          <p>现金收款 1 笔与门店日结差异 ¥200，需复核。</p>
          <p>组合支付中储值抵扣 2 笔待客户签字确认。</p>
        </div>
      </section>

      <section class="payment-card">
        <div class="card-head compact">
          <h2>收款不等于收入</h2>
          <span class="muted">关键原则</span>
        </div>
        <div class="principle-box">
          <strong>¥126,800</strong>
          <span>今日实际收款</span>
          <p>其中套餐预收款将在客户完成服务并核销后，逐次确认为核销收入。</p>
        </div>
      </section>
    </div>
  </section>


  <section v-else-if="sectionId === '5'" class="writeoff-page">
    <header class="writeoff-hero">
      <div>
        <p class="eyebrow">服务收入确认中心</p>
        <h1>今日核销</h1>
        <p>围绕服务完成后的套餐权益扣减、核销金额确认、异常处理、服务提成和渠道分成触发，形成交付到收入的闭环。</p>
      </div>
      <div class="writeoff-total">
        <span>今日核销收入</span>
        <strong>¥38,600</strong>
        <small>76 次服务 / 异常 3 单</small>
      </div>
    </header>

    <div class="writeoff-metrics">
      <article v-for="item in writeoffMetrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="writeoff-layout">
      <section class="writeoff-card span-2">
        <div class="card-head">
          <div>
            <h2>核销流程监控</h2>
            <p>预约完成后，需经历签到、服务记录、客户确认、权益扣减和收入确认。</p>
          </div>
          <el-button type="primary">核销确认</el-button>
        </div>
        <div class="writeoff-flow">
          <div v-for="step in writeoffFlow" :key="step.label" :class="step.state">
            <strong>{{ step.value }}</strong>
            <span>{{ step.label }}</span>
            <small>{{ step.hint }}</small>
          </div>
        </div>
      </section>

      <section class="writeoff-card">
        <div class="card-head compact">
          <h2>套餐账户安全</h2>
          <span class="muted">防重复扣减</span>
        </div>
        <div class="lock-board">
          <strong>0</strong>
          <span>负数次数</span>
          <p>今日重复提交拦截 2 次，幂等键和账户版本号校验正常。</p>
        </div>
      </section>

      <section class="writeoff-card span-2">
        <div class="card-head">
          <div>
            <h2>今日核销明细</h2>
            <p>记录客户、套餐账户、服务项目、单次核销金额、权益余额和确认状态。</p>
          </div>
          <el-button>导出核销记录</el-button>
        </div>
        <el-table :data="writeoffRows" stripe>
          <el-table-column prop="time" label="时间" min-width="90" />
          <el-table-column prop="no" label="核销单号" min-width="160" />
          <el-table-column prop="customer" label="客户" min-width="100" />
          <el-table-column prop="service" label="服务项目" min-width="150" />
          <el-table-column prop="account" label="套餐账户" min-width="150" />
          <el-table-column prop="amount" label="核销金额" min-width="110" />
          <el-table-column prop="remain" label="剩余权益" min-width="110" />
          <el-table-column prop="staff" label="调理师" min-width="100" />
          <el-table-column prop="status" label="状态" min-width="110" />
        </el-table>
      </section>

      <section class="writeoff-card">
        <div class="card-head compact">
          <h2>异常核销</h2>
          <span class="muted">今日 3 单</span>
        </div>
        <div class="writeoff-alerts">
          <p>王女士服务记录未补全，待客户或员工确认后再核销。</p>
          <p>陈女士高风险标识未解除，不允许自动核销高风险项目。</p>
          <p>周女士套餐账户即将到期，核销前需确认延期规则。</p>
        </div>
      </section>

      <section class="writeoff-card">
        <div class="card-head compact">
          <h2>核销触发事项</h2>
          <span class="muted">后续业务</span>
        </div>
        <div class="trigger-list">
          <div v-for="item in writeoffTriggers" :key="item.label">
            <strong>{{ item.value }}</strong>
            <span>{{ item.label }}</span>
            <small>{{ item.hint }}</small>
          </div>
        </div>
      </section>
    </div>
  </section>


  <section v-else-if="sectionId === '6'" class="risk-page">
    <header class="risk-hero">
      <div>
        <p class="eyebrow">合规与服务安全指挥台</p>
        <h1>风险预警</h1>
        <p>集中处理健康风险、服务禁忌、AI风险检测、客户投诉和员工上报，高风险客户限制自动推荐、自动发布和自动核销。</p>
      </div>
      <div class="risk-total">
        <span>当前风险客户</span>
        <strong>56</strong>
        <small>紧急 2 / 高风险 14</small>
      </div>
    </header>

    <div class="risk-metrics">
      <article v-for="item in riskMetrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="risk-layout">
      <section class="risk-card span-2">
        <div class="card-head">
          <div>
            <h2>风险处置队列</h2>
            <p>按紧急程度、来源和业务影响排序，支持指派负责人、暂停服务、要求人工确认。</p>
          </div>
          <el-button type="primary">批量指派</el-button>
        </div>
        <el-table :data="riskRows" stripe>
          <el-table-column prop="level" label="等级" min-width="90" />
          <el-table-column prop="customer" label="客户" min-width="100" />
          <el-table-column prop="source" label="来源" min-width="130" />
          <el-table-column prop="reason" label="触发原因" min-width="230" />
          <el-table-column prop="owner" label="负责人" min-width="120" />
          <el-table-column prop="action" label="处置动作" min-width="170" />
          <el-table-column prop="status" label="状态" min-width="100" />
        </el-table>
      </section>

      <section class="risk-card">
        <div class="card-head compact">
          <h2>风险等级分布</h2>
          <span class="muted">当前有效</span>
        </div>
        <div class="risk-levels">
          <div v-for="level in riskLevels" :key="level.name" :class="level.tone">
            <strong>{{ level.value }}</strong>
            <span>{{ level.name }}</span>
            <small>{{ level.hint }}</small>
          </div>
        </div>
      </section>

      <section class="risk-card">
        <div class="card-head compact">
          <h2>风险来源</h2>
          <span class="muted">多源触发</span>
        </div>
        <div class="source-bars">
          <div v-for="source in riskSources" :key="source.name">
            <span>{{ source.name }}</span>
            <div><i :style="{ width: `${source.percent}%` }"></i></div>
            <strong>{{ source.value }}</strong>
          </div>
        </div>
      </section>

      <section class="risk-card">
        <div class="card-head compact">
          <h2>限制策略</h2>
          <span class="muted">高风险生效</span>
        </div>
        <div class="restriction-list">
          <p>限制自动推荐调理项目，必须人工确认服务建议。</p>
          <p>限制自动发布 AI 健康报告，需专业审核人员通过。</p>
          <p>限制自动预约高风险项目，服务前必须二次确认。</p>
          <p>未经审核不得进行相关服务核销。</p>
        </div>
      </section>

      <section class="risk-card span-3 risk-command">
        <div class="card-head">
          <div>
            <h2>今日风险处理闭环</h2>
            <p>从标记、指派、暂停服务、建议咨询专业医疗机构，到解除风险，全流程留痕。</p>
          </div>
          <el-button>查看处理记录</el-button>
        </div>
        <div class="risk-steps">
          <div v-for="step in riskSteps" :key="step.label">
            <strong>{{ step.value }}</strong>
            <span>{{ step.label }}</span>
            <small>{{ step.hint }}</small>
          </div>
        </div>
      </section>
    </div>
  </section>

  <section v-else-if="sectionId === '7'" class="funnel-page">
    <header class="funnel-hero">
      <div>
        <p class="eyebrow">客户增长转化分析台</p>
        <h1>客户转化漏斗</h1>
        <p>从员工二维码获客、客户授权、建档、健康评估、AI报告审核、方案报价到付款成交，定位每一层流失原因和运营机会。</p>
      </div>
      <div class="funnel-total">
        <span>本月成交转化率</span>
        <strong>22.3%</strong>
        <small>成交 286 人 / 获客 1,280 人</small>
      </div>
    </header>

    <div class="funnel-metrics">
      <article v-for="item in funnelMetrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="funnel-layout">
      <section class="funnel-card span-2">
        <div class="card-head">
          <div>
            <h2>全链路转化漏斗</h2>
            <p>每一层代表一个业务动作，后续可按门店、医院、员工二维码和活动二维码拆分。</p>
          </div>
          <el-button type="primary">筛选渠道</el-button>
        </div>
        <div class="funnel-visual">
          <div v-for="step in funnelSteps" :key="step.label" class="funnel-step">
            <span>{{ step.label }}</span>
            <div><i :style="{ width: `${step.rate}%` }"></i><b>{{ step.value }}</b></div>
            <small>{{ step.rate }}% · 流失 {{ step.loss }}</small>
          </div>
        </div>
      </section>

      <section class="funnel-card">
        <div class="card-head compact">
          <h2>最大流失点</h2>
          <span class="muted">需重点优化</span>
        </div>
        <div class="loss-panel">
          <strong>226</strong>
          <span>评估后未进入报价</span>
          <p>主要原因：报告解读未及时跟进、方案报价等待时间过长、客户对套餐价值认知不足。</p>
        </div>
      </section>

      <section class="funnel-card">
        <div class="card-head compact">
          <h2>渠道转化质量</h2>
          <span class="muted">来源对比</span>
        </div>
        <div class="channel-bars">
          <div v-for="channel in funnelChannels" :key="channel.name">
            <span>{{ channel.name }}</span>
            <div><i :style="{ width: `${channel.rate}%` }"></i></div>
            <strong>{{ channel.rate }}%</strong>
          </div>
        </div>
      </section>

      <section class="funnel-card span-2">
        <div class="card-head">
          <div>
            <h2>转化机会客户</h2>
            <p>筛出卡在关键阶段、可通过回访、报告解读或报价优化推进的客户。</p>
          </div>
          <el-button>生成跟进任务</el-button>
        </div>
        <el-table :data="funnelCustomers" stripe>
          <el-table-column prop="customer" label="客户" min-width="100" />
          <el-table-column prop="stage" label="停留阶段" min-width="140" />
          <el-table-column prop="source" label="来源" min-width="130" />
          <el-table-column prop="owner" label="负责人" min-width="110" />
          <el-table-column prop="reason" label="卡点原因" min-width="220" />
          <el-table-column prop="action" label="建议动作" min-width="180" />
          <el-table-column prop="probability" label="成交概率" min-width="100" />
        </el-table>
      </section>

      <section class="funnel-card">
        <div class="card-head compact">
          <h2>运营动作建议</h2>
          <span class="muted">本周优先</span>
        </div>
        <div class="funnel-actions">
          <p>对“完成评估未报价”的客户，24 小时内安排报告解读任务。</p>
          <p>医院渠道客户优先补齐授权和首次评估，减少建档前流失。</p>
          <p>高价值标签客户进入顾问一对一报价说明，提升套餐成交率。</p>
        </div>
      </section>

      <section class="funnel-card span-3 funnel-review">
        <div class="card-head">
          <div>
            <h2>阶段复盘</h2>
            <p>按业务闭环拆解转化质量：获客是否有效、授权是否顺畅、评估是否及时、报告是否促成方案、报价是否推动成交。</p>
          </div>
          <el-button>导出漏斗分析</el-button>
        </div>
        <div class="review-grid">
          <div v-for="item in funnelReview" :key="item.label">
            <strong>{{ item.value }}</strong>
            <span>{{ item.label }}</span>
            <small>{{ item.hint }}</small>
          </div>
        </div>
      </section>
    </div>
  </section>


  <section v-else-if="sectionId === '8'" class="trend-page">
    <header class="trend-hero">
      <div>
        <p class="eyebrow">现金流与收入确认分析台</p>
        <h1>收款与核销趋势</h1>
        <p>同时观察实际收款、核销收入、未核销余额和服务交付节奏，帮助财务、门店和运营判断现金流质量。</p>
      </div>
      <div class="trend-total">
        <span>7日收核比</span>
        <strong>42.8%</strong>
        <small>核销收入 / 实际收款</small>
      </div>
    </header>

    <div class="trend-metrics">
      <article v-for="item in trendMetrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="trend-layout">
      <section class="trend-card span-2">
        <div class="card-head">
          <div>
            <h2>近 14 日收款 / 核销趋势</h2>
            <p>绿色为实际收款，蓝色为服务完成后的核销收入。两者差距越大，代表未来交付压力越高。</p>
          </div>
          <el-button type="primary">切换周期</el-button>
        </div>
        <div class="dual-chart">
          <div v-for="item in trendDays" :key="item.day" class="dual-bar">
            <div class="bar payment" :style="{ height: `${item.payment}px` }"></div>
            <div class="bar writeoff" :style="{ height: `${item.writeoff}px` }"></div>
            <span>{{ item.day }}</span>
          </div>
        </div>
        <div class="legend-row">
          <span><i class="payment-dot"></i> 实际收款</span>
          <span><i class="writeoff-dot"></i> 核销收入</span>
          <span><i class="balance-dot"></i> 未核销余额压力</span>
        </div>
      </section>

      <section class="trend-card">
        <div class="card-head compact">
          <h2>未核销余额压力</h2>
          <span class="muted">交付风险</span>
        </div>
        <div class="balance-gauge">
          <strong>¥1,286,400</strong>
          <span>当前未核销余额</span>
          <p>预计需要 2,346 次服务完成交付，需关注调理师产能和预约履约。</p>
        </div>
      </section>

      <section class="trend-card">
        <div class="card-head compact">
          <h2>门店趋势对比</h2>
          <span class="muted">7日视角</span>
        </div>
        <div class="store-trends">
          <div v-for="store in trendStores" :key="store.name">
            <strong>{{ store.name }}</strong>
            <span>收款 {{ store.payment }} / 核销 {{ store.writeoff }}</span>
            <el-progress :percentage="store.ratio" :show-text="false" />
          </div>
        </div>
      </section>

      <section class="trend-card span-2">
        <div class="card-head">
          <div>
            <h2>趋势明细</h2>
            <p>按日期观察收款、核销、退款、未核销余额和异常情况。</p>
          </div>
          <el-button>导出趋势</el-button>
        </div>
        <el-table :data="trendRows" stripe>
          <el-table-column prop="date" label="日期" min-width="110" />
          <el-table-column prop="payment" label="实际收款" min-width="120" />
          <el-table-column prop="writeoff" label="核销收入" min-width="120" />
          <el-table-column prop="refund" label="退款" min-width="100" />
          <el-table-column prop="balance" label="未核销余额" min-width="130" />
          <el-table-column prop="ratio" label="收核比" min-width="100" />
          <el-table-column prop="note" label="经营提示" min-width="220" />
        </el-table>
      </section>

      <section class="trend-card">
        <div class="card-head compact">
          <h2>趋势洞察</h2>
          <span class="muted">自动分析</span>
        </div>
        <div class="trend-insights">
          <p>周末收款峰值明显，但核销收入滞后 2-3 天，需要提前安排服务产能。</p>
          <p>杭州西湖门店收核比偏低，可能存在套餐销售快于服务交付的情况。</p>
          <p>退款金额处于可控范围，需关注高风险客户相关退款申请。</p>
        </div>
      </section>

      <section class="trend-card span-3 trend-review">
        <div class="card-head">
          <div>
            <h2>财务与运营联动建议</h2>
            <p>趋势页不只看金额，还要指导门店排班、服务交付、回访复购和财务对账。</p>
          </div>
          <el-button>生成经营简报</el-button>
        </div>
        <div class="trend-actions">
          <div v-for="item in trendActions" :key="item.label">
            <strong>{{ item.value }}</strong>
            <span>{{ item.label }}</span>
            <small>{{ item.hint }}</small>
          </div>
        </div>
      </section>
    </div>
  </section>

  <section v-else-if="sectionId === '9'" class="employee-page">
    <header class="employee-hero">
      <div>
        <p class="eyebrow">团队绩效与服务质量驾驶舱</p>
        <h1>员工业绩排行</h1>
        <p>按获客、销售收款、服务核销、回访完成、客户评价和合规风险综合观察，避免只用销售额评价员工。</p>
      </div>
      <div class="champion-card">
        <span>今日综合冠军</span>
        <strong>张晓丽</strong>
        <small>综合分 96.8 / 高价值客户转化 8 人</small>
      </div>
    </header>

    <div class="employee-metrics">
      <article v-for="item in employeeMetrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="employee-layout">
      <section class="employee-card span-2">
        <div class="card-head">
          <div>
            <h2>综合榜前三</h2>
            <p>综合分由业绩、服务、回访、评价和合规组成，风险扣分会影响排名。</p>
          </div>
          <el-button type="primary">切换统计口径</el-button>
        </div>
        <div class="podium-list">
          <article v-for="item in employeePodium" :key="item.name" :class="`rank-${item.rank}`">
            <b>{{ item.rank }}</b>
            <strong>{{ item.name }}</strong>
            <span>{{ item.role }} · {{ item.store }}</span>
            <em>{{ item.score }}</em>
            <small>{{ item.highlight }}</small>
          </article>
        </div>
      </section>

      <section class="employee-card">
        <div class="card-head compact">
          <h2>能力结构</h2>
          <span class="muted">综合冠军</span>
        </div>
        <div class="ability-list">
          <div v-for="item in employeeAbilityRows" :key="item.label">
            <span>{{ item.label }}</span>
            <strong>{{ item.value }}</strong>
            <el-progress :percentage="item.percent" :show-text="false" />
          </div>
        </div>
      </section>

      <section class="employee-card span-2">
        <div class="card-head">
          <div>
            <h2>员工业绩明细排行</h2>
            <p>同时展示收款、核销、服务完成、回访和评价，便于主管做激励和辅导。</p>
          </div>
          <el-button>导出排行</el-button>
        </div>
        <el-table :data="employeeRankRows" stripe>
          <el-table-column prop="rank" label="排名" width="72" />
          <el-table-column prop="name" label="员工" min-width="100" />
          <el-table-column prop="role" label="角色" min-width="110" />
          <el-table-column prop="payment" label="实际收款" min-width="120" />
          <el-table-column prop="writeoff" label="核销收入" min-width="120" />
          <el-table-column prop="service" label="服务次数" min-width="100" />
          <el-table-column prop="followup" label="回访达成" min-width="100" />
          <el-table-column prop="rating" label="客户评价" min-width="100" />
          <el-table-column prop="score" label="综合分" min-width="90" />
        </el-table>
      </section>

      <section class="employee-card">
        <div class="card-head compact">
          <h2>门店团队对比</h2>
          <span class="muted">本月</span>
        </div>
        <div class="team-bars">
          <div v-for="team in employeeTeamBars" :key="team.name">
            <strong>{{ team.name }}</strong>
            <span>{{ team.value }}</span>
            <div><i :style="{ width: `${team.percent}%` }"></i></div>
          </div>
        </div>
      </section>

      <section class="employee-card">
        <div class="card-head compact">
          <h2>提成预估</h2>
          <span class="muted">待审核</span>
        </div>
        <div class="commission-list">
          <div v-for="item in employeeCommissionRows" :key="item.type">
            <span>{{ item.type }}</span>
            <strong>{{ item.amount }}</strong>
            <small>{{ item.note }}</small>
          </div>
        </div>
      </section>

      <section class="employee-card span-2">
        <div class="card-head">
          <div>
            <h2>本周辅导与激励建议</h2>
            <p>排行用于管理动作，不只是展示名次。重点识别高潜员工、服务压力和合规扣分。</p>
          </div>
          <el-button>生成团队简报</el-button>
        </div>
        <div class="employee-actions">
          <div v-for="item in employeeActions" :key="item.label">
            <strong>{{ item.value }}</strong>
            <span>{{ item.label }}</span>
            <small>{{ item.hint }}</small>
          </div>
        </div>
      </section>
    </div>
  </section>

  <section v-else-if="sectionId === '10'" class="hospital-page">
    <header class="hospital-hero">
      <div>
        <p class="eyebrow">医院合作与渠道经营驾驶舱</p>
        <h1>医院渠道排行</h1>
        <p>统一评估医院合作点、科室、驻点人员、推荐人和渠道分成，关注有效客户、评估转化、成交质量与结算风险。</p>
      </div>
      <div class="hospital-leader">
        <span>本月最佳渠道</span>
        <strong>上海协作妇幼健康点</strong>
        <small>转化率 38.1% / 实收 ¥286,000</small>
      </div>
    </header>

    <div class="hospital-metrics">
      <article v-for="item in hospitalMetrics" :key="item.label" :class="item.tone">
        <span>{{ item.label }}</span>
        <strong>{{ item.value }}</strong>
        <small>{{ item.hint }}</small>
      </article>
    </div>

    <div class="hospital-layout">
      <section class="hospital-card span-2">
        <div class="card-head">
          <div>
            <h2>医院渠道综合排行</h2>
            <p>综合有效客户、授权率、评估率、成交率、实收金额和渠道分成状态。</p>
          </div>
          <el-button type="primary">切换统计周期</el-button>
        </div>
        <el-table :data="hospitalRankRows" stripe>
          <el-table-column prop="rank" label="排名" width="72" />
          <el-table-column prop="name" label="渠道名称" min-width="170" />
          <el-table-column prop="type" label="类型" min-width="100" />
          <el-table-column prop="leads" label="新增客户" min-width="100" />
          <el-table-column prop="assessment" label="评估完成" min-width="100" />
          <el-table-column prop="orders" label="成交订单" min-width="100" />
          <el-table-column prop="payment" label="实收金额" min-width="120" />
          <el-table-column prop="rate" label="转化率" min-width="100" />
          <el-table-column prop="settlement" label="结算状态" min-width="110" />
        </el-table>
      </section>

      <section class="hospital-card">
        <div class="card-head compact">
          <h2>渠道质量评分</h2>
          <span class="muted">Top 4</span>
        </div>
        <div class="quality-list">
          <div v-for="item in hospitalQualityRows" :key="item.name">
            <strong>{{ item.name }}</strong>
            <span>{{ item.score }} 分 · {{ item.hint }}</span>
            <el-progress :percentage="item.percent" :show-text="false" />
          </div>
        </div>
      </section>

      <section class="hospital-card">
        <div class="card-head compact">
          <h2>科室转化排行</h2>
          <span class="muted">本月</span>
        </div>
        <div class="dept-bars">
          <div v-for="item in hospitalDeptRows" :key="item.name">
            <strong>{{ item.name }}</strong>
            <span>{{ item.value }}</span>
            <div><i :style="{ width: `${item.percent}%` }"></i></div>
          </div>
        </div>
      </section>

      <section class="hospital-card">
        <div class="card-head compact">
          <h2>驻点效率</h2>
          <span class="muted">人员维度</span>
        </div>
        <div class="station-grid">
          <div v-for="item in hospitalStationRows" :key="item.label">
            <strong>{{ item.value }}</strong>
            <span>{{ item.label }}</span>
            <small>{{ item.hint }}</small>
          </div>
        </div>
      </section>

      <section class="hospital-card">
        <div class="card-head compact">
          <h2>分成与结算风险</h2>
          <span class="muted">财务口径</span>
        </div>
        <div class="settlement-risk-list">
          <p v-for="item in hospitalSettlementRisks" :key="item">{{ item }}</p>
        </div>
      </section>

      <section class="hospital-card span-2">
        <div class="card-head">
          <div>
            <h2>渠道客户转化路径</h2>
            <p>从推荐登记到授权、建档、评估、报告解读、报价和付款成交，定位流失位置。</p>
          </div>
          <el-button>查看客户明细</el-button>
        </div>
        <div class="hospital-funnel">
          <div v-for="item in hospitalFunnelRows" :key="item.label">
            <span>{{ item.label }}</span>
            <div><i :style="{ width: `${item.percent}%` }"></i><b>{{ item.value }}</b></div>
            <small>流失 {{ item.loss }}</small>
          </div>
        </div>
      </section>

      <section class="hospital-card span-3 hospital-review">
        <div class="card-head">
          <div>
            <h2>渠道经营动作建议</h2>
            <p>医院渠道要同时管合同、驻点、科室关系、客户体验、分成结算和合规边界。</p>
          </div>
          <el-button>生成渠道周报</el-button>
        </div>
        <div class="hospital-actions">
          <div v-for="item in hospitalActions" :key="item.label">
            <strong>{{ item.value }}</strong>
            <span>{{ item.label }}</span>
            <small>{{ item.hint }}</small>
          </div>
        </div>
      </section>
    </div>
  </section>

  <section v-else class="simple-page">
    <h1>{{ fallbackTitle }}</h1>
    <p>该页面保持原型占位，当前只按要求重做“经营总览”。</p>
  </section>
</template>

<script setup lang="ts">
import { computed } from 'vue'
import { useRoute } from 'vue-router'

const route = useRoute()
const sectionId = computed(() => String(route.params.sectionId || '1'))

const fallbackTitles: Record<string, string> = {
  '2': '今日待办',
  '3': '今日预约',
  '4': '实时收款',
  '5': '今日核销',
  '6': '风险预警',
  '7': '客户转化漏斗',
  '8': '收款与核销趋势',
  '9': '员工业绩排行',
  '10': '医院渠道排行',
}

const fallbackTitle = computed(() => fallbackTitles[sectionId.value] || '工作台')

const metrics = [
  { label: '客户总数', value: '10,128', hint: '本月新增 320 人', tone: 'green' },
  { label: '今日预约', value: '42', hint: '待签到 8 / 上门 3', tone: 'blue' },
  { label: '实际收款', value: '¥126,800', hint: '组合支付 9 笔', tone: 'cyan' },
  { label: '核销收入', value: '¥38,600', hint: '服务完成 76 次', tone: 'purple' },
  { label: '待审报告', value: '18', hint: '高风险需复核 3', tone: 'orange' },
  { label: '风险客户', value: '56', hint: '紧急 2 / 高风险 14', tone: 'red' },
]

const trendBars = [
  { day: '周一', payment: 118, writeoff: 54 },
  { day: '周二', payment: 92, writeoff: 62 },
  { day: '周三', payment: 136, writeoff: 76 },
  { day: '周四', payment: 108, writeoff: 58 },
  { day: '周五', payment: 156, writeoff: 88 },
  { day: '周六', payment: 128, writeoff: 96 },
  { day: '今日', payment: 172, writeoff: 82 },
]


const todoMetrics = [
  { label: '待处理任务', value: '18', hint: '高优先级 5 项', tone: 'red' },
  { label: '报告审核', value: '7', hint: 'AI草稿待复核', tone: 'purple' },
  { label: '风险回访', value: '4', hint: '紧急 1 项', tone: 'orange' },
  { label: '财务确认', value: '3', hint: '日结/异常账务', tone: 'blue' },
  { label: '预约异常', value: '2', hint: '爽约风险', tone: 'cyan' },
  { label: '渠道跟进', value: '2', hint: '医院渠道客户', tone: 'green' },
]

const todoCards = [
  { title: '高风险客户服务前确认', priority: '紧急', tagType: 'danger', level: 'urgent', time: '09:20', owner: '客服主管', source: '风险规则', status: '待处理', desc: '陈女士服务前反馈明显不适，需要暂停自动预约并完成专业人员确认。' },
  { title: 'AI健康报告人工审核', priority: '高', tagType: 'warning', level: 'high', time: '10:00', owner: '专业审核人员', source: 'AI中心', status: '进行中', desc: '3 份报告涉及风险提示和敏感表达检测结果，发布前必须人工审核。' },
  { title: '门店日结与收款核对', priority: '中', tagType: 'primary', level: 'normal', time: '15:00', owner: '财务人员', source: '财务中心', status: '待确认', desc: '核对实际收款、退款流水、现金对账和未核销余额变动。' },
  { title: '医院渠道客户转化跟进', priority: '中', tagType: 'success', level: 'normal', time: '16:30', owner: '健康顾问', source: '渠道管理', status: '待处理', desc: '医院合作点新增客户 12 人，需完成授权提醒和首次评估预约。' },
]

const roleLoads = [
  { name: '专业审核人员', count: '7', percent: 78 },
  { name: '客服主管', count: '4', percent: 64 },
  { name: '财务人员', count: '3', percent: 52 },
  { name: '健康顾问', count: '4', percent: 58 },
]

const todoRows = [
  { time: '09:20', domain: '风险管理', customer: '陈女士', task: '服务前高风险确认', owner: '客服主管', risk: '紧急', next: '暂停服务并电话确认' },
  { time: '10:00', domain: 'AI报告', customer: '李女士', task: 'AI健康报告审核', owner: '专业审核人员', risk: '高', next: '检查敏感表达并发布' },
  { time: '11:30', domain: '回访任务', customer: '周女士', task: '睡眠改善服务后回访', owner: '健康顾问', risk: '中', next: '记录反馈并安排复评' },
  { time: '15:00', domain: '财务中心', customer: '-', task: '门店日结确认', owner: '财务人员', risk: '中', next: '核对收款和退款流水' },
  { time: '16:30', domain: '渠道管理', customer: '王女士', task: '医院渠道客户转化', owner: '健康顾问', risk: '中', next: '邀约首次健康评估' },
]

const tasks = [
  { title: 'AI健康报告审核', owner: '专业审核人员', time: '09:20' },
  { title: '高风险客户回访', owner: '客服主管', time: '11:30' },
  { title: '门店日结确认', owner: '财务人员', time: '15:00' },
  { title: '医院渠道客户转化', owner: '健康顾问', time: '16:30' },
]





const riskMetrics = [
  { label: '风险客户', value: '56', hint: '较昨日 +6', tone: 'red' },
  { label: '紧急风险', value: '2', hint: '需立即处理', tone: 'orange' },
  { label: '高风险', value: '14', hint: '限制自动动作', tone: 'purple' },
  { label: 'AI风险检测', value: '11', hint: '报告审核相关', tone: 'blue' },
  { label: '服务禁忌', value: '8', hint: '服务前确认', tone: 'cyan' },
  { label: '已处理', value: '23', hint: '今日闭环', tone: 'green' },
]

const riskRows = [
  { level: '紧急', customer: '陈女士', source: '服务记录', reason: '服务前反馈明显不适，需暂停服务并人工确认', owner: '客服主管', action: '暂停服务 / 电话确认', status: '处理中' },
  { level: '高风险', customer: '林女士', source: 'AI风险检测', reason: '报告草稿出现需专业审核的风险提示', owner: '专业审核人员', action: '报告拦截 / 人工审核', status: '待审核' },
  { level: '中风险', customer: '周女士', source: '回访记录', reason: '睡眠评分连续偏低且疲劳反馈增加', owner: '健康顾问', action: '服务后回访 / 复评计划', status: '跟进中' },
  { level: '高风险', customer: '王女士', source: '健康问卷', reason: '孕期阶段存在服务禁忌提示', owner: '门店负责人', action: '服务前二次确认', status: '待确认' },
]

const riskLevels = [
  { name: '紧急', value: '2', hint: '立即处理', tone: 'urgent' },
  { name: '高风险', value: '14', hint: '限制自动动作', tone: 'high' },
  { name: '中风险', value: '26', hint: '跟进观察', tone: 'middle' },
  { name: '低风险', value: '14', hint: '常规提醒', tone: 'low' },
]

const riskSources = [
  { name: '健康问卷', value: '18', percent: 78 },
  { name: 'AI报告', value: '11', percent: 48 },
  { name: '服务记录', value: '9', percent: 40 },
  { name: '客户回访', value: '8', percent: 34 },
  { name: '客户投诉', value: '5', percent: 22 },
  { name: '员工上报', value: '5', percent: 22 },
]

const riskSteps = [
  { label: '今日新增风险', value: '17', hint: 'AI检测 5 条' },
  { label: '已指派负责人', value: '15', hint: '2 条待分配' },
  { label: '暂停服务', value: '4', hint: '高风险项目' },
  { label: '人工确认完成', value: '9', hint: '报告/服务确认' },
  { label: '解除风险', value: '6', hint: '已记录处理结果' },
]


const trendMetrics = [
  { label: '7日实际收款', value: '¥782,600', hint: '较上周 +12.4%', tone: 'green' },
  { label: '7日核销收入', value: '¥335,200', hint: '较上周 +8.1%', tone: 'blue' },
  { label: '收核比', value: '42.8%', hint: '服务交付滞后', tone: 'orange' },
  { label: '退款金额', value: '¥18,600', hint: '退款率 2.3%', tone: 'red' },
  { label: '未核销余额', value: '¥1,286,400', hint: '需关注产能', tone: 'purple' },
  { label: '异常账务', value: '6 笔', hint: '今日需处理', tone: 'cyan' },
]

const trendDays = [
  { day: '06/10', payment: 92, writeoff: 44 },
  { day: '06/11', payment: 118, writeoff: 58 },
  { day: '06/12', payment: 104, writeoff: 62 },
  { day: '06/13', payment: 136, writeoff: 70 },
  { day: '06/14', payment: 158, writeoff: 78 },
  { day: '06/15', payment: 176, writeoff: 86 },
  { day: '06/16', payment: 126, writeoff: 82 },
  { day: '06/17', payment: 112, writeoff: 66 },
  { day: '06/18', payment: 148, writeoff: 72 },
  { day: '06/19', payment: 166, writeoff: 92 },
  { day: '06/20', payment: 132, writeoff: 88 },
  { day: '06/21', payment: 188, writeoff: 94 },
  { day: '06/22', payment: 156, writeoff: 96 },
  { day: '今日', payment: 172, writeoff: 82 },
]

const trendStores = [
  { name: '上海静安', payment: '¥286,000', writeoff: '¥126,800', ratio: 44 },
  { name: '杭州西湖', payment: '¥228,600', writeoff: '¥86,200', ratio: 38 },
  { name: '深圳南山', payment: '¥168,000', writeoff: '¥76,400', ratio: 45 },
]

const trendRows = [
  { date: '06/21', payment: '¥98,600', writeoff: '¥42,800', refund: '¥2,600', balance: '¥1,236,000', ratio: '43.4%', note: '周末收款峰值，需加强服务排班' },
  { date: '06/22', payment: '¥86,200', writeoff: '¥45,600', refund: '¥1,800', balance: '¥1,276,800', ratio: '52.9%', note: '核销节奏改善，服务交付稳定' },
  { date: '今日', payment: '¥126,800', writeoff: '¥38,600', refund: '¥3,200', balance: '¥1,286,400', ratio: '30.4%', note: '收款高于核销，关注后续履约' },
]

const trendActions = [
  { label: '建议补充排班', value: '12 人次', hint: '周末服务压力偏高' },
  { label: '待处理异常账务', value: '6 笔', hint: '今日财务闭环' },
  { label: '需回访复购客户', value: '42 人', hint: '核销后 24 小时' },
  { label: '高余额客户', value: '86 人', hint: '促进预约履约' },
]

const employeeMetrics = [
  { label: '本月实收业绩', value: '¥986,200', hint: '销售团队 +13.8%', tone: 'green' },
  { label: '本月核销贡献', value: '¥426,800', hint: '服务团队 +9.6%', tone: 'blue' },
  { label: '新增有效客户', value: '386 人', hint: '二维码获客 218 人', tone: 'cyan' },
  { label: '服务完成次数', value: '1,248 次', hint: '准时率 94.2%', tone: 'purple' },
  { label: '回访达成率', value: '91.6%', hint: '逾期任务 18 条', tone: 'orange' },
  { label: '合规扣分', value: '12 分', hint: '较上周 -6 分', tone: 'red' },
]

const employeePodium = [
  { rank: 1, name: '张晓丽', role: '健康顾问', store: '上海静安店', score: '96.8', highlight: '首单转化 18 单 / 高价值客户 8 人' },
  { rank: 2, name: '李佳', role: '调理师', store: '杭州西湖店', score: '93.5', highlight: '核销收入 ¥68,400 / 评价 4.96' },
  { rank: 3, name: '陈婷婷', role: '调理师', store: '深圳南山店', score: '91.7', highlight: '服务完成 86 次 / 复评达成 32 人' },
]

const employeeAbilityRows = [
  { label: '获客转化', value: '98', percent: 98 },
  { label: '收款成交', value: '95', percent: 95 },
  { label: '服务交付', value: '88', percent: 88 },
  { label: '回访复购', value: '92', percent: 92 },
  { label: '合规质量', value: '96', percent: 96 },
]

const employeeRankRows = [
  { rank: 1, name: '张晓丽', role: '健康顾问', payment: '¥186,400', writeoff: '¥42,800', service: '12', followup: '96%', rating: '4.95', score: '96.8' },
  { rank: 2, name: '李佳', role: '调理师', payment: '¥68,200', writeoff: '¥68,400', service: '92', followup: '94%', rating: '4.96', score: '93.5' },
  { rank: 3, name: '陈婷婷', role: '调理师', payment: '¥72,600', writeoff: '¥62,100', service: '86', followup: '92%', rating: '4.93', score: '91.7' },
  { rank: 4, name: '赵敏', role: '健康顾问', payment: '¥128,800', writeoff: '¥31,600', service: '8', followup: '90%', rating: '4.88', score: '89.4' },
  { rank: 5, name: '王珊', role: '客服主管', payment: '¥56,300', writeoff: '¥28,200', service: '0', followup: '98%', rating: '4.91', score: '87.9' },
]

const employeeTeamBars = [
  { name: '上海静安店', value: '¥386,200 / 128 单', percent: 92 },
  { name: '杭州西湖店', value: '¥312,800 / 106 单', percent: 78 },
  { name: '深圳南山店', value: '¥287,200 / 96 单', percent: 72 },
  { name: '医院驻点组', value: '¥168,600 / 62 单', percent: 58 },
]

const employeeCommissionRows = [
  { type: '销售提成', amount: '¥42,680', note: '实际收款后产生' },
  { type: '服务提成', amount: '¥28,360', note: '核销完成后产生' },
  { type: '获客奖励', amount: '¥9,800', note: '首笔有效收款' },
  { type: '待审核调整', amount: '6 笔', note: '含风险扣分与补录' },
]

const employeeActions = [
  { label: '高潜员工培养', value: '5 人', hint: '连续 3 周综合分提升' },
  { label: '需主管辅导', value: '8 人', hint: '转化或回访低于门店均值' },
  { label: '服务压力预警', value: '3 人', hint: '本周服务负荷超过 90%' },
  { label: '提成待审核', value: '42 条', hint: '财务结算前需确认' },
]

const hospitalMetrics = [
  { label: '渠道新增客户', value: '428 人', hint: '医院渠道占 42.6%', tone: 'green' },
  { label: '完成授权', value: '356 人', hint: '授权率 83.2%', tone: 'blue' },
  { label: '完成评估', value: '246 人', hint: '评估率 69.1%', tone: 'cyan' },
  { label: '成交订单', value: '86 单', hint: '成交率 20.1%', tone: 'purple' },
  { label: '渠道实收', value: '¥628,600', hint: '较上月 +16.8%', tone: 'orange' },
  { label: '待结算分成', value: '¥72,480', hint: '异常 5 笔', tone: 'red' },
]

const hospitalRankRows = [
  { rank: 1, name: '上海协作妇幼健康点', type: '医院合作点', leads: '128', assessment: '86', orders: '32', payment: '¥286,000', rate: '38.1%', settlement: '待审核' },
  { rank: 2, name: '深圳协作产康服务点', type: '医院合作点', leads: '96', assessment: '68', orders: '24', payment: '¥198,600', rate: '35.2%', settlement: '可结算' },
  { rank: 3, name: '杭州妇产科一病区', type: '医院科室', leads: '82', assessment: '52', orders: '16', payment: '¥96,800', rate: '30.8%', settlement: '合同复核' },
  { rank: 4, name: '静安月子中心联合点', type: '月子中心', leads: '64', assessment: '28', orders: '9', payment: '¥42,200', rate: '25.0%', settlement: '待对账' },
  { rank: 5, name: '南山妇幼咨询台', type: '驻点渠道', leads: '58', assessment: '12', orders: '5', payment: '¥25,000', rate: '17.2%', settlement: '需跟进' },
]

const hospitalQualityRows = [
  { name: '上海协作妇幼健康点', score: '96', hint: '客户质量高', percent: 96 },
  { name: '深圳协作产康服务点', score: '91', hint: '转化稳定', percent: 91 },
  { name: '杭州妇产科一病区', score: '84', hint: '评估流失偏高', percent: 84 },
  { name: '静安月子中心联合点', score: '78', hint: '结算需复核', percent: 78 },
]

const hospitalDeptRows = [
  { name: '产科门诊', value: '38.1% / 32 单', percent: 92 },
  { name: '产后康复科', value: '35.2% / 24 单', percent: 84 },
  { name: '妇科门诊', value: '26.4% / 18 单', percent: 68 },
  { name: '儿保咨询', value: '18.8% / 8 单', percent: 46 },
]

const hospitalStationRows = [
  { label: '驻点有效接待', value: '312 次', hint: '日均 14.2 次' },
  { label: '授权完成', value: '83.2%', hint: '高于全渠道 6.4%' },
  { label: '首次评估预约', value: '246 人', hint: '爽约 18 人' },
  { label: '报告解读达成', value: '168 人', hint: '待跟进 24 人' },
]

const hospitalSettlementRisks = [
  '5 笔渠道分成明细缺少合同版本，需要结算前复核。',
  '杭州妇产科一病区首单和复购规则不同，需避免按单一比例结算。',
  '静安月子中心联合点存在 2 笔退款冲销，待财务确认后进入结算单。',
]

const hospitalFunnelRows = [
  { label: '推荐登记', value: '428', percent: 100, loss: '0' },
  { label: '客户授权', value: '356', percent: 83, loss: '72' },
  { label: '建档完成', value: '312', percent: 73, loss: '44' },
  { label: '健康评估', value: '246', percent: 57, loss: '66' },
  { label: '报告解读', value: '168', percent: 39, loss: '78' },
  { label: '付款成交', value: '86', percent: 20, loss: '82' },
]

const hospitalActions = [
  { label: '重点维护渠道', value: '3 个', hint: '本月贡献超过 80%' },
  { label: '需复盘科室', value: '2 个', hint: '授权到评估流失偏高' },
  { label: '合同待复核', value: '5 条', hint: '影响渠道分成结算' },
  { label: '驻点排班优化', value: '6 班次', hint: '高峰时段接待不足' },
]

const funnelMetrics = [
  { label: '本月获客', value: '1,280', hint: '二维码 742 人', tone: 'green' },
  { label: '完成授权', value: '1,086', hint: '授权率 84.8%', tone: 'blue' },
  { label: '完成评估', value: '686', hint: '评估率 53.6%', tone: 'cyan' },
  { label: '进入报价', value: '376', hint: '报价转入 54.8%', tone: 'purple' },
  { label: '付款成交', value: '286', hint: '成交率 22.3%', tone: 'orange' },
  { label: '可挽回机会', value: '218', hint: '建议今日跟进', tone: 'red' },
]

const funnelSteps = [
  { label: '二维码获客', value: '1,280', rate: 100, loss: '0' },
  { label: '客户授权', value: '1,086', rate: 85, loss: '194' },
  { label: '建立档案', value: '912', rate: 71, loss: '174' },
  { label: '完成评估', value: '686', rate: 54, loss: '226' },
  { label: '报告审核/解读', value: '512', rate: 40, loss: '174' },
  { label: '方案报价', value: '376', rate: 29, loss: '136' },
  { label: '付款成交', value: '286', rate: 22, loss: '90' },
]

const funnelChannels = [
  { name: '医院合作点', rate: 38 },
  { name: '员工二维码', rate: 31 },
  { name: '活动二维码', rate: 24 },
  { name: '推荐人', rate: 29 },
  { name: '门店自然到访', rate: 35 },
]

const funnelCustomers = [
  { customer: '王女士', stage: '完成评估未报价', source: '医院合作点', owner: '李佳', reason: '报告解读任务未完成', action: '今日安排报告解读', probability: '高' },
  { customer: '周女士', stage: '报价未成交', source: '活动二维码', owner: '张伟', reason: '套餐价值说明不足', action: '顾问一对一报价说明', probability: '中' },
  { customer: '刘女士', stage: '授权未建档', source: '员工二维码', owner: '陈婷婷', reason: '隐私授权未补齐', action: '补发授权并提醒', probability: '中' },
  { customer: '林女士', stage: '报告待审核', source: '推荐人', owner: '张晓丽', reason: 'AI报告涉及风险提示', action: '专业人员优先审核', probability: '高' },
]

const funnelReview = [
  { label: '授权环节', value: '84.8%', hint: '医院渠道表现最好' },
  { label: '评估转入', value: '63.2%', hint: '门店邀约影响明显' },
  { label: '报价转入', value: '54.8%', hint: '最大流失发生在此' },
  { label: '报价成交', value: '76.1%', hint: '高价值客户表现较好' },
]

const writeoffMetrics = [
  { label: '核销收入', value: '¥38,600', hint: '服务完成 76 次', tone: 'green' },
  { label: '核销次数', value: '76', hint: '套餐 69 / 单次 7', tone: 'blue' },
  { label: '待确认', value: '8', hint: '客户确认 5 单', tone: 'orange' },
  { label: '异常核销', value: '3', hint: '高风险 1 单', tone: 'red' },
  { label: '触发提成', value: '¥4,860', hint: '服务提成待审核', tone: 'purple' },
  { label: '渠道分成', value: '¥2,180', hint: '医院渠道待结算', tone: 'cyan' },
]

const writeoffFlow = [
  { label: '预约完成', value: '84', hint: '含上门服务 6 单', state: 'done' },
  { label: '已签到', value: '78', hint: '爽约 4 单', state: 'done' },
  { label: '服务记录', value: '76', hint: '待补全 2 单', state: 'active' },
  { label: '客户确认', value: '71', hint: '待确认 5 单', state: 'waiting' },
  { label: '已核销', value: '68', hint: '异常 3 单', state: 'risk' },
]

const writeoffRows = [
  { time: '09:50', no: 'WO202405230001', customer: '李女士', service: '产后恢复调理', account: 'PA20240518001', amount: '¥500', remain: '8 次', staff: '陈婷婷', status: '已确认' },
  { time: '10:58', no: 'WO202405230002', customer: '王女士', service: '孕期肩颈放松', account: 'PA20240517002', amount: '¥680', remain: '5 次', staff: '赵敏', status: '待客户确认' },
  { time: '14:20', no: 'WO202405230003', customer: '周女士', service: '睡眠改善调理', account: 'PA20240428006', amount: '¥420', remain: '2 次', staff: '张伟', status: '待财务确认' },
  { time: '15:30', no: 'WO202405230004', customer: '陈女士', service: '腰背调理复评', account: 'PA20240510009', amount: '¥520', remain: '冻结', staff: '李佳', status: '风险拦截' },
]

const writeoffTriggers = [
  { label: '服务提成记录', value: '42 条', hint: '待审核 9 条' },
  { label: '渠道分成记录', value: '18 条', hint: '医院渠道 11 条' },
  { label: '回访任务', value: '31 条', hint: '服务后 24 小时内' },
  { label: '复评计划', value: '12 条', hint: '阶段性复评' },
]

const paymentMetrics = [
  { label: '今日实收', value: '¥126,800', hint: '32 笔收款', tone: 'green' },
  { label: '组合支付', value: '9 笔', hint: '储值+微信 4 笔', tone: 'blue' },
  { label: '部分付款', value: '3 单', hint: '剩余应收 ¥18,200', tone: 'orange' },
  { label: '欠款订单', value: '5 单', hint: '需顾问跟进', tone: 'red' },
  { label: '退款中', value: '2 笔', hint: '财务审批中', tone: 'purple' },
  { label: '对账异常', value: '3 笔', hint: '需今日处理', tone: 'cyan' },
]

const paymentMethods = [
  { name: '微信支付', amount: '¥48,600', count: '12', percent: 38 },
  { name: '支付宝', amount: '¥26,800', count: '7', percent: 21 },
  { name: '银行卡/POS', amount: '¥22,400', count: '5', percent: 18 },
  { name: '储值余额', amount: '¥16,200', count: '5', percent: 13 },
  { name: '现金/转账', amount: '¥12,800', count: '3', percent: 10 },
]

const paymentRows = [
  { time: '09:12', order: 'PAY202405230001', customer: '李女士', scene: '套餐订单', amount: '¥8,960', method: '微信+储值', store: '上海静安', status: '已支付', reconcile: '已匹配' },
  { time: '10:08', order: 'PAY202405230002', customer: '王女士', scene: '续费订单', amount: '¥6,800', method: '银行卡', store: '杭州西湖', status: '部分付款', reconcile: '待确认' },
  { time: '11:36', order: 'PAY202405230003', customer: '陈女士', scene: '单次项目', amount: '¥680', method: '支付宝', store: '深圳南山', status: '已支付', reconcile: '已匹配' },
  { time: '14:20', order: 'PAY202405230004', customer: '周女士', scene: '会员储值', amount: '¥3,000', method: '现金', store: '上海静安', status: '待复核', reconcile: '异常' },
]

const appointmentMetrics = [
  { label: '今日预约', value: '42', hint: '较昨日 +12%', tone: 'green' },
  { label: '已签到', value: '18', hint: '到店率 92%', tone: 'blue' },
  { label: '服务中', value: '9', hint: '房间占用 64%', tone: 'cyan' },
  { label: '待到店', value: '8', hint: '需提醒 3 人', tone: 'orange' },
  { label: '上门服务', value: '3', hint: '路线待确认 1 单', tone: 'purple' },
  { label: '异常预约', value: '4', hint: '高风险 1 单', tone: 'red' },
]

const scheduleItems = [
  { time: '09:00', customer: '李女士', project: '产后恢复调理', staff: '陈婷婷', room: 'A-03', status: '已签到', statusClass: 'done', note: '服务前确认完成，套餐账户可核销。' },
  { time: '10:30', customer: '王女士', project: '孕期肩颈放松', staff: '赵敏', room: 'B-02', status: '服务中', statusClass: 'active', note: '孕期客户，服务流程使用轻柔方案。' },
  { time: '13:30', customer: '周女士', project: '睡眠改善调理', staff: '张伟', room: 'C-01', status: '待到店', statusClass: 'waiting', note: '客户最近两次迟到，建议提前提醒。' },
  { time: '15:00', customer: '陈女士', project: '腰背调理复评', staff: '李佳', room: 'A-01', status: '需确认', statusClass: 'risk', note: '服务前反馈明显不适，需人工确认。' },
]

const rooms = [
  { name: 'A-01', status: '待风险确认', time: '15:00-16:00', state: 'risk' },
  { name: 'A-03', status: '已占用', time: '09:00-10:00', state: 'busy' },
  { name: 'B-02', status: '服务中', time: '10:30-11:30', state: 'active' },
  { name: 'C-01', status: '待到店', time: '13:30-14:30', state: 'waiting' },
  { name: 'D-02', status: '空闲', time: '可预约', state: 'free' },
  { name: '上门', status: '3 单', time: '路线确认中', state: 'home' },
]

const therapistLoads = [
  { name: '陈婷婷', count: '6', hours: '5.5', percent: 86 },
  { name: '赵敏', count: '5', hours: '4.5', percent: 72 },
  { name: '张伟', count: '4', hours: '3.5', percent: 58 },
  { name: '李佳', count: '3', hours: '2.5', percent: 46 },
]

const appointmentRows = [
  { time: '09:00', customer: '李女士', stage: '产后恢复期', project: '产后恢复调理', staff: '陈婷婷', room: 'A-03', risk: '低风险', status: '已签到', next: '服务结束后核销' },
  { time: '10:30', customer: '王女士', stage: '孕期 28 周', project: '孕期肩颈放松', staff: '赵敏', room: 'B-02', risk: '服务禁忌确认', status: '服务中', next: '记录服务反馈' },
  { time: '13:30', customer: '周女士', stage: '普通成人', project: '睡眠改善调理', staff: '张伟', room: 'C-01', risk: '爽约预警', status: '待到店', next: '发送提醒' },
  { time: '15:00', customer: '陈女士', stage: '普通成人', project: '腰背调理复评', staff: '李佳', room: 'A-01', risk: '高风险确认', status: '需确认', next: '暂停自动服务' },
]

const risks = [
  { customer: '陈女士', level: 'urgent', reason: '服务前反馈明显不适，需暂停服务并人工确认。' },
  { customer: '林女士', level: 'high', reason: 'AI报告出现需专业审核的风险提示。' },
  { customer: '周女士', level: 'middle', reason: '睡眠评分持续偏低，建议服务后回访。' },
]

const funnel = [
  { label: '二维码获客', value: '1,280', rate: 100 },
  { label: '完成授权', value: '1,086', rate: 84 },
  { label: '建立档案', value: '912', rate: 71 },
  { label: '完成评估', value: '686', rate: 54 },
  { label: '创建订单', value: '376', rate: 29 },
  { label: '付款成交', value: '286', rate: 22 },
]

const capacity = [
  { label: '调理师产能', value: '78%', percent: 78 },
  { label: '房间占用', value: '64%', percent: 64 },
  { label: '预约履约', value: '91%', percent: 91 },
]

const storeRows = [
  { store: '上海静安调理中心', customers: '38', payment: '¥56,800', writeoff: '¥18,600', risk: '12', delivery: '93%', focus: '报告审核和复评转化' },
  { store: '杭州西湖产后恢复中心', customers: '29', payment: '¥42,600', writeoff: '¥12,800', risk: '8', delivery: '88%', focus: '预约履约和套餐续费' },
  { store: '深圳南山母婴护理中心', customers: '20', payment: '¥27,400', writeoff: '¥7,200', risk: '5', delivery: '84%', focus: '高风险客户回访' },
]

const channels = [
  { rank: 1, name: '上海协作妇幼健康点', rate: '38.1%' },
  { rank: 2, name: '深圳协作产康服务点', rate: '35.2%' },
  { rank: 3, name: '员工二维码', rate: '30.5%' },
]

const staff = [
  { rank: 1, name: '张晓丽', score: '96.8' },
  { rank: 2, name: '李佳', score: '92.4' },
  { rank: 3, name: '陈婷婷', score: '89.6' },
]
</script>

<style scoped lang="scss">
.command-page {
  display: grid;
  gap: 18px;
}

.hero {
  min-height: 220px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 34px;
  border-radius: 14px;
  color: #fff;
  background:
    radial-gradient(circle at 78% 18%, rgba(255, 255, 255, 0.25), transparent 26%),
    linear-gradient(135deg, #142332 0%, #176f62 48%, #338fd2 100%);
  box-shadow: 0 28px 70px rgba(20, 35, 50, 0.2);
}

.eyebrow {
  margin: 0 0 10px;
  color: rgba(255, 255, 255, 0.72);
  font-weight: 700;
}

.hero h1 {
  margin: 0;
  font-size: 36px;
}

.hero-copy {
  max-width: 760px;
  margin: 14px 0 0;
  color: rgba(255, 255, 255, 0.78);
  font-size: 16px;
  line-height: 1.8;
}

.hero-score {
  width: 172px;
  height: 172px;
  display: grid;
  place-items: center;
  border: 1px solid rgba(255, 255, 255, 0.22);
  border-radius: 50%;
  background: rgba(255, 255, 255, 0.12);
  box-shadow: inset 0 0 0 12px rgba(255, 255, 255, 0.08);
}

.hero-score span,
.hero-score small {
  color: rgba(255, 255, 255, 0.75);
}

.hero-score strong {
  font-size: 46px;
}

.metric-grid {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.metric-card,
.card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.96);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.metric-card {
  position: relative;
  overflow: hidden;
  min-height: 126px;
  padding: 22px;
}

.metric-card::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.metric-card span,
.metric-card small {
  color: #6d7b88;
}

.metric-card strong {
  display: block;
  margin: 12px 0 8px;
  color: #152033;
  font-size: 26px;
}

.green { color: #20a36b; }
.blue { color: #4b8fd8; }
.cyan { color: #09aeb3; }
.purple { color: #8d5ce6; }
.orange { color: #f09a2a; }
.red { color: #e65a5a; }

.main-grid {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.card {
  padding: 20px;
}

.span-2 {
  grid-column: span 2;
}

.card-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 18px;
}

.card-head.compact {
  align-items: center;
}

.card h2 {
  margin: 0;
  color: #152033;
  font-size: 18px;
}

.card p,
.muted {
  color: #6d7b88;
}

.finance-split {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 12px;
}

.finance-split div,
.task-list div,
.risk-list div,
.capacity div,
.rank-list div {
  border-radius: 10px;
  background: #f7faf9;
}

.finance-split div {
  padding: 18px;
}

.finance-split span,
.task-list span,
.capacity span {
  color: #6d7b88;
}

.finance-split strong {
  display: block;
  margin: 10px 0;
  color: #152033;
  font-size: 28px;
}

.bar-board {
  height: 210px;
  display: flex;
  align-items: end;
  gap: 18px;
  margin-top: 18px;
  padding: 18px;
  border-radius: 12px;
  background: linear-gradient(180deg, #f8fbfa, #fff);
}

.bar-group {
  flex: 1;
  display: flex;
  align-items: end;
  justify-content: center;
  gap: 7px;
  height: 100%;
  position: relative;
}

.bar-group span {
  position: absolute;
  bottom: -2px;
  color: #7a8794;
  font-size: 12px;
  transform: translateY(22px);
}

.bar {
  width: 22px;
  border-radius: 999px 999px 0 0;
}

.payment {
  background: linear-gradient(180deg, #2fb98f, #167966);
}

.writeoff {
  background: linear-gradient(180deg, #5f9de8, #456bd6);
}

.task-list,
.risk-list,
.capacity,
.rank-list {
  display: grid;
  gap: 10px;
}

.task-list div,
.risk-list div,
.capacity div,
.rank-list div {
  padding: 14px;
}

.task-list strong,
.task-list span,
.rank-list span,
.rank-list strong {
  display: block;
}

.risk-list span {
  display: inline-block;
  margin-bottom: 8px;
  padding: 3px 8px;
  border-radius: 999px;
  color: #fff;
  font-size: 12px;
}

.risk-list .urgent {
  background: #d94b4b;
}

.risk-list .high {
  background: #f09a2a;
}

.risk-list .middle {
  background: #4b8fd8;
}

.funnel {
  display: grid;
  gap: 12px;
}

.funnel > div {
  display: grid;
  grid-template-columns: 92px minmax(0, 1fr) 60px;
  gap: 10px;
  align-items: center;
}

.funnel div div {
  height: 14px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf3f1;
}

.funnel i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #2fb98f, #4b8fd8);
}

.capacity strong {
  display: block;
  margin-bottom: 6px;
  color: #152033;
  font-size: 24px;
}

.rank-list div {
  display: grid;
  grid-template-columns: 32px minmax(0, 1fr) 58px;
  align-items: center;
  gap: 10px;
}

.rank-list b {
  width: 28px;
  height: 28px;
  display: grid;
  place-items: center;
  border-radius: 50%;
  color: #fff;
  background: #172331;
}

.rank-list strong {
  color: #1f8d73;
  text-align: right;
}

.simple-page {
  padding: 28px;
  border-radius: 12px;
  background: #fff;
}

@media (max-width: 1320px) {
  .metric-grid {
    grid-template-columns: repeat(3, minmax(0, 1fr));
  }

  .main-grid,
  .finance-split {
    grid-template-columns: 1fr;
  }

  .span-2 {
    grid-column: auto;
  }
}
</style>

<style scoped lang="scss">
.todo-page {
  display: grid;
  gap: 18px;
}

.todo-hero {
  min-height: 220px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 34px;
  border-radius: 14px;
  color: #fff;
  background:
    radial-gradient(circle at 80% 16%, rgba(255, 255, 255, 0.24), transparent 26%),
    linear-gradient(135deg, #172331 0%, #315b7c 48%, #23a884 100%);
  box-shadow: 0 28px 70px rgba(20, 35, 50, 0.2);
}

.todo-hero h1 {
  margin: 0;
  font-size: 36px;
}

.todo-hero p:not(.eyebrow) {
  max-width: 780px;
  margin: 14px 0 0;
  color: rgba(255, 255, 255, 0.78);
  font-size: 16px;
  line-height: 1.8;
}

.todo-clock {
  width: 176px;
  min-height: 148px;
  display: grid;
  place-items: center;
  padding: 20px;
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.13);
  text-align: center;
}

.todo-clock strong {
  font-size: 48px;
}

.todo-clock span,
.todo-clock small {
  color: rgba(255, 255, 255, 0.78);
}

.todo-metrics {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.todo-metrics article,
.todo-board {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.96);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.todo-metrics article {
  position: relative;
  overflow: hidden;
  padding: 22px;
}

.todo-metrics article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.todo-metrics span,
.todo-metrics small {
  color: #6d7b88;
}

.todo-metrics strong {
  display: block;
  margin: 10px 0 6px;
  color: #152033;
  font-size: 26px;
}

.todo-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.todo-board {
  padding: 20px;
}

.task-cards {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
}

.task-cards article {
  padding: 18px;
  border: 1px solid #e6eeeb;
  border-left: 5px solid #2fb98f;
  border-radius: 12px;
  background: #f8fbfa;
}

.task-cards article.urgent {
  border-left-color: #e65a5a;
}

.task-cards article.high {
  border-left-color: #f09a2a;
}

.task-top,
.task-meta {
  display: flex;
  flex-wrap: wrap;
  gap: 10px;
  align-items: center;
  justify-content: space-between;
}

.task-cards h3 {
  margin: 14px 0 8px;
  color: #152033;
}

.task-cards p,
.task-meta,
.insight-list p {
  color: #51626f;
  line-height: 1.7;
}

.role-load,
.insight-list {
  display: grid;
  gap: 12px;
}

.role-load div,
.insight-list p {
  margin: 0;
  padding: 14px;
  border-radius: 10px;
  background: #f7faf9;
}

.role-load strong,
.role-load span {
  display: block;
}

.role-load strong {
  color: #152033;
  font-size: 24px;
}

.role-load span {
  margin: 4px 0 10px;
  color: #6d7b88;
}

.sla-ring {
  min-height: 260px;
  display: grid;
  place-items: center;
  align-content: center;
  border-radius: 14px;
  background:
    radial-gradient(circle, rgba(47, 185, 143, 0.16) 0 42%, transparent 43%),
    linear-gradient(180deg, #f8fbfa, #fff);
  text-align: center;
}

.sla-ring strong {
  color: #1f8d73;
  font-size: 54px;
}

.sla-ring span {
  color: #152033;
  font-weight: 700;
}

.sla-ring p {
  max-width: 220px;
  color: #6d7b88;
}

@media (max-width: 1320px) {
  .todo-metrics,
  .todo-layout,
  .task-cards {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .span-2 {
    grid-column: span 2;
  }
}


.appointment-page {
  display: grid;
  gap: 18px;
}

.appointment-hero {
  min-height: 220px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 34px;
  border-radius: 14px;
  color: #fff;
  background:
    radial-gradient(circle at 78% 16%, rgba(255, 255, 255, 0.24), transparent 26%),
    linear-gradient(135deg, #162532 0%, #1d7f72 48%, #52a7d8 100%);
  box-shadow: 0 28px 70px rgba(20, 35, 50, 0.2);
}

.appointment-hero h1 {
  margin: 0;
  font-size: 36px;
}

.appointment-hero p:not(.eyebrow) {
  max-width: 790px;
  margin: 14px 0 0;
  color: rgba(255, 255, 255, 0.78);
  font-size: 16px;
  line-height: 1.8;
}

.appointment-pulse {
  width: 182px;
  min-height: 150px;
  display: grid;
  place-items: center;
  padding: 20px;
  border: 1px solid rgba(255, 255, 255, 0.22);
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.13);
  text-align: center;
}

.appointment-pulse strong {
  font-size: 48px;
}

.appointment-pulse span,
.appointment-pulse small {
  color: rgba(255, 255, 255, 0.78);
}

.appointment-metrics {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.appointment-metrics article,
.schedule-board {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.96);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.appointment-metrics article {
  position: relative;
  overflow: hidden;
  padding: 22px;
}

.appointment-metrics article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.appointment-metrics span,
.appointment-metrics small {
  color: #6d7b88;
}

.appointment-metrics strong {
  display: block;
  margin: 10px 0 6px;
  color: #152033;
  font-size: 26px;
}

.appointment-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.schedule-board {
  padding: 20px;
}

.schedule-line {
  display: grid;
  gap: 12px;
}

.schedule-line article {
  display: grid;
  grid-template-columns: 76px minmax(0, 1fr);
  gap: 14px;
  padding: 16px;
  border: 1px solid #e6eeeb;
  border-left: 5px solid #2fb98f;
  border-radius: 12px;
  background: #f8fbfa;
}

.schedule-line article.active { border-left-color: #4b8fd8; }
.schedule-line article.waiting { border-left-color: #f09a2a; }
.schedule-line article.risk { border-left-color: #e65a5a; }

.schedule-line time {
  color: #152033;
  font-size: 20px;
  font-weight: 800;
}

.schedule-line strong,
.schedule-line span {
  display: block;
}

.schedule-line span,
.schedule-line p {
  color: #51626f;
}

.room-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 10px;
}

.room-grid div,
.therapist-load div,
.appointment-alerts p {
  padding: 14px;
  border-radius: 10px;
  background: #f7faf9;
}

.room-grid strong,
.room-grid span,
.room-grid small,
.therapist-load strong,
.therapist-load span {
  display: block;
}

.room-grid strong {
  color: #152033;
  font-size: 20px;
}

.room-grid span,
.room-grid small,
.therapist-load span,
.appointment-alerts p {
  color: #6d7b88;
}

.room-grid .risk { background: #fff1f1; }
.room-grid .active { background: #eef6ff; }
.room-grid .free { background: #effaf4; }

.therapist-load,
.appointment-alerts {
  display: grid;
  gap: 12px;
}

.therapist-load strong {
  color: #152033;
  font-size: 18px;
}

.therapist-load span {
  margin: 6px 0 10px;
}

.appointment-alerts p {
  margin: 0;
  line-height: 1.7;
}

@media (max-width: 1320px) {
  .appointment-metrics,
  .appointment-layout {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}



.payment-page {
  display: grid;
  gap: 18px;
}

.payment-hero {
  min-height: 220px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 34px;
  border-radius: 14px;
  color: #fff;
  background:
    radial-gradient(circle at 80% 18%, rgba(255, 255, 255, 0.23), transparent 26%),
    linear-gradient(135deg, #132833 0%, #157c69 48%, #31a7c7 100%);
  box-shadow: 0 28px 70px rgba(20, 35, 50, 0.2);
}

.payment-hero h1 {
  margin: 0;
  font-size: 36px;
}

.payment-hero p:not(.eyebrow) {
  max-width: 800px;
  margin: 14px 0 0;
  color: rgba(255, 255, 255, 0.78);
  font-size: 16px;
  line-height: 1.8;
}

.payment-total {
  min-width: 230px;
  padding: 26px;
  border: 1px solid rgba(255, 255, 255, 0.22);
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.13);
  text-align: center;
}

.payment-total span,
.payment-total small {
  color: rgba(255, 255, 255, 0.78);
}

.payment-total strong {
  display: block;
  margin: 10px 0;
  font-size: 34px;
}

.payment-metrics {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.payment-metrics article,
.payment-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.96);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.payment-metrics article {
  position: relative;
  overflow: hidden;
  padding: 22px;
}

.payment-metrics article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.payment-metrics span,
.payment-metrics small {
  color: #6d7b88;
}

.payment-metrics strong {
  display: block;
  margin: 10px 0 6px;
  color: #152033;
  font-size: 26px;
}

.payment-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.payment-card {
  padding: 20px;
}

.pay-methods {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 12px;
}

.pay-methods div,
.payment-alerts p,
.principle-box {
  padding: 16px;
  border-radius: 12px;
  background: #f7faf9;
}

.pay-methods span,
.pay-methods small,
.payment-alerts p,
.principle-box span,
.principle-box p {
  color: #6d7b88;
}

.pay-methods strong {
  display: block;
  margin: 10px 0;
  color: #152033;
  font-size: 22px;
}

.reconcile-ring {
  min-height: 260px;
  display: grid;
  place-items: center;
  align-content: center;
  border-radius: 14px;
  background:
    radial-gradient(circle, rgba(47, 185, 143, 0.16) 0 42%, transparent 43%),
    linear-gradient(180deg, #f8fbfa, #fff);
  text-align: center;
}

.reconcile-ring strong {
  color: #1f8d73;
  font-size: 54px;
}

.reconcile-ring span {
  color: #152033;
  font-weight: 700;
}

.reconcile-ring p {
  max-width: 230px;
  color: #6d7b88;
}

.payment-alerts {
  display: grid;
  gap: 12px;
}

.payment-alerts p {
  margin: 0;
  line-height: 1.7;
}

.principle-box {
  min-height: 240px;
  display: grid;
  align-content: center;
  text-align: center;
}

.principle-box strong {
  color: #152033;
  font-size: 38px;
}

.principle-box span {
  display: block;
  margin: 8px 0 14px;
  font-weight: 700;
}

@media (max-width: 1320px) {
  .payment-metrics,
  .payment-layout,
  .pay-methods {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}



.writeoff-page {
  display: grid;
  gap: 18px;
}

.writeoff-hero {
  min-height: 220px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 34px;
  border-radius: 14px;
  color: #fff;
  background:
    radial-gradient(circle at 78% 18%, rgba(255, 255, 255, 0.23), transparent 26%),
    linear-gradient(135deg, #162532 0%, #236d5d 46%, #6d8fe8 100%);
  box-shadow: 0 28px 70px rgba(20, 35, 50, 0.2);
}

.writeoff-hero h1 {
  margin: 0;
  font-size: 36px;
}

.writeoff-hero p:not(.eyebrow) {
  max-width: 820px;
  margin: 14px 0 0;
  color: rgba(255, 255, 255, 0.78);
  font-size: 16px;
  line-height: 1.8;
}

.writeoff-total {
  min-width: 230px;
  padding: 26px;
  border: 1px solid rgba(255, 255, 255, 0.22);
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.13);
  text-align: center;
}

.writeoff-total span,
.writeoff-total small {
  color: rgba(255, 255, 255, 0.78);
}

.writeoff-total strong {
  display: block;
  margin: 10px 0;
  font-size: 34px;
}

.writeoff-metrics {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.writeoff-metrics article,
.writeoff-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.96);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.writeoff-metrics article {
  position: relative;
  overflow: hidden;
  padding: 22px;
}

.writeoff-metrics article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.writeoff-metrics span,
.writeoff-metrics small {
  color: #6d7b88;
}

.writeoff-metrics strong {
  display: block;
  margin: 10px 0 6px;
  color: #152033;
  font-size: 26px;
}

.writeoff-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.writeoff-card {
  padding: 20px;
}

.writeoff-flow {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 12px;
}

.writeoff-flow div,
.writeoff-alerts p,
.trigger-list div,
.lock-board {
  padding: 16px;
  border-radius: 12px;
  background: #f7faf9;
}

.writeoff-flow strong,
.trigger-list strong,
.lock-board strong {
  display: block;
  color: #152033;
  font-size: 28px;
}

.writeoff-flow span,
.writeoff-flow small,
.writeoff-alerts p,
.trigger-list span,
.trigger-list small,
.lock-board span,
.lock-board p {
  color: #6d7b88;
}

.writeoff-flow .risk {
  background: #fff1f1;
}

.writeoff-flow .waiting {
  background: #fff8ed;
}

.writeoff-flow .active {
  background: #eef6ff;
}

.lock-board {
  min-height: 260px;
  display: grid;
  place-items: center;
  align-content: center;
  text-align: center;
  background:
    radial-gradient(circle, rgba(47, 185, 143, 0.16) 0 42%, transparent 43%),
    linear-gradient(180deg, #f8fbfa, #fff);
}

.lock-board strong {
  color: #1f8d73;
  font-size: 54px;
}

.lock-board p {
  max-width: 230px;
}

.writeoff-alerts,
.trigger-list {
  display: grid;
  gap: 12px;
}

.writeoff-alerts p {
  margin: 0;
  line-height: 1.7;
}

.trigger-list {
  grid-template-columns: repeat(2, minmax(0, 1fr));
}

.trigger-list strong {
  font-size: 24px;
}

@media (max-width: 1320px) {
  .writeoff-metrics,
  .writeoff-layout,
  .writeoff-flow {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}



.risk-page {
  display: grid;
  gap: 18px;
}

.risk-hero {
  min-height: 220px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 34px;
  border-radius: 14px;
  color: #fff;
  background:
    radial-gradient(circle at 78% 18%, rgba(255, 255, 255, 0.22), transparent 26%),
    linear-gradient(135deg, #231b2f 0%, #7c3344 44%, #d66a4f 100%);
  box-shadow: 0 28px 70px rgba(65, 28, 42, 0.22);
}

.risk-hero h1 {
  margin: 0;
  font-size: 36px;
}

.risk-hero p:not(.eyebrow) {
  max-width: 820px;
  margin: 14px 0 0;
  color: rgba(255, 255, 255, 0.78);
  font-size: 16px;
  line-height: 1.8;
}

.risk-total {
  min-width: 210px;
  padding: 26px;
  border: 1px solid rgba(255, 255, 255, 0.22);
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.13);
  text-align: center;
}

.risk-total span,
.risk-total small {
  color: rgba(255, 255, 255, 0.78);
}

.risk-total strong {
  display: block;
  margin: 10px 0;
  font-size: 48px;
}

.risk-metrics {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.risk-metrics article,
.risk-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.96);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.risk-metrics article {
  position: relative;
  overflow: hidden;
  padding: 22px;
}

.risk-metrics article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.risk-metrics span,
.risk-metrics small {
  color: #6d7b88;
}

.risk-metrics strong {
  display: block;
  margin: 10px 0 6px;
  color: #152033;
  font-size: 26px;
}

.risk-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.risk-card {
  padding: 20px;
}

.risk-levels {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;
}

.risk-levels div,
.restriction-list p,
.risk-steps div {
  padding: 16px;
  border-radius: 12px;
  background: #f7faf9;
}

.risk-levels strong,
.risk-steps strong {
  display: block;
  color: #152033;
  font-size: 30px;
}

.risk-levels span,
.risk-levels small,
.risk-steps span,
.risk-steps small,
.restriction-list p {
  color: #6d7b88;
}

.risk-levels .urgent { background: #fff0f0; }
.risk-levels .high { background: #fff5e8; }
.risk-levels .middle { background: #eef6ff; }
.risk-levels .low { background: #effaf4; }

.source-bars,
.restriction-list {
  display: grid;
  gap: 12px;
}

.source-bars > div {
  display: grid;
  grid-template-columns: 88px minmax(0, 1fr) 36px;
  align-items: center;
  gap: 10px;
}

.source-bars span,
.source-bars strong {
  color: #51626f;
}

.source-bars div div {
  height: 12px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf1f0;
}

.source-bars i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #df6a55, #f0a84b);
}

.restriction-list p {
  margin: 0;
  line-height: 1.7;
}

.risk-command {
  background:
    linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(255, 249, 247, 0.96)),
    radial-gradient(circle at 92% 18%, rgba(230, 90, 90, 0.12), transparent 28%);
}

.risk-command .card-head {
  padding-bottom: 14px;
  border-bottom: 1px solid #f0e7e3;
}

.risk-steps {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 12px;
}

.risk-steps div {
  min-height: 118px;
  border: 1px solid #f0e7e3;
  background: rgba(255, 255, 255, 0.72);
}

@media (max-width: 1320px) {
  .risk-metrics,
  .risk-layout,
  .risk-steps {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }
}

.funnel-page {
  display: grid;
  gap: 18px;
}

.funnel-hero {
  min-height: 220px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 34px;
  border-radius: 14px;
  color: #fff;
  background:
    radial-gradient(circle at 78% 18%, rgba(255, 255, 255, 0.24), transparent 26%),
    linear-gradient(135deg, #132833 0%, #1d7f72 48%, #39a7d7 100%);
  box-shadow: 0 28px 70px rgba(20, 35, 50, 0.2);
}

.funnel-hero h1 {
  margin: 0;
  font-size: 36px;
}

.funnel-hero p:not(.eyebrow) {
  max-width: 820px;
  margin: 14px 0 0;
  color: rgba(255, 255, 255, 0.78);
  font-size: 16px;
  line-height: 1.8;
}

.funnel-total {
  min-width: 240px;
  padding: 26px;
  border: 1px solid rgba(255, 255, 255, 0.22);
  border-radius: 20px;
  background: rgba(255, 255, 255, 0.13);
  text-align: center;
}

.funnel-total span,
.funnel-total small {
  color: rgba(255, 255, 255, 0.78);
}

.funnel-total strong {
  display: block;
  margin: 10px 0;
  font-size: 40px;
}

.funnel-metrics {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.funnel-metrics article,
.funnel-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.96);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.funnel-metrics article {
  position: relative;
  overflow: hidden;
  padding: 22px;
}

.funnel-metrics article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.funnel-metrics span,
.funnel-metrics small {
  color: #6d7b88;
}

.funnel-metrics strong {
  display: block;
  margin: 10px 0 6px;
  color: #152033;
  font-size: 26px;
}

.funnel-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.funnel-card {
  padding: 20px;
}

.funnel-visual {
  display: grid;
  gap: 13px;
}

.funnel-step {
  display: grid;
  grid-template-columns: 128px minmax(0, 1fr) 120px;
  align-items: center;
  gap: 14px;
}

.funnel-step > span,
.funnel-step small {
  color: #51626f;
}

.funnel-step div {
  position: relative;
  height: 34px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf3f1;
}

.funnel-step i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #2fb98f, #4b8fd8);
}

.funnel-step b {
  position: absolute;
  inset: 0;
  display: grid;
  place-items: center;
  color: #152033;
}

.loss-panel {
  min-height: 260px;
  display: grid;
  place-items: center;
  align-content: center;
  padding: 20px;
  border-radius: 14px;
  background:
    radial-gradient(circle, rgba(240, 154, 42, 0.16) 0 42%, transparent 43%),
    linear-gradient(180deg, #fffaf3, #fff);
  text-align: center;
}

.loss-panel strong {
  color: #d47b1f;
  font-size: 54px;
}

.loss-panel span {
  color: #152033;
  font-weight: 700;
}

.loss-panel p {
  max-width: 260px;
  color: #6d7b88;
}

.channel-bars,
.funnel-actions {
  display: grid;
  gap: 12px;
}

.channel-bars > div {
  display: grid;
  grid-template-columns: 100px minmax(0, 1fr) 46px;
  gap: 10px;
  align-items: center;
}

.channel-bars span,
.channel-bars strong {
  color: #51626f;
}

.channel-bars div div {
  height: 12px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf3f1;
}

.channel-bars i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #2fb98f, #4b8fd8);
}

.funnel-actions p {
  margin: 0;
  padding: 14px;
  border-radius: 10px;
  color: #51626f;
  line-height: 1.7;
  background: #f7faf9;
}

.funnel-review {
  background:
    linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(247, 251, 250, 0.96)),
    radial-gradient(circle at 92% 18%, rgba(47, 185, 143, 0.14), transparent 28%);
}

.funnel-review .card-head {
  padding-bottom: 14px;
  border-bottom: 1px solid #edf1f0;
}

.review-grid {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.review-grid div {
  min-height: 118px;
  padding: 16px;
  border: 1px solid #e6eeeb;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.72);
}

.review-grid strong,
.review-grid span,
.review-grid small {
  display: block;
}

.review-grid strong {
  color: #152033;
  font-size: 26px;
}

.review-grid span,
.review-grid small {
  color: #6d7b88;
}

.trend-page {
  display: grid;
  gap: 18px;
}

.trend-hero {
  display: flex;
  justify-content: space-between;
  gap: 24px;
  min-height: 220px;
  padding: 30px;
  overflow: hidden;
  border-radius: 18px;
  border: 1px solid rgba(218, 232, 228, 0.9);
  background:
    radial-gradient(circle at 82% 16%, rgba(47, 185, 143, 0.18), transparent 30%),
    linear-gradient(135deg, #f6fcfa 0%, #eef7fb 54%, #fff 100%);
  box-shadow: 0 22px 60px rgba(28, 55, 50, 0.08);
}

.trend-hero h1 {
  margin: 8px 0 12px;
  color: #132521;
  font-size: 34px;
}

.trend-hero p {
  max-width: 720px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.trend-total {
  width: 210px;
  min-width: 210px;
  align-self: stretch;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 8px;
  border-radius: 18px;
  background: rgba(255, 255, 255, 0.72);
  box-shadow: inset 0 0 0 1px rgba(226, 236, 233, 0.9);
}

.trend-total span,
.trend-total small {
  color: #6d7b88;
}

.trend-total strong {
  color: #0f766e;
  font-size: 42px;
}

.trend-metrics {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.trend-metrics article,
.trend-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.trend-metrics article {
  position: relative;
  overflow: hidden;
  padding: 20px;
}

.trend-metrics article::before {
  content: '';
  position: absolute;
  inset: 0 auto 0 0;
  width: 4px;
  background: currentColor;
}

.trend-metrics span,
.trend-metrics small {
  color: #6d7b88;
}

.trend-metrics strong {
  display: block;
  margin: 10px 0 6px;
  color: #152033;
  font-size: 25px;
}

.trend-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.trend-card {
  padding: 20px;
}

.dual-chart {
  height: 260px;
  display: grid;
  grid-template-columns: repeat(14, minmax(0, 1fr));
  align-items: end;
  gap: 12px;
  margin-top: 18px;
  padding: 18px 16px 10px;
  border-radius: 16px;
  background:
    linear-gradient(180deg, rgba(237, 245, 242, 0.7) 1px, transparent 1px) 0 0 / 100% 52px,
    #f8fbfa;
}

.dual-bar {
  height: 218px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  align-items: end;
  gap: 4px;
  position: relative;
  padding-bottom: 24px;
}

.dual-bar .bar {
  min-height: 18px;
  border-radius: 8px 8px 3px 3px;
}

.dual-bar .payment {
  background: linear-gradient(180deg, #2fb98f, #8fe0c8);
}

.dual-bar .writeoff {
  background: linear-gradient(180deg, #3f8fd8, #9cc9f4);
}

.dual-bar span {
  position: absolute;
  left: 50%;
  bottom: 0;
  transform: translateX(-50%);
  color: #7a8792;
  font-size: 12px;
  white-space: nowrap;
}

.legend-row {
  display: flex;
  flex-wrap: wrap;
  gap: 18px;
  margin-top: 14px;
  color: #5d6d78;
}

.legend-row i {
  display: inline-block;
  width: 9px;
  height: 9px;
  margin-right: 6px;
  border-radius: 50%;
}

.payment-dot {
  background: #2fb98f;
}

.writeoff-dot {
  background: #3f8fd8;
}

.balance-dot {
  background: #f0a23a;
}

.balance-gauge {
  min-height: 252px;
  display: grid;
  place-items: center;
  align-content: center;
  gap: 10px;
  padding: 24px;
  border-radius: 18px;
  background:
    radial-gradient(circle, rgba(240, 162, 58, 0.15) 0 45%, transparent 46%),
    linear-gradient(180deg, #fffaf2, #fff);
  text-align: center;
}

.balance-gauge strong {
  color: #122036;
  font-size: 36px;
}

.balance-gauge span {
  color: #d47b1f;
  font-weight: 700;
}

.balance-gauge p {
  max-width: 300px;
  margin: 0;
  color: #6d7b88;
  line-height: 1.7;
}

.store-trends,
.trend-insights {
  display: grid;
  gap: 14px;
}

.store-trends > div {
  padding: 14px;
  border-radius: 12px;
  background: #f7faf9;
}

.store-trends strong,
.store-trends span {
  display: block;
}

.store-trends strong {
  color: #152033;
}

.store-trends span {
  margin: 7px 0 10px;
  color: #6d7b88;
}

.trend-insights p {
  margin: 0;
  padding: 15px 16px;
  border-radius: 12px;
  color: #51626f;
  line-height: 1.75;
  background: #f7faf9;
}

.trend-review {
  background:
    linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(247, 251, 250, 0.96)),
    radial-gradient(circle at 96% 12%, rgba(75, 143, 216, 0.13), transparent 28%);
}

.trend-review .card-head {
  padding-bottom: 14px;
  border-bottom: 1px solid #edf1f0;
}

.trend-actions {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.trend-actions div {
  min-height: 112px;
  padding: 16px;
  border: 1px solid #e6eeeb;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.74);
}

.trend-actions strong,
.trend-actions span,
.trend-actions small {
  display: block;
}

.trend-actions strong {
  color: #152033;
  font-size: 26px;
}

.trend-actions span,
.trend-actions small {
  color: #6d7b88;
}

.employee-page {
  display: grid;
  gap: 18px;
}

.employee-hero {
  display: flex;
  justify-content: space-between;
  gap: 24px;
  min-height: 224px;
  padding: 32px;
  border-radius: 18px;
  border: 1px solid rgba(218, 232, 228, 0.9);
  background:
    radial-gradient(circle at 84% 18%, rgba(47, 185, 143, 0.2), transparent 30%),
    radial-gradient(circle at 10% 92%, rgba(75, 143, 216, 0.14), transparent 28%),
    linear-gradient(135deg, #f7fcfb 0%, #eef8f5 56%, #fff 100%);
  box-shadow: 0 22px 60px rgba(28, 55, 50, 0.08);
}

.employee-hero h1 {
  margin: 8px 0 12px;
  color: #132521;
  font-size: 34px;
}

.employee-hero p {
  max-width: 760px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.champion-card {
  width: 260px;
  min-width: 260px;
  display: grid;
  align-content: center;
  gap: 9px;
  padding: 24px;
  border-radius: 20px;
  color: #fff;
  background:
    radial-gradient(circle at 86% 20%, rgba(255, 255, 255, 0.28), transparent 28%),
    linear-gradient(135deg, #0f766e, #2fb98f);
  box-shadow: 0 18px 42px rgba(22, 133, 113, 0.24);
}

.champion-card strong {
  font-size: 34px;
}

.champion-card small {
  line-height: 1.6;
  opacity: 0.86;
}

.employee-metrics {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.employee-metrics article,
.employee-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.employee-metrics article {
  position: relative;
  overflow: hidden;
  padding: 20px;
}

.employee-metrics article::after {
  content: '';
  position: absolute;
  right: -24px;
  top: -24px;
  width: 78px;
  height: 78px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.employee-metrics span,
.employee-metrics small {
  color: #6d7b88;
}

.employee-metrics strong {
  display: block;
  margin: 10px 0 6px;
  color: #152033;
  font-size: 25px;
}

.employee-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.employee-card {
  padding: 20px;
}

.podium-list {
  min-height: 280px;
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  align-items: end;
  gap: 14px;
}

.podium-list article {
  position: relative;
  display: grid;
  gap: 8px;
  min-height: 216px;
  padding: 20px;
  border-radius: 18px;
  background: linear-gradient(180deg, #f8fbfa, #fff);
  box-shadow: inset 0 0 0 1px #e6eeeb;
}

.podium-list .rank-1 {
  min-height: 252px;
  background:
    radial-gradient(circle at 82% 14%, rgba(47, 185, 143, 0.18), transparent 26%),
    linear-gradient(180deg, #f5fffb, #fff);
}

.podium-list .rank-2 {
  min-height: 226px;
}

.podium-list b {
  width: 34px;
  height: 34px;
  display: grid;
  place-items: center;
  border-radius: 50%;
  color: #fff;
  background: #0f766e;
}

.podium-list strong {
  color: #152033;
  font-size: 24px;
}

.podium-list span,
.podium-list small {
  color: #6d7b88;
  line-height: 1.6;
}

.podium-list em {
  color: #2fb98f;
  font-size: 34px;
  font-style: normal;
  font-weight: 800;
}

.ability-list,
.team-bars,
.commission-list {
  display: grid;
  gap: 13px;
}

.ability-list > div,
.commission-list > div {
  padding: 14px;
  border-radius: 12px;
  background: #f7faf9;
}

.ability-list span,
.team-bars span,
.commission-list span,
.commission-list small {
  color: #6d7b88;
}

.ability-list strong,
.commission-list strong {
  display: block;
  margin: 6px 0 10px;
  color: #152033;
  font-size: 22px;
}

.team-bars > div {
  display: grid;
  gap: 8px;
  padding: 14px;
  border-radius: 12px;
  background: #f7faf9;
}

.team-bars strong {
  color: #152033;
}

.team-bars div div {
  height: 12px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf3f1;
}

.team-bars i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #2fb98f, #4b8fd8);
}

.employee-actions {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.employee-actions div {
  min-height: 112px;
  padding: 16px;
  border: 1px solid #e6eeeb;
  border-radius: 12px;
  background: #f8fbfa;
}

.employee-actions strong,
.employee-actions span,
.employee-actions small {
  display: block;
}

.employee-actions strong {
  color: #152033;
  font-size: 26px;
}

.employee-actions span,
.employee-actions small {
  color: #6d7b88;
}

.hospital-page {
  display: grid;
  gap: 18px;
}

.hospital-hero {
  display: flex;
  justify-content: space-between;
  gap: 24px;
  min-height: 224px;
  padding: 32px;
  border-radius: 18px;
  border: 1px solid rgba(218, 232, 228, 0.9);
  background:
    radial-gradient(circle at 86% 18%, rgba(75, 143, 216, 0.2), transparent 30%),
    radial-gradient(circle at 12% 90%, rgba(47, 185, 143, 0.14), transparent 28%),
    linear-gradient(135deg, #f8fcff 0%, #eef8f5 56%, #fff 100%);
  box-shadow: 0 22px 60px rgba(28, 55, 50, 0.08);
}

.hospital-hero h1 {
  margin: 8px 0 12px;
  color: #132521;
  font-size: 34px;
}

.hospital-hero p {
  max-width: 760px;
  margin: 0;
  color: #5d6d78;
  line-height: 1.8;
}

.hospital-leader {
  width: 290px;
  min-width: 290px;
  display: grid;
  align-content: center;
  gap: 9px;
  padding: 24px;
  border-radius: 20px;
  color: #fff;
  background:
    radial-gradient(circle at 86% 20%, rgba(255, 255, 255, 0.28), transparent 28%),
    linear-gradient(135deg, #2563a8, #2fb98f);
  box-shadow: 0 18px 42px rgba(37, 99, 168, 0.22);
}

.hospital-leader strong {
  font-size: 26px;
  line-height: 1.35;
}

.hospital-leader small {
  line-height: 1.6;
  opacity: 0.86;
}

.hospital-metrics {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 14px;
}

.hospital-metrics article,
.hospital-card {
  border: 1px solid rgba(226, 233, 230, 0.9);
  border-radius: 14px;
  background: rgba(255, 255, 255, 0.97);
  box-shadow: 0 18px 48px rgba(31, 45, 43, 0.07);
}

.hospital-metrics article {
  position: relative;
  overflow: hidden;
  padding: 20px;
}

.hospital-metrics article::after {
  content: '';
  position: absolute;
  right: -28px;
  top: -28px;
  width: 86px;
  height: 86px;
  border-radius: 50%;
  background: currentColor;
  opacity: 0.12;
}

.hospital-metrics span,
.hospital-metrics small {
  color: #6d7b88;
}

.hospital-metrics strong {
  display: block;
  margin: 10px 0 6px;
  color: #152033;
  font-size: 25px;
}

.hospital-layout {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 16px;
}

.hospital-card {
  padding: 20px;
}

.quality-list,
.dept-bars,
.settlement-risk-list {
  display: grid;
  gap: 13px;
}

.quality-list > div,
.dept-bars > div {
  padding: 14px;
  border-radius: 12px;
  background: #f7faf9;
}

.quality-list strong,
.quality-list span,
.dept-bars strong,
.dept-bars span {
  display: block;
}

.quality-list strong,
.dept-bars strong {
  color: #152033;
}

.quality-list span,
.dept-bars span {
  margin: 7px 0 10px;
  color: #6d7b88;
}

.dept-bars div div {
  height: 12px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf3f1;
}

.dept-bars i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #4b8fd8, #2fb98f);
}

.station-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px;
}

.station-grid div {
  min-height: 110px;
  padding: 16px;
  border-radius: 12px;
  background: #f7faf9;
}

.station-grid strong,
.station-grid span,
.station-grid small {
  display: block;
}

.station-grid strong {
  color: #152033;
  font-size: 25px;
}

.station-grid span,
.station-grid small {
  color: #6d7b88;
}

.settlement-risk-list p {
  margin: 0;
  padding: 15px 16px;
  border-left: 4px solid #f0a23a;
  border-radius: 12px;
  color: #51626f;
  line-height: 1.75;
  background: #fffaf2;
}

.hospital-funnel {
  display: grid;
  gap: 13px;
}

.hospital-funnel > div {
  display: grid;
  grid-template-columns: 112px minmax(0, 1fr) 88px;
  gap: 12px;
  align-items: center;
}

.hospital-funnel span,
.hospital-funnel small {
  color: #51626f;
}

.hospital-funnel div div {
  position: relative;
  height: 34px;
  overflow: hidden;
  border-radius: 999px;
  background: #edf3f1;
}

.hospital-funnel i {
  display: block;
  height: 100%;
  border-radius: inherit;
  background: linear-gradient(90deg, #2fb98f, #4b8fd8);
}

.hospital-funnel b {
  position: absolute;
  inset: 0;
  display: grid;
  place-items: center;
  color: #152033;
}

.hospital-review {
  background:
    linear-gradient(135deg, rgba(255, 255, 255, 0.98), rgba(247, 251, 250, 0.96)),
    radial-gradient(circle at 96% 12%, rgba(47, 185, 143, 0.14), transparent 28%);
}

.hospital-review .card-head {
  padding-bottom: 14px;
  border-bottom: 1px solid #edf1f0;
}

.hospital-actions {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 12px;
}

.hospital-actions div {
  min-height: 112px;
  padding: 16px;
  border: 1px solid #e6eeeb;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.74);
}

.hospital-actions strong,
.hospital-actions span,
.hospital-actions small {
  display: block;
}

.hospital-actions strong {
  color: #152033;
  font-size: 26px;
}

.hospital-actions span,
.hospital-actions small {
  color: #6d7b88;
}

@media (max-width: 1320px) {
  .funnel-metrics,
  .funnel-layout,
  .review-grid,
  .trend-metrics,
  .trend-layout,
  .trend-actions,
  .employee-metrics,
  .employee-layout,
  .employee-actions,
  .hospital-metrics,
  .hospital-layout,
  .hospital-actions {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .podium-list {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 900px) {
  .trend-hero,
  .employee-hero,
  .hospital-hero {
    flex-direction: column;
  }

  .trend-total,
  .champion-card,
  .hospital-leader {
    width: 100%;
  }

  .trend-metrics,
  .trend-layout,
  .trend-actions,
  .employee-metrics,
  .employee-layout,
  .employee-actions,
  .hospital-metrics,
  .hospital-layout,
  .hospital-actions,
  .station-grid {
    grid-template-columns: 1fr;
  }

  .hospital-funnel > div {
    grid-template-columns: 1fr;
  }

  .dual-chart {
    overflow-x: auto;
    grid-template-columns: repeat(14, 44px);
  }
}

</style>
