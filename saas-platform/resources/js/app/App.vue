<template>
  <div dir="rtl" lang="fa">
    <router-view />
  </div>
</template>

<script setup lang="ts">
// Main app component
</script>

<style lang="scss">
@import '@fontsource/vazirmatn';

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Vazirmatn', system-ui, -apple-system, sans-serif;
  direction: rtl;
}
</style>
