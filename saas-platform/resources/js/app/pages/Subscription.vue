<template>
  <AppShell>
    <div class="page-head">
      <div>
        <h1>اشتراک و پلن‌ها</h1>
        <p class="subtitle">وضعیت پلن فعال رستوران و انتخاب پلن جدید</p>
      </div>
    </div>

    <div v-if="feedback" class="alert-success">{{ feedback }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <div v-if="loading" class="empty-box">در حال بارگذاری...</div>

    <template v-else>
      <div v-if="subscription" class="panel current-sub">
        <h3>اشتراک فعلی: {{ currentPlan?.name || subscription.plan_id }}</h3>
        <p>وضعیت: <strong>{{ translateStatus(subscription.status) }}</strong> | انقضا: <strong>{{ formatDateFa(subscription.expires_at) }}</strong></p>
      </div>

      <div class="plans-grid">
        <article v-for="plan in plans" :key="plan.id" class="plan-card">
          <h3>{{ plan.name }}</h3>
          <p class="desc">{{ plan.description }}</p>
          <div class="price">{{ formatMoney(plan.price_monthly) }} <span>/ ماه</span></div>
          <div class="limits" v-if="parsedLimits(plan.limits)">
            <span>حداکثر محصول: {{ parsedLimits(plan.limits).products === -1 ? 'نامحدود' : parsedLimits(plan.limits).products }}</span>
            <span>حداکثر دسته‌بندی: {{ parsedLimits(plan.limits).categories === -1 ? 'نامحدود' : parsedLimits(plan.limits).categories }}</span>
          </div>
          <button type="button" class="btn-primary" @click="selectPlan(plan)" :disabled="selecting === plan.id">
            {{ selecting === plan.id ? 'در حال ثبت...' : 'انتخاب پلن' }}
          </button>
        </article>
      </div>
    </template>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AppShell from '../components/AppShell.vue'
import { useApi } from '../composables/useApi'
import { formatMoney, formatDateFa, translateStatus } from '../utils/format'

const { get, post, extractErrorMessage } = useApi()
const plans = ref<any[]>([])
const subscription = ref<any>(null)
const currentPlan = ref<any>(null)
const loading = ref(true)
const selecting = ref<number | null>(null)
const error = ref('')
const feedback = ref('')

function parsedLimits(raw: any) {
  if (!raw) return null
  if (typeof raw === 'object') return raw
  try { return JSON.parse(raw) } catch { return null }
}

async function load() {
  loading.value = true
  try {
    const [plansRes, dashRes] = await Promise.all([get('/plans'), get('/dashboard')])
    if (plansRes?.success) plans.value = plansRes.data?.plans || []
    if (dashRes?.success) {
      subscription.value = dashRes.data?.subscription || null
      currentPlan.value = dashRes.data?.plan || null
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function selectPlan(plan: any) {
  selecting.value = plan.id
  error.value = ''
  feedback.value = ''
  try {
    const res = await post('/onboarding/plan', { plan_id: plan.id, billing_cycle: 'monthly' })
    if (res?.success) {
      feedback.value = `پلن «${plan.name}» با موفقیت انتخاب شد.`
      await load()
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    selecting.value = null
  }
}

onMounted(load)
</script>

<style scoped lang="scss">
.page-head { margin-bottom: 18px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.alert-success { background: #ecfdf5; color: #065f46; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.alert-error { background: #fff1f2; color: #be123c; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.current-sub { background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 14px; padding: 18px; margin-bottom: 18px; h3 { color: #312e81; margin-bottom: 4px; } p { font-size: 13px; color: #4338ca; } }
.plans-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
.plan-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; display: flex; flex-direction: column; gap: 10px; h3 { font-size: 17px; } .desc { font-size: 13px; color: #64748b; } .price { font-size: 20px; font-weight: 700; color: #4f46e5; span { font-size: 12px; color: #64748b; } } .limits { display: flex; flex-direction: column; gap: 4px; font-size: 12.5px; color: #475569; } }
.btn-primary { margin-top: auto; background: #4f46e5; color: #fff; border: 0; border-radius: 9px; padding: 10px; font-family: inherit; font-weight: 600; cursor: pointer; }
</style>
