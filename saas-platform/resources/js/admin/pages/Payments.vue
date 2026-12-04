<template>
  <div class="payments-page">
    <div class="page-head">
      <div>
        <h1>گزارش و تاریخچه پرداخت‌ها</h1>
        <p class="subtitle">تراکنش‌های واقعی ثبت‌شده در سیستم بدون نمایش اطلاعات محرمانه درگاه</p>
      </div>
    </div>

    <div class="summary-grid">
      <div class="sum-card">
        <span>مجموع درآمد موفق</span>
        <strong>{{ formatMoney(summary.completed_total) }}</strong>
      </div>
      <div class="sum-card ok">
        <span>پرداخت‌های موفق</span>
        <strong>{{ formatFaNumber(summary.completed_count) }}</strong>
      </div>
      <div class="sum-card warn">
        <span>در انتظار تأیید</span>
        <strong>{{ formatFaNumber(summary.pending_count) }}</strong>
      </div>
      <div class="sum-card danger">
        <span>پرداخت‌های ناموفق</span>
        <strong>{{ formatFaNumber(summary.failed_count) }}</strong>
      </div>
    </div>

    <div class="toolbar">
      <div class="search-box">
        <Search :size="16" />
        <input v-model="search" type="search" placeholder="جست‌وجو رستوران، شناسه تراکنش یا شماره پیگیری...">
      </div>
      <select v-model="statusFilter" class="filter-select">
        <option value="all">همه وضعیت‌ها</option>
        <option value="completed">موفق</option>
        <option value="pending">در انتظار</option>
        <option value="failed">ناموفق</option>
      </select>
    </div>

    <div v-if="error" class="alert-error">{{ error }}</div>

    <div class="panel">
      <div v-if="loading" class="empty-box">در حال بارگذاری...</div>
      <div v-else-if="filtered.length === 0" class="empty-box">تراکنشی یافت نشد.</div>
      <div v-else class="table-scroll">
        <table>
          <thead>
            <tr>
              <th>شناسه</th>
              <th>رستوران / مستاجر</th>
              <th>پلن</th>
              <th>مبلغ</th>
              <th>درگاه</th>
              <th>شماره تراکنش / پیگیری</th>
              <th>وضعیت</th>
              <th>تاریخ</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="p in filtered" :key="p.id">
              <td>#{{ p.id }}</td>
              <td>
                <div class="cell-title">{{ p.restaurant_name || 'بدون نام' }}</div>
                <div class="cell-sub" dir="ltr">{{ p.subdomain || ('tenant#' + p.tenant_id) }}</div>
              </td>
              <td>{{ p.plan_name || '—' }}</td>
              <td class="cell-money">{{ formatMoney(p.amount) }}</td>
              <td>{{ p.gateway }}</td>
              <td dir="ltr" class="cell-sub">{{ p.reference_id || p.gateway_transaction_id || '—' }}</td>
              <td><span :class="['status-pill', 'st-' + p.status]">{{ translateStatus(p.status) }}</span></td>
              <td class="cell-date">{{ formatDateFa(p.paid_at || p.failed_at || p.created_at) }}</td>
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
import { formatMoney, formatFaNumber, formatDateFa, translateStatus } from '../../app/utils/format'

const { get, extractErrorMessage } = useApi()
const payments = ref<any[]>([])
const summary = ref<any>({ completed_total: 0, completed_count: 0, failed_count: 0, pending_count: 0 })
const loading = ref(true)
const error = ref('')
const search = ref('')
const statusFilter = ref('all')

const filtered = computed(() => {
  const q = search.value.trim().toLowerCase()
  return payments.value.filter(p => {
    if (statusFilter.value !== 'all' && p.status !== statusFilter.value) return false
    if (q) {
      const hay = `${p.restaurant_name || ''} ${p.subdomain || ''} ${p.gateway_transaction_id || ''} ${p.reference_id || ''}`.toLowerCase()
      if (!hay.includes(q)) return false
    }
    return true
  })
})

onMounted(async () => {
  try {
    const res = await get('/admin/payments')
    if (res?.success) {
      payments.value = res.data?.payments || []
      summary.value = res.data?.summary || summary.value
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
})
</script>

<style scoped lang="scss">
.page-head { margin-bottom: 20px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.summary-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 14px; margin-bottom: 18px; }
.sum-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; display: flex; flex-direction: column; gap: 6px; span { font-size: 12.5px; color: #64748b; } strong { font-size: 20px; color: #0f172a; } &.ok strong { color: #059669; } &.warn strong { color: #d97706; } &.danger strong { color: #e11d48; } }
.toolbar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 16px; background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; }
.search-box { flex: 1; min-width: 220px; display: flex; align-items: center; gap: 8px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 0 12px; color: #64748b; input { width: 100%; border: 0; background: transparent; padding: 9px 0; font-family: inherit; outline: none; } }
.filter-select { border: 1px solid #e2e8f0; background: #f8fafc; border-radius: 8px; padding: 8px 12px; font-family: inherit; font-size: 13px; }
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
.cell-money { font-weight: 600; white-space: nowrap; }
.status-pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 600; &.st-completed { background: #ecfdf5; color: #047857; } &.st-pending { background: #fffbeb; color: #b45309; } &.st-failed { background: #fff1f2; color: #be123c; } }
</style>
