<script setup lang="ts">
const props = withDefaults(defineProps<{
  id?: string
  label: string
  name?: string
  placeholder?: string
  helpText?: string
  error?: string | string[]
  required?: boolean
  disabled?: boolean
  readonly?: boolean
  rows?: number
}>(), {
  placeholder: '',
  helpText: '',
  error: undefined,
  required: false,
  disabled: false,
  readonly: false,
  rows: 4
})

const model = defineModel<string>({ default: '' })
const generatedId = useId()
const textareaId = computed(() => props.id || `textarea-${generatedId}`)
const errorId = computed(() => `${textareaId.value}-error`)
const helpId = computed(() => `${textareaId.value}-help`)
const describedBy = computed(() => [props.helpText ? helpId.value : '', props.error ? errorId.value : ''].filter(Boolean).join(' ') || undefined)
</script>

<template>
  <div>
    <UiAppFieldLabel :for-id="textareaId" :required="required">{{ label }}</UiAppFieldLabel>
    <textarea
      v-model="model"
      v-bind="$attrs"
      :id="textareaId"
      :name="name"
      :placeholder="placeholder"
      :disabled="disabled"
      :readonly="readonly"
      :required="required"
      :rows="rows"
      :aria-invalid="Boolean(error)"
      :aria-describedby="describedBy"
      :class="['field-control min-h-28 resize-y', { 'field-control--error': error }]"
    />
    <p v-if="helpText" :id="helpId" class="mt-1.5 text-xs text-muted">{{ helpText }}</p>
    <UiAppFormError :id="errorId" :message="error" />
  </div>
</template>
