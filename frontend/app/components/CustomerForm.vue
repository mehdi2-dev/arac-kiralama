<script setup lang="ts">
import type { Customer, CustomerInput } from '~/types/customer'

const props = defineProps<{
  initial?: Customer
  errors: Record<string, string>
  submitLabel: string
}>()

const emit = defineEmits<{ submit: [data: CustomerInput] }>()

const form = reactive<CustomerInput>({
  fullName: props.initial?.fullName ?? '',
  nationalId: props.initial?.nationalId ?? '',
  phone: props.initial?.phone ?? '',
  email: props.initial?.email ?? '',
  licenseNumber: props.initial?.licenseNumber ?? '',
  birthDate: props.initial?.birthDate ?? '',
  licenseIssueDate: props.initial?.licenseIssueDate ?? '',
})

const fields: { key: keyof CustomerInput; label: string; type: string; placeholder?: string }[] = [
  { key: 'fullName', label: 'Ad Soyad', type: 'text' },
  { key: 'nationalId', label: 'TC Kimlik No', type: 'text', placeholder: '11 haneli' },
  { key: 'phone', label: 'Telefon', type: 'tel', placeholder: '05XXXXXXXXX' },
  { key: 'email', label: 'E-posta', type: 'email' },
  { key: 'licenseNumber', label: 'Ehliyet No', type: 'text' },
  { key: 'birthDate', label: 'Doğum tarihi', type: 'date' },
  { key: 'licenseIssueDate', label: 'Ehliyet tarihi', type: 'date' },
]
</script>

<template>
  <form @submit.prevent="emit('submit', { ...form })"
    class="max-w-xl space-y-5 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
    <div v-for="field in fields" :key="field.key">
      <label :for="field.key" class="mb-1.5 block text-sm font-medium text-gray-700">{{ field.label }}</label>
      <input :id="field.key" v-model="form[field.key]" :type="field.type" :placeholder="field.placeholder"
        :class="errors[field.key] ? 'border-red-300 focus:ring-red-100' : 'border-gray-300 focus:ring-indigo-100'"
        class="w-full rounded-lg border px-3.5 py-2.5 shadow-sm focus:outline-none focus:ring-4">
      <p v-if="errors[field.key]" class="mt-1.5 text-sm text-red-600">{{ errors[field.key] }}</p>
    </div>

    <div class="flex justify-end gap-3 pt-2">
      <NuxtLink to="/customers"
        class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
        Vazgeç
      </NuxtLink>
      <button type="submit"
        class="rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700">
        {{ submitLabel }}
      </button>
    </div>
  </form>
</template>
