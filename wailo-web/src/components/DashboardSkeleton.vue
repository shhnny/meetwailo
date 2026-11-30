<script setup>
import Skeleton from '@/components/Skeleton.vue'
import WalkingTurtle from '@/components/WalkingTurtle.vue'
</script>

<template>
  <div>
    <div class="flex items-center justify-between" aria-hidden="true">
      <Skeleton class="h-11 w-11 rounded-full" />
      <div class="flex items-center gap-2.5">
        <Skeleton class="h-11 w-28 rounded-full" />
        <Skeleton class="h-11 w-11 rounded-full" />
      </div>
    </div>

    <section class="mt-3">
      <div class="flex justify-center rounded-card bg-linear-to-b from-peach/60 to-transparent pt-4">
        <WalkingTurtle :size="230" caption="" />
      </div>
      <div class="relative z-10 -mt-5 rounded-card bg-white p-5 shadow-soft" aria-hidden="true">
        <Skeleton class="h-8 w-2/3 rounded-full" />
        <Skeleton class="mt-3 h-4 w-1/2 rounded-full" />
        <Skeleton class="mt-4 h-12 w-36 rounded-full" />
      </div>
    </section>

    <div class="mt-3 grid grid-cols-4 gap-2" aria-hidden="true">
      <div v-for="n in 4" :key="n" class="h-[76px] rounded-2xl bg-white p-3.5 shadow-soft">
        <Skeleton class="h-6 w-8 rounded-full" />
        <Skeleton class="mt-2.5 h-3 w-12 rounded-full" />
      </div>
    </div>

    <div aria-hidden="true">
      <Skeleton class="mb-2.5 mt-6 h-5 w-32 rounded-full" />
      <div class="rounded-card bg-white p-5 shadow-soft">
        <Skeleton class="h-8 w-24 rounded-full" />
        <Skeleton class="mt-3 h-7 w-3/4 rounded-full" />
        <Skeleton class="mt-2 h-4 w-1/2 rounded-full" />
        <div class="mt-4 flex items-center justify-between">
          <Skeleton class="h-11 w-11 rounded-full" />
          <Skeleton class="h-2 w-16 rounded-full" />
          <Skeleton class="h-11 w-11 rounded-full" />
        </div>
      </div>
    </div>
  </div>
</template>
