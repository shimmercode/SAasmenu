<template>
  <AppShell>
    <div class="page-head">
      <div>
        <h1>دامنه‌ها و زیردامنه</h1>
        <p class="subtitle">اتصال دامنه اختصاصی یا مدیریت زیردامنه منوی آنلاین</p>
      </div>
    </div>

    <div v-if="feedback" class="alert-success">{{ feedback }}</div>
    <div v-if="error" class="alert-error">{{ error }}</div>

    <form @submit.prevent="addDomain" class="panel add-form">
      <input v-model="newDomain" required dir="ltr" placeholder="menu.myrestaurant.ir">
      <button type="submit" class="btn-primary" :disabled="saving">
        {{ saving ? 'در حال ثبت...' : '+ افزودن دامنه' }}
      </button>
    </form>

    <div v-if="loading" class="empty-box">در حال بارگذاری...</div>
    <div v-else-if="domains.length === 0" class="empty-box">دامنه اختصاصی ثبت نشده است.</div>
    <div v-else class="table-card">
      <table>
        <thead>
          <tr><th>دامنه</th><th>وضعیت</th><th>عملیات</th></tr>
        </thead>
        <tbody>
          <tr v-for="d in domains" :key="d.id">
            <td dir="ltr"><strong>{{ d.domain }}</strong></td>
            <td>{{ d.status === 'verified' ? 'تاییدشده' : 'در انتظار DNS' }}</td>
            <td class="actions-cell">
              <button v-if="d.status !== 'verified'" type="button" class="btn-sm" @click="verifyDomain(d)">بررسی DNS</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AppShell from '../components/AppShell.vue'
import { useApi } from '../composables/useApi'

const { get, post, extractErrorMessage } = useApi()
const domains = ref<any[]>([])
const newDomain = ref('')
const loading = ref(true)
const saving = ref(false)
const error = ref('')
const feedback = ref('')

async function load() {
  loading.value = true
  try {
    const res = await get('/domains')
    if (res?.success) domains.value = res.data?.domains || []
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function addDomain() {
  saving.value = true
  error.value = ''
  feedback.value = ''
  try {
    const res = await post('/domains', { type: 'custom', domain: newDomain.value })
    if (res?.success) {
      newDomain.value = ''
      feedback.value = 'دامنه ثبت شد.'
      await load()
    }
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    saving.value = false
  }
}

async function verifyDomain(d: any) {
  try {
    await post(`/domains/${d.id}/verify`, {})
    feedback.value = 'بررسی DNS انجام شد.'
    await load()
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  }
}

onMounted(load)
</script>

<style scoped lang="scss">
.page-head { margin-bottom: 18px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.add-form { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; display: flex; gap: 10px; margin-bottom: 16px; input { flex: 1; padding: 9px 12px; border: 1px solid #cbd5e1; border-radius: 8px; font-family: inherit; } }
.btn-primary { background: #4f46e5; color: #fff; border: 0; border-radius: 9px; padding: 9px 18px; font-family: inherit; font-weight: 600; cursor: pointer; }
.btn-sm { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 7px; font-size: 12px; cursor: pointer; font-family: inherit; &.danger { background: #fff1f2; border-color: #fecdd3; color: #be123c; } }
.alert-success { background: #ecfdf5; color: #065f46; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.alert-error { background: #fff1f2; color: #be123c; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.table-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
th, td { padding: 12px 14px; border-bottom: 1px solid #f1f5f9; text-align: right; font-size: 13px; }
th { background: #f8fafc; }
.actions-cell { display: flex; gap: 6px; }
</style>
