import { defineStore } from 'pinia'
import { loginApi, logoutApi, meApi, menuApi } from '@/api/auth'
import type { CurrentUser, MenuItem } from '@/types/api'

interface AuthState {
  token: string
  user: CurrentUser | null
  menus: MenuItem[]
}

export const useAuthStore = defineStore('auth', {
  state: (): AuthState => ({
    token: localStorage.getItem('access_token') || '',
    user: null,
    menus: [],
  }),
  getters: {
    isAuthenticated: (state) => Boolean(state.token),
    can: (state) => (permission: string) => Boolean(state.user?.permissions.includes(permission)),
  },
  actions: {
    async login(email: string, password: string) {
      const response = await loginApi({ email, password })
      this.token = response.data.access_token
      this.user = response.data.user
      localStorage.setItem('access_token', this.token)
    },
    async loadSession() {
      if (!this.token) return
      const [me, menus] = await Promise.all([meApi(), menuApi()])
      this.user = me.data
      this.menus = menus.data
    },
    async loadMenus() {
      const response = await menuApi()
      this.menus = response.data
    },
    async logout() {
      if (this.token) {
        await logoutApi().catch(() => undefined)
      }
      this.token = ''
      this.user = null
      this.menus = []
      localStorage.removeItem('access_token')
    },
  },
})

