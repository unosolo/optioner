import type { ProductSpecs } from '@/features/products'

export type ComparisonOption = {
  name: string
  specs: ProductSpecs
  productId?: number
}
