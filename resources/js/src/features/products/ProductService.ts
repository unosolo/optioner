import { api } from '@/app/api'
import type { Product } from '@/features/products'

export const ProductService = {
  async list(): Promise<Product[]> {
    const response = await api.get<Product[]>('/products')

    return response.data
    },
}
