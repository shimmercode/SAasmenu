<template>
  <div class="subs-page">
    <div class="page-head">
      <div>
        <h1>مدیریت اشتراک‌ها</h1>
        <p class="subtitle">وضعیت، دوره و تاریخ انقضای اشتراک‌های ثبت‌شده برای رستوران‌ها</p>
      </div>
    </div>

    <div class="toolbar">
      <div class="search-box">
        <Search :size="16" />
        <input v-model="search" type="search" placeholder="جست‌وجو رستوران، زیردامنه یا نام پلن...">
      </div>
      <select v-model="statusFilter" class="filter-select">
        <option value="all">همه وضعیت‌ها</option>
        <option value="active">فعال</option>
        <option value="pending">در انتظار</option>
        <option value="suspended">تعلیق‌شده</option>
        <option value="expired">منقضی‌شده</option>
        <option value="cancelled">لغوشده</option>
      </select>
    </div>

    <div v-if="toast" :class="['toast', toastType]">{{ toast }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <div class="panel">
      <div v-if="loading" class="empty-box">در حال بارگذاری...</div>
      <div v-else-if="filtered.length === 0" class="empty-box">اشتراکی ثبت نشده است.</div>
      <div v-else class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>شناسه</th>
              <th>رستوران / مستاجر</th>
              <th>پلن</th>
              <th>دوره</th>
              <th>شروع</th>
              <th>انقضا</th>
              <th>وضعیت</th>
              <th>عملیات</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="s in filtered" :key="s.id">
              <td>#{{ s.id }}</td>
              <td>
                <div class="cell-title">{{ s.restaurant_name || 'بدون نام' }}</div>
                <div class="cell-sub" dir="ltr">{{ s.subdomain }}</div>
              </td>
              <td>{{ s.plan_name || ('#' + s.plan_id) }}</td>
              <td>{{ s.billing_cycle === 'yearly' ? 'سالانه' : 'ماهانه' }}</td>
              <td class="cell-date">{{ formatDateFa(s.started_at) }}</td>
              <td class="cell-date">{{ formatDateFa(s.expires_at) }}</td>
              <td><span :class="['status-pill', 'st-' + s.status]">{{ translateStatus(s.status) }}</span></td>
              <td>
                <div class="row-actions">
                  <button v-if="s.status !== 'active'" type="button" class="btn-sm ok" @click="updateStatus(s, 'active')">فعال‌سازی</button>
                  <button v-if="s.status === 'active'" type="button" class="btn-sm danger" @click="updateStatus(s, 'suspended')">تعلیق</button>
                  <button v-if="s.status !== 'cancelled'" type="button" class="btn-sm" @click="updateStatus(s, 'cancelled')">لغو</button>
                </div>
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
const subscriptions = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const toast = ref('')
const toastType = ref<'ok' | 'err'>('ok')
const search = ref('')
const statusFilter = ref('all')

const filtered = computed(() => {
  const q = search.value.trim().toLowerCase()
  return subscriptions.value.filter(s => {
    if (statusFilter.value !== 'all' && s.status !== statusFilter.value) return false
    if (q) {
      const hay = `${s.restaurant_name || ''} ${s.subdomain || ''} ${s.plan_name || ''}`.toLowerCase()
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

async function loadData() {
  loading.value = true
  try {
    const res = await get('/admin/subscriptions')
    if (res?.success) subscriptions.value = res.data?.subscriptions || []
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function updateStatus(sub: any, status: string) {
  try {
    const res = await post(`/admin/subscriptions/${sub.id}/status`, { status })
    if (res?.success) {
      sub.status = status
      if (res.data?.expires_at) sub.expires_at = res.data.expires_at
      showToast('وضعیت اشتراک به‌روزرسانی شد')
    }
  } catch (e: any) {
    showToast(extractErrorMessage(e), 'err')
  }
}

onMounted(loadData)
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
.cell-sub { font-size: 11.5px; color: #64748b; }
.cell-date { font-size: 12px; color: #64748b; white-space: nowrap; }
.status-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; &.st-active { background: #ecfdf5; color: #047857; } &.st-pending { background: #fffbeb; color: #b45309; } &.st-suspended, &.st-expired, &.st-cancelled { background: #fff1f2; color: #be123c; } }
.row-actions { display: flex; gap: 6px; }
.btn-sm { padding: 6px 10px; border-radius: 7px; border: 1px solid #cbd5e1; background: #fff; cursor: pointer; font-family: inherit; font-size: 12px; font-weight: 600; &.danger { background: #fff1f2; color: #be123c; border-color: #fecdd3; } &.ok { background: #ecfdf5; color: #047857; border-color: #a7f3d0; } }
</style>
