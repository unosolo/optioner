import { computed, readonly, ref } from 'vue'
import { getApiErrorMessage } from '@/app/errors'
import { ComparisonService as comparisonApi } from './ComparisonService'
import type {
    ComparisonOption,
    ComparisonResult,
    ProductLike,
} from '@/features/comparisons'

const options = ref<ComparisonOption[]>([])
const need = ref('')
const result = ref<ComparisonResult | null>(null)
const loading = ref(false)
const error = ref('')

export function useComparison() {
  const optionNames = computed(
    () => new Set(options.value.map((option) => option.name)),
  )

  const canAddOption = computed(
    () => options.value.length < 3,
  )

  const hasMinimumOptions = computed(
    () => options.value.length >= 2,
  )

  const canCompare = computed(
    () =>
      hasMinimumOptions.value &&
      need.value.trim().length > 0,
  )

  function toComparisonOption(
    product: {
      id?: number
      name: string
      specs: Record<string, string | number>
    },
  ): ComparisonOption {
    return {
      productId: product.id,
      name: product.name,
      specs: product.specs,
    }
  }

  function addProduct(product: ProductLike): boolean {
    return addOption(toComparisonOption(product))
  }

  function addOption(option: ComparisonOption): boolean {
    if (!canAddOption.value) {
      error.value = 'Choose up to three options.'
      return false
    }

    if (optionNames.value.has(option.name)) {
      removeOption(option.name)
      return true
    }

    options.value.push(option)
    error.value = ''

    return true
  }

  function removeOption(name: string): void {
    options.value = options.value.filter(
      (option) => option.name !== name,
    )
  }

  function toggleProduct(product: ProductLike): void {
    addProduct(product)
  }

  function setNeed(value: string): void {
    need.value = value
  }

  function addManualOption(
    name: string,
    specsJson: string,
  ): boolean {
    const trimmedName = name.trim()

    if (!trimmedName) {
      error.value = 'Enter an option name.'
      return false
    }

    let specs: Record<string, string | number> = {}

    try {
      specs = specsJson.trim()
        ? JSON.parse(specsJson)
        : {}
    } catch {
      error.value =
        'Specs must be valid JSON, for example {"ram":"16 GB"}.'

      return false
    }

    return addOption({
      name: trimmedName,
      specs,
    })
  }

  async function compare(): Promise<boolean> {
    if (!canCompare.value) {
      error.value =
        'Select at least two options and describe your needs.'

      return false
    }

    loading.value = true
    error.value = ''

    try {
      result.value = await comparisonApi.compare({
        need: need.value.trim(),
        options: options.value,
      })

      return true
    } catch (exception) {
      error.value = getApiErrorMessage(
        exception,
        'Could not compare these options.',
      )

      return false
    } finally {
      loading.value = false
    }
  }

  function reset(): void {
    options.value = []
    need.value = ''
    result.value = null
    error.value = ''
  }

  return {
    options: readonly(options),
    optionNames,
    need: readonly(need),
    result: readonly(result),
    loading: readonly(loading),
    error: readonly(error),
    canAddOption,
    hasMinimumOptions,
    canCompare,
    addProduct,
    addOption,
    removeOption,
    toggleProduct,
    setNeed,
    addManualOption,
    compare,
    reset,
  }
}
