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
@font-face {
  font-family: 'Yekan Bakh';
  src: url('/themes-assets/fonts/YekanBakhFaNum.woff') format('woff'),
       url('/themes-assets/fonts/YekanBakhFaNum.ttf') format('truetype');
  font-weight: 100 900;
  font-style: normal;
  font-display: swap;
}

*, *::before, *::after {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html {
  scroll-behavior: smooth;
}

body {
  font-family: 'Yekan Bakh', 'Vazirmatn', Tahoma, system-ui, -apple-system, sans-serif;
  direction: rtl;
  background: #f8fafc;
  color: #0f172a;
  line-height: 1.7;
  -webkit-font-smoothing: antialiased;
}

#app {
  min-height: 100vh;
}
</style>
