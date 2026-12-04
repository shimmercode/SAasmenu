<template>
  <div class="dash-page">
    <div class="page-head">
      <div>
        <h1>نمای کلی پلتفرم</h1>
        <p class="subtitle">آمار لحظه‌ای رستوران‌ها، اشتراک‌ها، کاتالوگ منو و تراکنش‌های واقعی دیتابیس</p>
      </div>
      <div class="head-actions">
        <button type="button" class="btn-outline" @click="loadData" :disabled="loading">
          <RefreshCw :size="15" :class="{ spin: loading }" />
          بروزرسانی
        </button>
        <router-link to="/themes" class="btn-primary">
          <Palette :size="15" />
          گالری قالب‌ها
        </router-link>
      </div>
    </div>

    <div v-if="error" class="alert-error">
      <span>{{ error }}</span>
      <button type="button" @click="loadData">تلاش مجدد</button>
    </div>

    <div v-if="loading && !loaded" class="skeleton-grid">
      <div v-for="i in 8" :key="i" class="skeleton-card"></div>
    </div>

    <template v-else>
      <!-- KPI Grid -->
      <section class="kpi-grid">
        <div class="kpi-card">
          <div class="kpi-icon indigo"><Store :size="20" /></div>
          <div class="kpi-body">
            <div class="kpi-label">کل رستوران‌ها / مستاجران</div>
            <div class="kpi-val">{{ formatFaNumber(stats.total_tenants) }}</div>
            <div class="kpi-meta">
              <span class="tag ok">{{ formatFaNumber(stats.active_tenants) }} فعال</span>
              <span class="tag muted">{{ formatFaNumber(stats.inactive_tenants) }} غیرفعال</span>
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-icon emerald"><BadgeCheck :size="20" /></div>
          <div class="kpi-body">
            <div class="kpi-label">اشتراک‌های فعال</div>
            <div class="kpi-val">{{ formatFaNumber(stats.active_subscriptions) }}</div>
            <div class="kpi-meta">
              <span class="tag warn">{{ formatFaNumber(stats.pending_subscriptions) }} در انتظار</span>
              <span class="tag danger">{{ formatFaNumber(stats.expired_subscriptions) }} منقضی</span>
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-icon sky"><UtensilsCrossed :size="20" /></div>
          <div class="kpi-body">
            <div class="kpi-label">محصولات و دسته‌بندی‌ها</div>
            <div class="kpi-val">{{ formatFaNumber(stats.total_products) }}</div>
            <div class="kpi-meta">
              <span class="tag muted">{{ formatFaNumber(stats.total_categories) }} دسته‌بندی</span>
              <span class="tag ok">{{ formatFaNumber(stats.published_restaurants) }} منوی منتشرشده</span>
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-icon amber"><CreditCard :size="20" /></div>
          <div class="kpi-body">
            <div class="kpi-label">درآمد واقعی ثبت‌شده</div>
            <div class="kpi-val money">{{ formatMoney(stats.total_revenue) }}</div>
            <div class="kpi-meta">
              <span class="tag ok">{{ formatFaNumber(stats.successful_payments) }} پرداخت موفق</span>
              <span class="tag danger">{{ formatFaNumber(stats.failed_payments) }} ناموفق</span>
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-icon slate"><Users :size="20" /></div>
          <div class="kpi-body">
            <div class="kpi-label">کل کاربران</div>
            <div class="kpi-val">{{ formatFaNumber(stats.total_users) }}</div>
            <div class="kpi-meta">
              <span class="tag ok">{{ formatFaNumber(stats.active_users) }} حساب فعال</span>
            </div>
          </div>
        </div>

        <div class="kpi-card">
          <div class="kpi-icon violet"><Globe :size="20" /></div>
          <div class="kpi-body">
            <div class="kpi-label">رستوران‌های ثبت‌شده</div>
            <div class="kpi-val">{{ formatFaNumber(stats.total_restaurants) }}</div>
            <div class="kpi-meta">
              <span class="tag ok">{{ formatFaNumber(stats.published_restaurants) }} منتشرشده</span>
            </div>
          </div>
        </div>
      </section>

      <!-- Recent Tables -->
      <section class="two-col">
        <div class="panel">
          <div class="panel-head">
            <h2>آخرین ثبت‌نام‌ها</h2>
            <router-link to="/tenants" class="link-more">مشاهده همه</router-link>
          </div>
          <div v-if="!stats.recent_registrations?.length" class="empty-box">
            هنوز رستوران یا مستاجری ثبت نشده است.
          </div>
          <div v-else class="table-scroll">
            <table>
              <thead>
                <tr>
                  <th>رستوران / زیردامنه</th>
                  <th>وضعیت</th>
                  <th>انتشار منو</th>
                  <th>تاریخ</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="t in stats.recent_registrations" :key="t.id">
                  <td>
                    <div class="cell-title">{{ t.restaurant_name || 'بدون نام رستوران' }}</div>
                    <div class="cell-sub" dir="ltr">{{ t.subdomain }}</div>
                  </td>
                  <td>
                    <span :class="['status-pill', 'st-' + t.status]">{{ translateStatus(t.status) }}</span>
                  </td>
                  <td>
                    <span :class="['status-pill', t.is_published ? 'st-active' : 'st-pending']">
                      {{ t.is_published ? 'منتشرشده' : 'پیش‌نویس' }}
                    </span>
                  </td>
                  <td class="cell-date">{{ formatDateFa(t.created_at) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="panel">
          <div class="panel-head">
            <h2>آخرین پرداخت‌ها</h2>
            <router-link to="/payments" class="link-more">تاریخچه کامل</router-link>
          </div>
          <div v-if="!stats.recent_payments?.length" class="empty-box">
            هنوز تراکنش پرداختی در دیتابیس ثبت نشده است.
          </div>
          <div v-else class="table-scroll">
            <table>
              <thead>
                <tr>
                  <th>مشتری</th>
                  <th>مبلغ</th>
                  <th>وضعیت</th>
                  <th>تاریخ</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="p in stats.recent_payments" :key="p.id">
                  <td>
                    <div class="cell-title">{{ p.restaurant_name || p.subdomain || ('#' + p.tenant_id) }}</div>
                    <div class="cell-sub">{{ p.gateway }}</div>
                  </td>
                  <td class="cell-money">{{ formatMoney(p.amount) }}</td>
                  <td>
                    <span :class="['status-pill', 'st-' + p.status]">{{ translateStatus(p.status) }}</span>
                  </td>
                  <td class="cell-date">{{ formatDateFa(p.paid_at || p.created_at) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>

      <!-- Activity & Recent Users -->
      <section class="panel">
        <div class="panel-head">
          <h2>فعالیت‌های اخیر</h2>
          <router-link to="/users" class="link-more">مدیریت کاربران</router-link>
        </div>
        <div v-if="stats.recent_activity?.length" class="activity-list">
          <div v-for="act in stats.recent_activity" :key="act.id" class="activity-row">
            <span class="act-badge">{{ act.action }}</span>
            <span class="act-desc">{{ act.description || 'عملیات ثبت‌شده سیستم' }}</span>
            <span class="cell-date">{{ formatDateFa(act.created_at) }}</span>
          </div>
        </div>
        <div v-else-if="stats.recent_users?.length" class="activity-list">
          <div v-for="u in stats.recent_users" :key="u.id" class="activity-row">
            <span class="act-badge">{{ translateStatus(u.role) }}</span>
            <span class="act-desc">ثبت یا فعالیت حساب <strong>{{ u.name }}</strong> ({{ u.email }})</span>
            <span class="cell-date">{{ formatDateFa(u.created_at) }}</span>
          </div>
        </div>
        <div v-else class="empty-box">
          هنوز فعالیتی ثبت نشده است.
        </div>
      </section>
    </template>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { RefreshCw, Palette, Store, BadgeCheck, UtensilsCrossed, CreditCard, Users, Globe } from 'lucide-vue-next'
import { useApi } from '../../app/composables/useApi'
import { formatMoney, formatFaNumber, formatDateFa, translateStatus } from '../../app/utils/format'

const { get, extractErrorMessage } = useApi()
const stats = ref<any>({})
const loading = ref(true)
const loaded = ref(false)
const error = ref('')

async function loadData() {
  loading.value = true
  error.value = ''
  try {
    const res = await get('/admin/dashboard')
    if (res?.success) {
      stats.value = res.data || {}
      loaded.value = true
    } else {
      error.value = res?.error || 'دریافت آمار ناموفق بود'
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e, 'خطا در دریافت آمار داشبورد')
  } finally {
    loading.value = false
  }
}

onMounted(loadData)
</script>

<style scoped lang="scss">
.page-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  gap: 16px;
  flex-wrap: wrap;
  margin-bottom: 24px;
  h1 { font-size: 22px; font-weight: 700; color: #0f172a; }
  .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; }
}

.head-actions { display: flex; gap: 10px; align-items: center; }

.btn-primary, .btn-outline {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 9px 16px;
  border-radius: 9px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
  text-decoration: none;
  font-family: inherit;
  border: 1px solid transparent;
}
.btn-primary { background: #4f46e5; color: #fff; &:hover { background: #4338ca; } }
.btn-outline { background: #fff; color: #334155; border-color: #cbd5e1; &:hover { background: #f8fafc; } }

.spin { animation: spin 0.9s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }

.alert-error {
  background: #fff1f2;
  border: 1px solid #fecdd3;
  color: #be123c;
  padding: 12px 16px;
  border-radius: 10px;
  margin-bottom: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  button { background: #be123c; color: #fff; border: 0; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-family: inherit; }
}

.skeleton-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 16px;
}
.skeleton-card {
  height: 112px;
  background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
  background-size: 200% 100%;
  border-radius: 14px;
  animation: shimmer 1.2s infinite;
}
@keyframes shimmer { to { background-position: -200% 0; } }

.kpi-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 16px;
  margin-bottom: 24px;
}

.kpi-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 18px;
  display: flex;
  align-items: flex-start;
  gap: 14px;
}

.kpi-icon {
  width: 44px;
  height: 44px;
  border-radius: 11px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
  &.indigo { background: #eef2ff; color: #4f46e5; }
  &.emerald { background: #ecfdf5; color: #059669; }
  &.sky { background: #f0f9ff; color: #0284c7; }
  &.amber { background: #fffbeb; color: #d97706; }
  &.slate { background: #f1f5f9; color: #334155; }
  &.violet { background: #f5f3ff; color: #7c3aed; }
}

.kpi-label { font-size: 12.5px; color: #64748b; }
.kpi-val { font-size: 26px; font-weight: 700; color: #0f172a; margin: 2px 0 8px; &.money { font-size: 20px; } }
.kpi-meta { display: flex; gap: 6px; flex-wrap: wrap; }

.tag {
  font-size: 11px;
  padding: 2px 8px;
  border-radius: 999px;
  font-weight: 600;
  &.ok { background: #ecfdf5; color: #047857; }
  &.warn { background: #fffbeb; color: #b45309; }
  &.danger { background: #fff1f2; color: #be123c; }
  &.muted { background: #f1f5f9; color: #475569; }
}

.two-col {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(380px, 1fr));
  gap: 20px;
  margin-bottom: 20px;
}

.panel {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  overflow: hidden;
  margin-bottom: 20px;
}

.panel-head {
  padding: 16px 20px;
  border-bottom: 1px solid #f1f5f9;
  display: flex;
  justify-content: space-between;
  align-items: center;
  h2 { font-size: 15.5px; font-weight: 700; color: #0f172a; }
  .link-more { font-size: 12.5px; color: #4f46e5; text-decoration: none; font-weight: 600; }
}

.empty-box {
  padding: 36px 20px;
  text-align: center;
  color: #64748b;
  font-size: 13.5px;
}

.table-scroll { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th {
  background: #f8fafc;
  color: #64748b;
  font-size: 12px;
  font-weight: 600;
  padding: 11px 16px;
  text-align: right;
  border-bottom: 1px solid #e2e8f0;
}
td { padding: 12px 16px; border-bottom: 1px solid #f1f5f9; font-size: 13px; }

.cell-title { font-weight: 600; color: #0f172a; }
.cell-sub { font-size: 11.5px; color: #64748b; }
.cell-date { font-size: 12px; color: #64748b; white-space: nowrap; }
.cell-money { font-weight: 600; color: #0f172a; white-space: nowrap; }

.status-pill {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 999px;
  font-size: 11.5px;
  font-weight: 600;
  &.st-active, &.st-completed { background: #ecfdf5; color: #047857; }
  &.st-pending { background: #fffbeb; color: #b45309; }
  &.st-suspended, &.st-failed, &.st-expired, &.st-cancelled { background: #fff1f2; color: #be123c; }
}

.activity-list { padding: 8px 20px; }
.activity-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 12px 0;
  border-bottom: 1px solid #f1f5f9;
  font-size: 13px;
  &:last-child { border-bottom: 0; }
  .act-badge { background: #eef2ff; color: #4338ca; padding: 2px 10px; border-radius: 6px; font-size: 11.5px; font-weight: 600; }
  .act-desc { flex: 1; color: #334155; }
}
</style>
