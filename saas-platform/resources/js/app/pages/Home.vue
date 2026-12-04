<template>
  <div class="home" dir="rtl" lang="fa">
    <div class="hero-card">
      <span class="pill">پلتفرم SaaS منوی دیجیتال رستوران و کافه</span>
      <h1>مدیریت حرفه‌ای منوی دیجیتال و QR</h1>
      <p>ساخت منوی آنلاین، ۱۶ قالب آماده موبایل‌محور، مدیریت دسته‌بندی‌ها و محصولات با انتشار فوری</p>

      <div class="actions">
        <template v-if="auth.isLoggedIn">
          <a v-if="auth.user?.role === 'super-admin'" href="/admin" class="btn btn-primary">ورود به پنل سوپرادمین</a>
          <router-link to="/dashboard" class="btn btn-outline">داشبورد رستوران</router-link>
        </template>
        <template v-else>
          <router-link to="/login" class="btn btn-primary">ورود به پنل</router-link>
          <router-link to="/register" class="btn btn-outline">ایجاد حساب رستوران</router-link>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { useAuthStore } from '../stores/auth'
const auth = useAuthStore()
</script>

<style scoped lang="scss">
.home {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #0f172a;
  padding: 24px;
}

.hero-card {
  max-width: 680px;
  width: 100%;
  background: #ffffff;
  border-radius: 20px;
  padding: 48px 36px;
  text-align: center;
  box-shadow: 0 25px 60px rgba(0, 0, 0, 0.35);
}

.pill {
  display: inline-block;
  background: #eef2ff;
  color: #4338ca;
  font-size: 12.5px;
  font-weight: 700;
  padding: 6px 14px;
  border-radius: 999px;
  margin-bottom: 16px;
}

h1 {
  font-size: 32px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 12px;
}

p {
  font-size: 16px;
  color: #475569;
  margin-bottom: 32px;
}

.actions {
  display: flex;
  justify-content: center;
  gap: 12px;
  flex-wrap: wrap;
}

.btn {
  padding: 12px 26px;
  border-radius: 10px;
  text-decoration: none;
  font-weight: 600;
  font-size: 14.5px;
}

.btn-primary {
  background: #4f46e5;
  color: #ffffff;
  &:hover { background: #4338ca; }
}

.btn-outline {
  background: #f8fafc;
  color: #1e293b;
  border: 1px solid #cbd5e1;
}
</style>
