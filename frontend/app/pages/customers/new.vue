<script setup lang="ts">
import type { CustomerInput } from '~/types/customer'

const api = useApi()
const errors = ref<Record<string, string>>({})
const generalError = ref('')

async function save(data: CustomerInput) {
  errors.value = {}
  generalError.value = ''
  try {
    await api('/customers', { method: 'POST', body: data })
    await navigateTo('/customers')
  } catch (e: any) {
    if (e.data?.errors) {
      errors.value = e.data.errors
    } else {
      generalError.value = e.data?.error ?? 'Beklenmeyen bir hata oluştu.'
    }
  }
}
</script>

<template>
  <div class="p-8">
    <h1 class="mb-6 text-2xl font-semibold text-gray-900">Yeni müşteri</h1>

    <p v-if="generalError" class="mb-4 max-w-xl rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
      {{ generalError }}
    </p>

    <CustomerForm :errors="errors" submit-label="Kaydet" @submit="save" />
  </div>
</template>
