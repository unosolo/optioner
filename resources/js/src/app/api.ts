import  axios  from 'axios'

/*
function getCookie(name: string): string | null {
    const value = document.cookie
        .split('; ')
        .find((row) => row.startsWith(`${name}=`))
        ?.split('=')[1];

    return value ? decodeURIComponent(value) : null;
}

const xsrfToken = getCookie('XSRF-TOKEN');
*/

export const api = axios.create({
  baseURL: import.meta.env.VITE_API_URL ?? '/api',
  withCredentials: true,
  withXSRFToken: true,
  headers: {
      'Accept': 'application/json',
      'Content-Type': 'application/json',
    }
})
