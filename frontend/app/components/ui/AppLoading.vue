<script setup lang="ts">
withDefaults(defineProps<{
  label?: string
}>(), {
  label: 'Memuat...'
})
</script>

<template>
  <div class="flex items-center gap-3 text-sm text-muted" role="status" aria-live="polite">
    <span class="ui-spinner text-primary" aria-hidden="true" />
    <span>{{ label }}</span>
  </div>
</template>
