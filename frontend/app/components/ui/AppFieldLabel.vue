<script setup lang="ts">
defineProps<{
  forId: string
  required?: boolean
}>()
</script>

<template>
  <label :for="forId" class="mb-1.5 block text-sm font-semibold text-text">
    <slot />
    <span v-if="required" class="ml-1 text-danger" aria-hidden="true">*</span>
    <span v-if="required" class="sr-only">wajib diisi</span>
  </label>
</template>
