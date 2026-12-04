<template>
  <div id="app">
    <router-view />
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useAuthStore } from './stores/auth'

const auth = useAuthStore()

onMounted(() => {
  auth.fetchUser()
})
</script>

<style lang="scss">
*, *::before, *::after {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Vazirmatn', Tahoma, system-ui, -apple-system, sans-serif;
  direction: rtl;
  background: #f8fafc;
  color: #0f172a;
  line-height: 1.65;
  -webkit-font-smoothing: antialiased;
}

#app {
  min-height: 100vh;
}
</style>
