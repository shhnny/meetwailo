<script setup>
import { onBeforeUnmount, ref } from 'vue'
import WailoAvatar from '@/components/WailoAvatar.vue'

defineProps({ message: { type: Object, required: true } }) // { role: 'user' | 'assistant', content }

const copied = ref(false)
let timer

async function copy(text) {
  try {
    await navigator.clipboard.writeText(text)
    copied.value = true
    clearTimeout(timer)
    timer = setTimeout(() => (copied.value = false), 2000)
  } catch {
    /* clipboard blocked: nothing to do */
  }
}
onBeforeUnmount(() => clearTimeout(timer))
</script>

<template>
  <div v-if="message.role === 'user'" class="flex justify-end">
    <p class="max-w-[80%] whitespace-pre-wrap break-words rounded-[22px] rounded-br-md bg-linear-to-br from-coral to-berry px-4 py-3 text-[15px] leading-[22px] text-white">{{ message.content }}</p>
  </div>

  <div v-else class="flex items-end gap-2">
    <WailoAvatar :size="32" />
    <div class="max-w-[80%]">
      <p class="whitespace-pre-wrap break-words rounded-[22px] rounded-bl-md bg-white px-4 py-3 text-[15px] leading-[22px] shadow-soft">{{ message.content }}</p>
      <button type="button" class="mt-1 h-10 rounded-full px-3 text-xs font-medium text-soft hover:bg-sand" @click="copy(message.content)">
        {{ copied ? 'Copied' : 'Copy' }}
      </button>
    </div>
  </div>
</template>
