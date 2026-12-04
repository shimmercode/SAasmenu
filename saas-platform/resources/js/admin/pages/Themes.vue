<template>
  <div class="themes-page">
    <div class="page-head">
      <div>
        <h1>گالری و مدیریت قالب‌های منو</h1>
        <p class="subtitle">فهرست واقعی قالب‌های نصب‌شده روی سرور، پیش‌نمایش زنده ThemeRenderer و وضعیت فعال‌سازی</p>
      </div>
      <div class="head-stats">
        <span class="stat-chip">کل قالب‌ها: <strong>{{ formatFaNumber(themes.length) }}</strong></span>
        <span class="stat-chip ok">فعال: <strong>{{ formatFaNumber(activeCount) }}</strong></span>
      </div>
    </div>

    <!-- Toolbar: Search, Category Filter, Status, Sort -->
    <div class="toolbar">
      <div class="search-box">
        <Search :size="16" />
        <input v-model="search" type="search" placeholder="جست‌وجو بر اساس نام، اسلاگ یا توضیحات...">
      </div>

      <select v-model="categoryFilter" class="filter-select">
        <option value="">همه سبک‌ها</option>
        <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
      </select>

      <select v-model="statusFilter" class="filter-select">
        <option value="all">همه وضعیت‌ها</option>
        <option value="active">فقط فعال</option>
        <option value="inactive">فقط غیرفعال</option>
      </select>

      <select v-model="sortBy" class="filter-select">
        <option value="slug">مرتب‌سازی: ترتیب پیش‌فرض</option>
        <option value="usage">بیشترین استفاده</option>
        <option value="name">نام فارسی</option>
      </select>
    </div>

    <div v-if="toast" :class="['toast', toastType]">{{ toast }}</div>

    <div v-if="error" class="alert-error">
      <span>{{ error }}</span>
      <button type="button" @click="loadThemes">تلاش مجدد</button>
    </div>

    <div v-if="loading" class="gallery-grid">
      <div v-for="i in 8" :key="i" class="skeleton-theme"></div>
    </div>

    <div v-else-if="filteredThemes.length === 0" class="empty-box">
      قالب منطبق با فیلترهای انتخابی یافت نشد.
    </div>

    <div v-else class="gallery-grid">
      <article v-for="theme in filteredThemes" :key="theme.slug" class="theme-card">
        <div class="thumb-wrap" @click="openPreview(theme)">
          <img
            v-if="theme.preview_image"
            :src="theme.preview_image"
            :alt="theme.name"
            loading="lazy"
          >
          <div v-else class="thumb-fallback">{{ theme.slug }}</div>

          <span class="badge-slug" dir="ltr">{{ theme.slug }}</span>
          <span :class="['badge-status', theme.is_active ? 'active' : 'inactive']">
            {{ theme.is_active ? 'فعال' : 'غیرفعال' }}
          </span>
          <div class="thumb-overlay">
            <span><Eye :size="16" /> پیش‌نمایش زنده</span>
          </div>
        </div>

        <div class="card-body">
          <div class="card-meta">
            <span class="cat-pill">{{ theme.category }}</span>
            <span class="ver-pill">v{{ theme.version }}</span>
          </div>

          <h3>{{ theme.name }}</h3>
          <p class="desc">{{ theme.style || theme.description }}</p>

          <div class="card-foot-info">
            <span>نصب: <strong>{{ theme.is_installed ? 'موجود روی دیسک' : 'ناقص' }}</strong></span>
            <span>استفاده: <strong>{{ formatFaNumber(theme.usage_count) }}</strong> رستوران</span>
          </div>

          <div class="card-actions">
            <button type="button" class="btn-preview" @click="openPreview(theme)">
              <Eye :size="15" /> پیش‌نمایش
            </button>
            <button type="button" class="btn-detail" @click="detailTheme = theme">
              <Info :size="15" /> جزئیات
            </button>
            <button
              v-if="theme.id"
              type="button"
              :class="['btn-toggle', theme.is_active ? 'warn' : 'ok']"
              :disabled="togglingSlug === theme.slug"
              @click="toggleThemeStatus(theme)"
            >
              {{ togglingSlug === theme.slug ? '...' : (theme.is_active ? 'غیرفعال‌سازی' : 'فعال‌سازی') }}
            </button>
          </div>
        </div>
      </article>
    </div>

    <!-- Live ThemeRenderer Preview Modal -->
    <div v-if="previewTheme" class="modal-backdrop" @click.self="previewTheme = null">
      <div class="preview-modal">
        <div class="preview-bar">
          <div class="preview-title">
            <strong>{{ previewTheme.name }}</strong>
            <span class="slug-tag" dir="ltr">{{ previewTheme.slug }}</span>
          </div>
          <div class="viewport-btns">
            <button type="button" :class="{ active: viewport === 'mobile' }" @click="viewport = 'mobile'">
              <Smartphone :size="15" /> موبایل
            </button>
            <button type="button" :class="{ active: viewport === 'tablet' }" @click="viewport = 'tablet'">
              <Tablet :size="15" /> تبلت
            </button>
            <button type="button" :class="{ active: viewport === 'desktop' }" @click="viewport = 'desktop'">
              <Monitor :size="15" /> دسکتاپ
            </button>
            <a :href="previewTheme.admin_preview_url" target="_blank" rel="noopener" class="open-tab">
              <ExternalLink :size="14" /> تب جدید
            </a>
          </div>
          <button type="button" class="close-btn" @click="previewTheme = null">
            <X :size="18" />
          </button>
        </div>
        <div class="preview-stage">
          <div :class="['frame-shell', viewport]">
            <iframe :src="previewTheme.admin_preview_url" title="پیش‌نمایش قالب"></iframe>
          </div>
        </div>
      </div>
    </div>

    <!-- Details Modal -->
    <div v-if="detailTheme" class="modal-backdrop" @click.self="detailTheme = null">
      <div class="detail-modal">
        <div class="detail-head">
          <h2>جزئیات فنی قالب</h2>
          <button type="button" class="close-icon" @click="detailTheme = null"><X :size="18" /></button>
        </div>
        <div class="detail-body">
          <div class="kv"><span>نام قالب:</span><strong>{{ detailTheme.name }}</strong></div>
          <div class="kv"><span>شناسه فنی (Slug):</span><strong dir="ltr">{{ detailTheme.slug }}</strong></div>
          <div class="kv"><span>سبک طراحی:</span><strong>{{ detailTheme.category }}</strong></div>
          <div class="kv"><span>نسخه:</span><strong>{{ detailTheme.version }}</strong></div>
          <div class="kv"><span>مسیر فایل:</span><strong dir="ltr">{{ detailTheme.file_path || 'یافت نشد' }}</strong></div>
          <div class="kv"><span>سازگاری با ThemeRenderer:</span><strong>{{ detailTheme.renderer_compatible ? 'بله (پشتیبانی کامل)' : 'نیازمند بررسی' }}</strong></div>
          <div class="kv"><span>وضعیت ثبت در دیتابیس:</span><strong>{{ detailTheme.in_database ? 'ثبت‌شده' : 'ثبت‌نشده' }}</strong></div>
          <div class="kv"><span>تعداد رستوران‌های استفاده‌کننده:</span><strong>{{ formatFaNumber(detailTheme.usage_count) }}</strong></div>
          <p class="detail-desc">{{ detailTheme.description }}</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { Search, Eye, Info, Smartphone, Tablet, Monitor, ExternalLink, X } from 'lucide-vue-next'
