import { createApp } from 'vue'
import { createPinia } from 'pinia'
import { createRouter, createWebHistory } from 'vue-router'
import AdminApp from './AdminApp.vue'
import routes from './router'

const app = createApp(AdminApp)
const pinia = createPinia()
const router = createRouter({
  history: createWebHistory('/admin'),
  routes,
})

app.use(pinia)
app.use(router)
app.mount('#admin')
