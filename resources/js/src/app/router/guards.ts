import router from './index'
import { useAuth } from '@/features/auth'

let userLoaded = false

router.beforeEach(async (to) => {
  const auth = useAuth()

  if (!userLoaded) {
    await auth.loadUser()
    userLoaded = true
  }

  if (to.meta.requiresAuth && !auth.isAuthenticated.value) {
    return {
      name: 'login',
      query: {
        redirect: to.fullPath,
      },
    }
  }

  if (to.meta.guestOnly && auth.isAuthenticated.value) {
    return {
      name: 'comparison.catalog',
    }
  }

  return true
})
