<template>
  <div class="tenants-page">
    <div class="page-head">
      <div>
        <h1>مدیریت رستوران‌ها و مستاجران</h1>
        <p class="subtitle">فهرست تمام Tenantهای ثبت‌شده به همراه وضعیت دامنه، قالب، اشتراک و آمار منو</p>
      </div>
    </div>

    <div class="toolbar">
      <div class="search-box">
        <Search :size="16" />
        <input v-model="search" type="search" placeholder="جست‌وجو نام رستوران، زیردامنه، ایمیل یا دامنه...">
      </div>
      <select v-model="statusFilter" class="filter-select">
        <option value="all">همه وضعیت‌ها</option>
        <option value="active">فعال</option>
        <option value="pending">در انتظار</option>
        <option value="suspended">تعلیق‌شده</option>
        <option value="expired">منقضی‌شده</option>
      </select>
    </div>

    <div v-if="toast" :class="['toast', toastType]">{{ toast }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <div class="panel">
      <div v-if="loading" class="empty-box">در حال بارگذاری اطلاعات...</div>
      <div v-else-if="filteredTenants.length === 0" class="empty-box">موردی یافت نشد.</div>
      <div v-else class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>شناسه</th>
              <th>رستوران / زیردامنه</th>
              <th>قالب فعال</th>
              <th>پلن و اشتراک</th>
              <th>کاتالوگ</th>
              <th>وضعیت</th>
              <th>عملیات</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="t in filteredTenants" :key="t.id">
              <td>#{{ t.id }}</td>
              <td>
                <div class="cell-title">{{ t.restaurant_name || 'ثبت‌نشده' }}</div>
                <div class="cell-sub" dir="ltr">{{ t.custom_domain || t.subdomain }}</div>
              </td>
              <td>{{ t.theme_name || t.theme_slug || '—' }}</td>
              <td>
                <div class="cell-title">{{ t.plan_name || 'بدون پلن' }}</div>
                <div class="cell-sub">{{ translateStatus(t.subscription_status) }}</div>
              </td>
              <td>{{ formatFaNumber(t.categories_count) }} دسته / {{ formatFaNumber(t.products_count) }} محصول</td>
              <td><span :class="['status-pill', 'st-' + t.status]">{{ translateStatus(t.status) }}</span></td>
              <td>
                <div class="row-actions">
                  <button type="button" class="btn-sm" @click="openDetail(t.id)">جزئیات</button>
                  <button
                    v-if="t.subdomain !== 'platform' && t.status !== 'suspended'"
                    type="button"
                    class="btn-sm danger"
                    @click="confirmAction = { tenant: t, action: 'suspend' }"
                  >تعلیق</button>
                  <button
                    v-else-if="t.subdomain !== 'platform'"
                    type="button"
                    class="btn-sm ok"
                    @click="confirmAction = { tenant: t, action: 'activate' }"
                  >فعال‌سازی</button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Tenant Detail Modal -->
    <div v-if="detail" class="modal-backdrop" @click.self="detail = null">
      <div class="modal-card">
        <div class="modal-head">
          <h2>جزئیات مستاجر #{{ detail.tenant?.id }}</h2>
          <button type="button" class="close-icon" @click="detail = null"><X :size="18" /></button>
        </div>
        <div class="modal-body">
          <div class="kv"><span>زیردامنه:</span><strong dir="ltr">{{ detail.tenant?.subdomain }}</strong></div>
          <div class="kv"><span>دامنه اختصاصی:</span><strong dir="ltr">{{ detail.tenant?.custom_domain || '—' }}</strong></div>
          <div class="kv"><span>وضعیت حساب:</span><strong>{{ translateStatus(detail.tenant?.status) }}</strong></div>
          <div class="kv"><span>نام رستوران:</span><strong>{{ detail.restaurant?.name || '—' }}</strong></div>
          <div class="kv"><span>وضعیت انتشار منو:</span><strong>{{ detail.restaurant?.is_published ? 'منتشرشده' : 'پیش‌نویس' }}</strong></div>
          <div class="kv"><span>قالب انتخاب‌شده:</span><strong>{{ detail.theme?.name || 'انتخاب‌نشده' }}</strong></div>
          <div class="kv"><span>پلن / اشتراک:</span><strong>{{ detail.plan?.name || '—' }} ({{ translateStatus(detail.subscription?.status) }})</strong></div>
          <div class="kv"><span>تعداد دسته / محصول:</span><strong>{{ formatFaNumber(detail.counts?.categories) }} / {{ formatFaNumber(detail.counts?.products) }}</strong></div>
          <div v-if="detail.users?.length" class="sub-block">
            <h4>کاربران مرتبط:</h4>
            <div v-for="u in detail.users" :key="u.id" class="mini-row">
              <span>{{ u.name }} ({{ u.email }})</span>
              <span>{{ translateStatus(u.role) }}</span>
            </div>
          </div>
          <div v-if="detail.domains?.length" class="sub-block">
            <h4>دامنه‌ها:</h4>
            <div v-for="d in detail.domains" :key="d.id" class="mini-row">
              <span dir="ltr">{{ d.domain }}</span>
              <span>{{ translateStatus(d.status) }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Confirm Suspend/Activate -->
    <div v-if="confirmAction" class="modal-backdrop" @click.self="confirmAction = null">
      <div class="modal-card small">
        <div class="modal-head">
          <h2>{{ confirmAction.action === 'suspend' ? 'تأیید تعلیق مستاجر' : 'تأیید فعال‌سازی مستاجر' }}</h2>
          <button type="button" class="close-icon" @click="confirmAction = null"><X :size="18" /></button>
        </div>
        <div class="modal-body">
          <p>
            آیا از {{ confirmAction.action === 'suspend' ? 'تعلیق' : 'فعال‌سازی' }}
            <strong>{{ confirmAction.tenant.restaurant_name || confirmAction.tenant.subdomain }}</strong>
            مطمئن هستید؟
          </p>
          <div class="modal-actions">
            <button type="button" class="btn-outline" @click="confirmAction = null">انصراف</button>
            <button type="button" :class="confirmAction.action === 'suspend' ? 'btn-danger' : 'btn-primary'" @click="executeStatusChange">
              تأیید
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { Search, X } from 'lucide-vue-next'
import { useApi } from '../../app/composables/useApi'
import { formatFaNumber, translateStatus } from '../../app/utils/format'

const { get, post, extractErrorMessage } = useApi()

const tenants = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const toast = ref('')
const toastType = ref<'ok' | 'err'>('ok')
const search = ref('')
const statusFilter = ref('all')
const detail = ref<any>(null)
const confirmAction = ref<{ tenant: any; action: 'suspend' | 'activate' } | null>(null)

const filteredTenants = computed(() => {
  const q = search.value.trim().toLowerCase()
  return tenants.value.filter(t => {
    if (statusFilter.value !== 'all' && t.status !== statusFilter.value) return false
    if (q) {
      const hay = `${t.restaurant_name || ''} ${t.subdomain || ''} ${t.custom_domain || ''} ${t.owner_email || ''}`.toLowerCase()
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

async function loadTenants() {
  loading.value = true
  error.value = ''
  try {
    const res = await get('/admin/tenants')
    if (res?.success) {
      tenants.value = res.data?.tenants || []
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function openDetail(id: number) {
  try {
    const res = await get(`/admin/tenants/${id}`)
    if (res?.success) {
      detail.value = res.data
    }
  } catch (e: any) {
    showToast(extractErrorMessage(e), 'err')
  }
}

async function executeStatusChange() {
  if (!confirmAction.value) return
  const { tenant, action } = confirmAction.value
  try {
    const res = await post(`/admin/tenants/${tenant.id}/${action}`)
    if (res?.success) {
      tenant.status = action === 'suspend' ? 'suspended' : 'active'
      showToast(action === 'suspend' ? 'مستاجر تعلیق شد' : 'مستاجر فعال شد')
    }
  } catch (e: any) {
    showToast(extractErrorMessage(e), 'err')
  } finally {
    confirmAction.value = null
  }
}

onMounted(loadTenants)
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
.status-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; &.st-active { background: #ecfdf5; color: #047857; } &.st-pending { background: #fffbeb; color: #b45309; } &.st-suspended, &.st-expired { background: #fff1f2; color: #be123c; } }
.row-actions { display: flex; gap: 6px; }
.btn-sm { padding: 6px 11px; border-radius: 7px; border: 1px solid #cbd5e1; background: #fff; cursor: pointer; font-family: inherit; font-size: 12px; font-weight: 600; &.danger { background: #fff1f2; color: #be123c; border-color: #fecdd3; } &.ok { background: #ecfdf5; color: #047857; border-color: #a7f3d0; } }
.modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,0.6); z-index: 100; display: flex; align-items: center; justify-content: center; padding: 16px; }
.modal-card { width: 100%; max-width: 560px; background: #fff; border-radius: 14px; overflow: hidden; &.small { max-width: 420px; } }
.modal-head { padding: 16px 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; h2 { font-size: 16px; } .close-icon { background: #f1f5f9; border: 0; width: 32px; height: 32px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; } }
.modal-body { padding: 20px; display: flex; flex-direction: column; gap: 10px; }
.kv { display: flex; justify-content: space-between; font-size: 13px; border-bottom: 1px solid #f1f5f9; padding-bottom: 7px; span { color: #64748b; } }
.sub-block { margin-top: 8px; background: #f8fafc; padding: 12px; border-radius: 10px; h4 { font-size: 13px; margin-bottom: 8px; } }
.mini-row { display: flex; justify-content: space-between; font-size: 12.5px; padding: 4px 0; }
.modal-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 12px; }
.btn-outline { padding: 8px 16px; border: 1px solid #cbd5e1; background: #fff; border-radius: 8px; cursor: pointer; font-family: inherit; }
.btn-primary { padding: 8px 16px; border: 0; background: #4f46e5; color: #fff; border-radius: 8px; cursor: pointer; font-family: inherit; }
.btn-danger { padding: 8px 16px; border: 0; background: #e11d48; color: #fff; border-radius: 8px; cursor: pointer; font-family: inherit; }
</style>
