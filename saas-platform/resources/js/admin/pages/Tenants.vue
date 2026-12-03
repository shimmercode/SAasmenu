<template>
  <div>
    <h1>مشتریان</h1>
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>شناسه</th>
            <th>زیردامنه</th>
            <th>وضعیت</th>
            <th>تاریخ ایجاد</th>
            <th>عملیات</th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="tenant in tenants" :key="tenant.id">
            <td>{{ tenant.id }}</td>
            <td>{{ tenant.subdomain }}</td>
            <td>
              <span :class="'badge badge-' + tenant.status">{{ tenant.status }}</span>
            </td>
            <td>{{ tenant.created_at }}</td>
            <td>
              <button @click="viewTenant(tenant)">مشاهده</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useApi } from '../../app/composables/useApi'

const { get } = useApi()
const tenants = ref<any[]>([])

onMounted(async () => {
  try {
    const response = await get('/admin/tenants')
    if (response.success) {
      tenants.value = response.data.tenants
    }
  } catch (e) {
    console.error('Failed to fetch tenants', e)
  }
})

function viewTenant(tenant: any) {
  console.log('View tenant', tenant)
}
</script>

<style scoped>
h1 {
  margin-bottom: 30px;
}

.table-wrapper {
  background: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

table {
  width: 100%;
  border-collapse: collapse;
}

thead {
  background: #f8f9fa;
}

th {
  padding: 16px;
  text-align: right;
  font-weight: 600;
  color: #666;
  font-size: 14px;
}

td {
  padding: 16px;
  border-top: 1px solid #e0e0e0;
}

.badge {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
}

.badge-active {
  background: #d4edda;
  color: #155724;
}

.badge-suspended {
  background: #f8d7da;
  color: #721c24;
}

.badge-pending {
  background: #fff3cd;
  color: #856404;
}

button {
  padding: 6px 12px;
  background: #667eea;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 13px;
}
</style>
