<template>
  <div class="admin-shell" dir="rtl" lang="fa">
    <!-- Mobile backdrop -->
    <div v-if="mobileOpen" class="backdrop" @click="mobileOpen = false"></div>

    <!-- Sidebar -->
    <aside :class="['sidebar', { collapsed, 'mobile-open': mobileOpen }]">
      <div class="sidebar-header">
        <div class="brand" v-if="!collapsed">
          <div class="brand-badge">M</div>
          <div>
            <div class="brand-title">منوی دیجیتال</div>
            <div class="brand-sub">مدیریت پلتفرم SaaS</div>
          </div>
        </div>
        <div class="brand-badge" v-else>M</div>
        <button type="button" class="collapse-btn" @click="collapsed = !collapsed" :title="collapsed ? 'باز کردن منو' : 'جمع کردن منو'">
          <ChevronRight v-if="collapsed" :size="18" />
          <ChevronLeft v-else :size="18" />
        </button>
      </div>

      <nav class="nav-list">
        <router-link to="/" exact-active-class="active" class="nav-item" @click="mobileOpen = false">
          <LayoutDashboard :size="19" />
          <span v-if="!collapsed">داشبورد کلان</span>
        </router-link>
        <router-link to="/themes" active-class="active" class="nav-item" @click="mobileOpen = false">
          <Palette :size="19" />
          <span v-if="!collapsed">گالری قالب‌ها</span>
        </router-link>
        <router-link to="/tenants" active-class="active" class="nav-item" @click="mobileOpen = false">
          <Store :size="19" />
          <span v-if="!collapsed">رستوران‌ها و مستاجران</span>
        </router-link>
        <router-link to="/plans" active-class="active" class="nav-item" @click="mobileOpen = false">
          <Layers :size="19" />
          <span v-if="!collapsed">پلن‌های اشتراک</span>
        </router-link>
        <router-link to="/subscriptions" active-class="active" class="nav-item" @click="mobileOpen = false">
          <BadgeCheck :size="19" />
          <span v-if="!collapsed">اشتراک‌ها</span>
        </router-link>
        <router-link to="/payments" active-class="active" class="nav-item" @click="mobileOpen = false">
          <CreditCard :size="19" />
          <span v-if="!collapsed">پرداخت‌ها</span>
        </router-link>
        <router-link to="/users" active-class="active" class="nav-item" @click="mobileOpen = false">
          <Users :size="19" />
          <span v-if="!collapsed">کاربران</span>
        </router-link>
      </nav>

      <div class="sidebar-footer">
        <a href="/dashboard" class="nav-item secondary">
          <ExternalLink :size="18" />
          <span v-if="!collapsed">پنل کاربری</span>
        </a>
        <button type="button" class="nav-item logout-btn" @click="handleLogout">
          <LogOut :size="18" />
          <span v-if="!collapsed">خروج از حساب</span>
        </button>
      </div>
    </aside>

    <!-- Main Workspace -->
    <div class="main-area">
      <header class="topbar">
        <div class="topbar-right">
          <button type="button" class="mobile-menu-btn" @click="mobileOpen = !mobileOpen" aria-label="منو">
            <Menu :size="20" />
          </button>
          <div class="breadcrumb">
            <span class="crumb-root">مدیریت پلتفرم</span>
            <span class="crumb-sep">/</span>
            <span class="crumb-current">{{ currentBreadcrumb }}</span>
          </div>
        </div>
        <div class="topbar-left">
          <div v-if="currentUser" class="user-pill">
            <span class="user-dot"></span>
            <span class="user-name">{{ currentUser.name }}</span>
            <span class="user-role">سوپرادمین</span>
          </div>
        </div>
      </header>

      <main class="page-content">
        <div v-if="authError" class="fatal-card">
          <h2>{{ authError }}</h2>
          <p>برای استفاده از پنل مدیریت باید با حساب سوپرادمین وارد شوید.</p>
          <a href="/login" class="btn-primary">رفتن به صفحه ورود</a>
        </div>
        <router-view v-else />
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, computed, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import {
  LayoutDashboard, Palette, Store, Layers, BadgeCheck, CreditCard, Users,
  LogOut, ExternalLink, Menu, ChevronLeft, ChevronRight
} from 'lucide-vue-next'
import { useApi } from '../app/composables/useApi'

const route = useRoute()
const { get, post } = useApi()

const collapsed = ref(false)
const mobileOpen = ref(false)
const currentUser = ref<any>(null)
const authError = ref('')

const currentBreadcrumb = computed(() => (route.meta?.breadcrumb as string) || 'داشبورد')

onMounted(async () => {
  try {
    const res = await get('/auth/me')
    if (res?.success && res.data?.user) {
      if (res.data.user.role !== 'super-admin') {
        authError.value = 'دسترسی غیرمجاز — نیازمند نقش سوپرادمین'
        return
      }
      currentUser.value = res.data.user
    } else {
      window.location.href = '/login'
    }
  } catch (e: any) {
    if (e?.response?.status === 401) {
      window.location.href = '/login'
    } else if (e?.response?.status === 403) {
      authError.value = 'دسترسی غیرمجاز (403)'
    }
  }
})

