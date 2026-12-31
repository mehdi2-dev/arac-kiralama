<script setup lang="ts">
import type { Vehicle } from '~/types/vehicle'

const api = useApi()
const { data: vehicles, status } = await useAsyncData('vehicles', () => api<Vehicle[]>('vehicles'))

const statusLabels = {
  available: 'Müsait',
  in_use: 'Kullanımda',
  maintenance: 'Bakımda',
}

const statusClasses = {
  available: 'bg-green-50 text-green-700 ring-green-600/20',
  in_use: 'bg-blue-50 text-blue-700 ring-blue-600/20',
  maintenance: 'bg-amber-50 text-amber-700 ring-amber-600/20',
}
</script>

<template>
  <div class="p-8">
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-semibold text-gray-900">Araçlar</h1>
      <NuxtLink to="/vehicles/new"
        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Yeni araç
      </NuxtLink>
    </div>
    <p v-if="status === 'pending'" class="text-gray-500">Yükleniyor…</p>

    <div v-else class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr class="text-left text-xs font-medium text-gray-500">
            <th class="px-6 py-3">Plaka</th>
            <th class="px-6 py-3">Araç</th>
            <th class="px-6 py-3">Yıl</th>
            <th class="px-6 py-3">Km</th>
            <th class="px-6 py-3">Günlük</th>
            <th class="px-6 py-3">Durum</th>
            <th class="px-6 py-3"></th>

          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-sm">
          <tr v-for="vehicle in vehicles" :key="vehicle.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 font-medium text-gray-900">{{ vehicle.plate }}</td>
            <td class="px-6 py-4 text-gray-600">{{ vehicle.brand }} {{ vehicle.model }}</td>
            <td class="px-6 py-4 text-gray-600">{{ vehicle.modelYear }}</td>
            <td class="px-6 py-4 text-gray-600">{{ vehicle.mileage.toLocaleString('tr-TR') }}</td>
            <td class="px-6 py-4 text-gray-600">{{ vehicle.dailyRate }} ₺</td>
            <td class="px-6 py-4">
              <span :class="statusClasses[vehicle.status]"
                class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset">
                {{ statusLabels[vehicle.status] }}
              </span>
            </td>
            <td class="px-6 py-4 text-right">
                <NuxtLink :to="`/vehicles/${vehicle.id}`" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Düzenle
              </NuxtLink>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
