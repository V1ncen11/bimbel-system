<script setup lang="ts">
export interface SelectOption {
  label: string
  value: string
  disabled?: boolean
}

const props = withDefaults(defineProps<{
  id?: string
  label: string
  options: SelectOption[]
  placeholder?: string
  helpText?: string
  error?: string | string[]
  required?: boolean
  disabled?: boolean
}>(), {
  placeholder: 'Pilih opsi',
  helpText: '',
  error: undefined,
  required: false,
  disabled: false
})

const model = defineModel<string>({ default: '' })
const generatedId = useId()
const selectId = computed(() => props.id || `select-${generatedId}`)
const errorId = computed(() => `${selectId.value}-error`)
const helpId = computed(() => `${selectId.value}-help`)
const describedBy = computed(() => [props.helpText ? helpId.value : '', props.error ? errorId.value : ''].filter(Boolean).join(' ') || undefined)
</script>

<template>
  <div>
    <UiAppFieldLabel :for-id="selectId" :required="required">{{ label }}</UiAppFieldLabel>
    <select
      v-model="model"
      v-bind="$attrs"
      :id="selectId"
      :disabled="disabled"
      :required="required"
      :aria-invalid="Boolean(error)"
      :aria-describedby="describedBy"
      :class="['field-control', { 'field-control--error': error }]"
    >
      <option value="" disabled>{{ placeholder }}</option>
      <option v-for="option in options" :key="option.value" :value="option.value" :disabled="option.disabled">
        {{ option.label }}
      </option>
    </select>
    <p v-if="helpText" :id="helpId" class="mt-1.5 text-xs text-muted">{{ helpText }}</p>
    <UiAppFormError :id="errorId" :message="error" />
  </div>
</template>
