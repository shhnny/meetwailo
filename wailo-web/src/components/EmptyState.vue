<script setup>
import Mascot from '@/components/Mascot.vue'

defineProps({
  title: { type: String, required: true },
  text: { type: String, default: '' },
  mascotState: { type: String, default: 'empty' },
})
</script>

<template>
  <div class="flex flex-col items-center rounded-card bg-white px-6 py-8 text-center shadow-soft">
    <Mascot :state="mascotState" :size="150" />
    <h2 class="mt-4 font-display text-xl font-semibold">{{ title }}</h2>
    <p v-if="text" class="mt-1 text-muted">{{ text }}</p>
    <div class="mt-5"><slot /></div>
  </div>
</template>
