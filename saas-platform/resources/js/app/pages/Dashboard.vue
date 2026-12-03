<template>
  <div class="dashboard">
    <header>
      <h1>پنل مدیریت</h1>
      <button @click="handleLogout">خروج</button>
    </header>
    
    <main>
      <div class="stats">
        <div class="stat-card">
          <h3>دسته‌بندی‌ها</h3>
          <p>{{ stats.categories }}</p>
        </div>
        <div class="stat-card">
          <h3>محصولات</h3>
          <p>{{ stats.products }}</p>
        </div>
      </div>
      
      <nav class="nav">
        <router-link to="/categories">مدیریت دسته‌بندی‌ها</router-link>
        <router-link to="/products">مدیریت محصولات</router-link>
      </nav>
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useApi } from '../composables/useApi'

const router = useRouter()
const auth = useAuthStore()
const { get } = useApi()

const stats = ref({ categories: 0, products: 0 })

onMounted(async () => {
  if (!auth.isLoggedIn) {
    router.push('/login')
    return
  }
  
  // Fetch stats
  try {
    const response = await get('/admin/dashboard')
    if (response.success) {
      stats.value = response.data
    }
  } catch (e) {
    console.error('Failed to fetch stats', e)
  }
})

async function handleLogout() {
  await auth.logout()
  router.push('/login')
}
</script>

<style scoped>
.dashboard {
  min-height: 100vh;
  background: #f5f5f5;
}

header {
  background: white;
  padding: 20px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

main {
  padding: 40px 20px;
  max-width: 1200px;
  margin: 0 auto;
}

.stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
  margin-bottom: 40px;
}

.stat-card {
  background: white;
  padding: 24px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.stat-card h3 {
  color: #666;
  font-size: 14px;
  margin-bottom: 8px;
}

.stat-card p {
  font-size: 32px;
  font-weight: 700;
  color: #1a1a1a;
}

.nav {
  display: flex;
  gap: 16px;
}

.nav a {
  padding: 12px 24px;
  background: white;
  border-radius: 8px;
  text-decoration: none;
  color: #333;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.nav a:hover {
  background: #667eea;
  color: white;
}

button {
  padding: 8px 20px;
  background: #ff4444;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}
</style>
