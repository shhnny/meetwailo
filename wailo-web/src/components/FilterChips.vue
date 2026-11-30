<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import Icon from '@/components/Icon.vue'

const props = defineProps({
  modelValue: { type: String, default: '' },
  options: { type: Array, required: true }, // [{ value, label }]
  label: { type: String, required: true },
})
defineEmits(['update:modelValue'])

const scroller = ref(null)
const canLeft = ref(false)
const canRight = ref(false)
let observer

// Show an arrow only on the side that still has chips hidden.
function update() {
  const el = scroller.value
  if (!el) return
  canLeft.value = el.scrollLeft > 1
  canRight.value = el.scrollLeft + el.clientWidth < el.scrollWidth - 1
}

function scrollBy(direction) {
  const el = scroller.value
  const reduce = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches
  el.scrollBy({ left: direction * el.clientWidth * 0.7, behavior: reduce ? 'auto' : 'smooth' })
}

onMounted(() => {
  update()
  observer = new ResizeObserver(update)
  observer.observe(scroller.value)
})
onBeforeUnmount(() => observer?.disconnect())
watch(() => props.options.length, () => nextTick(update))
</script>

<template>
  <div class="flex items-center gap-2">
    <button
      v-if="canLeft"
      type="button"
      aria-label="Scroll left"
      class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-ink shadow-soft"
      @click="scrollBy(-1)"
    >
      <Icon name="back" :size="18" />
    </button>

    <!-- Still swipeable on touch screens; the scrollbar is hidden. -->
    <div
      ref="scroller"
      role="group"
      :aria-label="label"
      class="flex min-w-0 flex-1 gap-2 overflow-x-auto [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
      @scroll.passive="update"
    >
      <button
        v-for="o in options"
        :key="o.value"
        type="button"
        :aria-pressed="modelValue === o.value"
        class="h-11 shrink-0 rounded-full border px-4 text-sm font-medium transition"
        :class="modelValue === o.value ? 'border-ink bg-ink text-white' : 'border-line bg-white text-ink hover:bg-sand'"
        @click="$emit('update:modelValue', o.value)"
      >
        {{ o.label }}
      </button>
    </div>

    <button
      v-if="canRight"
      type="button"
      aria-label="Scroll right"
      class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white text-ink shadow-soft"
      @click="scrollBy(1)"
    >
      <Icon name="chevron" :size="18" />
    </button>
  </div>
</template>
