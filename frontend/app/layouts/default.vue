<script setup lang="ts">
const token = useCookie('token')

const links = [
  { to: '/vehicles', label: 'Araçlar' },
  { to: '/customers', label: 'Müşteriler' },
  { to: '/reservations', label: 'Rezervasyonlar' },
  { to: '/rentals', label: 'Kiralamalar' },
  { to: '/reports', label: 'Raporlar' },
]

async function logout() {
  token.value = null
  await navigateTo('/login')
}
</script>

<template>
  <div class="flex min-h-screen bg-gray-50">
    <aside class="flex w-64 flex-col border-r border-gray-200 bg-white">
      <div class="px-6 py-5 text-lg font-semibold text-gray-900">Araç Kiralama</div>

      <nav class="flex-1 space-y-1 px-4">
        <NuxtLink v-for="link in links" :key="link.to" :to="link.to"
          class="block rounded-md px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
          active-class="bg-gray-100 text-gray-900">
          {{ link.label }}
        </NuxtLink>
      </nav>

      <button @click="logout"
        class="m-4 rounded-lg border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50">
        Çıkış yap
      </button>
    </aside>

    <main class="flex-1">
      <slot />
    </main>
  </div>
</template>
