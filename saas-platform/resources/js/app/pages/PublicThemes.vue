<template>
  <div class="gallery-page" dir="rtl" lang="fa">
    <PublicHeader />

    <main class="gallery-main">
      <div class="container">
        <div class="gallery-hero">
          <span class="eyebrow">گالری عمومی قالب‌ها</span>
          <h1>قالب‌های واقعی منوی دیجیتال</h1>
          <p>
            بدون نیاز به ثبت‌نام و ورود، دموی زنده هر قالب را روی موبایل و دسکتاپ بررسی کنید و با یک کلیک با همان قالب شروع کنید.
          </p>
        </div>

        <div class="filters-bar">
          <input
            v-model="search"
            type="search"
            class="search-box"
            placeholder="جستجو بر اساس نام، سبک یا نوع کسب‌وکار..."
          >
          <select v-model="sortBy" class="sort-select">
            <option value="slug">مرتب‌سازی: پیش‌فرض</option>
            <option value="name">مرتب‌سازی: حروف الفبا</option>
            <option value="usage">مرتب‌سازی: محبوبیت</option>
          </select>
        </div>

        <div class="cat-pills" v-if="categories.length">
          <button
            type="button"
            :class="['cat-pill', { active: selectedCategory === 'all' }]"
            @click="selectedCategory = 'all'"
          >
            همه ({{ formatFaNumber(themes.length) }})
          </button>
          <button
            v-for="cat in categories"
            :key="cat"
            type="button"
            :class="['cat-pill', { active: selectedCategory === cat }]"
            @click="selectedCategory = cat"
          >
            {{ cat }}
          </button>
        </div>

        <div v-if="error" class="alert-error">{{ error }}</div>
        <div v-if="loading" class="empty-box">در حال دریافت فهرست قالب‌های فعال...</div>
        <div v-else-if="filteredThemes.length === 0" class="empty-box">
          قالب فعالی مطابق فیلتر شما یافت نشد.
        </div>

        <div v-else class="themes-grid">
          <article v-for="t in filteredThemes" :key="t.slug" class="theme-card">
            <router-link :to="`/demo/${t.slug}`" class="thumb-link">
              <img v-if="t.preview_image" :src="t.preview_image" :alt="t.name" loading="lazy">
              <div v-else class="thumb-fallback">{{ t.slug }}</div>
              <span class="cat-badge">{{ t.category }}</span>
              <span v-if="activeTenantSlug === t.slug" class="active-badge">قالب فعلی شما</span>
            </router-link>

            <div class="card-body">
              <div class="title-row">
                <h2>{{ t.name }}</h2>
              </div>
              <p class="desc">{{ t.description }}</p>
              <p v-if="t.style" class="style-note">{{ t.style }}</p>

              <div class="card-actions">
                <router-link :to="`/demo/${t.slug}`" class="btn-demo">
                  <Eye :size="15" /> مشاهده دمو
                </router-link>
                <button
                  type="button"
                  class="btn-select"
                  :disabled="activating === t.slug"
                  @click="selectTheme(t)"
                >
                  {{ activating === t.slug ? 'در حال ثبت...' : 'انتخاب این قالب' }}
                </button>
              </div>
            </div>
          </article>
        </div>
      </div>
    </main>

    <PublicFooter />
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { Eye } from 'lucide-vue-next'
import PublicHeader from '../components/PublicHeader.vue'
import PublicFooter from '../components/PublicFooter.vue'
import { useApi } from '../composables/useApi'
import { useAuthStore } from '../stores/auth'
import { formatFaNumber } from '../utils/format'
import { savePendingTheme, clearPendingTheme } from '../utils/themeIntent'

const router = useRouter()
const auth = useAuthStore()
const { get, post, extractErrorMessage } = useApi()

const themes = ref<any[]>([])
const activeTenantSlug = ref('')
const loading = ref(true)
const error = ref('')
const search = ref('')
const selectedCategory = ref('all')
const sortBy = ref<'slug' | 'name' | 'usage'>('slug')
const activating = ref('')

const categories = computed(() =>
  Array.from(new Set(themes.value.map((t) => t.category).filter(Boolean)))
)

const filteredThemes = computed(() => {
  const q = search.value.trim().toLowerCase()
  let list = themes.value.filter((t) => {
    const matchCat = selectedCategory.value === 'all' || t.category === selectedCategory.value
    const matchQ = !q || `${t.name} ${t.slug} ${t.description} ${t.style}`.toLowerCase().includes(q)
    return matchCat && matchQ
  })
  if (sortBy.value === 'name') {
    list = [...list].sort((a, b) => String(a.name).localeCompare(String(b.name), 'fa'))
  } else if (sortBy.value === 'usage') {
    list = [...list].sort((a, b) => (b.usage_count || 0) - (a.usage_count || 0))
  }
  return list
})

