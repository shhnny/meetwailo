<script setup>
import Mascot from '@/components/Mascot.vue'
import BaseButton from '@/components/BaseButton.vue'
</script>

<template>
  <main class="mx-auto flex min-h-screen w-full max-w-md flex-col justify-end px-5 py-10">
    <div class="flex justify-center rounded-card bg-linear-to-b from-peach/70 to-transparent pt-10">
      <Mascot state="happy" :size="240" />
    </div>
    <section class="relative z-10 -mt-6 rounded-card bg-white p-6 shadow-soft">
      <h1 class="font-display text-4xl font-semibold leading-tight">Good things take time.</h1>
      <p class="mt-3 text-muted">
        WAILO keeps track of everything you're waiting for, like applications, parcels and documents, all in one place.
      </p>
      <div class="mt-6 flex flex-col gap-3">
        <BaseButton to="/register">Get started</BaseButton>
        <BaseButton to="/login" variant="ghost">I already have an account</BaseButton>
      </div>
    </section>
  </main>
</template>
