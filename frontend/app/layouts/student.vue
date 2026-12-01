<script setup lang="ts">
const route = useRoute()

const studentLinks = [
  { label: 'Beranda', to: '/student' },
  { label: 'Jadwal', to: '/student/jadwal' },
  { label: 'Absensi', to: '/student/absensi' },
  { label: 'Tagihan', to: '/student/tagihan' },
  { label: 'Profil', to: '/student/profil' }
]
</script>

<template>
  <div class="min-h-screen bg-background pb-20 text-text lg:pb-0">
    <header class="bg-primary text-white">
      <div class="layout-container flex min-h-16 items-center justify-between gap-6">
        <NuxtLink to="/student" class="text-base font-bold tracking-tight">Bimbel Management</NuxtLink>
        <nav class="hidden items-center gap-5 lg:flex" aria-label="Navigasi siswa">
          <NuxtLink
            v-for="link in studentLinks"
            :key="link.to"
            :to="link.to"
            class="rounded-md px-2 py-2 text-sm font-medium text-white/85 hover:bg-white/10 hover:text-white"
            active-class="bg-white/15 text-white"
          >
            {{ link.label }}
          </NuxtLink>
        </nav>
        <span class="text-sm text-white/80">Pratinjau siswa</span>
      </div>
    </header>

    <main class="layout-container py-6 sm:py-8">
      <slot />
    </main>

    <nav class="fixed inset-x-0 bottom-0 z-20 border-t border-border bg-surface px-2 py-2 lg:hidden" aria-label="Navigasi siswa mobile">
      <div class="grid grid-cols-5 gap-1">
        <NuxtLink
          v-for="link in studentLinks"
          :key="link.to"
          :to="link.to"
          :class="['rounded-lg px-1 py-2 text-center text-xs font-semibold', route.path === link.to ? 'bg-primary-soft text-primary-hover' : 'text-muted']"
        >
          {{ link.label }}
        </NuxtLink>
      </div>
    </nav>
  </div>
</template>
