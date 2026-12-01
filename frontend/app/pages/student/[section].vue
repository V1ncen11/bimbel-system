<script setup lang="ts">
const route = useRoute()
const sectionLabels: Record<string, string> = {
  jadwal: 'Jadwal',
  absensi: 'Absensi',
  tagihan: 'Tagihan',
  profil: 'Profil'
}
const sectionName = computed(() => sectionLabels[String(route.params.section)] || 'Halaman siswa')
</script>

<template>
  <NuxtLayout name="student">
    <section class="max-w-4xl">
      <p class="text-sm font-semibold text-primary">Portal siswa</p>
      <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">{{ sectionName }}</h1>
      <div class="surface-panel mt-8 p-6 sm:p-8">
        <h2 class="text-lg font-bold">Halaman placeholder</h2>
        <p class="mt-2 text-sm leading-6 text-muted">Konten {{ sectionName.toLowerCase() }} akan ditambahkan sesuai task dan API terkait.</p>
      </div>
    </section>
  </NuxtLayout>
</template>
