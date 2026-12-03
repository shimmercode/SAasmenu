<template>
  <div>
    <h1>داشبورد</h1>
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-value">{{ stats.total_tenants || 0 }}</div>
        <div class="stat-label">کل مشتریان</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ stats.active_tenants || 0 }}</div>
        <div class="stat-label">مشتریان فعال</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ stats.total_users || 0 }}</div>
        <div class="stat-label">کل کاربران</div>
      </div>
      <div class="stat-card">
        <div class="stat-value">{{ stats.active_subscriptions || 0 }}</div>
        <div class="stat-label">اشتراک‌های فعال</div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useApi } from '../../app/composables/useApi'

const { get } = useApi()
const stats = ref<any>({})

onMounted(async () => {
  try {
    const response = await get('/admin/dashboard')
    if (response.success) {
      stats.value = response.data
    }
  } catch (e) {
    console.error('Failed to fetch stats', e)
  }
})
</script>

<style scoped>
h1 {
  margin-bottom: 30px;
  font-size: 28px;
}

.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 20px;
}

.stat-card {
  background: white;
  padding: 24px;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.stat-value {
  font-size: 36px;
  font-weight: 700;
  color: #667eea;
  margin-bottom: 8px;
}

.stat-label {
  color: #666;
  font-size: 14px;
}
</style>
