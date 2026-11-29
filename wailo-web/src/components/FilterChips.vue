<script setup>
defineProps({
  modelValue: { type: String, default: '' },
  options: { type: Array, required: true }, // [{ value, label }]
  label: { type: String, required: true },
})
defineEmits(['update:modelValue'])
</script>

<template>
  <div role="group" :aria-label="label" class="-mx-5 flex gap-2 overflow-x-auto px-5 pb-1 md:mx-0 md:px-0">
    <button
      v-for="o in options"
      :key="o.value"
      type="button"
      :aria-pressed="modelValue === o.value"
      class="h-11 shrink-0 rounded-full border px-4 text-sm font-medium transition"
      :class="modelValue === o.value ? 'border-ink bg-ink text-white' : 'border-line bg-white text-ink hover:bg-sand'"
      @click="$emit('update:modelValue', o.value)"
    >
      {{ o.label }}
    </button>
  </div>
</template>
