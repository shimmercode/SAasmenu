import { defineStore } from 'pinia'
import { ref } from 'vue'
import { useApi } from '../composables/useApi'

interface Category {
  id: number
  tenant_id: number
  name: string
  description: string | null
  sort_order: number
  is_visible: boolean
}

export const useCategoryStore = defineStore('categories', () => {
  const categories = ref<Category[]>([])
  const { get, post, put, del } = useApi()

  async function fetch() {
    const response = await get('/categories')
    if (response.success) {
      categories.value = response.data.categories
    }
  }

  async function create(data: { name: string; description?: string }) {
    const response = await post('/categories', data)
    if (response.success) {
      categories.value.push(response.data)
    }
    return response
  }

  async function update(id: number, data: Partial<Category>) {
    const response = await put(`/categories/${id}`, data)
    if (response.success) {
      const idx = categories.value.findIndex(c => c.id === id)
      if (idx !== -1) categories.value[idx] = response.data
    }
    return response
  }

  async function remove(id: number) {
    const response = await del(`/categories/${id}`)
    if (response.success) {
      categories.value = categories.value.filter(c => c.id !== id)
    }
    return response
  }

  return { categories, fetch, create, update, remove }
})
