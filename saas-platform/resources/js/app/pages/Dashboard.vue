<template>
  <AppShell>
    <div class="page-head">
      <div>
        <h1>داشبورد مدیریت رستوران</h1>
        <p class="subtitle">خلاصه وضعیت منو، قالب فعال، اشتراک و دسترسی سریع به ابزارهای مدیریت</p>
      </div>
      <a v-if="data.menu_url && data.restaurant?.is_published" :href="data.menu_url" target="_blank" rel="noopener" class="btn-primary">
        مشاهده منوی عمومی
      </a>
    </div>

    <div v-if="themeAppliedBanner" class="alert-success">{{ themeAppliedBanner }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>
    <div v-else-if="loading" class="empty-box">در حال بارگذاری...</div>

    <template v-else>
      <div v-if="!data.has_tenant" class="setup-banner">
        <h3>حساب رستوران شما هنوز راه‌اندازی کامل نشده است</h3>
        <p>برای فعال‌سازی منو، مراحل سریع انتخاب پلن، ثبت رستوران و ذخیره قالب را تکمیل کنید.</p>
        <div class="banner-actions">
          <router-link to="/onboarding" class="btn-primary">شروع راه‌اندازی سریع</router-link>
          <router-link to="/subscription" class="btn-outline">مشاهده پلن‌ها</router-link>
        </div>
      </div>

      <section class="stats-grid">
        <div class="stat-card">
          <span>دسته‌بندی‌ها</span>
          <strong>{{ formatFaNumber(data.categories_count) }}</strong>
        </div>
        <div class="stat-card">
          <span>محصولات منو</span>
          <strong>{{ formatFaNumber(data.products_count) }}</strong>
        </div>
        <div class="stat-card">
          <span>فایل‌های رسانه</span>
          <strong>{{ formatFaNumber(data.media_count) }}</strong>
        </div>
        <div class="stat-card">
          <span>وضعیت منو</span>
          <strong>{{ data.restaurant?.is_published ? 'منتشرشده' : 'پیش‌نویس' }}</strong>
        </div>
      </section>

      <section class="cards-two">
        <div class="panel">
          <div class="panel-head">
            <h2>قالب فعال منو</h2>
            <router-link to="/panel/themes" class="link-more">تغییر قالب</router-link>
          </div>
          <div v-if="data.active_theme" class="theme-preview-row">
            <img v-if="data.active_theme.preview_image" :src="data.active_theme.preview_image" :alt="data.active_theme.name">
            <div>
              <h3>{{ data.active_theme.name }}</h3>
              <p>{{ data.active_theme.description }}</p>
              <span class="slug" dir="ltr">{{ data.active_theme.slug }}</span>
            </div>
          </div>
          <div v-else class="empty-inline">
            هنوز قالبی انتخاب نشده است. <router-link to="/panel/themes">از گالری انتخاب کنید</router-link>.
          </div>
        </div>

        <div class="panel">
          <div class="panel-head">
            <h2>اشتراک و اطلاعات رستوران</h2>
            <router-link to="/subscription" class="link-more">مدیریت اشتراک</router-link>
          </div>
          <div class="kv-list">
            <div class="kv"><span>نام رستوران:</span><strong>{{ data.restaurant?.name || 'ثبت‌نشده' }}</strong></div>
            <div class="kv"><span>زیردامنه:</span><strong dir="ltr">{{ data.tenant?.subdomain || '—' }}</strong></div>
            <div class="kv"><span>پلن فعلی:</span><strong>{{ data.plan?.name || 'انتخاب‌نشده' }}</strong></div>
            <div class="kv"><span>وضعیت اشتراک:</span><strong>{{ translateStatus(data.subscription?.status) }}</strong></div>
          </div>
        </div>
      </section>
    </template>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import AppShell from '../components/AppShell.vue'
import { useApi } from '../composables/useApi'
import { formatFaNumber, translateStatus } from '../utils/format'

const route = useRoute()
const { get, extractErrorMessage } = useApi()
const data = ref<any>({})
const loading = ref(true)
const error = ref('')
const themeAppliedBanner = computed(() =>
  typeof route.query.theme_applied === 'string' && route.query.theme_applied
    ? `قالب انتخابی (${route.query.theme_applied}) با موفقیت روی رستوران شما ذخیره شد.`
    : ''
)

onMounted(async () => {
  try {
    const res = await get('/dashboard')
    if (res?.success) data.value = res.data || {}
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
})
</script>

<style scoped lang="scss">
.page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 22px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.btn-primary { display: inline-block; background: #4f46e5; color: #fff; padding: 9px 18px; border-radius: 9px; text-decoration: none; font-size: 13px; font-weight: 600; }
.btn-outline { display: inline-block; background: #fff; color: #334155; border: 1px solid #cbd5e1; padding: 9px 18px; border-radius: 9px; text-decoration: none; font-size: 13px; font-weight: 600; }
.alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13.5px; }
.alert-error { background: #fff1f2; color: #be123c; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.setup-banner { background: #eef2ff; border: 1px solid #c7d2fe; border-radius: 14px; padding: 20px; margin-bottom: 20px; h3 { color: #312e81; margin-bottom: 6px; } p { font-size: 13.5px; color: #4338ca; margin-bottom: 12px; } .banner-actions { display: flex; gap: 10px; } }
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 16px; margin-bottom: 22px; }
.stat-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; display: flex; flex-direction: column; gap: 6px; span { font-size: 12.5px; color: #64748b; } strong { font-size: 26px; color: #0f172a; } }
.cards-two { display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 18px; }
.panel { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; }
.panel-head { display: flex; justify-content: space-between; align-items: center; padding-bottom: 12px; border-bottom: 1px solid #f1f5f9; margin-bottom: 14px; h2 { font-size: 15.5px; } .link-more { font-size: 12.5px; color: #4f46e5; text-decoration: none; font-weight: 600; } }
.theme-preview-row { display: flex; gap: 14px; align-items: center; img { width: 110px; height: 82px; object-fit: cover; border-radius: 10px; border: 1px solid #e2e8f0; } h3 { font-size: 15px; margin-bottom: 4px; } p { font-size: 12.5px; color: #64748b; margin-bottom: 4px; } .slug { font-size: 11.5px; color: #4f46e5; } }
.empty-inline { font-size: 13px; color: #64748b; padding: 16px 0; a { color: #4f46e5; font-weight: 600; } }
.kv-list { display: flex; flex-direction: column; gap: 9px; }
.kv { display: flex; justify-content: space-between; font-size: 13px; border-bottom: 1px solid #f8fafc; padding-bottom: 6px; span { color: #64748b; } }
</style>
