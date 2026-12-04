<template>
  <AppShell>
    <div class="page-head">
      <div>
        <h1>مدیریت محصولات منو</h1>
        <p class="subtitle">ثبت آیتم‌های منو با قیمت دقیق، تصویر، دسته‌بندی و وضعیت موجودی</p>
      </div>
      <button type="button" class="btn-primary" @click="openCreate">+ افزودن محصول</button>
    </div>

    <div class="toolbar">
      <input v-model="search" type="search" class="search-input" placeholder="جستجوی محصول...">
      <select v-model="selectedCategory" class="select-input">
        <option value="">همه دسته‌بندی‌ها</option>
        <option v-for="c in categories" :key="c.id" :value="String(c.id)">{{ c.name }}</option>
      </select>
    </div>

    <div v-if="feedback" class="alert-success">{{ feedback }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <div v-if="loading" class="empty-box">در حال بارگذاری...</div>
    <div v-else-if="filtered.length === 0" class="empty-box">
      محصولی یافت نشد. برای افزودن اولین آیتم روی «+ افزودن محصول» کلیک کنید.
    </div>

    <div v-else class="table-card">
      <table>
        <thead>
          <tr>
            <th>تصویر</th>
            <th>نام محصول</th>
            <th>دسته‌بندی</th>
            <th>قیمت دقیق</th>
            <th>موجودی</th>
            <th>وضعیت</th>
            <th>عملیات</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="p in filtered" :key="p.id">
            <td>
              <img v-if="p.image_path" :src="p.image_path" :alt="p.name" class="thumb">
              <div v-else class="thumb-placeholder">بدون عکس</div>
            </td>
            <td>
              <strong>{{ p.name }}</strong>
              <div class="desc-line">{{ p.description || '' }}</div>
            </td>
            <td>{{ categoryName(p.category_id) }}</td>
            <td><strong>{{ formatMoney(p.price) }}</strong></td>
            <td>
              <span :class="['badge', p.is_available ? 'active' : 'warn']">
                {{ p.is_available ? 'موجود' : 'ناموجود' }}
              </span>
            </td>
            <td>
              <span :class="['badge', p.is_visible ? 'active' : 'muted']">
                {{ p.is_visible ? 'نمایش' : 'مخفی' }}
              </span>
            </td>
            <td class="actions-cell">
              <button type="button" class="btn-sm" @click="openEdit(p)">ویرایش</button>
              <button type="button" class="btn-sm danger" @click="removeProduct(p)">حذف</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="showModal" class="modal-backdrop" @click.self="showModal = false">
      <div class="modal-card">
        <h3>{{ editingId ? 'ویرایش محصول' : 'افزودن محصول جدید' }}</h3>
        <form @submit.prevent="saveProduct" class="form-grid">
          <div class="field-row">
            <div class="field">
              <label>نام محصول *</label>
              <input v-model="form.name" required placeholder="مثلاً: چلوکباب کوبیده">
            </div>
            <div class="field">
              <label>دسته‌بندی *</label>
              <select v-model.number="form.category_id" required>
                <option :value="0" disabled>انتخاب دسته‌بندی</option>
                <option v-for="c in categories" :key="c.id" :value="c.id">{{ c.name }}</option>
              </select>
            </div>
          </div>

          <div class="field-row">
            <div class="field">
              <label>قیمت دقیق (تومان) *</label>
              <input v-model.number="form.price" type="number" step="0.01" min="0" required dir="ltr">
            </div>
            <div class="field">
              <label>ترتیب نمایش</label>
              <input v-model.number="form.sort_order" type="number" min="0" dir="ltr">
            </div>
          </div>

          <div class="field">
            <label>توضیحات</label>
            <textarea v-model="form.description" rows="2"></textarea>
          </div>

          <div class="field">
            <label>تصویر محصول (آپلود یا آدرس URL)</label>
            <div class="upload-row">
              <input v-model="form.image_path" placeholder="/uploads/..." dir="ltr">
              <label class="upload-btn">
                {{ uploading ? 'در حال آپلود...' : 'آپلود تصویر' }}
                <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" hidden @change="handleFileUpload">
              </label>
            </div>
            <img v-if="form.image_path" :src="form.image_path" alt="پیش‌نمایش" class="preview-img">
          </div>

          <div class="checks-row">
            <label><input v-model="form.is_available" type="checkbox"> موجود</label>
            <label><input v-model="form.is_visible" type="checkbox"> نمایش در منو</label>
            <label><input v-model="form.is_featured" type="checkbox"> آیتم ویژه</label>
          </div>

          <div class="modal-actions">
            <button type="button" class="btn-outline" @click="showModal = false">انصراف</button>
            <button type="submit" class="btn-primary" :disabled="saving">
              {{ saving ? 'در حال ذخیره...' : 'ذخیره محصول' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import AppShell from '../components/AppShell.vue'
import { useApi } from '../composables/useApi'
import { formatMoney } from '../utils/format'

const { get, post, put, del, upload, extractErrorMessage } = useApi()
const products = ref<any[]>([])
const categories = ref<any[]>([])
const loading = ref(true)
const saving = ref(false)
const uploading = ref(false)
const search = ref('')
const selectedCategory = ref('')
const error = ref('')
const feedback = ref('')
const showModal = ref(false)
const editingId = ref<number | null>(null)
const form = ref({
  category_id: 0,
  name: '',
  description: '',
  price: 0,
  image_path: '',
  sort_order: 0,
  is_available: true,
  is_visible: true,
  is_featured: false,
})

const filtered = computed(() => {
  const q = search.value.trim().toLowerCase()
  return products.value.filter((p) => {
    const matchCat = !selectedCategory.value || String(p.category_id) === selectedCategory.value
    const matchQ = !q || (p.name || '').toLowerCase().includes(q) || (p.description || '').toLowerCase().includes(q)
    return matchCat && matchQ
  })
})

function categoryName(id: number) {
  return categories.value.find((c) => Number(c.id) === Number(id))?.name || '—'
}

async function load() {
  loading.value = true
  error.value = ''
  try {
    const [prodRes, catRes] = await Promise.all([get('/products'), get('/categories')])
    if (prodRes?.success) products.value = prodRes.data?.products || []
    if (catRes?.success) categories.value = catRes.data?.categories || []
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

function openCreate() {
  editingId.value = null
  form.value = {
    category_id: categories.value[0]?.id || 0,
    name: '',
    description: '',
    price: 0,
    image_path: '',
    sort_order: products.value.length,
    is_available: true,
    is_visible: true,
    is_featured: false,
  }
  showModal.value = true
}

function openEdit(p: any) {
  editingId.value = p.id
  form.value = {
    category_id: Number(p.category_id),
    name: p.name || '',
    description: p.description || '',
    price: Number(p.price ?? 0),
    image_path: p.image_path || '',
    sort_order: Number(p.sort_order ?? 0),
    is_available: Boolean(p.is_available),
    is_visible: Boolean(p.is_visible),
    is_featured: Boolean(p.is_featured),
  }
  showModal.value = true
}

async function handleFileUpload(ev: Event) {
  const input = ev.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  uploading.value = true
  error.value = ''
  try {
    const fd = new FormData()
    fd.append('file', file)
    const res = await upload('/media/upload', fd)
    const uploadedUrl = res?.data?.file?.url || res?.data?.url
    if (res?.success && uploadedUrl) {
      form.value.image_path = uploadedUrl
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e, 'آپلود تصویر ناموفق بود')
  } finally {
    uploading.value = false
    input.value = ''
  }
}

async function saveProduct() {
  saving.value = true
  error.value = ''
  feedback.value = ''
  try {
    const payload = {
      ...form.value,
      is_available: form.value.is_available ? 1 : 0,
      is_visible: form.value.is_visible ? 1 : 0,
      is_featured: form.value.is_featured ? 1 : 0,
    }
    if (editingId.value) {
      await put(`/products/${editingId.value}`, payload)
      feedback.value = 'محصول با موفقیت ویرایش شد.'
    } else {
      await post('/products', payload)
      feedback.value = 'محصول جدید ثبت شد.'
    }
    showModal.value = false
    await load()
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    saving.value = false
  }
}

async function removeProduct(p: any) {
  if (!window.confirm(`محصول «${p.name}» حذف شود؟`)) return
  try {
    await del(`/products/${p.id}`)
    feedback.value = 'محصول حذف شد.'
    await load()
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  }
}

onMounted(load)
</script>

<style scoped lang="scss">
.page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.toolbar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; }
.search-input { flex: 1; min-width: 220px; padding: 9px 13px; border: 1px solid #cbd5e1; border-radius: 9px; font-family: inherit; }
.select-input { padding: 9px 13px; border: 1px solid #cbd5e1; border-radius: 9px; background: #fff; font-family: inherit; }
.btn-primary { background: #4f46e5; color: #fff; border: 0; border-radius: 9px; padding: 9px 18px; font-family: inherit; font-weight: 600; cursor: pointer; }
.btn-outline { background: #fff; color: #334155; border: 1px solid #cbd5e1; border-radius: 9px; padding: 8px 16px; font-family: inherit; cursor: pointer; }
.btn-sm { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 7px; font-size: 12px; cursor: pointer; font-family: inherit; &.danger { background: #fff1f2; border-color: #fecdd3; color: #be123c; } }
.alert-success { background: #ecfdf5; color: #065f46; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.alert-error { background: #fff1f2; color: #be123c; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 720px; }
th, td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; text-align: right; font-size: 13px; vertical-align: middle; }
th { background: #f8fafc; color: #475569; }
.thumb { width: 48px; height: 48px; border-radius: 8px; object-fit: cover; border: 1px solid #e2e8f0; }
.thumb-placeholder { width: 48px; height: 48px; border-radius: 8px; background: #f1f5f9; color: #94a3b8; font-size: 10px; display: flex; align-items: center; justify-content: center; text-align: center; }
.desc-line { font-size: 11.5px; color: #64748b; max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.actions-cell { display: flex; gap: 6px; }
.badge { padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; &.active { background: #dcfce7; color: #166534; } &.warn { background: #fef3c7; color: #92400e; } &.muted { background: #f1f5f9; color: #475569; } }
.modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,0.55); display: flex; align-items: center; justify-content: center; padding: 16px; z-index: 60; }
.modal-card { background: #fff; border-radius: 16px; padding: 24px; max-width: 580px; width: 100%; max-height: 92vh; overflow-y: auto; h3 { margin-bottom: 14px; } }
.form-grid { display: flex; flex-direction: column; gap: 12px; }
.field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; @media (max-width: 600px) { grid-template-columns: 1fr; } }
.field { display: flex; flex-direction: column; gap: 5px; label { font-size: 12.5px; font-weight: 600; } input, select, textarea { padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit; } }
.upload-row { display: flex; gap: 8px; input { flex: 1; } }
.upload-btn { background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; border-radius: 8px; padding: 8px 14px; font-size: 12.5px; font-weight: 600; cursor: pointer; white-space: nowrap; }
.preview-img { width: 96px; height: 72px; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0; margin-top: 6px; }
.checks-row { display: flex; gap: 16px; flex-wrap: wrap; label { display: flex; align-items: center; gap: 6px; font-size: 13px; cursor: pointer; } }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 6px; }
</style>
