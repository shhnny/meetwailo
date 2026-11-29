<script setup>
import Mascot from '@/components/Mascot.vue'

defineProps({
  title: { type: String, required: true },
  subtitle: { type: String, default: '' },
  mascotState: { type: String, default: 'waiting' },
})
</script>

<template>
  <main class="mx-auto flex min-h-screen w-full max-w-md flex-col justify-center px-5 py-10">
    <div class="flex justify-center rounded-card bg-linear-to-b from-peach/70 to-transparent pt-6">
      <Mascot :state="mascotState" :size="170" />
    </div>
    <section class="relative z-10 -mt-4 rounded-card bg-white p-6 shadow-soft">
      <h1 class="font-display text-3xl font-semibold">{{ title }}</h1>
      <p v-if="subtitle" class="mt-1 text-muted">{{ subtitle }}</p>
      <div class="mt-6"><slot /></div>
      <p class="mt-6 text-center text-sm text-muted"><slot name="footer" /></p>
    </section>
  </main>
</template>