import { useApi } from '../../app/composables/useApi'
import { formatFaNumber } from '../../app/utils/format'

const { get, post, extractErrorMessage } = useApi()

const themes = ref<any[]>([])
const loading = ref(true)
const error = ref('')
const toast = ref('')
const toastType = ref<'ok' | 'err'>('ok')

const search = ref('')
const categoryFilter = ref('')
const statusFilter = ref<'all' | 'active' | 'inactive'>('all')
const sortBy = ref<'slug' | 'usage' | 'name'>('slug')

const previewTheme = ref<any>(null)
const detailTheme = ref<any>(null)
const viewport = ref<'mobile' | 'tablet' | 'desktop'>('mobile')
const togglingSlug = ref('')

const activeCount = computed(() => themes.value.filter(t => t.is_active).length)
const categories = computed(() => Array.from(new Set(themes.value.map(t => t.category).filter(Boolean))))

const filteredThemes = computed(() => {
  const q = search.value.trim().toLowerCase()
  let list = themes.value.filter(t => {
    if (statusFilter.value === 'active' && !t.is_active) return false
    if (statusFilter.value === 'inactive' && t.is_active) return false
    if (categoryFilter.value && t.category !== categoryFilter.value) return false
    if (q) {
      const hay = `${t.name} ${t.slug} ${t.description} ${t.style}`.toLowerCase()
      if (!hay.includes(q)) return false
    }
    return true
  })

  if (sortBy.value === 'usage') {
    list = [...list].sort((a, b) => (b.usage_count || 0) - (a.usage_count || 0))
  } else if (sortBy.value === 'name') {
    list = [...list].sort((a, b) => String(a.name).localeCompare(String(b.name), 'fa'))
  }
  return list
})

