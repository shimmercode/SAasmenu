<template>
  <div class="page">
    <header>
      <h1>مدیریت دسته‌بندی‌ها</h1>
      <button @click="showCreateModal = true">+ دسته‌بندی جدید</button>
    </header>
    
    <main>
      <div v-if="loading" class="loading">در حال بارگذاری...</div>
      
      <div v-else-if="categories.length === 0" class="empty">
        <p>هنوز دسته‌بندی‌ای ایجاد نشده</p>
      </div>
      
      <div v-else class="list">
        <div v-for="cat in categories" :key="cat.id" class="item">
          <div class="info">
            <h3>{{ cat.name }}</h3>
            <p>{{ cat.description || 'بدون توضیحات' }}</p>
          </div>
          <div class="actions">
            <button @click="editCategory(cat)">ویرایش</button>
            <button @click="deleteCategory(cat.id)" class="danger">حذف</button>
          </div>
        </div>
      </div>
    </main>
    
    <!-- Create Modal -->
    <div v-if="showCreateModal" class="modal" @click.self="showCreateModal = false">
      <div class="modal-content">
        <h2>دسته‌بندی جدید</h2>
        <form @submit.prevent="createCategory">
          <div class="form-group">
            <label>نام</label>
            <input v-model="newCategory.name" required>
          </div>
          <div class="form-group">
            <label>توضیحات</label>
            <textarea v-model="newCategory.description"></textarea>
          </div>
          <div class="form-actions">
            <button type="button" @click="showCreateModal = false">انصراف</button>
            <button type="submit">ایجاد</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref, onMounted } from 'vue'
import { useCategoryStore } from '../stores/categories'

const store = useCategoryStore()
const categories = ref<any[]>([])
const loading = ref(true)
const showCreateModal = ref(false)
const newCategory = ref({ name: '', description: '' })

onMounted(async () => {
  await store.fetch()
  categories.value = store.categories
  loading.value = false
})

async function createCategory() {
  await store.create(newCategory.value)
  categories.value = store.categories
  newCategory.value = { name: '', description: '' }
  showCreateModal.value = false
}

function editCategory(cat: any) {
  // TODO: Implement edit
  console.log('Edit', cat)
}

async function deleteCategory(id: number) {
  if (confirm('آیا مطمئن هستید؟')) {
    await store.remove(id)
    categories.value = store.categories
  }
}
</script>

<style scoped>
.page {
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

.list {
  display: flex;
  flex-direction: column;
  gap: 16px;
}

.item {
  background: white;
  padding: 20px;
  border-radius: 12px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.item h3 {
  margin-bottom: 4px;
}

.item p {
  color: #666;
  font-size: 14px;
}

.actions {
  display: flex;
  gap: 8px;
}

button {
  padding: 8px 16px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  background: #667eea;
  color: white;
}

button.danger {
  background: #ff4444;
}

.modal {
  position: fixed;
  inset: 0;
  background: rgba(0,0,0,0.5);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 100;
}

.modal-content {
  background: white;
  padding: 32px;
  border-radius: 16px;
  width: 100%;
  max-width: 500px;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 500;
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 12px;
  border: 2px solid #e0e0e0;
  border-radius: 8px;
}

.form-actions {
  display: flex;
  gap: 12px;
  justify-content: flex-end;
}
</style>
