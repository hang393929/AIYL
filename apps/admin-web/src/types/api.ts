export interface ApiResponse<T> {
  success: boolean
  code: string
  message: string
  data: T
}

export interface MenuItem {
  id: number
  title: string
  code: string
  path: string
  icon?: string
  children: MenuItem[]
  buttons?: string[]
}

export interface CurrentUser {
  id: number
  name: string
  email: string
  organization_name: string
  roles: string[]
  permissions: string[]
  data_scopes: string[]
}

