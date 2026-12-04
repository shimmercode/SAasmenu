<template>
  <div class="users-page">
    <div class="page-head">
      <div>
        <h1>مدیریت کاربران و سطوح دسترسی</h1>
        <p class="subtitle">بررسی نقش‌های حساب، وضعیت فعالیت و اتصال به رستوران‌ها</p>
      </div>
    </div>

    <div class="toolbar">
      <div class="search-box">
        <Search :size="16" />
        <input v-model="search" type="search" placeholder="جست‌وجو نام، ایمیل یا زیردامنه...">
      </div>
      <select v-model="roleFilter" class="filter-select">
        <option value="all">همه نقش‌ها</option>
        <option value="super-admin">سوپرادمین</option>
        <option value="admin">مدیر</option>
        <option value="customer">صاحب رستوران</option>
        <option value="staff">کارمند</option>
      </select>
    </div>

    <div v-if="toast" :class="['toast', toastType]">{{ toast }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <div class="panel">
      <div v-if="loading" class="empty-box">در حال بارگذاری...</div>
      <div v-else-if="filtered.length === 0" class="empty-box">کاربری یافت نشد.</div>
      <div v-else class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>نام</th>
              <th>ایمیل</th>
              <th>نقش</th>
              <th>مستاجر مرتبط</th>
              <th>آخرین ورود</th>
              <th>وضعیت</th>
              <th>عملیات</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="u in filtered" :key="u.id">
              <td class="cell-title">{{ u.name }}</td>
              <td dir="ltr">{{ u.email }}</td>
              <td><span class="role-badge">{{ translateStatus(u.role) }}</span></td>
              <td>{{ u.restaurant_name || u.subdomain || '—' }}</td>
              <td class="cell-date">{{ formatDateFa(u.last_login_at || u.created_at) }}</td>
              <td>
                <span :class="['status-pill', u.is_active ? 'st-active' : 'st-failed']">
                  {{ u.is_active ? 'فعال' : 'غیرفعال' }}
                </span>
              </td>
              <td>
                <button
                  v-if="u.role !== 'super-admin'"
                  type="button"
                  :class="['btn-sm', u.is_active ? 'danger' : 'ok']"
                  @click="toggleUser(u)"
                >
                  {{ u.is_active ? 'غیرفعال‌سازی' : 'فعال‌سازی' }}
                </button>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { Search } from 'lucide-vue-next'
import { useApi } from '../../app/composables/useApi'
import { formatDateFa, translateStatus } from '../../app/utils/format'

const { get, post, extractErrorMessage } = useApi()
const users = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const toast = ref('')
const toastType = ref<'ok' | 'err'>('ok')
const search = ref('')
const roleFilter = ref('all')

const filtered = computed(() => {
  const q = search.value.trim().toLowerCase()
  return users.value.filter(u => {
    if (roleFilter.value !== 'all' && u.role !== roleFilter.value) return false
    if (q) {
      const hay = `${u.name} ${u.email} ${u.subdomain || ''} ${u.restaurant_name || ''}`.toLowerCase()
      if (!hay.includes(q)) return false
    }
    return true
  })
})

function showToast(msg: string, type: 'ok' | 'err' = 'ok') {
  toast.value = msg
  toastType.value = type
  setTimeout(() => { toast.value = '' }, 3000)
}

async function toggleUser(user: any) {
  try {
    const res = await post(`/admin/users/${user.id}/toggle`)
    if (res?.success) {
      user.is_active = !user.is_active
      showToast('وضعیت حساب کاربر تغییر یافت')
    }
  } catch (e: any) {
    showToast(extractErrorMessage(e), 'err')
  }
}

onMounted(async () => {
  try {
    const res = await get('/admin/users')
    if (res?.success) users.value = res.data?.users || []
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
})
</script>

<style scoped lang="scss">
.page-head { margin-bottom: 20px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.toolbar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; }
.search-box { flex: 1; min-width: 220px; display: flex; align-items: center; gap: 8px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0 12px; color: #64748b; input { width: 100%; border: 0; background: transparent; padding: 9px 0; font-family: inherit; outline: none; } }
.filter-select { border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 8px; padding: 8px 12px; font-family: inherit; font-size: 13px; }
.toast { padding: 11px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13.5px; font-weight: 600; &.ok { background: #ecfdf5; color: #047857; } &.err { background: #fff1f2; color: #be123c; } }
.alert-error { background: #fff1f2; color: #be123c; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; }
.panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden; }
.empty-box { padding: 48px; text-align: center; color: #64748b; }
.table-scroll { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th { background: #f8fafc; padding: 12px 16px; text-align: right; font-size: 12px; color: #64748b; border-bottom: 1px solid #e2e8f0; }
td { padding: 13px 16px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }
.cell-title { font-weight: 600; color: #0f172a; }
.cell-date { font-size: 12px; color: #64748b; white-space: nowrap; }
.role-badge { background: #eef2ff; color: #4338ca; padding: 2px 9px; border-radius: 6px; font-size: 11.5px; font-weight: 600; }
.status-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; &.st-active { background: #ecfdf5; color: #047857; } &.st-failed { background: #fff1f2; color: #be123c; } }
.btn-sm { padding: 6px 10px; border-radius: 7px; border: 1px solid #cbd5e1; background: #fff; cursor: pointer; font-family: inherit; font-size: 12px; font-weight: 600; &.danger { background: #fff1f2; color: #be123c; border-color: #fecdd3; } &.ok { background: #ecfdf5; color: #047857; border-color: #a7f3d0; } }
</style>
