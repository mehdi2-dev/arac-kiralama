export function useApi() {
  const token = useCookie('token')

  return $fetch.create({
    baseURL: 'http://127.0.0.1:8000',
    onRequest({ options }) {
      options.headers.set('Authorization', `Bearer ${token.value}`)
    },
    onResponseError({ response }) {
      if (response.status === 401) {
        token.value = null
        navigateTo('/login')
      }
    },
  })
}
