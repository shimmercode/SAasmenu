<template>
  <AppShell>
    <div class="page-head">
      <div>
        <h1>انتخاب قالب منوی دیجیتال</h1>
        <p class="subtitle">پیش‌نمایش زنده همه ۱۶ قالب با داده‌های واقعی منوی شما و فعال‌سازی با یک کلیک</p>
      </div>
    </div>

    <div class="toolbar">
      <input v-model="search" type="search" class="search-input" placeholder="جستجوی قالب...">
      <select v-model="categoryFilter" class="select-input">
        <option value="all">همه دسته‌ها</option>
        <option v-for="cat in categories" :key="cat" :value="cat">{{ cat }}</option>
      </select>
    </div>

    <div v-if="feedback" class="alert-success">{{ feedback }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <div v-if="loading" class="empty-box">در حال بارگذاری گالری قالب‌ها...</div>

    <div v-else class="themes-grid">
      <article v-for="t in filtered" :key="t.slug" :class="['theme-card', { selected: activeSlug === t.slug }]">
        <div class="thumb-wrap">
          <img v-if="t.preview_image" :src="t.preview_image" :alt="t.name" loading="lazy">
          <span v-if="activeSlug === t.slug" class="active-badge">قالب فعال</span>
        </div>
        <div class="card-body">
          <div class="card-top">
            <h3>{{ t.name }}</h3>
            <span class="cat-pill">{{ t.category }}</span>
          </div>
          <p>{{ t.description }}</p>
          <div class="card-actions">
            <button type="button" class="btn-outline" @click="previewTheme = t">پیش‌نمایش زنده</button>
            <button
              type="button"
              class="btn-primary"
              :disabled="selecting === t.slug || activeSlug === t.slug"
              @click="selectTheme(t)"
            >
              {{ activeSlug === t.slug ? 'فعال است' : (selecting === t.slug ? 'در حال ثبت...' : 'انتخاب قالب') }}
            </button>
          </div>
        </div>
      </article>
    </div>

    <div v-if="previewTheme" class="modal-backdrop" @click.self="previewTheme = null">
      <div class="preview-modal">
        <div class="modal-head">
          <h3>پیش‌نمایش زنده: {{ previewTheme.name }}</h3>
          <div class="head-controls">
            <button type="button" :class="['device-btn', { active: device === 'mobile' }]" @click="device = 'mobile'">موبایل</button>
            <button type="button" :class="['device-btn', { active: device === 'desktop' }]" @click="device = 'desktop'">دسکتاپ</button>
            <button type="button" class="btn-primary" @click="selectTheme(previewTheme)">انتخاب این قالب</button>
            <button type="button" class="btn-outline" @click="previewTheme = null">بستن</button>
          </div>
        </div>
        <div class="iframe-stage">
          <iframe :src="previewTheme.tenant_preview_url || previewTheme.preview_url" :class="['preview-frame', device]" title="پیش‌نمایش زنده قالب"></iframe>
        </div>
      </div>
    </div>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import AppShell from '../components/AppShell.vue'
import { useApi } from '../composables/useApi'

const { get, post, extractErrorMessage } = useApi()
const themes = ref<any[]>([])
const activeSlug = ref('')
const loading = ref(true)
const selecting = ref('')
const search = ref('')
const categoryFilter = ref('all')
const error = ref('')
const feedback = ref('')
const previewTheme = ref<any | null>(null)
const device = ref<'mobile' | 'desktop'>('mobile')

const categories = computed(() => Array.from(new Set(themes.value.map((t) => t.category).filter(Boolean))))

const filtered = computed(() => {
  const q = search.value.trim().toLowerCase()
  return themes.value.filter((t) => {
    const matchQ = !q || (t.name || '').toLowerCase().includes(q) || (t.slug || '').toLowerCase().includes(q) || (t.description || '').toLowerCase().includes(q)
    const matchCat = categoryFilter.value === 'all' || t.category === categoryFilter.value
    return matchQ && matchCat
  })
})

async function load() {
  loading.value = true
  error.value = ''
  try {
    const [themesRes, dashRes] = await Promise.all([get('/themes'), get('/dashboard')])
    if (themesRes?.success) {
      themes.value = themesRes.data?.themes || []
      if (themesRes.data?.selected_slug) {
        activeSlug.value = themesRes.data.selected_slug
      }
    }
    if (dashRes?.success && dashRes.data?.active_theme?.slug) {
      activeSlug.value = dashRes.data.active_theme.slug
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function selectTheme(theme: any) {
  selecting.value = theme.slug
  error.value = ''
  feedback.value = ''
  try {
    const payload = theme.id ? { theme_id: theme.id, slug: theme.slug } : { slug: theme.slug }
    const res = await post('/onboarding/theme', payload)
    if (res?.success) {
      activeSlug.value = theme.slug
      feedback.value = `قالب «${theme.name}» با موفقیت برای منوی شما فعال شد.`
      previewTheme.value = null
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    selecting.value = ''
  }
}

onMounted(load)
</script>

<style scoped lang="scss">
.page-head { margin-bottom: 18px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.toolbar { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px; }
.search-input { flex: 1; min-width: 220px; padding: 9px 13px; border: 1px solid #cbd5e1; border-radius: 9px; font-family: inherit; }
.select-input { padding: 9px 13px; border: 1px solid #cbd5e1; border-radius: 9px; background: #fff; font-family: inherit; }
.alert-success { background: #ecfdf5; color: #065f46; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.alert-error { background: #fff1f2; color: #be123c; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.themes-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 18px; }
.theme-card { background: #fff; border: 2px solid #e2e8f0; border-radius: 14px; overflow: hidden; display: flex; flex-direction: column; &.selected { border-color: #4f46e5; } }
.thumb-wrap { position: relative; aspect-ratio: 16/10; background: #0f172a; img { width: 100%; height: 100%; object-fit: cover; } .active-badge { position: absolute; top: 10px; right: 10px; background: #4f46e5; color: #fff; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; } }
.card-body { padding: 15px; display: flex; flex-direction: column; gap: 8px; flex: 1; p { font-size: 12.5px; color: #64748b; flex: 1; } }
.card-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; h3 { font-size: 15px; } .cat-pill { font-size: 11px; background: #eef2ff; color: #4338ca; padding: 2px 8px; border-radius: 999px; } }
.card-actions { display: flex; gap: 8px; padding-top: 8px; border-top: 1px solid #f1f5f9; button { flex: 1; } }
.btn-primary { background: #4f46e5; color: #fff; border: 0; border-radius: 8px; padding: 8px 12px; font-family: inherit; font-size: 12.5px; font-weight: 600; cursor: pointer; &:disabled { opacity: 0.6; cursor: not-allowed; } }
.btn-outline { background: #fff; color: #334155; border: 1px solid #cbd5e1; border-radius: 8px; padding: 8px 12px; font-family: inherit; font-size: 12.5px; font-weight: 600; cursor: pointer; }
.modal-backdrop { position: fixed; inset: 0; background: rgba(15,23,42,0.7); display: flex; align-items: center; justify-content: center; padding: 16px; z-index: 60; }
.preview-modal { background: #fff; border-radius: 16px; width: 100%; max-width: 1120px; height: 90vh; display: flex; flex-direction: column; overflow: hidden; }
.modal-head { padding: 14px 18px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; }
.head-controls { display: flex; gap: 8px; align-items: center; }
.device-btn { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 6px 12px; border-radius: 8px; font-family: inherit; font-size: 12px; cursor: pointer; &.active { background: #4f46e5; color: #fff; border-color: #4f46e5; } }
.iframe-stage { flex: 1; background: #e2e8f0; padding: 14px; display: flex; justify-content: center; overflow: auto; }
.preview-frame { background: #fff; border: 1px solid #cbd5e1; border-radius: 12px; height: 100%; &.mobile { width: 390px; max-width: 100%; } &.desktop { width: 100%; } }
</style>
