import { getApi, postApi } from './http'
import type { CurrentUser, MenuItem } from '@/types/api'

export interface LoginResult {
  access_token: string
  token_type: string
  expires_in: number
  user: CurrentUser
}

export function loginApi(payload: { email: string; password: string }) {
  return postApi<LoginResult>('/auth/login', payload)
}

export function meApi() {
  return getApi<CurrentUser>('/auth/me')
}

export function logoutApi() {
  return postApi<null>('/auth/logout')
}

export function menuApi() {
  return getApi<MenuItem[]>('/menus')
}

