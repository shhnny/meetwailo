<script setup>
// PLACEHOLDER turtle, walking in place while the ground slides past.
// Swap the shapes for your final mascot later; the animation classes can stay.
defineProps({
  size: { type: Number, default: 160 },
  caption: { type: String, default: 'Good things take time…' },
})
</script>

<template>
  <div class="flex flex-col items-center" role="status">
    <span class="sr-only">Loading…</span>
    <svg :width="size" :height="(size * 150) / 220" viewBox="0 0 220 150" aria-hidden="true">
      <line
        x1="10" y1="140" x2="210" y2="140"
        stroke="#F2B79A" stroke-width="3" stroke-linecap="round" stroke-dasharray="8 16"
        class="animate-ground motion-reduce:animate-none"
      />
      <ellipse cx="78" cy="128" rx="17" ry="9" fill="#7BA23A" class="animate-foot-b motion-reduce:animate-none" />
      <g class="animate-step motion-reduce:animate-none">
        <path d="M30 122C30 82 60 66 92 66C124 66 142 90 142 122Z" fill="#F97316" />
        <rect x="46" y="28" width="64" height="44" rx="8" fill="#FBBF24" transform="rotate(-6 78 50)" />
        <rect x="72" y="28" width="10" height="46" fill="#B45309" transform="rotate(-6 78 50)" />
        <ellipse cx="154" cy="92" rx="42" ry="34" fill="#D9F277" />
        <ellipse cx="144" cy="88" rx="5" ry="8" fill="#2B1D16" />
        <ellipse cx="168" cy="88" rx="5" ry="8" fill="#2B1D16" />
      </g>
      <ellipse cx="142" cy="128" rx="17" ry="9" fill="#7BA23A" class="animate-foot-a motion-reduce:animate-none" />
    </svg>
    <p v-if="caption" class="mt-1 text-sm text-muted" aria-hidden="true">{{ caption }}</p>
  </div>
</template>
