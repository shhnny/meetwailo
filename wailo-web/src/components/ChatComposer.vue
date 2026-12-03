<script setup>
import { computed, nextTick, onMounted, ref, watch } from 'vue'
import Icon from '@/components/Icon.vue'

const props = defineProps({
  modelValue: { type: String, default: '' },
  sending: { type: Boolean, default: false },
  maxLength: { type: Number, default: 1000 },
})
const emit = defineEmits(['update:modelValue', 'send'])

const box = ref(null)
// Enter sends on computers; on phones Enter makes a new line (use the send button).
const finePointer = typeof window !== 'undefined' && !!window.matchMedia?.('(pointer: fine)').matches
const length = computed(() => props.modelValue.length)
const canSend = computed(() => !props.sending && props.modelValue.trim().length > 0 && length.value <= props.maxLength)

function resize() {
  const el = box.value
  if (!el) return
  el.style.height = 'auto'
  el.style.height = `${Math.min(el.scrollHeight, 128)}px`
}
watch(() => props.modelValue, () => nextTick(resize))
onMounted(resize)

function onKeydown(event) {
  if (event.key === 'Enter' && !event.shiftKey && finePointer) {
    event.preventDefault()
    if (canSend.value) emit('send')
  }
}

defineExpose({ focus: () => box.value?.focus() })
</script>

<template>
  <div>
    <div class="flex items-end gap-2 rounded-[28px] bg-white p-1.5 pl-5 shadow-soft">
      <label for="chat-input" class="sr-only">Message Wailo</label>
      <textarea
        id="chat-input"
        ref="box"
        :value="modelValue"
        rows="1"
        placeholder="Message Wailo…"
        class="max-h-32 min-h-[44px] flex-1 resize-none bg-transparent py-[10px] text-base text-ink outline-none placeholder:text-soft/70"
        @input="emit('update:modelValue', $event.target.value)"
        @keydown="onKeydown"
      />
      <button
        type="button"
        aria-label="Send"
        :disabled="!canSend"
        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-linear-to-br from-coral to-berry text-white transition disabled:opacity-40"
        @click="emit('send')"
      >
        <Icon name="send" :size="20" />
      </button>
    </div>
    <p v-if="length > maxLength * 0.8" class="mt-1 text-right text-xs" :class="length > maxLength ? 'text-danger' : 'text-soft'">
      {{ length }}/{{ maxLength }}
    </p>
  </div>
</template>