async function selectTheme(theme: any) {
  savePendingTheme(theme.slug)

  if (!auth.isLoggedIn) {
    router.push({ path: '/register', query: { theme: theme.slug } })
    return
  }

  // User is already logged in: if they already have a tenant, try applying directly; otherwise continue onboarding
  if (auth.user?.tenant_id) {
    activating.value = theme.slug
    error.value = ''
    try {
      const res = await post('/onboarding/theme', { theme_id: theme.id, slug: theme.slug })
      if (res?.success) {
        activeTenantSlug.value = theme.slug
        clearPendingTheme()
        router.push({ path: '/dashboard', query: { theme_applied: theme.slug } })
        return
      }
    } catch (e: any) {
      error.value = extractErrorMessage(e)
    } finally {
      activating.value = ''
    }
  } else {
    router.push({ path: '/onboarding', query: { theme: theme.slug } })
  }
}

onMounted(async () => {
  document.title = 'گالری عمومی قالب‌های منوی دیجیتال | مشاهده دمو زنده'
  try {
    const res = await get('/themes')
    if (res?.success) {
      themes.value = res.data?.themes || []
      activeTenantSlug.value = res.data?.selected_slug || ''
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e, 'خطا در دریافت فهرست قالب‌ها')
  } finally {
    loading.value = false
  }
})
</script>

<style scoped lang="scss">
.gallery-page { min-height: 100vh; display: flex; flex-direction: column; background: #f8fafc; }
.gallery-main { flex: 1; padding: 40px 0 68px; }
.container { max-width: 1240px; margin: 0 auto; padding: 0 24px; }

.gallery-hero {
  text-align: center;
  max-width: 720px;
  margin: 0 auto 30px;
  .eyebrow { display: inline-block; background: #e0e7ff; color: #3730a3; padding: 5px 14px; border-radius: 999px; font-size: 12px; font-weight: 700; margin-bottom: 10px; }
  h1 { font-size: clamp(26px, 3.5vw, 36px); font-weight: 900; color: #0f172a; margin-bottom: 10px; }
  p { font-size: 15px; color: #475569; }
}

.filters-bar { display: flex; gap: 12px; flex-wrap: wrap; margin-bottom: 14px; }
.search-box { flex: 1; min-width: 240px; padding: 11px 15px; border: 1px solid #cbd5e1; border-radius: 11px; font-family: inherit; background: #fff; font-size: 14px; }
.sort-select { padding: 11px 15px; border: 1px solid #cbd5e1; border-radius: 11px; font-family: inherit; background: #fff; font-size: 14px; }

.cat-pills { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; }
.cat-pill {
  background: #fff; border: 1px solid #cbd5e1; color: #334155; padding: 7px 14px; border-radius: 999px;
  font-family: inherit; font-size: 12.5px; font-weight: 600; cursor: pointer;
  &.active { background: #4f46e5; color: #fff; border-color: #4f46e5; }
}

.alert-error { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; padding: 52px; text-align: center; color: #64748b; }

.themes-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 22px; }
.theme-card {
  background: #fff; border: 1px solid #e2e8f0; border-radius: 16px; overflow: hidden; display: flex; flex-direction: column;
  transition: transform 0.2s, box-shadow 0.2s;
  &:hover { transform: translateY(-3px); box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08); }
}

.thumb-link {
  display: block; position: relative; aspect-ratio: 16/10; background: #0f172a;
  img { width: 100%; height: 100%; object-fit: cover; }
  .thumb-fallback { height: 100%; display: flex; align-items: center; justify-content: center; color: #94a3b8; }
  .cat-badge { position: absolute; top: 10px; right: 10px; background: rgba(15, 23, 42, 0.85); color: #fff; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; }
  .active-badge { position: absolute; top: 10px; left: 10px; background: #10b981; color: #fff; padding: 3px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; }
}

.card-body {
  padding: 18px; display: flex; flex-direction: column; gap: 8px; flex: 1;
  h2 { font-size: 16.5px; font-weight: 800; color: #0f172a; }
  .desc { font-size: 13px; color: #475569; }
  .style-note { font-size: 12px; color: #64748b; flex: 1; }
}

.card-actions { display: flex; gap: 8px; padding-top: 12px; border-top: 1px solid #f1f5f9; }
.btn-demo {
  flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 6px; text-decoration: none;
  padding: 9px 12px; border-radius: 9px; border: 1px solid #cbd5e1; color: #1e293b; font-size: 13px; font-weight: 700;
  &:hover { border-color: #4f46e5; color: #4f46e5; }
}
.btn-select {
  flex: 1; background: #4f46e5; color: #fff; border: 0; border-radius: 9px; padding: 9px 12px;
  font-family: inherit; font-size: 13px; font-weight: 700; cursor: pointer;
  &:hover:not(:disabled) { background: #4338ca; }
  &:disabled { opacity: 0.6; cursor: not-allowed; }
}
</style>
