<template>
  <header class="site-header">
    <div class="header-inner">
      <router-link to="/" class="brand" aria-label="صفحه اصلی منوساز دیجیتال">
        <span class="brand-mark" aria-hidden="true">
          <svg viewBox="0 0 36 36" width="32" height="32" fill="none">
            <rect width="36" height="36" rx="10" fill="url(#brandGrad)" />
            <path d="M10 12h16M10 18h11M10 24h7" stroke="#fff" stroke-width="2.5" stroke-linecap="round" />
            <circle cx="25" cy="23" r="3" fill="#34d399" />
            <defs>
              <linearGradient id="brandGrad" x1="0" y1="0" x2="36" y2="36" gradientUnits="userSpaceOnUse">
                <stop stop-color="#4f46e5" />
                <stop offset="1" stop-color="#0f766e" />
              </linearGradient>
            </defs>
          </svg>
        </span>
        <span class="brand-text">
          <strong>منوساز دیجیتال</strong>
          <small>پلتفرم منوی QR رستوران و کافه</small>
        </span>
      </router-link>

      <nav class="desktop-nav" aria-label="منوی اصلی">
        <router-link to="/themes" class="nav-link">قالب‌ها و دمو</router-link>
        <a href="/#features" class="nav-link">امکانات</a>
        <a href="/#how-it-works" class="nav-link">نحوه کار</a>
        <a href="/#pricing" class="nav-link">تعرفه‌ها</a>
        <a href="/#faq" class="nav-link">سوالات متداول</a>
      </nav>

      <div class="header-actions">
        <template v-if="auth.isLoggedIn">
          <a v-if="auth.user?.role === 'super-admin'" href="/admin" class="btn-ghost">پنل سوپرادمین</a>
          <router-link to="/dashboard" class="btn-cta">داشبورد رستوران</router-link>
        </template>
        <template v-else>
          <router-link to="/login" class="btn-ghost">ورود</router-link>
          <router-link to="/register" class="btn-cta">ساخت منوی رایگان</router-link>
        </template>
        <button type="button" class="burger-btn" @click="mobileOpen = !mobileOpen" aria-label="باز کردن منو">
          <Menu v-if="!mobileOpen" :size="22" />
          <X v-else :size="22" />
        </button>
      </div>
    </div>

    <div v-if="mobileOpen" class="mobile-drawer">
      <router-link to="/themes" @click="mobileOpen = false">قالب‌ها و پیش‌نمایش زنده</router-link>
      <a href="/#features" @click="mobileOpen = false">امکانات</a>
      <a href="/#how-it-works" @click="mobileOpen = false">نحوه کار</a>
      <a href="/#pricing" @click="mobileOpen = false">تعرفه‌ها</a>
      <a href="/#faq" @click="mobileOpen = false">سوالات متداول</a>
      <div class="drawer-ctas">
        <template v-if="auth.isLoggedIn">
          <router-link to="/dashboard" class="btn-cta" @click="mobileOpen = false">داشبورد رستوران</router-link>
        </template>
        <template v-else>
          <router-link to="/login" class="btn-ghost" @click="mobileOpen = false">ورود به حساب</router-link>
          <router-link to="/register" class="btn-cta" @click="mobileOpen = false">ساخت منوی رایگان</router-link>
        </template>
      </div>
    </div>
  </header>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { Menu, X } from 'lucide-vue-next'
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()
const mobileOpen = ref(false)
</script>

<style scoped lang="scss">
.site-header {
  position: sticky;
  top: 0;
  z-index: 50;
  background: rgba(255, 255, 255, 0.92);
  backdrop-filter: blur(12px);
  border-bottom: 1px solid #e2e8f0;
}

.header-inner {
  max-width: 1240px;
  margin: 0 auto;
  padding: 12px 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
}

.brand {
  display: flex;
  align-items: center;
  gap: 10px;
  text-decoration: none;
  color: #0f172a;
}

.brand-text {
  display: flex;
  flex-direction: column;
  line-height: 1.25;
  strong { font-size: 16px; font-weight: 800; }
  small { font-size: 11px; color: #64748b; }
}

.desktop-nav {
  display: flex;
  align-items: center;
  gap: 22px;
  @media (max-width: 920px) { display: none; }
}

.nav-link {
  text-decoration: none;
  color: #334155;
  font-size: 14px;
  font-weight: 600;
  transition: color 0.15s;
  &:hover, &.router-link-active { color: #4f46e5; }
}

.header-actions {
  display: flex;
  align-items: center;
  gap: 10px;
}

.btn-ghost {
  text-decoration: none;
  color: #1e293b;
  font-size: 13.5px;
  font-weight: 600;
  padding: 8px 14px;
  border-radius: 10px;
  border: 1px solid #cbd5e1;
  background: #fff;
  &:hover { border-color: #94a3b8; }
  @media (max-width: 600px) { display: none; }
}

.btn-cta {
  text-decoration: none;
  color: #fff;
  background: #4f46e5;
  font-size: 13.5px;
  font-weight: 700;
  padding: 9px 18px;
  border-radius: 10px;
  box-shadow: 0 6px 16px rgba(79, 70, 229, 0.22);
  transition: transform 0.15s, background 0.15s;
  &:hover { background: #4338ca; transform: translateY(-1px); }
}

.burger-btn {
  display: none;
  background: #f1f5f9;
  border: 1px solid #e2e8f0;
  border-radius: 9px;
  padding: 6px;
  cursor: pointer;
  color: #0f172a;
  @media (max-width: 920px) { display: inline-flex; }
}

.mobile-drawer {
  border-top: 1px solid #e2e8f0;
  background: #fff;
  padding: 16px 24px 20px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  a { text-decoration: none; color: #1e293b; font-weight: 600; font-size: 14.5px; }
  .drawer-ctas {
    display: flex;
    gap: 10px;
    padding-top: 8px;
    .btn-ghost, .btn-cta { display: inline-block; flex: 1; text-align: center; }
  }
}
</style>
