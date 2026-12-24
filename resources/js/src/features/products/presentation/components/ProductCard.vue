<script setup lang="ts">
import type { Product } from '@/features/products'

defineProps<{
  product: Product
  selected?: boolean
}>()

const emit = defineEmits<{
  click: []
}>()
</script>

<template>
  <button
    type="button"
    class="rounded-xl border bg-white p-4 text-left shadow-sm transition hover:shadow-md"
    :class="
      selected
        ? 'border-blue-600 ring-2 ring-blue-200'
        : 'border-slate-200'
    "
    @click="emit('click')"
  >
    <strong class="block text-lg">
      {{ product.name }}
    </strong>

    <span
      v-for="(value, key) in product.specs"
      :key="key"
      class="mt-2 block text-sm text-slate-600"
    >
      {{ key }}: {{ value }}
    </span>
  </button>
</template>
