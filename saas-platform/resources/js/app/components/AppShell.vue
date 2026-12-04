<template>
  <div class="app-shell" dir="rtl" lang="fa">
    <div v-if="mobileOpen" class="backdrop" @click="mobileOpen = false"></div>

    <aside :class="['sidebar', { collapsed, 'mobile-open': mobileOpen }]">
      <div class="sidebar-header">
        <div class="brand" v-if="!collapsed">
          <div class="brand-badge">M</div>
          <div>
            <div class="brand-title">منوی دیجیتال</div>
            <div class="brand-sub">پنل مدیریت رستوران</div>
          </div>
        </div>
        <div class="brand-badge" v-else>M</div>
        <button type="button" class="collapse-btn" @click="collapsed = !collapsed">
          <ChevronRight v-if="collapsed" :size="18" />
          <ChevronLeft v-else :size="18" />
        </button>
      </div>

      <nav class="nav-list">
        <router-link to="/dashboard" active-class="active" class="nav-item" @click="mobileOpen = false">
          <LayoutDashboard :size="19" /><span v-if="!collapsed">داشبورد</span>
        </router-link>
        <router-link to="/categories" active-class="active" class="nav-item" @click="mobileOpen = false">
          <FolderTree :size="19" /><span v-if="!collapsed">دسته‌بندی‌ها</span>
        </router-link>
        <router-link to="/products" active-class="active" class="nav-item" @click="mobileOpen = false">
          <UtensilsCrossed :size="19" /><span v-if="!collapsed">محصولات</span>
        </router-link>
        <router-link to="/panel/themes" active-class="active" class="nav-item" @click="mobileOpen = false">
          <Palette :size="19" /><span v-if="!collapsed">گالری و انتخاب قالب</span>
        </router-link>
        <router-link to="/themes" class="nav-item" @click="mobileOpen = false">
          <Globe :size="19" /><span v-if="!collapsed">نمایش دموهای عمومی</span>
        </router-link>
        <router-link to="/restaurant" active-class="active" class="nav-item" @click="mobileOpen = false">
          <Store :size="19" /><span v-if="!collapsed">تنظیمات رستوران</span>
        </router-link>
        <router-link to="/domains" active-class="active" class="nav-item" @click="mobileOpen = false">
          <Globe :size="19" /><span v-if="!collapsed">دامنه و زیردامنه</span>
        </router-link>
        <router-link to="/qr" active-class="active" class="nav-item" @click="mobileOpen = false">
          <QrCode :size="19" /><span v-if="!collapsed">کد QR</span>
        </router-link>
        <router-link to="/media" active-class="active" class="nav-item" @click="mobileOpen = false">
          <ImageIcon :size="19" /><span v-if="!collapsed">فایل‌ها و تصاویر</span>
        </router-link>
        <router-link to="/subscription" active-class="active" class="nav-item" @click="mobileOpen = false">
          <CreditCard :size="19" /><span v-if="!collapsed">اشتراک و پرداخت</span>
        </router-link>
      </nav>

      <div class="sidebar-footer">
        <a v-if="auth.user?.role === 'super-admin'" href="/admin" class="nav-item admin-link">
          <ShieldCheck :size="18" /><span v-if="!collapsed">پنل سوپرادمین</span>
        </a>
        <button type="button" class="nav-item logout-btn" @click="handleLogout">
          <LogOut :size="18" /><span v-if="!collapsed">خروج</span>
        </button>
      </div>
    </aside>

    <div class="main-area">
      <header class="topbar">
        <div class="topbar-right">
          <button type="button" class="mobile-menu-btn" @click="mobileOpen = !mobileOpen">
            <Menu :size="20" />
          </button>
          <div class="breadcrumb">
            <span class="crumb-root">پنل رستوران</span>
            <span class="crumb-sep">/</span>
            <span class="crumb-current">{{ route.meta?.breadcrumb || 'داشبورد' }}</span>
          </div>
        </div>
        <div class="topbar-left">
          <span v-if="auth.user" class="user-pill">{{ auth.user.name }}</span>
        </div>
      </header>

      <main class="page-content">
        <slot />
      </main>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import {
  LayoutDashboard, FolderTree, UtensilsCrossed, Palette, Store, Globe,
  QrCode, Image as ImageIcon, CreditCard, ShieldCheck, LogOut, Menu, ChevronLeft, ChevronRight
} from 'lucide-vue-next'
import { useAuthStore } from '../stores/auth'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const collapsed = ref(false)
const mobileOpen = ref(false)

