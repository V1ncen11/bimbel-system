<script setup lang="ts">
const isMenuOpen = ref(false)

const publicLinks = [
  { label: 'Beranda', to: '/' },
  { label: 'Tentang', to: '/tentang' },
  { label: 'Program', to: '/program' },
  { label: 'Kontak', to: '/kontak' }
]

const closeMenu = () => {
  isMenuOpen.value = false
}
</script>

<template>
  <div class="flex min-h-screen flex-col bg-background text-text">
    <header class="bg-primary text-white">
      <div class="layout-container flex min-h-16 items-center justify-between gap-6">
        <NuxtLink to="/" class="text-base font-bold tracking-tight" aria-label="Bimbel Management, Beranda">
          Bimbel Management
        </NuxtLink>

        <button
          type="button"
          class="rounded-lg border border-white/30 px-3 py-2 text-sm font-semibold lg:hidden"
          :aria-expanded="isMenuOpen"
          aria-controls="public-navigation"
          @click="isMenuOpen = !isMenuOpen"
        >
          Menu
        </button>

        <nav id="public-navigation" :class="[isMenuOpen ? 'block' : 'hidden', 'absolute inset-x-0 top-16 z-20 border-b border-white/15 bg-primary px-4 py-4 lg:static lg:block lg:border-0 lg:bg-transparent lg:p-0']" aria-label="Navigasi publik">
          <div class="layout-container flex flex-col gap-2 lg:w-auto lg:flex-row lg:items-center lg:gap-6">
            <NuxtLink
              v-for="link in publicLinks"
              :key="link.to"
              :to="link.to"
              class="rounded-md px-2 py-2 text-sm font-medium text-white/85 hover:bg-white/10 hover:text-white"
              active-class="bg-white/15 text-white"
              @click="closeMenu"
            >
              {{ link.label }}
            </NuxtLink>
            <span class="hidden h-6 w-px bg-white/25 lg:block" aria-hidden="true" />
            <NuxtLink to="/masuk" class="rounded-md px-2 py-2 text-sm font-semibold text-white hover:bg-white/10" @click="closeMenu">
              Masuk
            </NuxtLink>
            <NuxtLink to="/daftar" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-primary hover:bg-primary-soft" @click="closeMenu">
              Daftar
            </NuxtLink>
          </div>
        </nav>
      </div>
    </header>

    <main class="flex-1">
      <slot />
    </main>

    <footer class="mt-auto bg-primary-hover text-white">
      <div class="layout-container flex flex-col gap-2 py-8 text-sm text-white/75 sm:flex-row sm:items-center sm:justify-between">
        <p class="font-semibold text-white">Bimbel Management</p>
        <p>Identitas lembaga akan dimuat dari pengaturan institusi.</p>
      </div>
    </footer>
  </div>
</template>
