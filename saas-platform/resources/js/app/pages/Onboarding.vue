<template>
  <AppShell>
    <div class="onb-wrap">
      <div class="onb-head">
        <div>
          <h1>راه‌اندازی سریع رستوران و فعال‌سازی قالب</h1>
          <p class="subtitle">تکمیل مراحل زیر اطلاعات شما را مستقیماً در دیتابیس ذخیره و منو را آماده انتشار می‌کند.</p>
        </div>
        <div v-if="pendingThemeObj" class="chosen-theme-pill">
          قالب انتخاب‌شده: <strong>{{ pendingThemeObj.name }}</strong>
        </div>
      </div>

      <div class="steps-bar">
        <div :class="['step-tab', { active: step === 1, done: step > 1 }]">۱. پلن اشتراک</div>
        <div :class="['step-tab', { active: step === 2, done: step > 2 }]">۲. مشخصات رستوران و آدرس</div>
        <div :class="['step-tab', { active: step === 3, done: step > 3 }]">۳. تایید و ذخیره قالب</div>
        <div :class="['step-tab', { active: step === 4 }]">۴. آماده مدیریت منو</div>
      </div>

      <div v-if="feedback" class="alert-success">{{ feedback }}</div>
      <div v-if="error" class="alert-error">{{ error }}</div>
      <div v-if="paymentNotice" class="alert-warn">{{ paymentNotice }}</div>

      <!-- Step 1: Plan Selection -->
      <section v-if="step === 1" class="panel">
        <h2>انتخاب پلن اشتراک</h2>
        <div v-if="loadingData" class="empty-inline">در حال بارگذاری پلن‌ها...</div>
        <div v-else class="plans-grid">
          <article v-for="plan in plans" :key="plan.id" :class="['plan-card', { selected: selectedPlanId === plan.id }]">
            <h3>{{ plan.name }}</h3>
            <p>{{ plan.description }}</p>
            <div class="price">
              {{ Number(plan.price_monthly) === 0 ? 'رایگان' : formatMoney(plan.price_monthly) + ' / ماه' }}
            </div>
            <button type="button" class="btn-primary" :disabled="busy" @click="choosePlan(plan)">
              {{ busy && selectedPlanId === plan.id ? 'در حال ثبت...' : (Number(plan.price_monthly) === 0 ? 'شروع با پلن رایگان' : 'انتخاب و انتقال به درگاه') }}
            </button>
          </article>
        </div>
      </section>

      <!-- Step 2: Restaurant & Subdomain -->
      <section v-if="step === 2" class="panel">
        <h2>اطلاعات رستوران و زیردامنه</h2>
        <form @submit.prevent="saveRestaurantStep" class="form-grid">
          <div class="field-row">
            <div class="field">
              <label>نام رستوران یا کافه *</label>
              <input v-model="restForm.name" required placeholder="مثلاً: کافه رستوران نوبهار">
            </div>
            <div class="field">
              <label>زیردامنه اختصاصی منو *</label>
              <input v-model="restForm.subdomain" required dir="ltr" placeholder="nobahar-cafe">
            </div>
          </div>
          <div class="field-row">
            <div class="field">
              <label>شماره تماس</label>
              <input v-model="restForm.phone" dir="ltr" placeholder="02188776655">
            </div>
            <div class="field">
              <label>آدرس</label>
              <input v-model="restForm.address" placeholder="تهران، خیابان...">
            </div>
          </div>
          <div class="actions-end">
            <button type="submit" class="btn-primary" :disabled="busy">
              {{ busy ? 'در حال ذخیره...' : 'ذخیره و مرحله بعد' }}
            </button>
          </div>
        </form>
      </section>

      <!-- Step 3: Theme Confirmation -->
      <section v-if="step === 3" class="panel">
        <div class="step-head-inline">
          <h2>انتخاب و ذخیره قالب منو</h2>
          <router-link to="/themes" class="link-more">بازگشت به گالری دموها</router-link>
        </div>
        <div class="themes-mini-grid">
          <article
            v-for="t in themes"
            :key="t.slug"
            :class="['theme-mini', { active: selectedThemeSlug === t.slug }]"
            @click="selectedThemeSlug = t.slug"
          >
            <img v-if="t.preview_image" :src="t.preview_image" :alt="t.name">
            <div class="mini-info">
              <strong>{{ t.name }}</strong>
              <span>{{ t.category }}</span>
            </div>
          </article>
        </div>
        <div class="actions-end">
          <button type="button" class="btn-primary" :disabled="busy || !selectedThemeSlug" @click="saveThemeStep">
            {{ busy ? 'در حال ذخیره‌سازی قالب...' : 'ذخیره قالب و ادامه' }}
          </button>
        </div>
      </section>

      <!-- Step 4: Complete -->
      <section v-if="step === 4" class="panel done-panel">
        <h2>راه‌اندازی اولیه تکمیل شد!</h2>
        <p>قالب انتخابی شما ذخیره شد. اکنون می‌توانید محصولات منو را ثبت کنید و منوی عمومی را منتشر نمایید.</p>
        <div class="done-actions">
          <router-link to="/categories" class="btn-primary">۱. افزودن دسته‌بندی‌ها</router-link>
          <router-link to="/products" class="btn-outline">۲. افزودن محصولات منو</router-link>
          <router-link to="/dashboard" class="btn-outline">رفتن به داشبورد</router-link>
        </div>
      </section>
    </div>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import AppShell from '../components/AppShell.vue'
