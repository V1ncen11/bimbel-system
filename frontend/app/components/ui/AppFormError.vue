<script setup lang="ts">
const props = defineProps<{
  message?: string | string[]
  id?: string
}>()

const messages = computed(() => {
  if (!props.message) return []
  return Array.isArray(props.message) ? props.message : [props.message]
})
</script>

<template>
  <div v-if="messages.length" :id="id" class="mt-1.5 text-sm text-danger" role="alert">
    <p v-for="item in messages" :key="item">{{ item }}</p>
  </div>
</template>
