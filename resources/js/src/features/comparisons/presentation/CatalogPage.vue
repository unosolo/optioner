<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import ProductCatalog from '@/features/products/presentation/components/ProductCatalog.vue'
import { useProducts } from '@/features/products'
import { useComparison } from '@/features/comparisons'

const router = useRouter()
const products = useProducts()
const comparison = useComparison()

const combinedError = computed(
  () =>
    products.error.value ||
    comparison.error.value,
)

onMounted(() => {
  products.loadProducts()
})

function toggleProduct(product: {
  id?: number
  name: string
  specs: Record<string, string | number>
}): void {
  comparison.toggleProduct(product)
}

function continueToSetup(): void {
  if (!comparison.hasMinimumOptions.value) {
    return
  }

  router.push({
    name: 'comparison.setup',
  })
}
</script>

<template>
  <section>
    <h1 class="text-3xl font-bold">
      Choose your options
    </h1>

    <p class="mt-2 text-slate-600">
      Select between two and three products.
    </p>

    <p
      v-if="combinedError"
      class="mt-4 rounded-lg bg-red-50 p-3 text-red-700"
    >
      {{ combinedError }}
    </p>

    <ProductCatalog
      :products="products.products.value"
      :selected-names="comparison.optionNames.value"
      :loading="products.loading.value"
      @select="toggleProduct"
    />

    <div class="mt-6 flex justify-end">
      <button
        type="button"
        :disabled="!comparison.hasMinimumOptions.value"
        class="rounded-lg bg-blue-600 px-5 py-2 text-white disabled:opacity-50"
        @click="continueToSetup"
      >
        Continue
        ({{ comparison.options.value.length }} selected)
      </button>
    </div>
  </section>
</template>