import { useApi } from '../composables/useApi'
import { useAuthStore } from '../stores/auth'
import { formatMoney } from '../utils/format'
import { getPendingTheme, clearPendingTheme } from '../utils/themeIntent'

const route = useRoute()
const auth = useAuthStore()
const { get, post, extractErrorMessage } = useApi()

const step = ref(1)
const plans = ref<any[]>([])
const themes = ref<any[]>([])
const loadingData = ref(true)
const busy = ref(false)
const error = ref('')
const feedback = ref('')
const paymentNotice = ref('')
const selectedPlanId = ref<number | null>(null)
const selectedThemeSlug = ref('')

const restForm = ref({
  name: '',
  subdomain: '',
  phone: '',
  address: '',
})

const pendingThemeObj = computed(() =>
  themes.value.find((t) => t.slug === selectedThemeSlug.value) || null
)

async function choosePlan(plan: any) {
  selectedPlanId.value = plan.id
  busy.value = true
  error.value = ''
  paymentNotice.value = ''
  feedback.value = ''

  try {
    const planRes = await post('/onboarding/plan', { plan_id: plan.id, billing_cycle: 'monthly' })
    if (!planRes?.success) {
      error.value = planRes?.error || 'ثبت پلن ناموفق بود'
      return
    }

    await auth.fetchUser()

    if (!planRes.data?.requires_payment) {
      const payComplete = await post('/onboarding/payment', {})
      if (payComplete?.success) {
        feedback.value = `پلن «${plan.name}» فعال شد.`
        step.value = 2
      }
      return
    }

    // Paid plan -> create real payment intent via PaymentService
    try {
      const payRes = await post('/payment/create', {})
      if (payRes?.success && payRes.data?.payment_url) {
        window.location.href = payRes.data.payment_url
        return
      }
      paymentNotice.value = 'لینک درگاه پرداخت دریافت نشد. در حال حاضر می‌توانید با پلن رایگان راه‌اندازی را ادامه دهید.'
    } catch (payErr: any) {
      paymentNotice.value = `${extractErrorMessage(payErr, 'درگاه پرداخت روی این سرور پیکربندی نشده است.')} — هیچ پرداخت جعلی انجام نشد؛ برای ادامه فوری می‌توانید پلن رایگان را انتخاب کنید.`
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    busy.value = false
  }
}

async function saveRestaurantStep() {
  busy.value = true
  error.value = ''
  feedback.value = ''
  try {
    const rRes = await post('/onboarding/restaurant', {
      name: restForm.value.name,
      phone: restForm.value.phone,
      address: restForm.value.address,
    })
    if (!rRes?.success) {
      error.value = rRes?.error || 'خطا در ثبت رستوران'
      return
    }
    const sRes = await post('/onboarding/subdomain', { subdomain: restForm.value.subdomain })
    if (!sRes?.success) {
      error.value = sRes?.error || 'زیردامنه نامعتبر یا تکراری است'
      return
    }
    feedback.value = 'اطلاعات رستوران و زیردامنه با موفقیت ثبت شد.'
    step.value = 3
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    busy.value = false
  }
}

async function saveThemeStep() {
  if (!selectedThemeSlug.value) return
  busy.value = true
  error.value = ''
  feedback.value = ''
  try {
    const obj = pendingThemeObj.value
    const payload = obj?.id ? { theme_id: obj.id, slug: obj.slug } : { slug: selectedThemeSlug.value }
    const res = await post('/onboarding/theme', payload)
    if (res?.success) {
      clearPendingTheme()
      feedback.value = 'قالب منوی شما با موفقیت ذخیره شد.'
      step.value = 4
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    busy.value = false
  }
}

onMounted(async () => {
  document.title = 'راه‌اندازی رستوران و فعال‌سازی قالب | منوساز دیجیتال'
  selectedThemeSlug.value = getPendingTheme(route.query.theme)

  try {
    const [plansRes, themesRes, dashRes] = await Promise.all([
      get('/plans'),
      get('/themes'),
      get('/dashboard').catch(() => null),
    ])
    if (plansRes?.success) plans.value = plansRes.data?.plans || []
    if (themesRes?.success) {
      themes.value = themesRes.data?.themes || []
      if (!selectedThemeSlug.value && themes.value.length > 0) {
        selectedThemeSlug.value = themes.value[0].slug
      }
    }

    const dash = dashRes?.data
    if (dash?.has_tenant) {
      if (dash.restaurant?.name) restForm.value.name = dash.restaurant.name
      if (dash.tenant?.subdomain && !String(dash.tenant.subdomain).startsWith('pending-')) {
        restForm.value.subdomain = dash.tenant.subdomain
      }
      if (dash.subscription?.status === 'active') {
        step.value = dash.restaurant ? 3 : 2
      }
    }
  } finally {
    loadingData.value = false
  }
})
</script>

<style scoped lang="scss">
.onb-wrap { max-width: 960px; margin: 0 auto; }
.onb-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 14px; flex-wrap: wrap; margin-bottom: 18px; h1 { font-size: 22px; font-weight: 800; } .subtitle { font-size: 13.5px; color: #64748b; } }
.chosen-theme-pill { background: #eef2ff; color: #3730a3; border: 1px solid #c7d2fe; padding: 7px 14px; border-radius: 999px; font-size: 13px; }
.steps-bar { display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px; margin-bottom: 20px; @media (max-width: 720px) { grid-template-columns: 1fr 1fr; } }
.step-tab { background: #e2e8f0; color: #475569; padding: 10px 12px; border-radius: 10px; font-size: 13px; font-weight: 700; text-align: center; &.active { background: #4f46e5; color: #fff; } &.done { background: #dcfce7; color: #166534; } }
.panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 24px; h2 { font-size: 18px; margin-bottom: 16px; } }
.plans-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 16px; }
.plan-card { border: 1.5px solid #e2e8f0; border-radius: 14px; padding: 18px; display: flex; flex-direction: column; gap: 10px; &.selected { border-color: #4f46e5; } p { font-size: 13px; color: #64748b; flex: 1; } .price { font-size: 18px; font-weight: 800; color: #4f46e5; } }
.form-grid { display: flex; flex-direction: column; gap: 14px; }
.field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; @media (max-width: 640px) { grid-template-columns: 1fr; } }
.field { display: flex; flex-direction: column; gap: 6px; label { font-size: 13px; font-weight: 600; } input { padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 9px; font-family: inherit; } }
.step-head-inline { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; .link-more { font-size: 13px; color: #4f46e5; text-decoration: none; font-weight: 600; } }
.themes-mini-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 12px; margin-bottom: 18px; max-height: 430px; overflow-y: auto; padding: 4px; }
.theme-mini { border: 2px solid #e2e8f0; border-radius: 12px; overflow: hidden; cursor: pointer; &.active { border-color: #4f46e5; box-shadow: 0 0 0 3px rgba(79,70,229,0.15); } img { width: 100%; height: 110px; object-fit: cover; } .mini-info { padding: 8px 10px; display: flex; flex-direction: column; strong { font-size: 13px; } span { font-size: 11px; color: #64748b; } } }
.actions-end { display: flex; justify-content: flex-end; }
.done-panel { text-align: center; p { color: #475569; margin: 10px 0 22px; } }
.done-actions { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
.btn-primary { display: inline-block; text-decoration: none; background: #4f46e5; color: #fff; border: 0; border-radius: 10px; padding: 10px 18px; font-family: inherit; font-weight: 700; font-size: 13.5px; cursor: pointer; }
.btn-outline { display: inline-block; text-decoration: none; background: #fff; color: #334155; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 18px; font-weight: 700; font-size: 13.5px; }
.alert-success { background: #ecfdf5; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 14px; font-size: 13.5px; }
.alert-error { background: #fff1f2; color: #be123c; padding: 12px 16px; border-radius: 10px; margin-bottom: 14px; font-size: 13.5px; }
.alert-warn { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; padding: 12px 16px; border-radius: 10px; margin-bottom: 14px; font-size: 13.5px; }
.empty-inline { padding: 24px; text-align: center; color: #64748b; }
</style>
