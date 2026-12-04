<template>
  <div class="demo-shell" dir="rtl" lang="fa">
    <header class="demo-bar">
      <div class="bar-right">
        <router-link to="/themes" class="back-link">
          <ArrowRight :size="16" /> گالری قالب‌ها
        </router-link>
        <div class="theme-meta" v-if="theme">
          <strong>{{ theme.name }}</strong>
          <span class="cat-badge">{{ theme.category }}</span>
        </div>
        <div class="theme-meta" v-else>
          <strong dir="ltr">{{ slug }}</strong>
        </div>
      </div>

      <div class="viewport-switch" role="group" aria-label="تغییر اندازه نمایش">
        <button type="button" :class="{ active: viewport === 'mobile' }" @click="viewport = 'mobile'">
          <Smartphone :size="15" /> موبایل
        </button>
        <button type="button" :class="{ active: viewport === 'tablet' }" @click="viewport = 'tablet'">
          <Tablet :size="15" /> تبلت
        </button>
        <button type="button" :class="{ active: viewport === 'desktop' }" @click="viewport = 'desktop'">
          <Monitor :size="15" /> دسکتاپ
        </button>
      </div>

      <div class="bar-left">
        <a :href="`/demo/${slug}/render`" target="_blank" rel="noopener" class="btn-raw">
          <ExternalLink :size="14" /> نمایش تمام‌صفحه
        </a>
        <button
          type="button"
          class="btn-activate"
          :disabled="loading || unavailable || activating"
          @click="useThisTheme"
        >
          {{ activating ? 'در حال ثبت...' : 'استفاده از این قالب' }}
        </button>
      </div>
    </header>

    <div v-if="error" class="demo-error-wrap">
      <div class="demo-error-card">
        <h1>دموی این قالب در دسترس نیست</h1>
        <p>{{ error }}</p>
        <router-link to="/themes" class="btn-activate">بازگشت به گالری قالب‌ها</router-link>
      </div>
    </div>

    <main v-else class="demo-stage">
      <div :class="['frame-wrap', viewport]">
        <iframe
          :src="`/demo/${slug}/render`"
          :title="`دموی زنده ${theme?.name || slug}`"
        ></iframe>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted, watch } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { ArrowRight, Smartphone, Tablet, Monitor, ExternalLink } from 'lucide-vue-next'
import { useApi } from '../composables/useApi'
import { useAuthStore } from '../stores/auth'
import { savePendingTheme, clearPendingTheme } from '../utils/themeIntent'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const { get, post, extractErrorMessage } = useApi()

const slug = computed(() => String(route.params.slug || ''))
const theme = ref<any>(null)
const loading = ref(true)
const unavailable = ref(false)
const activating = ref(false)
const error = ref('')
const viewport = ref<'mobile' | 'tablet' | 'desktop'>('mobile')

async function loadThemeMeta() {
  loading.value = true
  unavailable.value = false
  error.value = ''
  theme.value = null

  try {
    const res = await get('/themes')
    const list: any[] = res?.data?.themes || []
    const found = list.find((t) => t.slug === slug.value)
    if (!found) {
      unavailable.value = true
      error.value = 'این قالب یافت نشد یا در حال حاضر توسط مدیریت غیرفعال شده است.'
    } else {
      theme.value = found
      document.title = `دموی زنده ${found.name} | منوساز دیجیتال`
    }
  } catch (e: any) {
    unavailable.value = true
    error.value = extractErrorMessage(e, 'امکان بارگذاری اطلاعات قالب وجود ندارد.')
  } finally {
    loading.value = false
  }
}

