<script setup lang="ts">
import ProductCard from './ProductCard.vue'
import type { Product } from '@/features/products'

defineProps<{
  products: readonly Product[]
  selectedNames: ReadonlySet<string>
  loading: boolean
}>()

const emit = defineEmits<{
  select: [product: Product]
}>()
</script>

<template>
  <p
    v-if="loading"
    class="text-slate-600"
  >
    Loading products…
  </p>

  <div
    v-else-if="products.length === 0"
    class="rounded-lg bg-white p-6 text-slate-600"
  >
    No products are available.
  </div>

  <div
    v-else
    class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
  >
    <ProductCard
      v-for="product in products"
      :key="product.id ?? product.name"
      :product="product"
      :selected="selectedNames.has(product.name)"
      @click="emit('select', product)"
    />
  </div>
</template>
