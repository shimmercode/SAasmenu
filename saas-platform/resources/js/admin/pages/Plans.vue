<template>
  <div class="plans-page">
    <div class="page-head">
      <div>
        <h1>مدیریت پلن‌های اشتراک</h1>
        <p class="subtitle">تعریف و ویرایش تعرفه‌ها، امکانات و محدودیت‌های واقعی هر پلن</p>
      </div>
      <button type="button" class="btn-primary" @click="openCreate">+ پلن جدید</button>
    </div>

    <div v-if="toast" :class="['toast', toastType]">{{ toast }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <div v-if="loading" class="empty-box">در حال بارگذاری...</div>
    <div v-else-if="plans.length === 0" class="empty-box">هنوز پلنی تعریف نشده است.</div>
    <div v-else class="plans-grid">
      <div v-for="plan in plans" :key="plan.id" class="plan-card">
        <div class="plan-top">
          <div>
            <h3>{{ plan.name }}</h3>
            <span class="slug" dir="ltr">{{ plan.slug }}</span>
          </div>
          <span :class="['status-pill', plan.is_active ? 'st-active' : 'st-suspended']">
            {{ plan.is_active ? 'فعال' : 'غیرفعال' }}
          </span>
        </div>

        <p class="plan-desc">{{ plan.description || 'بدون توضیحات' }}</p>

        <div class="prices">
          <div><span>ماهانه:</span><strong>{{ formatMoney(plan.price_monthly) }}</strong></div>
          <div><span>سالانه:</span><strong>{{ formatMoney(plan.price_yearly) }}</strong></div>
        </div>

        <div class="limits-box">
          <span>دسته: <strong>{{ formatLimit(parseJson(plan.limits)?.categories) }}</strong></span>
          <span>محصول: <strong>{{ formatLimit(parseJson(plan.limits)?.products) }}</strong></span>
          <span>فضا: <strong>{{ formatLimit(parseJson(plan.limits)?.storage_mb, 'MB') }}</strong></span>
        </div>

        <ul class="features">
          <li v-for="(f, idx) in (parseJson(plan.features) || [])" :key="idx">✓ {{ f }}</li>
        </ul>

        <button type="button" class="btn-edit" @click="openEdit(plan)">ویرایش پلن</button>
      </div>
    </div>

    <!-- Create/Edit Modal -->
    <div v-if="showModal" class="modal-backdrop" @click.self="showModal = false">
      <div class="modal-card">
        <div class="modal-head">
          <h2>{{ editingId ? 'ویرایش پلن' : 'ایجاد پلن جدید' }}</h2>
          <button type="button" class="close-icon" @click="showModal = false"><X :size="18" /></button>
        </div>
        <form @submit.prevent="savePlan" class="modal-form">
          <div class="row-2">
            <div class="field">
              <label>نام فارسی پلن *</label>
              <input v-model="form.name" required>
            </div>
            <div class="field">
              <label>شناسه فنی (Slug) *</label>
              <input v-model="form.slug" :disabled="!!editingId" dir="ltr" required>
            </div>
          </div>

          <div class="field">
            <label>توضیحات</label>
            <textarea v-model="form.description" rows="2"></textarea>
          </div>

          <div class="row-2">
            <div class="field">
              <label>قیمت ماهانه (تومان/ریال) *</label>
              <input v-model.number="form.price_monthly" type="number" min="0" step="0.01" required>
            </div>
            <div class="field">
              <label>قیمت سالانه (تومان/ریال) *</label>
              <input v-model.number="form.price_yearly" type="number" min="0" step="0.01" required>
            </div>
          </div>

          <div class="row-3">
            <div class="field">
              <label>حداکثر دسته (-۱ نامحدود)</label>
              <input v-model.number="form.limit_categories" type="number" min="-1">
            </div>
            <div class="field">
              <label>حداکثر محصول (-۱ نامحدود)</label>
              <input v-model.number="form.limit_products" type="number" min="-1">
            </div>
            <div class="field">
              <label>فضای آپلود MB (-۱ نامحدود)</label>
              <input v-model.number="form.limit_storage_mb" type="number" min="-1">
            </div>
          </div>

          <div class="field">
            <label>امکانات (هر خط یک مورد)</label>
            <textarea v-model="form.features_text" rows="3"></textarea>
          </div>

          <div class="checks">
            <label><input type="checkbox" v-model="form.is_active"> پلن فعال باشد</label>
            <label><input type="checkbox" v-model="form.is_popular"> نمایش به‌عنوان پلن محبوب</label>
          </div>

          <div class="modal-actions">
            <button type="button" class="btn-outline" @click="showModal = false">انصراف</button>
            <button type="submit" class="btn-primary" :disabled="saving">{{ saving ? 'در حال ذخیره...' : 'ذخیره پلن' }}</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { X } from 'lucide-vue-next'
import { useApi } from '../../app/composables/useApi'
import { formatMoney, formatFaNumber } from '../../app/utils/format'

const { get, post, put, extractErrorMessage } = useApi()
const plans = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const toast = ref('')
const toastType = ref<'ok' | 'err'>('ok')
const showModal = ref(false)
const editingId = ref<number | null>(null)
const saving = ref(false)

const form = ref({
  name: '',
  slug: '',
  description: '',
  price_monthly: 0,
  price_yearly: 0,
  limit_categories: 3,
  limit_products: 15,
  limit_storage_mb: 100,
  features_text: '',
  is_active: true,
  is_popular: false,
})

function parseJson(val: any) {
  if (!val) return null
  if (typeof val === 'object') return val
  try { return JSON.parse(val) } catch { return null }
}

function formatLimit(v: any, suffix = '') {
  if (v === undefined || v === null) return '—'
  if (Number(v) < 0) return 'نامحدود'
  return formatFaNumber(v) + (suffix ? ` ${suffix}` : '')
}

function showToast(msg: string, type: 'ok' | 'err' = 'ok') {
  toast.value = msg
  toastType.value = type
  setTimeout(() => { toast.value = '' }, 3000)
}

async function loadPlans() {
  loading.value = true
  try {
    const res = await get('/admin/plans')
    if (res?.success) plans.value = res.data?.plans || []
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

function openCreate() {
  editingId.value = null
  form.value = {
    name: '', slug: '', description: '', price_monthly: 0, price_yearly: 0,
    limit_categories: 5, limit_products: 50, limit_storage_mb: 250,
    features_text: '', is_active: true, is_popular: false,
  }
  showModal.value = true
}

function openEdit(plan: any) {
  editingId.value = plan.id
  const lim = parseJson(plan.limits) || {}
  const feat = parseJson(plan.features) || []
  form.value = {
    name: plan.name || '',
    slug: plan.slug || '',
    description: plan.description || '',
    price_monthly: Number(plan.price_monthly || 0),
    price_yearly: Number(plan.price_yearly || 0),
    limit_categories: Number(lim.categories ?? -1),
    limit_products: Number(lim.products ?? -1),
    limit_storage_mb: Number(lim.storage_mb ?? -1),
    features_text: Array.isArray(feat) ? feat.join('\n') : '',
    is_active: Boolean(plan.is_active),
    is_popular: Boolean(plan.is_popular),
  }
  showModal.value = true
}

async function savePlan() {
  saving.value = true
  const payload = {
    name: form.value.name,
    slug: form.value.slug,
    description: form.value.description,
    price_monthly: form.value.price_monthly,
    price_yearly: form.value.price_yearly,
    limits: {
      categories: form.value.limit_categories,
      products: form.value.limit_products,
      storage_mb: form.value.limit_storage_mb,
    },
    features: form.value.features_text.split('\n').map(s => s.trim()).filter(Boolean),
    is_active: form.value.is_active,
    is_popular: form.value.is_popular,
  }
  try {
    const res = editingId.value
      ? await put(`/admin/plans/${editingId.value}`, payload)
      : await post('/admin/plans', payload)
    if (res?.success) {
      showToast(editingId.value ? 'پلن به‌روزرسانی شد' : 'پلن جدید ایجاد شد')
      showModal.value = false
      await loadPlans()
    }
  } catch (e: any) {
    showToast(extractErrorMessage(e), 'err')
  } finally {
    saving.value = false
  }
}

onMounted(loadPlans)
</script>

<style scoped lang="scss">
.page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; margin-bottom: 20px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.btn-primary { padding: 9px 18px; border: 0; border-radius: 9px; background: #4f46e5; color: #fff; font-weight: 600; cursor: pointer; font-family: inherit; }
.toast { padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; &.ok { background: #ecfdf5; color: #047857; } &.err { background: #fff1f2; color: #be123c; } }
.alert-error { background: #fff1f2; color: #be123c; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.plans-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 18px; }
.plan-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 20px; display: flex; flex-direction: column; gap: 12px; }
.plan-top { display: flex; justify-content: space-between; align-items: flex-start; h3 { font-size: 17px; } .slug { font-size: 12px; color: #64748b; } }
.status-pill { padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; &.st-active { background: #ecfdf5; color: #047857; } &.st-suspended { background: #fff1f2; color: #be123c; } }
.plan-desc { font-size: 13px; color: #64748b; }
.prices { background: #f8fafc; border-radius: 10px; padding: 12px; display: flex; flex-direction: column; gap: 6px; font-size: 13px; div { display: flex; justify-content: space-between; } }
.limits-box { display: flex; justify-content: space-between; font-size: 12px; color: #475569; background: #eef2ff; padding: 8px 10px; border-radius: 8px; }
.features { list-style: none; font-size: 12.5px; color: #334155; display: flex; flex-direction: column; gap: 5px; flex: 1; }
.btn-edit { width: 100%; padding: 9px; border: 1px solid #cbd5e1; background: #fff; border-radius: 8px; cursor: pointer; font-family: inherit; font-weight: 600; &:hover { background: #f8fafc; } }
.modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 100; display: flex; align-items: center; justify-content: center; padding: 16px; }
.modal-card { width: 100%; max-width: 600px; background: #fff; border-radius: 14px; overflow: hidden; }
.modal-head { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; h2 { font-size: 16px; } .close-icon { background: #f1f5f9; border: 0; width: 32px; height: 32px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; } }
.modal-form { padding: 20px; display: flex; flex-direction: column; gap: 14px; }
.row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.row-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
.field { display: flex; flex-direction: column; gap: 5px; label { font-size: 12.5px; font-weight: 600; color: #334155; } input, textarea { border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 10px; font-family: inherit; font-size: 13px; } }
.checks { display: flex; gap: 20px; font-size: 13px; label { display: flex; align-items: center; gap: 6px; } }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; }
.btn-outline { padding: 9px 16px; border: 1px solid #cbd5e1; background: #fff; border-radius: 8px; cursor: pointer; font-family: inherit; }
</style>
