import { readonly, ref } from 'vue'
import { getApiErrorMessage } from '@/app/errors'
import { ProductService as productsApi } from './ProductService'
import type { Product } from '@/features/products'

const products = ref<Product[]>([])
const loading = ref(false)
const error = ref('')

export function useProducts() {
  async function loadProducts(): Promise<void> {
    if (products.value.length > 0) {
      return
    }

    loading.value = true
    error.value = ''

    try {
      products.value = await productsApi.list()
    } catch (exception) {
      error.value = getApiErrorMessage(
        exception,
        'Could not load the product catalog.',
      )
    } finally {
      loading.value = false
    }
  }

  function clearProducts(): void {
    products.value = []
    error.value = ''
  }

  return {
    products: readonly(products),
    loading: readonly(loading),
    error: readonly(error),
    loadProducts,
    clearProducts,
  }
}
