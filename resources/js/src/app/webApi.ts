import  axios  from 'axios'

export const webApi = axios.create({
    baseURL: import.meta.env.VITE_FRONTEND_URL,
    withCredentials: false,
    withXSRFToken: true,
    headers: {
        Accept: 'application/json',
    },
});
