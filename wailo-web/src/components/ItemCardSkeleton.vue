<script setup>
import Skeleton from '@/components/Skeleton.vue'
</script>

<template>
  <div class="rounded-3xl bg-white p-4 shadow-soft" aria-hidden="true">
    <div class="flex items-center justify-between gap-3">
      <Skeleton class="h-4 w-28 rounded-full" />
      <Skeleton class="h-7 w-20 rounded-full" />
    </div>
    <Skeleton class="mt-3 h-5 w-3/4 rounded-full" />
    <Skeleton class="mt-2.5 h-4 w-1/2 rounded-full" />
  </div>
</template>
