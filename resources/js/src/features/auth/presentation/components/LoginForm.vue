<script setup lang="ts">
import { ref } from 'vue'

defineProps<{
  loading: boolean
}>()

const emit = defineEmits<{
  submit: [
    credentials: {
      email: string
      password: string
    },
  ]
}>()

const email = ref('demo@example.com')
const password = ref('password')

function submit(): void {
  emit('submit', {
    email: email.value,
    password: password.value,
  })
}
</script>

<template>
  <form class="space-y-4" @submit.prevent="submit">
    <div>
      <label
        for="email"
        class="mb-1 block text-sm font-medium text-slate-700"
      >
        Email
      </label>

      <input
        id="email"
        v-model="email"
        required
        autocomplete="email"
        class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
      >
    </div>

    <div>
      <label
        for="password"
        class="mb-1 block text-sm font-medium text-slate-700"
      >
        Password
      </label>

      <input
        id="password"
        v-model="password"
        type="password"
        required
        autocomplete="current-password"
        class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
      >
    </div>

    <button
      type="submit"
      :disabled="loading"
      class="w-full rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
    >
      {{ loading ? 'Signing in…' : 'Sign in' }}
    </button>
  </form>
</template>
