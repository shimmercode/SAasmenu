<template>
  <div class="admin" dir="rtl" lang="fa">
    <aside class="sidebar">
      <div class="logo">
        <h2>پنل ادمین</h2>
      </div>
      <nav>
        <router-link to="/" class="nav-item">داشبورد</router-link>
        <router-link to="/tenants" class="nav-item">مشتریان</router-link>
        <router-link to="/subscriptions" class="nav-item">اشتراک‌ها</router-link>
        <router-link to="/plans" class="nav-item">پلن‌ها</router-link>
        <router-link to="/payments" class="nav-item">پرداخت‌ها</router-link>
        <router-link to="/themes" class="nav-item">قالب‌ها</router-link>
      </nav>
    </aside>
    
    <main class="content">
      <router-view />
    </main>
  </div>
</template>

<script setup lang="ts">
// Admin app
</script>

<style lang="scss">
.admin {
  display: flex;
  min-height: 100vh;
  background: #f0f2f5;
}

.sidebar {
  width: 260px;
  background: #1a1a2e;
  color: white;
  padding: 20px 0;
  
  .logo {
    padding: 0 20px 30px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
    
    h2 {
      font-size: 20px;
    }
  }
  
  nav {
    padding: 20px 0;
  }
  
  .nav-item {
    display: block;
    padding: 14px 20px;
    color: rgba(255,255,255,0.7);
    text-decoration: none;
    transition: all 0.2s;
    
    &:hover, &.router-link-active {
      background: rgba(255,255,255,0.1);
      color: white;
    }
  }
}

.content {
  flex: 1;
  padding: 30px;
  overflow-y: auto;
}
</style>
