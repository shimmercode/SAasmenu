import { createApp } from 'vue'
import { createPinia } from 'pinia'
import { createRouter, createWebHistory } from 'vue-router'
import '@fontsource/vazirmatn/400.css'
import '@fontsource/vazirmatn/500.css'
import '@fontsource/vazirmatn/700.css'
import App from './App.vue'
import routes from './router'
import { useAuthStore } from './stores/auth'

const app = createApp(App)
const pinia = createPinia()
const router = createRouter({
  history: createWebHistory(),
  routes,
})

router.beforeEach(async (to) => {
  const auth = useAuthStore(pinia)
  if (to.meta?.requiresAuth && !auth.isLoggedIn) {
    await auth.fetchUser()
    if (!auth.isLoggedIn) {
      return { path: '/login' }
    }
  }
  return true
})

router.onError((err) => {
  console.error('App router error:', err)
})

app.config.errorHandler = (err) => {
  console.error('App runtime error:', err)
}

app.use(pinia)
app.use(router)
app.mount('#app')
