<script setup lang="ts">
import type { Vehicle, VehicleInput } from '~/types/vehicle'

const route = useRoute()
const api = useApi()
const errors = ref<Record<string, string>>({})
const generalError = ref('')

const { data: vehicle } = await useAsyncData(`vehicle-${route.params.id}`,
  () => api<Vehicle>(`/vehicles/${route.params.id}`))

async function save(data: VehicleInput) {
  errors.value = {}
  generalError.value = ''
  try {
    await api(`/vehicles/${route.params.id}`, { method: 'PUT', body: data })
    await navigateTo('/vehicles')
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
    <h1 class="mb-6 text-2xl font-semibold text-gray-900">Aracı düzenle</h1>

    <p v-if="generalError" class="mb-4 max-w-xl rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
      {{ generalError }}
    </p>

    <VehicleForm v-if="vehicle" :initial="vehicle" :errors="errors" submit-label="Güncelle" @submit="save" />
  </div>
</template>
