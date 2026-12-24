<script setup lang="ts">
import { ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { LoginCredentials, useAuth } from '@/features/auth'
import { getApiErrorMessage } from '@/app/errors'
import LoginForm from './components/LoginForm.vue'

const router = useRouter()
const route = useRoute()
const auth = useAuth()

const error = ref('')

async function submit(credentials: LoginCredentials): Promise<void> {
  error.value = ''

  try {
    await auth.login(credentials)

    const redirect =
      typeof route.query.redirect === 'string'
        ? route.query.redirect
        : '/comparison/catalog'

    await router.push(redirect)
  } catch (exception) {
    error.value = getApiErrorMessage(
      exception,
      'Login failed. Please check your credentials.',
    )
  }
}
</script>

<template>
  <section class="mx-auto max-w-md">
    <div class="rounded-xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
      <h1 class="mb-6 text-2xl font-bold">Sign in</h1>

      <p
        v-if="error"
        class="mb-4 rounded-lg bg-red-50 p-3 text-sm text-red-700"
      >
        {{ error }}
      </p>

      <LoginForm
        :loading="auth.loading.value"
        @submit="submit"
      />

      <p class="mt-4 text-sm text-slate-500">
        Demo: demo@example.com / password
      </p>
    </div>
  </section>
</template>