async function handleLogout() {
  try {
    await post('/auth/logout')
  } finally {
    window.location.href = '/login'
  }
}
</script>

<style lang="scss">
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

body {
  font-family: 'Vazirmatn', Tahoma, system-ui, -apple-system, sans-serif;
  background: #f8fafc;
  color: #0f172a;
  direction: rtl;
  line-height: 1.65;
  -webkit-font-smoothing: antialiased;
}

.admin-shell {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  width: 260px;
  background: #0f172a;
  color: #e2e8f0;
  display: flex;
  flex-direction: column;
  flex-shrink: 0;
  transition: width 0.2s ease, transform 0.2s ease;
  border-left: 1px solid #1e293b;
  position: sticky;
  top: 0;
  height: 100vh;
  z-index: 40;

  &.collapsed {
    width: 78px;
    .sidebar-header { justify-content: center; flex-direction: column; gap: 10px; }
    .nav-item { justify-content: center; padding: 12px; }
  }
}

.sidebar-header {
  padding: 18px 16px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
}

.brand {
  display: flex;
  align-items: center;
  gap: 10px;
}

.brand-badge {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  background: #4f46e5;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 16px;
  flex-shrink: 0;
}

.brand-title { font-size: 15px; font-weight: 700; color: #fff; }
.brand-sub { font-size: 11px; color: #94a3b8; }

.collapse-btn {
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.1);
  color: #cbd5e1;
  width: 30px;
  height: 30px;
  border-radius: 8px;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  &:hover { background: rgba(255,255,255,0.12); color: #fff; }
}

.nav-list {
  padding: 14px 10px;
  display: flex;
  flex-direction: column;
  gap: 4px;
  flex: 1;
  overflow-y: auto;
}

.nav-item {
  display: flex;
  align-items: center;
  gap: 11px;
  padding: 11px 14px;
  border-radius: 10px;
  color: #94a3b8;
  text-decoration: none;
  font-size: 13.5px;
  font-weight: 500;
  transition: background 0.15s, color 0.15s;
  border: none;
  background: transparent;
  width: 100%;
  cursor: pointer;
  font-family: inherit;
  text-align: right;

  &:hover { background: rgba(255,255,255,0.07); color: #f8fafc; }
  &.active { background: #4f46e5; color: #ffffff; font-weight: 600; }
  &.logout-btn { color: #fda4af; &:hover { background: rgba(225,29,72,0.16); color: #fecdd3; } }
}

.sidebar-footer {
  padding: 12px 10px;
  border-top: 1px solid rgba(255,255,255,0.08);
  display: flex;
  flex-direction: column;
  gap: 4px;
}

.main-area {
  flex: 1;
  min-width: 0;
  display: flex;
  flex-direction: column;
}

.topbar {
  height: 64px;
  background: #ffffff;
  border-bottom: 1px solid #e2e8f0;
  padding: 0 24px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  position: sticky;
  top: 0;
  z-index: 30;
}

.topbar-right { display: flex; align-items: center; gap: 12px; }

.mobile-menu-btn {
  display: none;
  background: #f1f5f9;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  padding: 7px;
  cursor: pointer;
  color: #334155;
}

.breadcrumb {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13.5px;
  .crumb-root { color: #64748b; }
  .crumb-sep { color: #cbd5e1; }
  .crumb-current { color: #0f172a; font-weight: 700; }
}

.user-pill {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 6px 12px;
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 999px;
  font-size: 12.5px;
  .user-dot { width: 8px; height: 8px; border-radius: 50%; background: #10b981; }
  .user-name { font-weight: 600; color: #0f172a; }
  .user-role { background: #eef2ff; color: #4338ca; padding: 1px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; }
}

.page-content {
  padding: 24px;
  max-width: 1440px;
  width: 100%;
  margin: 0 auto;
}

.fatal-card {
  background: #ffffff;
  border: 1px solid #fecdd3;
  border-radius: 14px;
  padding: 36px;
  text-align: center;
  h2 { color: #be123c; margin-bottom: 8px; font-size: 18px; }
  p { color: #475569; margin-bottom: 18px; font-size: 14px; }
  .btn-primary {
    display: inline-block;
    background: #4f46e5;
    color: #fff;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
  }
}

.backdrop { display: none; }

@media (max-width: 900px) {
  .mobile-menu-btn { display: inline-flex; }
  .collapse-btn { display: none; }
  .sidebar {
    position: fixed;
    right: 0;
    top: 0;
    transform: translateX(100%);
    &.mobile-open { transform: translateX(0); }
  }
  .backdrop {
    display: block;
    position: fixed;
    inset: 0;
    background: rgba(15,23,42,0.55);
    z-index: 35;
  }
  .page-content { padding: 16px; }
}
</style>
