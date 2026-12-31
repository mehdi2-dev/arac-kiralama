<script setup lang="ts">
import type { Customer } from '~/types/customer'

const api = useApi()
const { data: customers, status } = await useAsyncData('customers', () => api<Customer[]>('/customers'))
</script>

<template>
  <div class="p-8">
    <div class="mb-6 flex items-center justify-between">
      <h1 class="text-2xl font-semibold text-gray-900">Müşteriler</h1>
      <NuxtLink to="/customers/new"
        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        + Yeni müşteri
      </NuxtLink>
    </div>

    <p v-if="status === 'pending'" class="text-gray-500">Yükleniyor…</p>

    <div v-else class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr class="text-left text-xs font-medium text-gray-500">
            <th class="px-6 py-3">Ad Soyad</th>
            <th class="px-6 py-3">TC</th>
            <th class="px-6 py-3">Telefon</th>
            <th class="px-6 py-3">E-posta</th>
            <th class="px-6 py-3">Ehliyet No</th>
            <th class="px-6 py-3"></th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-sm">
          <tr v-for="customer in customers" :key="customer.id" class="hover:bg-gray-50">
            <td class="px-6 py-4 font-medium text-gray-900">{{ customer.fullName }}</td>
            <td class="px-6 py-4 text-gray-600">{{ customer.nationalId }}</td>
            <td class="px-6 py-4 text-gray-600">{{ customer.phone }}</td>
            <td class="px-6 py-4 text-gray-600">{{ customer.email }}</td>
            <td class="px-6 py-4 text-gray-600">{{ customer.licenseNumber }}</td>
            <td class="px-6 py-4 text-right">
              <NuxtLink :to="`/customers/${customer.id}`" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                Düzenle
              </NuxtLink>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>
