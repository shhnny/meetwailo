<script setup>
import { statusClasses, statusLabel } from '@/lib/status'

defineProps({ status: { type: String, required: true } })
</script>

<template>
  <span class="inline-flex h-7 items-center rounded-full px-3 text-xs font-medium" :class="statusClasses[status]">
    {{ statusLabel[status] }}
  </span>
</template>
