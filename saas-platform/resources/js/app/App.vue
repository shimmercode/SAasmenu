<template>
  <div id="app">
    <router-view></router-view>
  </div>
</template>

<script setup lang="ts">
import { onMounted } from 'vue'
import { useAuthStore } from './stores/auth'

const auth = useAuthStore()

onMounted(() => {
  // Initialize auth state
  auth.fetchUser()
})
</script>

<style lang="scss">
@import '@fontsource/vazirmatn/400.css';

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Vazirmatn', system-ui, -apple-system, sans-serif;
  direction: rtl;
  background: #f5f5f5;
}

#app {
  min-height: 100vh;
}
</style>