function showToast(msg: string, type: 'ok' | 'err' = 'ok') {
  toast.value = msg
  toastType.value = type
  setTimeout(() => { toast.value = '' }, 3200)
}

async function loadThemes() {
  loading.value = true
  error.value = ''
  try {
    const res = await get('/admin/themes')
    if (res?.success) {
      themes.value = res.data?.themes || []
    } else {
      error.value = res?.error || 'خطا در دریافت فهرست قالب‌ها'
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e, 'خطا در دریافت گالری قالب‌ها')
  } finally {
    loading.value = false
  }
}

function openPreview(theme: any) {
  viewport.value = 'mobile'
  previewTheme.value = theme
}

async function toggleThemeStatus(theme: any) {
  if (!theme.id) return
  togglingSlug.value = theme.slug
  try {
    const res = await post(`/admin/themes/${theme.id}/toggle`)
    if (res?.success) {
      theme.is_active = !theme.is_active
      showToast(theme.is_active ? `قالب ${theme.name} فعال شد` : `قالب ${theme.name} غیرفعال شد`)
    } else {
      showToast(res?.error || 'تغییر وضعیت انجام نشد', 'err')
    }
  } catch (e: any) {
    showToast(extractErrorMessage(e), 'err')
  } finally {
    togglingSlug.value = ''
  }
}

onMounted(loadThemes)
</script>

<style scoped lang="scss">
.page-head {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  flex-wrap: wrap;
  gap: 16px;
  margin-bottom: 20px;
  h1 { font-size: 22px; font-weight: 700; color: #0f172a; }
  .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; }
}

.head-stats { display: flex; gap: 10px; }
.stat-chip {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 999px;
  padding: 6px 14px;
  font-size: 12.5px;
  &.ok strong { color: #059669; }
}

.toolbar {
  display: flex;
  gap: 10px;
  flex-wrap: wrap;
  margin-bottom: 20px;
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 12px;
}

.search-box {
  flex: 1;
  min-width: 220px;
  display: flex;
  align-items: center;
  gap: 8px;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 0 12px;
  color: #64748b;
  input {
    width: 100%;
    border: 0;
    background: transparent;
    padding: 9px 0;
    font-family: inherit;
    font-size: 13.5px;
    outline: none;
  }
}

.filter-select {
  border: 1px solid #e2e8f0;
  background: #f8fafc;
  border-radius: 8px;
  padding: 8px 12px;
  font-family: inherit;
  font-size: 13px;
  color: #0f172a;
}

.toast {
  padding: 11px 16px;
  border-radius: 10px;
  margin-bottom: 16px;
  font-size: 13.5px;
  font-weight: 600;
  &.ok { background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; }
  &.err { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; }
}

.alert-error {
  background: #fff1f2;
  border: 1px solid #fecdd3;
  color: #be123c;
  padding: 12px 16px;
  border-radius: 10px;
  margin-bottom: 16px;
  display: flex;
  justify-content: space-between;
  button { background: #be123c; color: #fff; border: 0; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-family: inherit; }
}

.gallery-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(290px, 1fr));
  gap: 20px;
}

.skeleton-theme {
  height: 360px;
  border-radius: 14px;
  background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%);
  background-size: 200% 100%;
  animation: shimmer 1.2s infinite;
}
@keyframes shimmer { to { background-position: -200% 0; } }

