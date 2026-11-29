<script setup>
import { useId } from 'vue'

defineProps({
  modelValue: { type: String, default: '' },
  label: { type: String, required: true },
  type: { type: String, default: 'text' },
  as: { type: String, default: 'input' }, // input | textarea | select
  options: { type: Array, default: () => [] }, // for select: [{ value, label }]
  error: { type: String, default: '' },
  autocomplete: { type: String, default: undefined },
  placeholder: { type: String, default: undefined },
  min: { type: String, default: undefined },
  max: { type: String, default: undefined },
  rows: { type: Number, default: 3 },
})
defineEmits(['update:modelValue'])

const id = useId()
const base =
  'w-full rounded-2xl border-[1.5px] bg-white px-4 text-base text-ink outline-none placeholder:text-soft/70 focus:border-coral focus:ring-2 focus:ring-coral/20'
</script>

<template>
  <div class="flex flex-col gap-1.5">
    <label :for="id" class="text-sm font-medium text-ink">{{ label }}</label>

    <select
      v-if="as === 'select'"
      :id="id"
      :value="modelValue"
      :aria-invalid="!!error"
      :aria-describedby="error ? `${id}-error` : undefined"
      :class="[base, 'h-12', error ? 'border-danger' : 'border-line']"
      @change="$emit('update:modelValue', $event.target.value)"
    >
      <option v-for="o in options" :key="o.value" :value="o.value">{{ o.label }}</option>
    </select>

    <textarea
      v-else-if="as === 'textarea'"
      :id="id"
      :value="modelValue"
      :rows="rows"
      :placeholder="placeholder"
      :aria-invalid="!!error"
      :aria-describedby="error ? `${id}-error` : undefined"
      :class="[base, 'resize-none py-3', error ? 'border-danger' : 'border-line']"
      @input="$emit('update:modelValue', $event.target.value)"
    />

    <input
      v-else
      :id="id"
      :type="type"
      :value="modelValue"
      :min="min"
      :max="max"
      :autocomplete="autocomplete"
      :placeholder="placeholder"
      :aria-invalid="!!error"
      :aria-describedby="error ? `${id}-error` : undefined"
      :class="[base, 'h-12', error ? 'border-danger' : 'border-line']"
      @input="$emit('update:modelValue', $event.target.value)"
    />

    <p v-if="error" :id="`${id}-error`" class="text-sm text-danger">{{ error }}</p>
  </div>
</template>
