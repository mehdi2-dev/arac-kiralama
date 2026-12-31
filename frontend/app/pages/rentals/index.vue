<script setup lang="ts">
import type { Rental } from '~/types/rental'

const api = useApi()

const { data, status, refresh } = await useAsyncData('rentals', async () => {
  const [active, overdue] = await Promise.all([
    api<Rental[]>('/reports/active-rentals'),
    api<Rental[]>('/reports/overdue-rentals'),
  ])
  return { active, overdueIds: overdue.map(r => r.id) }
})

function isOverdue(rental: Rental) {
  return data.value?.overdueIds.includes(rental.id) ?? false
}

const selected = ref<Rental | null>(null)
const endMileage = ref<number | null>(null)
const returnError = ref('')
const result = ref<Rental | null>(null)

function openReturn(rental: Rental) {
  selected.value = rental
  endMileage.value = null
  returnError.value = ''
  result.value = null
}

function close() {
  selected.value = null
}

async function submitReturn() {
  returnError.value = ''
  try {
    result.value = await api<Rental>(`/rentals/${selected.value!.id}/return`, {
      method: 'POST',
      body: { endMileage: endMileage.value },
    })
    await refresh()
  } catch (e: any) {
    returnError.value = e.data?.errors?.endMileage ?? e.data?.error ?? 'Beklenmeyen bir hata oluştu.'
  }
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
            <td class="px-6 py-4 text-right">
              <button @click="openReturn(rental)" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                İade al
              </button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div v-if="selected" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4" @click.self="close">
      <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl">

        <template v-if="!result">
          <h2 class="text-lg font-semibold text-gray-900">İade al: {{ selected.vehiclePlate }}</h2>
          <p class="mt-1 text-sm text-gray-500">Başlangıç km: {{ selected.startMileage.toLocaleString('tr-TR') }}</p>

          <form @submit.prevent="submitReturn" class="mt-5 space-y-4">
            <div>
              <label for="endMileage" class="mb-1.5 block text-sm font-medium text-gray-700">Bitiş km</label>
              <input id="endMileage" v-model="endMileage" type="number" required
                class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 shadow-sm focus:outline-none focus:ring-4 focus:ring-indigo-100">
              <p v-if="returnError" class="mt-1.5 text-sm text-red-600">{{ returnError }}</p>
            </div>
            <div class="flex justify-end gap-3">
              <button type="button" @click="close"
                class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
                Vazgeç
              </button>
              <button type="submit"
                class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
                İadeyi tamamla
              </button>
            </div>
          </form>
        </template>

        <template v-else>
          <h2 class="text-lg font-semibold text-gray-900">İade tamamlandı</h2>
          <dl class="mt-5 space-y-2 text-sm">
            <div class="flex justify-between"><dt class="text-gray-500">Plaka</dt><dd>{{ result.vehiclePlate }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">İade zamanı</dt><dd>{{ result.returnedAt }}</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Gecikme ücreti</dt><dd>{{ result.lateFee }} ₺</dd></div>
            <div class="flex justify-between"><dt class="text-gray-500">Km aşım ücreti</dt><dd>{{ result.mileageFee }} ₺</dd></div>
            <div class="flex justify-between border-t border-gray-200 pt-2 text-base font-semibold">
              <dt>Toplam</dt><dd>{{ result.totalPrice }} ₺</dd>
            </div>
          </dl>
          <div class="mt-6 flex justify-end">
            <button @click="close"
              class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
              Kapat
            </button>
          </div>
        </template>
      </div>
    </div>
  </div>
</template>
