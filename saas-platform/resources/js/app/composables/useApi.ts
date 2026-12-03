import axios, { type AxiosInstance } from 'axios'

const api: AxiosInstance = axios.create({
  baseURL: '/api',
  headers: {
    'Content-Type': 'application/json',
    'Accept': 'application/json',
  },
  withCredentials: true,
})

export function useApi() {
  const get = async (url: string) => {
    const response = await api.get(url)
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

  return { get, post, put, del, api }
}
