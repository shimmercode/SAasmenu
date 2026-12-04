import axios, { type AxiosInstance } from 'axios'

const api: AxiosInstance = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  withCredentials: true,
})

export function extractErrorMessage(err: any, fallback = 'خطا در ارتباط با سرور'): string {
  const data = err?.response?.data
  if (data) {
    if (typeof data.error === 'string' && data.error.trim() !== '') {
      return data.error
    }
    if (typeof data.message === 'string' && data.message.trim() !== '') {
      return data.message
    }
    if (data.errors && typeof data.errors === 'object') {
      const first = Object.values(data.errors)[0]
      if (typeof first === 'string') return first
    }
  }
  return err?.message || fallback
}

export function useApi() {
  const get = async (url: string, params?: Record<string, any>) => {
    const response = await api.get(url, params ? { params } : undefined)
    return response.data
  }

  const post = async (url: string, data: any = {}) => {
    const response = await api.post(url, data)
    return response.data
  }

  const put = async (url: string, data: any = {}) => {
    const response = await api.put(url, data)
    return response.data
  }

  const del = async (url: string) => {
    const response = await api.delete(url)
    return response.data
  }

  const upload = async (url: string, file: File, fieldName = 'file') => {
    const formData = new FormData()
    formData.append(fieldName, file)
    const response = await api.post(url, formData, {
      headers: {
        'Content-Type': 'multipart/form-data',
      },
    })
    return response.data
  }

  return { get, post, put, del, upload, api, extractErrorMessage }
}