.theme-card {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  transition: transform 0.18s ease, border-color 0.18s ease;
  &:hover { transform: translateY(-2px); border-color: #a5b4fc; }
}

.thumb-wrap {
  position: relative;
  aspect-ratio: 4 / 3;
  background: #0f172a;
  overflow: hidden;
  cursor: pointer;
  img { width: 100%; height: 100%; object-fit: cover; display: block; }
  .thumb-fallback { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #94a3b8; font-weight: 700; }
}

.badge-slug {
  position: absolute;
  top: 10px;
  left: 10px;
  background: rgba(15, 23, 42, 0.85);
  color: #f8fafc;
  font-size: 11px;
  font-weight: 700;
  padding: 3px 9px;
  border-radius: 999px;
}

.badge-status {
  position: absolute;
  top: 10px;
  right: 10px;
  font-size: 11px;
  font-weight: 700;
  padding: 3px 10px;
  border-radius: 999px;
  &.active { background: #10b981; color: #fff; }
  &.inactive { background: #e11d48; color: #fff; }
}

.thumb-overlay {
  position: absolute;
  inset: 0;
  background: rgba(15, 23, 42, 0.48);
  display: flex;
  align-items: center;
  justify-content: center;
  opacity: 0;
  transition: opacity 0.18s;
  span {
    background: #ffffff;
    color: #0f172a;
    padding: 8px 14px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
}
.thumb-wrap:hover .thumb-overlay { opacity: 1; }

.card-body {
  padding: 16px;
  display: flex;
  flex-direction: column;
  flex: 1;
  gap: 8px;
  h3 { font-size: 15px; font-weight: 700; color: #0f172a; }
  .desc { font-size: 12.5px; color: #64748b; line-height: 1.6; flex: 1; }
}

.card-meta { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
.cat-pill { background: #eef2ff; color: #4338ca; padding: 2px 9px; border-radius: 999px; font-size: 11px; font-weight: 600; }
.ver-pill { font-size: 11px; color: #64748b; }

.card-foot-info {
  display: flex;
  justify-content: space-between;
  font-size: 12px;
  color: #475569;
  padding-top: 8px;
  border-top: 1px solid #f1f5f9;
}

.card-actions {
  display: flex;
  gap: 6px;
  margin-top: 4px;
  button {
    flex: 1;
    padding: 8px 10px;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    cursor: pointer;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
  }
  .btn-preview { background: #4f46e5; color: #fff; border-color: #4f46e5; }
  .btn-detail { background: #f8fafc; color: #334155; }
  .btn-toggle.warn { background: #fff1f2; color: #be123c; border-color: #fecdd3; }
  .btn-toggle.ok { background: #ecfdf5; color: #047857; border-color: #a7f3d0; }
}

.empty-box {
  background: #fff;
  border: 1px solid #e2e8f0;
  border-radius: 14px;
  padding: 48px;
  text-align: center;
  color: #64748b;
}

.modal-backdrop {
  position: fixed;
  inset: 0;
  background: rgba(2, 6, 23, 0.78);
  z-index: 100;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
}

.preview-modal {
  width: 100%;
  height: 92vh;
  max-width: 1280px;
  background: #0f172a;
  border-radius: 16px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  border: 1px solid #334155;
}

.preview-bar {
  padding: 12px 18px;
  background: #0f172a;
  color: #f8fafc;
  border-bottom: 1px solid #1e293b;
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.preview-title {
  display: flex;
  align-items: center;
  gap: 10px;
  .slug-tag { background: #1e293b; padding: 2px 8px; border-radius: 6px; font-size: 12px; color: #94a3b8; }
}

.viewport-btns {
  display: flex;
  gap: 8px;
  align-items: center;
  button, .open-tab {
    background: #1e293b;
    color: #e2e8f0;
    border: 1px solid #334155;
    padding: 6px 12px;
    border-radius: 8px;
    cursor: pointer;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    &.active { background: #4f46e5; border-color: #4f46e5; color: #fff; }
  }
}

.close-btn {
  background: #dc2626;
  color: #fff;
  border: 0;
  width: 34px;
  height: 34px;
  border-radius: 8px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.preview-stage {
  flex: 1;
  background: #020617;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 16px;
  overflow: hidden;
}

.frame-shell {
  height: 100%;
  width: 390px;
  max-width: 100%;
  background: #fff;
  border-radius: 24px;
  overflow: hidden;
  border: 6px solid #1e293b;
  transition: width 0.2s ease;
  &.tablet { width: 768px; border-radius: 14px; }
  &.desktop { width: 100%; border-radius: 8px; border-width: 2px; }
  iframe { width: 100%; height: 100%; border: 0; background: #fff; }
}

.detail-modal {
  width: 100%;
  max-width: 520px;
  background: #fff;
  border-radius: 14px;
  overflow: hidden;
}
.detail-head {
  padding: 16px 20px;
  border-bottom: 1px solid #e2e8f0;
  display: flex;
  justify-content: space-between;
  align-items: center;
  h2 { font-size: 16px; font-weight: 700; }
  .close-icon { background: #f1f5f9; border: 0; width: 32px; height: 32px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
}
.detail-body { padding: 20px; display: flex; flex-direction: column; gap: 10px; }
.kv {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  font-size: 13px;
  padding-bottom: 8px;
  border-bottom: 1px solid #f1f5f9;
  span { color: #64748b; }
}
.detail-desc { margin-top: 6px; font-size: 13px; color: #334155; background: #f8fafc; padding: 12px; border-radius: 8px; }
</style>
