<template>
  <AppShell>
    <div class="page-head">
      <div>
        <h1>تنظیمات و انتشار رستوران</h1>
        <p class="subtitle">اطلاعات تماس، ساعت کاری، زیردامنه و انتشار عمومی منو</p>
      </div>
      <div class="head-actions">
        <button type="button" class="btn-outline" @click="togglePublish" :disabled="saving">
          {{ isPublished ? 'تبدیل به پیش‌نویس' : 'انتشار منوی عمومی' }}
        </button>
      </div>
    </div>

    <div v-if="feedback" class="alert-success">{{ feedback }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <div v-if="loading" class="empty-box">در حال بارگذاری...</div>

    <form v-else @submit.prevent="saveRestaurant" class="panel form-grid">
      <div class="field-row">
        <div class="field">
          <label>نام رستوران *</label>
          <input v-model="form.name" required>
        </div>
        <div class="field">
          <label>زیردامنه منو *</label>
          <input v-model="form.subdomain" required dir="ltr" placeholder="my-cafe">
        </div>
      </div>

      <div class="field-row">
        <div class="field">
          <label>تلفن تماس</label>
          <input v-model="form.phone" dir="ltr">
        </div>
        <div class="field">
          <label>ساعت کاری</label>
          <input v-model="form.working_hours" placeholder="هر روز ۱۱ الی ۲۳">
        </div>
      </div>

      <div class="field">
        <label>آدرس رستوران</label>
        <input v-model="form.address">
      </div>

      <div class="field">
        <label>توضیحات کوتاه</label>
        <textarea v-model="form.description" rows="3"></textarea>
      </div>

      <div class="form-footer">
        <button type="submit" class="btn-primary" :disabled="saving">
          {{ saving ? 'در حال ذخیره...' : 'ذخیره اطلاعات رستوران' }}
        </button>
      </div>
    </form>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AppShell from '../components/AppShell.vue'
import { useApi } from '../composables/useApi'

const { get, post, put, extractErrorMessage } = useApi()
const loading = ref(true)
const saving = ref(false)
const isPublished = ref(false)
const error = ref('')
const feedback = ref('')
const originalSubdomain = ref('')
const form = ref({
  name: '',
  subdomain: '',
  phone: '',
  address: '',
  working_hours: '',
  description: '',
})

async function load() {
  loading.value = true
  try {
    const [restRes, dashRes] = await Promise.all([
      get('/restaurant').catch(() => null),
      get('/dashboard'),
    ])
    const rest = restRes?.data || dashRes?.data?.restaurant
    const sub = dashRes?.data?.tenant?.subdomain || ''
    originalSubdomain.value = sub
    if (rest || sub) {
      form.value = {
        name: rest?.name || '',
        subdomain: sub,
        phone: rest?.phone || '',
        address: rest?.address || '',
        working_hours: rest?.working_hours || '',
        description: rest?.description || '',
      }
      isPublished.value = Boolean(rest?.is_published)
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function saveRestaurant() {
  saving.value = true
  error.value = ''
  feedback.value = ''
  try {
    const res = await put('/restaurant', {
      name: form.value.name,
      phone: form.value.phone,
      address: form.value.address,
      working_hours: form.value.working_hours,
      description: form.value.description,
    })
    if (form.value.subdomain && form.value.subdomain !== originalSubdomain.value) {
      await post('/onboarding/subdomain', { subdomain: form.value.subdomain })
      originalSubdomain.value = form.value.subdomain
    }
    if (res?.success) {
      feedback.value = 'اطلاعات رستوران با موفقیت ذخیره شد.'
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    saving.value = false
  }
}

async function togglePublish() {
  saving.value = true
  error.value = ''
  feedback.value = ''
  try {
    const res = await post('/onboarding/publish', {})
    if (res?.success) {
      isPublished.value = true
      feedback.value = 'منوی شما با موفقیت منتشر شد.'
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    saving.value = false
  }
}

onMounted(load)
</script>

<style scoped lang="scss">
.page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.btn-primary { background: #4f46e5; color: #fff; border: 0; border-radius: 9px; padding: 10px 20px; font-family: inherit; font-weight: 600; cursor: pointer; }
.btn-outline { background: #fff; color: #334155; border: 1px solid #cbd5e1; border-radius: 9px; padding: 9px 16px; font-family: inherit; font-weight: 600; cursor: pointer; }
.alert-success { background: #ecfdf5; color: #065f46; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.alert-error { background: #fff1f2; color: #be123c; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 22px; }
.form-grid { display: flex; flex-direction: column; gap: 14px; }
.field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; @media (max-width: 640px) { grid-template-columns: 1fr; } }
.field { display: flex; flex-direction: column; gap: 5px; label { font-size: 12.5px; font-weight: 600; } input, textarea { padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit; } }
.form-footer { display: flex; justify-content: flex-end; }
</style>
