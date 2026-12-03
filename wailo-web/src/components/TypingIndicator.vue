<script setup>
import WailoAvatar from '@/components/WailoAvatar.vue'
</script>

<template>
  <div class="flex items-end gap-2" role="status">
    <span class="sr-only">Wailo is typing</span>
    <WailoAvatar :size="32" />
    <div class="flex h-[46px] items-center gap-1.5 rounded-[22px] rounded-bl-md bg-white px-4 shadow-soft" aria-hidden="true">
      <i
        v-for="n in 3"
        :key="n"
        class="h-2 w-2 animate-pulse rounded-full bg-coral motion-reduce:animate-none"
        :style="{ animationDelay: `${(n - 1) * 200}ms` }"
      />
    </div>
  </div>
</template>