async function useThisTheme() {
  savePendingTheme(slug.value)

  if (!auth.isLoggedIn) {
    router.push({ path: '/register', query: { theme: slug.value } })
    return
  }

  if (auth.user?.tenant_id) {
    activating.value = true
    try {
      const payload = theme.value?.id ? { theme_id: theme.value.id, slug: slug.value } : { slug: slug.value }
      const res = await post('/onboarding/theme', payload)
      if (res?.success) {
        clearPendingTheme()
        router.push({ path: '/dashboard', query: { theme_applied: slug.value } })
        return
      }
    } catch (e: any) {
      error.value = extractErrorMessage(e)
    } finally {
      activating.value = false
    }
  } else {
    router.push({ path: '/onboarding', query: { theme: slug.value } })
  }
}

watch(slug, loadThemeMeta)
onMounted(loadThemeMeta)
</script>

<style scoped lang="scss">
.demo-shell {
  height: 100vh;
  display: flex;
  flex-direction: column;
  background: #0f172a;
}

.demo-bar {
  background: #0b1120;
  color: #f8fafc;
  border-bottom: 1px solid #1e293b;
  padding: 10px 18px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}

.bar-right { display: flex; align-items: center; gap: 14px; flex-wrap: wrap; }

.back-link {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  color: #cbd5e1;
  text-decoration: none;
  font-size: 13px;
  font-weight: 600;
  padding: 6px 12px;
  border-radius: 8px;
  background: rgba(255, 255, 255, 0.07);
  &:hover { background: rgba(255, 255, 255, 0.14); color: #fff; }
}

.theme-meta {
  display: flex;
  align-items: center;
  gap: 8px;
  strong { font-size: 14px; }
  .cat-badge { background: rgba(79, 70, 229, 0.25); color: #a5b4fc; font-size: 11px; padding: 2px 9px; border-radius: 999px; }
}

.viewport-switch {
  display: inline-flex;
  background: #1e293b;
  padding: 3px;
  border-radius: 10px;
  gap: 3px;
  button {
    display: inline-flex; align-items: center; gap: 5px; border: 0; background: transparent; color: #94a3b8;
    padding: 6px 11px; border-radius: 7px; font-family: inherit; font-size: 12px; font-weight: 600; cursor: pointer;
    &.active { background: #4f46e5; color: #fff; }
  }
  @media (max-width: 720px) { display: none; }
}

.bar-left { display: flex; align-items: center; gap: 8px; }

.btn-raw {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  color: #e2e8f0;
  text-decoration: none;
  font-size: 12.5px;
  font-weight: 600;
  padding: 7px 12px;
  border-radius: 8px;
  border: 1px solid #334155;
  &:hover { border-color: #64748b; }
  @media (max-width: 520px) { display: none; }
}

.btn-activate {
  display: inline-block;
  text-decoration: none;
  background: #10b981;
  color: #052e16;
  border: 0;
  border-radius: 9px;
  padding: 8px 18px;
  font-family: inherit;
  font-size: 13.5px;
  font-weight: 800;
  cursor: pointer;
  &:hover:not(:disabled) { background: #34d399; }
  &:disabled { opacity: 0.55; cursor: not-allowed; }
}

.demo-stage {
  flex: 1;
  min-height: 0;
  padding: 16px;
  display: flex;
  justify-content: center;
  align-items: stretch;
  overflow: auto;
  background: radial-gradient(circle at top, #1e293b 0%, #0f172a 100%);
}

.frame-wrap {
  height: 100%;
  background: #fff;
  border-radius: 18px;
  overflow: hidden;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.45);
  border: 1px solid #334155;
  transition: width 0.25s ease;
  iframe { width: 100%; height: 100%; border: 0; display: block; }
  &.mobile { width: 390px; max-width: 100%; }
  &.tablet { width: 768px; max-width: 100%; }
  &.desktop { width: 100%; border-radius: 10px; }
}

.demo-error-wrap {
  flex: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 24px;
}

.demo-error-card {
  background: #1e293b;
  border: 1px solid #334155;
  color: #f8fafc;
  padding: 32px;
  border-radius: 16px;
  max-width: 440px;
  text-align: center;
  h1 { font-size: 20px; margin-bottom: 10px; }
  p { color: #cbd5e1; font-size: 14px; margin-bottom: 20px; }
}
</style>
