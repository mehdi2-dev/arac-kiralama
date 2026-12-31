<script setup lang="ts">
import type { Rental } from '~/types/rental'

const api = useApi()

const { data, status } = await useAsyncData('rentals', async () => {
  const [active, overdue] = await Promise.all([
    api<Rental[]>('/reports/active-rentals'),
    api<Rental[]>('/reports/overdue-rentals'),
  ])
  return { active, overdueIds: overdue.map(r => r.id) }}
  )

function isOverdue(rental: Rental) {
  return data.value?.overdueIds.includes(rental.id) ?? false
}
</script>

<template>
  <div class="p-8">
    <h1 class="mb-6 text-2xl font-semibold text-gray-900">Kiralamalar</h1>

    <p v-if="status === 'pending'" class="text-gray-500">Yükleniyor…</p>

    <p v-else-if="!data?.active.length" class="text-sm text-gray-500">Şu an aktif kiralama yok.</p>

    <div v-else class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr class="text-left text-xs font-medium text-gray-500">
            <th class="px-6 py-3">Plaka</th>
            <th class="px-6 py-3">Başlangıç</th>
            <th class="px-6 py-3">Başlangıç km</th>
            <th class="px-6 py-3">Günlük ücret</th>
            <th class="px-6 py-3">Durum</th>
            <th class="px-6 py-3"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-sm">
          <tr v-for="rental in data.active" :key="rental.id" class="hover:bg-gray-50">
            <td class="whitespace-nowrap px-6 py-4 font-medium text-gray-900">{{ rental.vehiclePlate }}</td>
            <td class="whitespace-nowrap px-6 py-4 text-gray-600">{{ rental.startedAt }}</td>
            <td class="px-6 py-4 text-gray-600">{{ rental.startMileage.toLocaleString('tr-TR') }}</td>
            <td class="px-6 py-4 text-gray-600">{{ rental.dailyRate }} ₺</td>
            <td class="px-6 py-4">
              <span
                :class="isOverdue(rental) ? 'bg-red-50 text-red-700 ring-red-600/20' : 'bg-blue-50 text-blue-700 ring-blue-600/20'"
                class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset">
                {{ isOverdue(rental) ? 'Gecikmiş' : 'Aktif' }}
              </span>
            </td>
            <td class="px-6 py-4 text-right"></td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
