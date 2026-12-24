import { api } from '@/app/api'
import { csrf } from '@/app/csrf'

import type { LoginCredentials } from './domain/LoginCredentials'
import type { User } from '@/features/user'

export const AuthService = {
    async login(credentials: LoginCredentials): Promise<User> {
        await csrf()
        const response = await api.post<User>('/login', credentials);
        return response.data;
    },

    async logout() {
      return (await api.post('/logout')).data
    },

    async getAuthenticatedUser(): Promise<User> {
        const response = await api.get<User>('/user');
        return response.data;
    }
};
