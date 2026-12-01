<script setup lang="ts">
const route = useRoute()
const isSidebarOpen = ref(false)

const sections = [
  {
    label: 'Ringkasan',
    links: [{ label: 'Dashboard', to: '/admin' }]
  },
  {
    label: 'Akademik',
    links: [
      { label: 'Pendaftaran', to: '/admin/pendaftaran' },
      { label: 'Data siswa', to: '/admin/siswa' },
      { label: 'Program', to: '/admin/program' },
      { label: 'Mata pelajaran', to: '/admin/mata-pelajaran' },
      { label: 'Kelas', to: '/admin/kelas' },
      { label: 'Jadwal', to: '/admin/jadwal' }
    ]
  },
  {
    label: 'Kehadiran',
    links: [
      { label: 'Sesi absensi', to: '/admin/sesi' },
      { label: 'Rekap', to: '/admin/rekap' }
    ]
  },
  {
    label: 'Keuangan',
    links: [
      { label: 'Tagihan', to: '/admin/tagihan' },
      { label: 'Pembayaran', to: '/admin/pembayaran' },
      { label: 'Laporan', to: '/admin/laporan' }
    ]
  },
  {
    label: 'Pengaturan',
    links: [{ label: 'Profil lembaga', to: '/admin/pengaturan' }]
  }
]

watch(() => route.path, () => {
  isSidebarOpen.value = false
})
</script>

<template>
  <div class="min-h-screen bg-background text-text">
    <header class="fixed inset-x-0 top-0 z-30 h-16 bg-primary text-white">
      <div class="flex h-full items-center justify-between gap-4 px-4 lg:pl-[17rem] lg:pr-6">
        <div class="flex items-center gap-3">
          <button
            type="button"
            class="rounded-lg border border-white/30 px-3 py-2 text-sm font-semibold lg:hidden"
            :aria-expanded="isSidebarOpen"
            aria-controls="admin-sidebar"
            @click="isSidebarOpen = !isSidebarOpen"
          >
            Menu
          </button>
          <NuxtLink to="/admin" class="text-base font-bold tracking-tight">Bimbel Management</NuxtLink>
        </div>
        <span class="text-sm text-white/80">Pratinjau admin</span>
      </div>
    </header>

    <div v-if="isSidebarOpen" class="fixed inset-0 z-30 bg-text/40 lg:hidden" aria-hidden="true" @click="isSidebarOpen = false" />

    <aside id="admin-sidebar" :class="[isSidebarOpen ? 'translate-x-0' : '-translate-x-full', 'admin-sidebar fixed bottom-0 left-0 top-16 z-40 w-64 overflow-y-auto border-r border-border bg-surface px-4 py-5 transition-transform lg:translate-x-0']" aria-label="Navigasi admin">
      <nav class="space-y-5">
        <section v-for="section in sections" :key="section.label" :aria-labelledby="`admin-${section.label}`">
          <h2 :id="`admin-${section.label}`" class="mb-2 px-3 text-xs font-bold uppercase tracking-[0.12em] text-muted">
            {{ section.label }}
          </h2>
          <div class="space-y-1">
            <NuxtLink
              v-for="link in section.links"
              :key="link.to"
              :to="link.to"
              :class="['sidebar-link', { 'sidebar-link--active': route.path === link.to }]"
            >
              {{ link.label }}
            </NuxtLink>
          </div>
        </section>
      </nav>
    </aside>

    <main class="min-h-screen pt-16 lg:pl-64">
      <div class="px-4 py-6 sm:px-6 lg:px-8">
        <slot />
      </div>
    </main>
  </div>
</template>