async function handleLogout() {
  await auth.logout()
  router.push('/login')
}
</script>

<style scoped lang="scss">
.app-shell { display: flex; min-height: 100vh; }
.sidebar {
  width: 256px; background: #0f172a; color: #e2e8f0; display: flex; flex-direction: column;
  flex-shrink: 0; position: sticky; top: 0; height: 100vh; z-index: 40; transition: width 0.2s ease;
  &.collapsed { width: 76px; .sidebar-header { justify-content: center; flex-direction: column; gap: 10px; } .nav-item { justify-content: center; padding: 12px; } }
}
.sidebar-header { padding: 18px 16px; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; justify-content: space-between; }
.brand { display: flex; align-items: center; gap: 10px; }
.brand-badge { width: 36px; height: 36px; border-radius: 10px; background: #4f46e5; color: #fff; display: flex; align-items: center; justify-content: center; font-weight: 700; flex-shrink: 0; }
.brand-title { font-size: 15px; font-weight: 700; color: #fff; }
.brand-sub { font-size: 11px; color: #94a3b8; }
.collapse-btn { background: rgba(255,255,255,0.06); border: 1px solid rgba(255,255,255,0.1); color: #cbd5e1; width: 30px; height: 30px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; }
.nav-list { padding: 14px 10px; display: flex; flex-direction: column; gap: 4px; flex: 1; overflow-y: auto; }
.nav-item {
  display: flex; align-items: center; gap: 11px; padding: 10px 14px; border-radius: 10px; color: #94a3b8;
  text-decoration: none; font-size: 13.5px; font-weight: 500; border: 0; background: transparent; cursor: pointer; font-family: inherit; width: 100%; text-align: right;
  &:hover { background: rgba(255,255,255,0.07); color: #f8fafc; }
  &.active { background: #4f46e5; color: #fff; font-weight: 600; }
  &.admin-link { color: #a5b4fc; }
  &.logout-btn { color: #fda4af; }
}
.sidebar-footer { padding: 12px 10px; border-top: 1px solid rgba(255,255,255,0.08); display: flex; flex-direction: column; gap: 4px; }
.main-area { flex: 1; min-width: 0; display: flex; flex-direction: column; }
.topbar { height: 62px; background: #fff; border-bottom: 1px solid #e2e8f0; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; position: sticky; top: 0; z-index: 30; }
.topbar-right { display: flex; align-items: center; gap: 12px; }
.mobile-menu-btn { display: none; background: #f1f5f9; border: 1px solid #e2e8f0; border-radius: 8px; padding: 7px; cursor: pointer; }
.breadcrumb { display: flex; align-items: center; gap: 8px; font-size: 13.5px; .crumb-root { color: #64748b; } .crumb-sep { color: #cbd5e1; } .crumb-current { color: #0f172a; font-weight: 700; } }
.user-pill { background: #f8fafc; border: 1px solid #e2e8f0; padding: 5px 12px; border-radius: 999px; font-size: 12.5px; font-weight: 600; }
.page-content { padding: 24px; max-width: 1360px; width: 100%; margin: 0 auto; }
.backdrop { display: none; }

@media (max-width: 900px) {
  .mobile-menu-btn { display: inline-flex; }
  .collapse-btn { display: none; }
  .sidebar { position: fixed; right: 0; top: 0; transform: translateX(100%); &.mobile-open { transform: translateX(0); } }
  .backdrop { display: block; position: fixed; inset: 0; background: rgba(15,23,42,0.55); z-index: 35; }
  .page-content { padding: 16px; }
}
</style>
