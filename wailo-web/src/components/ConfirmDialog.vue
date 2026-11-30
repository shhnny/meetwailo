<script setup>
import { ref } from 'vue'
import BaseButton from '@/components/BaseButton.vue'

defineProps({
  title: { type: String, required: true },
  text: { type: String, default: '' },
  confirmLabel: { type: String, default: 'Delete' },
  loading: { type: Boolean, default: false },
})
defineEmits(['confirm'])

const dialog = ref(null)
defineExpose({
  open: () => dialog.value?.showModal(),
  close: () => dialog.value?.close(),
})
</script>

<template>
  <dialog ref="dialog" class="m-auto w-[calc(100%-2.5rem)] max-w-sm rounded-card bg-white p-6 text-ink shadow-soft backdrop:bg-black/40 backdrop:backdrop-blur-sm">
    <h2 class="font-display text-xl font-semibold">{{ title }}</h2>
    <p v-if="text" class="mt-2 text-muted">{{ text }}</p>
    <div class="mt-6 flex gap-3">
      <BaseButton variant="ghost" class="flex-1" @click="dialog.close()">Cancel</BaseButton>
      <button
        type="button"
        :disabled="loading"
        class="inline-flex h-12 flex-1 items-center justify-center rounded-full bg-red-700 px-6 font-semibold text-white disabled:opacity-60"
        @click="$emit('confirm')"
      >
        {{ confirmLabel }}
      </button>
    </div>
  </dialog>
</template>
