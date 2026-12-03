import { defineStore } from 'pinia'
import { ref, computed } from 'vue'
import { useApi } from '../composables/useApi'

interface User {
  id: number
  name: string
  email: string
  role: string
  tenant_id: number | null
}

export const useAuthStore = defineStore('auth', () => {
  const user = ref<User | null>(null)
  const { get, post } = useApi()

  const isLoggedIn = computed(() => !!user.value)
  const isAdmin = computed(() => user.value?.role === 'admin' || user.value?.role === 'super-admin')

  async function login(email: string, password: string) {
    const response = await post('/auth/login', { email, password })
    if (response.success) {
      user.value = response.data.user
    }
    return response
  }

  async function register(data: { name: string; email: string; password: string; password_confirmation: string }) {
    const response = await post('/auth/register', data)
    if (response.success) {
      user.value = response.data.user
    }
    return response
  }

  async function logout() {
    await post('/auth/logout')
    user.value = null
  }

  async function fetchUser() {
    try {
      const response = await get('/auth/me')
      if (response.success) {
        user.value = response.data.user
      }
    } catch (e) {
      user.value = null
    }
  }

  return { user, isLoggedIn, isAdmin, login, register, logout, fetchUser }
})
