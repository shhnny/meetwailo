<script setup>
import { computed } from 'vue'
import { avatarColor } from '@/lib/avatar'

const props = defineProps({
  user: { type: Object, default: null },
  size: { type: Number, default: 44 },
})

const color = computed(() => avatarColor(props.user))
</script>

<template>
  <span
    class="flex shrink-0 items-center justify-center rounded-full"
    :style="{ width: `${size}px`, height: `${size}px`, backgroundColor: color }"
    aria-hidden="true"
  >
    <svg :width="size * 0.55" :height="size * 0.42" viewBox="0 0 26 20">
      <ellipse cx="8" cy="9" rx="2.4" ry="3.6" fill="#2B1D16" />
      <ellipse cx="18" cy="9" rx="2.4" ry="3.6" fill="#2B1D16" />
    </svg>
  </span>
</template>
