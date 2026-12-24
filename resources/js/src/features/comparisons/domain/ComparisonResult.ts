import { ComparisonOption } from './ComparisonOption'

export type ComparisonResult = {
  source: 'sample' | 'ai'
  recommendation: string
  reasoning: string
  options: ComparisonOption[]
  tradeoffs: string[]
}
