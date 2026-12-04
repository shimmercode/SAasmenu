import { createApp } from 'vue'
import { createPinia } from 'pinia'
import { createRouter, createWebHistory } from 'vue-router'
import '@fontsource/vazirmatn/400.css'
import '@fontsource/vazirmatn/500.css'
import '@fontsource/vazirmatn/700.css'
import AdminApp from './AdminApp.vue'
import routes from './router'

const app = createApp(AdminApp)
const pinia = createPinia()
const router = createRouter({
  history: createWebHistory('/admin'),
  routes,
})

router.onError((err) => {
  console.error('Admin router error:', err)
})

app.config.errorHandler = (err) => {
  console.error('Admin runtime error:', err)
}

app.use(pinia)
app.use(router)
app.mount('#admin')
