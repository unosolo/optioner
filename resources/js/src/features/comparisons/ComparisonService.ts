import { api } from '@/app/api'
import type { ComparisonRequest } from './domain/ComparisonRequest'
import type { ComparisonResult } from './domain/ComparisonResult'

// the service to compare the options
export const ComparisonService = {
    async compare(payload: ComparisonRequest): Promise<ComparisonResult> {
        return (await api.post<ComparisonResult>('/comparisons', payload)).data
    },
}
