<template>
  <div class="auth-page" dir="rtl" lang="fa">
    <div class="auth-card">
      <router-link to="/" class="back-home">← بازگشت به صفحه اصلی</router-link>
      <h1>ورود به حساب</h1>
      <p class="subtitle">به پنل مدیریت منوی دیجیتال خوش آمدید</p>

      <div v-if="pendingTheme" class="theme-intent-banner">
        پس از ورود، قالب انتخاب‌شده (<strong dir="ltr">{{ pendingTheme }}</strong>) برای رستوران شما اعمال خواهد شد.
      </div>

      <form @submit.prevent="handleLogin">
        <div class="form-group">
          <label>ایمیل</label>
          <input v-model="email" type="email" required placeholder="example@mail.com" dir="ltr">
        </div>

        <div class="form-group">
          <label>رمز عبور</label>
          <input v-model="password" type="password" required placeholder="••••••••" dir="ltr">
        </div>

        <div v-if="error" class="error">{{ error }}</div>

        <button type="submit" :disabled="loading">
          {{ loading ? 'در حال ورود...' : 'ورود' }}
        </button>
      </form>

      <p class="link">
        حساب ندارید؟
        <router-link :to="{ path: '/register', query: pendingTheme ? { theme: pendingTheme } : {} }">ثبت‌نام کنید</router-link>
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useApi } from '../composables/useApi'
import { getPendingTheme, clearPendingTheme } from '../utils/themeIntent'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const { post, extractErrorMessage } = useApi()

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

const pendingTheme = computed(() => getPendingTheme(route.query.theme))

async function handleLogin() {
  error.value = ''
  loading.value = true

  try {
    const response = await auth.login(email.value, password.value)
    if (response?.success) {
      const user = response.data?.user
      if (user?.role === 'super-admin') {
        window.location.href = '/admin'
        return
      }

      const themeSlug = pendingTheme.value
      if (user?.tenant_id && themeSlug) {
        try {
          const applyRes = await post('/onboarding/theme', { slug: themeSlug })
          if (applyRes?.success) {
            clearPendingTheme()
            router.push({ path: '/dashboard', query: { theme_applied: themeSlug } })
            return
          }
        } catch {
          // If restaurant/subscription isn't ready yet, continue via onboarding
        }
        router.push({ path: '/onboarding', query: { theme: themeSlug } })
        return
      }

      if (!user?.tenant_id) {
        router.push({ path: '/onboarding', query: themeSlug ? { theme: themeSlug } : {} })
        return
      }

      router.push('/dashboard')
    } else {
      error.value = response?.error || 'خطا در ورود'
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e, 'خطا در ارتباط با سرور')
  } finally {
    loading.value = false
  }
}
</script>

<style scoped lang="scss">
.auth-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #0f172a;
  padding: 20px;
}

.auth-card {
  background: white;
  padding: 36px;
  border-radius: 16px;
  border: 1px solid #e2e8f0;
  width: 100%;
  max-width: 410px;
  h1 { font-size: 24px; margin: 10px 0 6px; color: #0f172a; }
  .subtitle { color: #64748b; margin-bottom: 20px; font-size: 13.5px; }
}

.back-home { font-size: 12.5px; color: #4f46e5; text-decoration: none; font-weight: 600; }

.theme-intent-banner {
  background: #eef2ff;
  border: 1px solid #c7d2fe;
  color: #3730a3;
  padding: 10px 12px;
  border-radius: 9px;
  font-size: 12.5px;
  margin-bottom: 16px;
}

.form-group {
  margin-bottom: 18px;
  label { display: block; margin-bottom: 6px; font-weight: 600; font-size: 13px; color: #334155; }
  input {
    width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: inherit;
    &:focus { outline: none; border-color: #4f46e5; }
  }
}

.error { background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; padding: 11px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; }

button {
  width: 100%; padding: 12px; background: #4f46e5; color: white; border: none; border-radius: 9px;
  font-size: 15px; font-weight: 600; cursor: pointer; font-family: inherit;
  &:hover:not(:disabled) { background: #4338ca; }
  &:disabled { opacity: 0.6; cursor: not-allowed; }
}

.link {
  text-align: center; margin-top: 18px; color: #64748b; font-size: 13.5px;
  a { color: #4f46e5; text-decoration: none; font-weight: 600; }
}
</style>
