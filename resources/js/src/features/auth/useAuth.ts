import { computed, readonly, ref } from 'vue'
import { AuthService as authApi, LoginCredentials } from '@/features/auth'
import type { User } from '@/features/user'

const user = ref<User | null>(null)
const loading = ref(false)
const initialized = ref(false)

export function useAuth() {
  const isAuthenticated = computed(() => user.value !== null)

  async function loadUser(): Promise<void> {
    loading.value = true

    try {
      user.value = await authApi.getAuthenticatedUser()
    } catch {
      user.value = null
    } finally {
      loading.value = false
      initialized.value = true
    }
  }

  async function login(credentials: LoginCredentials): Promise<void> {
    loading.value = true

    try {
      user.value = await authApi.login(credentials)
    } finally {
      loading.value = false
    }
  }

  async function logout(): Promise<void> {
    try {
      await authApi.logout()
    } finally {
      user.value = null
    }
  }

  return {
    user: readonly(user),
    loading: readonly(loading),
    initialized: readonly(initialized),
    isAuthenticated,
    loadUser,
    login,
    logout,
  }
}
