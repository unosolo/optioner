<script setup lang="ts">
import { useRouter } from 'vue-router'
import { useAuth } from '@/features/auth'

const router = useRouter()
const auth = useAuth()

async function logout(): Promise<void> {
  await auth.logout()
  await router.push({ name: 'login' })
}
</script>

<template>
  <header class="border-b border-slate-200 bg-white">
    <div
      class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4"
    >
      <RouterLink
        to="/comparison/catalog"
        class="text-xl font-bold text-slate-900"
      >
        Compare My Options
      </RouterLink>

      <button
        v-if="auth.isAuthenticated.value"
        type="button"
        class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-700"
        @click="logout"
      >
        Log out
      </button>
    </div>
  </header>
</template>
