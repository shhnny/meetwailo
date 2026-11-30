<script setup>
import Skeleton from '@/components/Skeleton.vue'
import WalkingTurtle from '@/components/WalkingTurtle.vue'
</script>

<template>
  <div>
    <div class="flex items-center justify-between" aria-hidden="true">
      <Skeleton class="h-11 w-11 rounded-full" />
      <div class="flex gap-2.5">
        <Skeleton class="h-11 w-11 rounded-full" />
        <Skeleton class="h-11 w-11 rounded-full" />
      </div>
    </div>

    <WalkingTurtle :size="120" class="my-2" />

    <div class="rounded-card bg-white p-5 shadow-soft" aria-hidden="true">
      <div class="flex items-center justify-between gap-3">
        <Skeleton class="h-4 w-32 rounded-full" />
        <Skeleton class="h-7 w-24 rounded-full" />
      </div>
      <Skeleton class="mt-4 h-8 w-4/5 rounded-full" />
      <div class="mt-5 grid grid-cols-3 gap-3">
        <div v-for="n in 3" :key="n">
          <Skeleton class="h-3 w-14 rounded-full" />
          <Skeleton class="mt-2 h-5 w-16 rounded-full" />
        </div>
      </div>
    </div>

    <div aria-hidden="true">
      <Skeleton class="mb-3 mt-6 h-5 w-32 rounded-full" />
      <div class="flex gap-2 overflow-hidden">
        <Skeleton v-for="n in 4" :key="n" class="h-11 w-24 shrink-0 rounded-full" />
      </div>
      <Skeleton class="mb-3 mt-7 h-5 w-36 rounded-full" />
      <div v-for="n in 2" :key="n" class="mb-4 flex gap-3">
        <Skeleton class="mt-1 h-4 w-4 shrink-0 rounded-full" />
        <div class="flex-1">
          <Skeleton class="h-4 w-40 rounded-full" />
          <Skeleton class="mt-2 h-3 w-28 rounded-full" />
        </div>
      </div>
    </div>
  </div>
</template>
