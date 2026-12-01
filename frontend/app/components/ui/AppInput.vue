<script setup lang="ts">
const props = withDefaults(defineProps<{
  id?: string
  label: string
  type?: string
  name?: string
  placeholder?: string
  helpText?: string
  error?: string | string[]
  required?: boolean
  disabled?: boolean
  readonly?: boolean
  autocomplete?: string
}>(), {
  type: 'text',
  placeholder: '',
  helpText: '',
  error: undefined,
  required: false,
  disabled: false,
  readonly: false,
  autocomplete: undefined
})

const model = defineModel<string>({ default: '' })
const generatedId = useId()
const inputId = computed(() => props.id || `input-${generatedId}`)
const errorId = computed(() => `${inputId.value}-error`)
const helpId = computed(() => `${inputId.value}-help`)
const describedBy = computed(() => [props.helpText ? helpId.value : '', props.error ? errorId.value : ''].filter(Boolean).join(' ') || undefined)
</script>

<template>
  <div>
    <UiAppFieldLabel :for-id="inputId" :required="required">{{ label }}</UiAppFieldLabel>
    <input
      v-model="model"
      v-bind="$attrs"
      :id="inputId"
      :name="name"
      :type="type"
      :placeholder="placeholder"
      :autocomplete="autocomplete"
      :disabled="disabled"
      :readonly="readonly"
      :required="required"
      :aria-invalid="Boolean(error)"
      :aria-describedby="describedBy"
      :class="['field-control', { 'field-control--error': error }]"
    >
    <p v-if="helpText" :id="helpId" class="mt-1.5 text-xs text-muted">{{ helpText }}</p>
    <UiAppFormError :id="errorId" :message="error" />
  </div>
</template>
