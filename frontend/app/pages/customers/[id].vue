<script setup lang="ts">
import type { Customer, CustomerInput } from '~/types/customer'

const route = useRoute()
const api = useApi()
const errors = ref<Record<string, string>>({})
const generalError = ref('')

const { data: customer } = await useAsyncData(`customer-${route.params.id}`,
  () => api<Customer>(`/customers/${route.params.id}`))

async function save(data: CustomerInput) {
  errors.value = {}
  generalError.value = ''
  try {
    await api(`/customers/${route.params.id}`, { method: 'PUT', body: data })
    await navigateTo('/customers')
  } catch (e: any) {
    if (e.data?.errors) {
      errors.value = e.data.errors
    } else {
      generalError.value = e.data?.error ?? 'Beklenmeyen bir hata oluştu.'
    }
  }
}

async function remove() {
  if (!confirm('Bu müşteriyi silmek istediğine emin misin?')) {
    return
  }
  generalError.value = ''
  try {
    await api(`/customers/${route.params.id}`, { method: 'DELETE' })
    await navigateTo('/customers')
  } catch (e: any) {
    generalError.value = e.data?.error ?? 'Beklenmeyen bir hata oluştu.'
  }
}
</script>

<template>
  <div class="p-8">
    <div class="mb-6 flex max-w-xl items-center justify-between">
      <h1 class="text-2xl font-semibold text-gray-900">Müşteriyi düzenle</h1>
      <button @click="remove"
        class="rounded-lg border border-red-300 px-4 py-2.5 text-sm font-semibold text-red-700 shadow-sm hover:bg-red-50">
        Sil
      </button>
    </div>
    <p v-if="generalError" class="mb-4 max-w-xl rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
      {{ generalError }}
    </p>

    <CustomerForm v-if="customer" :initial="customer" :errors="errors" submit-label="Güncelle" @submit="save" />
  </div>
</template>
