<script setup lang="ts">
type ButtonVariant = 'primary' | 'secondary' | 'outline' | 'danger'

const props = withDefaults(defineProps<{
  variant?: ButtonVariant
  type?: 'button' | 'submit' | 'reset'
  loading?: boolean
  loadingLabel?: string
  disabled?: boolean
  block?: boolean
}>(), {
  variant: 'primary',
  type: 'button',
  loading: false,
  loadingLabel: 'Memproses...',
  disabled: false,
  block: false
})

const isDisabled = computed(() => props.disabled || props.loading)
const buttonClasses = computed(() => [
  'ui-button',
  `ui-button--${props.variant}`,
  props.block ? 'w-full' : ''
])
</script>

<template>
  <button
    :type="type"
    :class="buttonClasses"
    :disabled="isDisabled"
    :aria-busy="loading"
  >
    <span v-if="loading" class="ui-spinner" aria-hidden="true" />
    <span>{{ loading ? loadingLabel : '' }}<slot v-if="!loading" /></span>
  </button>
</template>
