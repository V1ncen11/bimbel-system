<script setup lang="ts">
const sampleText = ref('')
const sampleSelect = ref('')
const sampleDescription = ref('')

const sampleOptions = [
  { label: 'Pilihan pertama', value: 'first' },
  { label: 'Pilihan kedua', value: 'second' }
]
</script>

<template>
  <NuxtLayout name="public">
    <section class="layout-container max-w-4xl py-12 sm:py-16">
      <div class="max-w-2xl">
        <p class="text-sm font-bold uppercase tracking-[0.14em] text-primary">Pratinjau fondasi</p>
        <h1 class="mt-3 text-3xl font-bold tracking-tight sm:text-4xl">Komponen antarmuka</h1>
        <p class="mt-4 leading-7 text-muted">Halaman development untuk memeriksa label, fokus, error, disabled, dan loading state.</p>
      </div>

      <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_0.8fr]">
        <form class="surface-panel space-y-5 p-6 sm:p-8" @submit.prevent>
          <div>
            <h2 class="text-xl font-bold">Form control</h2>
            <p class="mt-1 text-sm text-muted">Semua field memiliki label yang terhubung dan pesan validasi tekstual.</p>
          </div>
          <UiAppInput v-model="sampleText" label="Nama tampilan" placeholder="Masukkan nama" help-text="Bantuan singkat tampil di bawah field." />
          <UiAppInput label="Field dengan error" value="Nilai tetap dipertahankan" error="Periksa kembali nilai field ini." />
          <UiAppSelect v-model="sampleSelect" label="Pilihan" :options="sampleOptions" />
          <UiAppTextarea v-model="sampleDescription" label="Catatan" placeholder="Tulis catatan singkat" />
          <div class="flex flex-wrap gap-3">
            <UiAppButton type="submit">Simpan</UiAppButton>
            <UiAppButton variant="secondary">Sekunder</UiAppButton>
            <UiAppButton variant="outline">Outline</UiAppButton>
            <UiAppButton variant="danger">Bahaya</UiAppButton>
          </div>
        </form>

        <aside class="space-y-6">
          <div class="surface-panel p-6">
            <h2 class="text-xl font-bold">State kontrol</h2>
            <div class="mt-5 space-y-3">
              <UiAppButton block :loading="true" loading-label="Menyimpan...">Menyimpan</UiAppButton>
              <UiAppButton block disabled variant="outline">Tidak tersedia</UiAppButton>
            </div>
          </div>
          <div class="surface-panel p-6">
            <h2 class="text-xl font-bold">Loading halaman</h2>
            <div class="mt-5">
              <UiAppLoading label="Memuat data placeholder..." />
            </div>
          </div>
        </aside>
      </div>
    </section>
  </NuxtLayout>
</template>
