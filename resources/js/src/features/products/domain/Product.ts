export type ProductSpecs = Record<string, string | number>

export type Product = {
  id?: number
  name: string
  specs: ProductSpecs
}
