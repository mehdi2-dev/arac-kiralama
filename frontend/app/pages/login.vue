<script setup lang="ts">
definePageMeta({ layout: false })
const email = ref('')
const password = ref('')
const error = ref('')
const token = useCookie('token')

async function login() {
  error.value = ''
  try {
    const res = await $fetch<{ token: string }>('http://127.0.0.1:8000/api/login', {
      method: 'POST',
      body: { email: email.value, password: password.value },
    })
    token.value = res.token
    await navigateTo('/')
  } catch {
    error.value = 'E-posta veya şifre hatalı.'
  }
}
</script>

<template>
  <div class="min-h-screen flex items-center justify-center bg-gray-50">
    <form @submit.prevent="login" class="w-full max-w-sm bg-white border border-gray-200 rounded-xl shadow-sm p-8 space-y-5">
      <h1 class="text-xl font-semibold text-gray-900">Giriş yap</h1>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">E-posta</label>
        <input v-model="email" type="email" required
          class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 shadow-sm focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-300">
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1.5">Şifre</label>
        <input v-model="password" type="password" required
          class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 shadow-sm focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-300">
      </div>

      <p v-if="error" class="text-sm text-red-600">{{ error }}</p>

      <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        Giriş yap
      </button>
    </form>
  </div>
</template>
