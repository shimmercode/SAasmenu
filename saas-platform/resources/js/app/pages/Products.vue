<template>
  <div class="page">
    <header>
      <h1>مدیریت محصولات</h1>
      <button @click="showCreateModal = true">+ محصول جدید</button>
    </header>
    
    <main>
      <div class="empty">
        <p>مدیریت محصولات در حال توسعه است</p>
      </div>
    </main>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'

const showCreateModal = ref(false)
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

.empty {
  text-align: center;
  padding: 60px;
  color: #666;
}

button {
  padding: 10px 20px;
  background: #667eea;
  color: white;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  font-weight: 600;
}
</style>
