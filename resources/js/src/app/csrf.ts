import { api } from '@/app/api'

let csrfInitialized = false

export async function csrf() {
    if (csrfInitialized) return

    await api.get(`/sanctum/csrf-cookie`)

    csrfInitialized = true
}
