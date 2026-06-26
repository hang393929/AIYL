import axios from 'axios'
import type { ApiResponse } from '@/types/api'

const http = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL || 'http://localhost:8080/api/v1',
  timeout: 15000,
})

http.interceptors.request.use((config) => {
  const token = localStorage.getItem('access_token')
  config.headers['X-Request-Id'] = crypto.randomUUID()
  if (token) {
    config.headers.Authorization = `Bearer ${token}`
  }
  return config
})

http.interceptors.response.use(
  (response) => response.data,
  (error) => {
    const message = error.response?.data?.message || '网络异常，请稍后重试'
    return Promise.reject(new Error(message))
  },
)

export async function getApi<T>(url: string, params?: unknown): Promise<ApiResponse<T>> {
  return http.get(url, { params }) as unknown as Promise<ApiResponse<T>>
}

export async function postApi<T>(url: string, data?: unknown): Promise<ApiResponse<T>> {
  return http.post(url, data) as unknown as Promise<ApiResponse<T>>
}

