<template>
  <AppShell>
    <div class="page-head">
      <div>
        <h1>مدیریت فایل‌ها و تصاویر</h1>
        <p class="subtitle">آپلود و مدیریت تصاویر غذاها، لوگو و بنرهای رستوران</p>
      </div>
      <label class="btn-primary">
        {{ uploading ? 'در حال آپلود...' : '+ آپلود تصویر' }}
        <input type="file" accept="image/jpeg,image/png,image/webp,image/gif" hidden @change="uploadFile">
      </label>
    </div>

    <div v-if="error" class="alert-error">{{ error }}</div>
    <div v-if="loading" class="empty-box">در حال بارگذاری...</div>
    <div v-else-if="files.length === 0" class="empty-box">هنوز تصویری آپلود نشده است.</div>
    <div v-else class="media-grid">
      <div v-for="f in files" :key="f.id" class="media-card">
        <img :src="f.url" :alt="f.original_filename || 'file'">
        <div class="media-foot">
          <span>{{ f.original_filename || f.filename || 'تصویر' }}</span>
          <button type="button" class="btn-sm danger" @click="removeFile(f)">حذف</button>
        </div>
      </div>
    </div>
  </AppShell>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import AppShell from '../components/AppShell.vue'
import { useApi } from '../composables/useApi'

const { get, upload, del, extractErrorMessage } = useApi()
const files = ref<any[]>([])
const loading = ref(true)
const uploading = ref(false)
const error = ref('')

async function load() {
  loading.value = true
  try {
    const res = await get('/media')
    if (res?.success) files.value = res.data?.files || []
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    loading.value = false
  }
}

async function uploadFile(ev: Event) {
  const input = ev.target as HTMLInputElement
  const file = input.files?.[0]
  if (!file) return
  uploading.value = true
  error.value = ''
  try {
    const fd = new FormData()
    fd.append('file', file)
    await upload('/media/upload', fd)
    await load()
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  } finally {
    uploading.value = false
    input.value = ''
  }
}

async function removeFile(f: any) {
  if (!window.confirm('این تصویر حذف شود؟')) return
  try {
    await del(`/media/${f.id}`)
    await load()
  } catch (e: any) {
    error.value = extractErrorMessage(e)
  }
}

onMounted(load)
</script>

<style scoped lang="scss">
.page-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; margin-bottom: 18px; h1 { font-size: 22px; font-weight: 700; } .subtitle { font-size: 13.5px; color: #64748b; margin-top: 4px; } }
.btn-primary { background: #4f46e5; color: #fff; border: 0; border-radius: 9px; padding: 9px 18px; font-family: inherit; font-weight: 600; cursor: pointer; }
.btn-sm.danger { background: #fff1f2; border: 1px solid #fecdd3; color: #be123c; padding: 4px 10px; border-radius: 7px; font-size: 12px; cursor: pointer; font-family: inherit; }
.alert-error { background: #fff1f2; color: #be123c; padding: 11px 15px; border-radius: 9px; margin-bottom: 14px; font-size: 13px; }
.empty-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 48px; text-align: center; color: #64748b; }
.media-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(210px, 1fr)); gap: 16px; }
.media-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; img { width: 100%; height: 150px; object-fit: cover; } }
.media-foot { padding: 10px; display: flex; justify-content: space-between; align-items: center; gap: 8px; span { font-size: 12px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; } }
</style>
