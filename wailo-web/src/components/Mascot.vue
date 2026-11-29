<script setup>
// PLACEHOLDER turtle. When the final mascot is ready, replace the <svg> below
// with it (or an <img>) and keep the same props so no screen needs to change.
// state: waiting | empty | overdue | done | happy
defineProps({
  state: { type: String, default: 'waiting' },
  size: { type: Number, default: 200 },
})
</script>

<template>
  <svg
    :width="size"
    :height="(size * 150) / 220"
    viewBox="0 0 220 150"
    role="img"
    aria-label="WAILO turtle mascot"
    class="animate-bob motion-reduce:animate-none"
    :class="state === 'overdue' ? '-rotate-3' : ''"
  >
    <ellipse cx="110" cy="140" rx="84" ry="8" fill="#F2B79A" />
    <ellipse cx="78" cy="128" rx="17" ry="9" fill="#7BA23A" />
    <ellipse cx="142" cy="128" rx="17" ry="9" fill="#7BA23A" />
    <path d="M30 122C30 82 60 66 92 66C124 66 142 90 142 122Z" fill="#F97316" />
    <rect x="46" y="28" width="64" height="44" rx="8" fill="#FBBF24" transform="rotate(-6 78 50)" />
    <rect x="72" y="28" width="10" height="46" fill="#B45309" transform="rotate(-6 78 50)" />
    <ellipse cx="154" cy="92" rx="42" ry="34" fill="#D9F277" />
    <ellipse cx="144" cy="88" rx="5" :ry="state === 'overdue' ? 6 : 8" fill="#2B1D16" />
    <ellipse cx="168" cy="88" rx="5" :ry="state === 'overdue' ? 6 : 8" fill="#2B1D16" />
    <path v-if="state !== 'empty'" d="M176 30l-6 14M190 40l-10 10" stroke="#FDE047" stroke-width="6" stroke-linecap="round" />
    <path v-if="state === 'done' || state === 'happy'" d="M196 64h14M200 54l10-8" stroke="#FDE047" stroke-width="6" stroke-linecap="round" />
  </svg>
</template>
