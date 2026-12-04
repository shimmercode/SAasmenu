<template>
  <AppShell>
    <div class="page-head">
      <div>
        <h1>دسته‌بندی‌های منو</h1>
        <p class="subtitle">ساخت، ویرایش، ترتیب نمایش و کنترل وضعیت دسته‌بندی‌های منوی رستوران</p>
      </div>
      <button type="button" class="btn-primary" @click="openCreate">+ افزودن دسته‌بندی</button>
    </div>

    <div class="toolbar">
      <input v-model="search" type="search" class="search-input" placeholder="جستجو در نام دسته‌بندی...">
    </div>

    <div v-if="feedback" class="alert-success">{{ feedback }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <div v-if="loading" class="empty-box">در حال بارگذاری...</div>
    <div v-else-if="filtered.length === 0" class="empty-box">هیچ دسته‌بندی ثبت نشده است.</div>

    <div v-else class="table-card">
      <table>
        <thead>
          <tr>
            <th>نام دسته</th>
            <th>توضیحات</th>
            <th>ترتیب</th>
            <th>وضعیت نمایش</th>
            <th>عملیات</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="cat in filtered" :key="cat.id">
            <td><strong>{{ cat.name }}</strong></td>
            <td>{{ cat.description || '—' }}</td>
            <td>{{ formatFaNumber(cat.sort_order ?? 0) }}</td>
            <td>
              <span :class="['badge', cat.is_visible ? 'active' : 'muted']">
                {{ cat.is_visible ? 'قابل مشاهده' : 'مخفی' }}
              </span>
            </td>
            <td class="actions-cell">
              <button type="button" class="btn-sm" @click="openEdit(cat)">ویرایش</button>
              <button type="button" class="btn-sm" @click="toggleVisibility(cat)">
                {{ cat.is_visible ? 'مخفی کن' : 'نمایش بده' }}
              </button>
              <button type="button" class="btn-sm danger" @click="removeCategory(cat)">حذف</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="showModal" class="modal-backdrop" @click.self="closeModal">
      <div class="modal-card">
        <h3>{{ editingId ? 'ویرایش دسته‌بندی' : 'افزودن دسته‌بندی جدید' }}</h3>
        <form @submit.prevent="saveCategory" class="form-grid">
          <div class="field">
            <label>نام دسته‌بندی *</label>
            <input v-model="form.name" required placeholder="مثلاً: غذاهای اصلی">
          </div>
          <div class="field">
            <label>توضیحات</label>
            <textarea v-model="form.description" rows="2"></textarea>
          </div>
          <div class="field-row">
            <div class="field">
              <label>ترتیب نمایش</label>
              <input v-model.number="form.sort_order" type="number" min="0">
            </div>
            <label class="checkbox-field">
              <input v-model="form.is_visible" type="checkbox">
              نمایش در منوی عمومی
            </label>
          </div>
          <div class="modal-actions">
            <button type="button" class="btn-outline" @click="closeModal">انصراف</button>
            <button type="submit" class="btn-primary" :disabled="saving">
              {{ saving ? 'در حال ذخیره...' : 'ذخیره' }}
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
import { formatFaNumber } from '../utils/format'

const { get, post, put, del, extractErrorMessage } = useApi()
const categories = ref<any[]>([])
const loading = ref(true)
const saving = ref(false)
const search = ref('')
const error = ref('')
const feedback = ref('')
const showModal = ref(false)
const editingId = ref<number | null>(null)
const form = ref({ name: '', description: '', sort_order: 0, is_visible: true })

const filtered = computed(() => {
  const q = search.value.trim().toLowerCase()
  if (!q) return categories.value
  return categories.value.filter((c) => (c.name || '').toLowerCase().includes(q) || (c.description || '').toLowerCase().includes(q))
})

async function load() {
  loading.value = true
  error.value = ''
  try {
    const res = await get('/categories')
    if (res?.success) categories.value = res.data?.categories || []
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

function openCreate() {
  editingId.value = null
  form.value = { name: '', description: '', sort_order: categories.value.length, is_visible: true }
  showModal.value = true
}

function openEdit(cat: any) {
  editingId.value = cat.id
  form.value = {
    name: cat.name || '',
    description: cat.description || '',
    sort_order: Number(cat.sort_order ?? 0),
    is_visible: Boolean(cat.is_visible),
  }
  showModal.value = true
}

function closeModal() {
  showModal.value = false
}

async function saveCategory() {
  saving.value = true
  error.value = ''
  feedback.value = ''
  try {
    const payload = { ...form.value, is_visible: form.value.is_visible ? 1 : 0 }
    if (editingId.value) {
      await put(`/categories/${editingId.value}`, payload)
      feedback.value = 'دسته‌بندی با موفقیت ویرایش شد.'
    } else {
      await post('/categories', payload)
      feedback.value = 'دسته‌بندی جدید ایجاد شد.'
    }
    showModal.value = false
    await load()
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    saving.value = false
  }
}

async function toggleVisibility(cat: any) {
  try {
    await put(`/categories/${cat.id}`, { is_visible: cat.is_visible ? 0 : 1 })
    await load()
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  }
}

async function removeCategory(cat: any) {
  if (!window.confirm(`دسته‌بندی «${cat.name}» حذف شود؟`)) return
  try {
    await del(`/categories/${cat.id}`)
    feedback.value = 'دسته‌بندی حذف شد.'
    await load()
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  }
}

onMounted(load)
</script>

<style scoped lang="scss">
.page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.toolbar { margin-bottom: 16px; }
.search-input { width: 100%; max-width: 340px; padding: 9px 13px; border: 1px solid #cbd5e1; border-radius: 9px; font-family: inherit; }
.btn-primary { background: #4f46e5; color: #fff; border: 0; border-radius: 9px; padding: 9px 18px; font-family: inherit; font-weight: 600; cursor: pointer; }
.btn-outline { background: #fff; color: #334155; border: 1px solid #cbd5e1; border-radius: 9px; padding: 8px 16px; font-family: inherit; cursor: pointer; }
.btn-sm { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 7px; font-size: 12px; cursor: pointer; font-family: inherit; &.danger { background: #fff1f2; border-color: #fecdd3; color: #be123c; } }
.alert-success { background: #ecfdf5; color: #065f46; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.alert-error { background: #fff1f2; color: #be123c; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; min-width: 640px; }
th, td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; text-align: right; font-size: 13px; }
th { background: #f8fafc; color: #475569; }
.actions-cell { display: flex; gap: 6px; }
.badge { padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; &.active { background: #dcfce7; color: #166534; } &.muted { background: #f1f5f9; color: #475569; } }
.modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,0.55); display: flex; align-items: center; justify-content: center; padding: 16px; z-index: 60; }
.modal-card { background: #fff; border-radius: 16px; padding: 24px; max-width: 480px; width: 100%; h3 { margin-bottom: 14px; } }
.form-grid { display: flex; flex-direction: column; gap: 14px; }
.field { display: flex; flex-direction: column; gap: 5px; flex: 1; label { font-size: 12.5px; font-weight: 600; } input, textarea { padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit; } }
.field-row { display: flex; gap: 14px; align-items: center; }
.checkbox-field { display: flex; align-items: center; gap: 7px; font-size: 13px; cursor: pointer; margin-top: 18px; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; }
</style>
