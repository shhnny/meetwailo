<script setup>
import WalkingTurtle from '@/components/WalkingTurtle.vue'
import ItemCardSkeleton from '@/components/ItemCardSkeleton.vue'

defineProps({ count: { type: Number, default: 3 } })
</script>

<template>
  <div>
    <WalkingTurtle :size="130" class="mb-3" />
    <ul class="flex flex-col gap-3" aria-hidden="true">
      <li v-for="n in count" :key="n"><ItemCardSkeleton /></li>
    </ul>
  </div>
</template>
