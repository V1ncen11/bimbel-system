<script setup lang="ts">
const route = useRoute()
const sectionLabels: Record<string, string> = {
  pendaftaran: 'Pendaftaran',
  siswa: 'Data siswa',
  program: 'Program',
  'mata-pelajaran': 'Mata pelajaran',
  kelas: 'Kelas',
  jadwal: 'Jadwal',
  sesi: 'Sesi absensi',
  rekap: 'Rekap',
  tagihan: 'Tagihan',
  pembayaran: 'Pembayaran',
  laporan: 'Laporan',
  pengaturan: 'Profil lembaga'
}
const sectionName = computed(() => sectionLabels[String(route.params.section)] || 'Halaman admin')
</script>

<template>
  <NuxtLayout name="admin">
    <section class="mx-auto max-w-6xl">
      <p class="text-sm font-semibold text-primary">Admin</p>
      <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">{{ sectionName }}</h1>
      <div class="surface-panel mt-8 p-6 sm:p-8">
        <h2 class="text-lg font-bold">Halaman placeholder</h2>
        <p class="mt-2 text-sm leading-6 text-muted">Konten dan data {{ sectionName.toLowerCase() }} akan ditambahkan sesuai task dan API terkait.</p>
      </div>
    </section>
  </NuxtLayout>
</template>
