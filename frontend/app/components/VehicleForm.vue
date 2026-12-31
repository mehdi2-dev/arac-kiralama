<script setup lang="ts">
import type { Vehicle, VehicleInput } from '~/types/vehicle'

const props = defineProps<{
  initial?: Vehicle
  errors: Record<string, string>
  submitLabel: string
}>()

const emit = defineEmits<{ submit: [data: VehicleInput] }>()

const form = reactive<VehicleInput>({
  brand: props.initial?.brand ?? '',
  model: props.initial?.model ?? '',
  plate: props.initial?.plate ?? '',
  modelYear: props.initial?.modelYear ?? null,
  mileage: props.initial?.mileage ?? null,
  dailyRate: props.initial?.dailyRate ?? '',
})

const fields: { key: keyof VehicleInput; label: string; type: string; placeholder?: string }[] = [
  { key: 'brand', label: 'Marka', type: 'text' },
  { key: 'model', label: 'Model', type: 'text' },
  { key: 'plate', label: 'Plaka', type: 'text', placeholder: '34 ABC 123' },
  { key: 'modelYear', label: 'Model yılı', type: 'number' },
  { key: 'mileage', label: 'Kilometre', type: 'number' },
  { key: 'dailyRate', label: 'Günlük ücret (₺)', type: 'text', placeholder: '1250.00' },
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
      <NuxtLink to="/vehicles"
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
