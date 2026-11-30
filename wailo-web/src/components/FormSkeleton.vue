<script setup>
import Skeleton from '@/components/Skeleton.vue'
import WalkingTurtle from '@/components/WalkingTurtle.vue'
</script>

<template>
  <div>
    <WalkingTurtle :size="110" class="mb-3" />
    <div class="flex flex-col gap-4" aria-hidden="true">
      <div v-for="n in 2" :key="n">
        <Skeleton class="h-4 w-20 rounded-full" />
        <Skeleton class="mt-2 h-12 w-full rounded-2xl" />
      </div>
      <div>
        <Skeleton class="h-4 w-16 rounded-full" />
        <Skeleton class="mt-2 h-[84px] w-full rounded-2xl" />
      </div>
      <div class="grid grid-cols-2 gap-3">
        <div v-for="n in 2" :key="n">
          <Skeleton class="h-4 w-24 rounded-full" />
          <Skeleton class="mt-2 h-12 w-full rounded-2xl" />
        </div>
      </div>
      <Skeleton class="h-12 w-full rounded-full" />
    </div>
  </div>
</template>
