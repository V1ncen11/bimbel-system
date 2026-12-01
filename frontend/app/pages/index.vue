<template>
  <NuxtLayout name="public">
    <section class="layout-container grid gap-10 py-16 sm:py-24 lg:grid-cols-[1.2fr_0.8fr] lg:items-center">
      <div>
        <p class="mb-4 text-sm font-bold uppercase tracking-[0.14em] text-primary">Bimbel Management</p>
        <h1 class="max-w-3xl text-4xl font-bold tracking-tight text-text sm:text-5xl lg:text-6xl">
          Fondasi layanan bimbel yang tertata.
        </h1>
        <p class="mt-6 max-w-2xl text-base leading-7 text-muted sm:text-lg">
          Halaman publik ini adalah placeholder pengembangan. Informasi lembaga dan program akan dimuat dari sumber data resmi pada task berikutnya.
        </p>
        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
          <NuxtLink to="/program" class="ui-button ui-button--primary">Lihat program</NuxtLink>
          <NuxtLink to="/komponen" class="ui-button ui-button--outline">Pratinjau komponen</NuxtLink>
        </div>
      </div>
      <div class="surface-panel p-6 sm:p-8">
        <p class="text-sm font-semibold text-primary">Status fondasi</p>
        <h2 class="mt-3 text-2xl font-bold tracking-tight">Antarmuka siap dikembangkan</h2>
        <p class="mt-3 text-sm leading-6 text-muted">
          Layout publik, admin, dan siswa menggunakan token visual yang sama dengan navigasi yang responsif.
        </p>
      </div>
    </section>
  </NuxtLayout>
</template>
