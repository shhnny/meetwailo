<script setup>
import { RouterLink } from 'vue-router'

defineProps({
  to: { type: [String, Object], default: undefined },
  type: { type: String, default: 'button' },
  variant: { type: String, default: 'primary' }, // primary | ghost
  loading: { type: Boolean, default: false },
})
</script>

<template>
  <component
    :is="to ? RouterLink : 'button'"
    :to="to"
    :type="to ? undefined : type"
    :disabled="to ? undefined : loading"
    class="inline-flex h-12 items-center justify-center rounded-full px-6 text-base font-semibold transition disabled:opacity-60"
    :class="
      variant === 'primary'
        ? 'bg-linear-to-r from-coral to-berry text-white shadow-soft hover:brightness-110'
        : 'border border-line bg-white text-ink hover:bg-sand'
    "
  >
    <span
      v-if="loading"
      class="mr-2 h-4 w-4 animate-spin rounded-full border-2 border-white/40 border-t-white"
      aria-hidden="true"
    />
    <slot />
  </component>
</template>
