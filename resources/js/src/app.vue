<script setup lang="ts">
import AppHeader from '@/app/presentation/components/AppHeader.vue'
//import AppError from '@/app/components/AppError.vue'
</script>

<template>
  <div class="min-h-screen bg-slate-100 text-slate-900">
    <AppHeader />

    <main class="mx-auto max-w-5xl px-4 py-8">
      <!-- AppError / -->
      <RouterView />
    </main>
  </div>
</template>
