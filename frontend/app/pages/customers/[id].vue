<script setup lang="ts">
import type { Customer, CustomerInput } from '~/types/customer'
import type { Rental } from '~/types/rental'

const route = useRoute()
const api = useApi()
const errors = ref<Record<string, string>>({})
const generalError = ref('')

const { data: customer } = await useAsyncData(`customer-${route.params.id}`,
  () => api<Customer>(`/customers/${route.params.id}`))

const { data: rentals } = await useAsyncData(`customer-rentals-${route.params.id}`,
() => api<Rental[]>(`/customers/${route.params.id}/rentals`))

const statusLabels = {
  active: 'Aktif',
  completed: 'Tamamlandı',
}

const statusClasses = {
  active: 'bg-blue-50 text-blue-700 ring-blue-600/20',
  completed: 'bg-green-50 text-green-700 ring-green-600/20',
}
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

    <h2 class="mt-10 mb-4 text-lg font-semibold text-gray-900">Kiralama geçmişi</h2>

    <p v-if="!rentals?.length" class="text-sm text-gray-500">Henüz kiralama yok.</p>

    <div v-else class="max-w-3xl overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr class="text-left text-xs font-medium text-gray-500">
            <th class="px-6 py-3">Plaka</th>
            <th class="px-6 py-3">Başlangıç</th>
            <th class="px-6 py-3">İade</th>
            <th class="px-6 py-3">Durum</th>
            <th class="px-6 py-3 text-right">Toplam</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-sm">
          <tr v-for="rental in rentals" :key="rental.id">
            <td class="px-6 py-4 font-medium text-gray-900">{{ rental.vehiclePlate }}</td>
            <td class="px-6 py-4 text-gray-600">{{ rental.startedAt }}</td>
            <td class="px-6 py-4 text-gray-600">{{ rental.returnedAt ?? '—' }}</td>
            <td class="px-6 py-4">
              <span :class="statusClasses[rental.status]"
                class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset">
                {{ statusLabels[rental.status] }}
              </span>
            </td>
            <td class="px-6 py-4 text-right text-gray-900">{{ rental.totalPrice ? rental.totalPrice + ' ₺' : '—' }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
