<script setup>
import Mascot from '@/components/Mascot.vue'

defineProps({ title: { type: String, required: true } })
</script>

<template>
  <div class="flex flex-col items-center pt-6 text-center">
    <h1 class="font-display text-3xl font-semibold">{{ title }}</h1>
    <Mascot state="empty" :size="180" class="mt-6" />
    <p class="mt-4 text-muted">This screen is built in the next step.</p>
  </div>
</template>
