<template>
  <AppShell>
    <div class="page-head">
      <div>
        <h1>کد QR منو و میزها</h1>
        <p class="subtitle">تولید و دانلود کد QR منوی عمومی یا برچسب هر میز</p>
      </div>
      <button type="button" class="btn-primary" @click="generateQr" :disabled="generating">
        {{ generating ? 'در حال ساخت...' : '+ ساخت QR جدید' }}
      </button>
    </div>

    <div v-if="error" class="alert-error">{{ error }}</div>
    <div v-if="loading" class="empty-box">در حال بارگذاری...</div>
    <div v-else-if="items.length === 0" class="empty-box">کد QR ثبت نشده است.</div>
    <div v-else class="qr-grid">
      <div v-for="q in items" :key="q.id" class="qr-card">
        <img v-if="q.file_path" :src="q.file_path" alt="QR Code">
        <div class="qr-meta">
          <strong dir="ltr">{{ q.content || 'منوی دیجیتال' }}</strong>
          <a :href="`/api/qr/${q.id}/download`" class="btn-sm">دانلود</a>
        </div>
      </div>
    </div>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AppShell from '../components/AppShell.vue'
import { useApi } from '../composables/useApi'

const { get, post, extractErrorMessage } = useApi()
const items = ref<any[]>([])
const loading = ref(true)
const generating = ref(false)
const error = ref('')

async function load() {
  loading.value = true
  try {
    const res = await get('/qr')
    if (res?.success) items.value = res.data?.qr_codes || []
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function generateQr() {
  generating.value = true
  error.value = ''
  try {
    await post('/qr/generate', { format: 'png' })
    await load()
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    generating.value = false
  }
}

onMounted(load)
</script>

<style scoped lang="scss">
.page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.btn-primary { background: #4f46e5; color: #fff; border: 0; border-radius: 9px; padding: 9px 18px; font-family: inherit; font-weight: 600; cursor: pointer; }
.btn-sm { background: #f1f5f9; border: 1px solid #cbd5e1; padding: 5px 10px; border-radius: 7px; font-size: 12px; cursor: pointer; text-decoration: none; color: #0f172a; font-family: inherit; &.danger { background: #fff1f2; border-color: #fecdd3; color: #be123c; } }
.alert-error { background: #fff1f2; color: #be123c; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.qr-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; }
.qr-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 16px; display: flex; flex-direction: column; align-items: center; gap: 10px; img { width: 160px; height: 160px; object-fit: contain; } }
.qr-meta { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; justify-content: center; }
</style>
