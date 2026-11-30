<script setup>
import { computed, ref, useId } from 'vue'
import Icon from '@/components/Icon.vue'

const props = defineProps({
  modelValue: { type: String, default: '' }, // selected category id, as a string
  categories: { type: Array, default: () => [] }, // [{ id, name, color }]
  error: { type: String, default: '' },
})
const emit = defineEmits(['update:modelValue'])

const id = useId()
const dialog = ref(null)
const selected = computed(() => props.categories.find((c) => String(c.id) === props.modelValue))

function pick(category) {
  emit('update:modelValue', String(category.id))
  dialog.value.close()
}

// A click on the blurred backdrop lands on the <dialog> itself.
function onDialogClick(event) {
  if (event.target === dialog.value) dialog.value.close()
}
</script>

<template>
  <div>
    <span :id="`${id}-label`" class="text-sm font-medium text-ink">Category</span>

    <button
      type="button"
      aria-haspopup="dialog"
      :aria-labelledby="`${id}-label ${id}-value`"
      :aria-describedby="error ? `${id}-error` : undefined"
      class="mt-1.5 flex h-12 w-full items-center justify-between rounded-2xl border-[1.5px] bg-white px-4 text-left text-base outline-none focus:border-coral focus:ring-2 focus:ring-coral/20"
      :class="error ? 'border-danger' : 'border-line'"
      @click="dialog.showModal()"
    >
      <span :id="`${id}-value`" class="flex items-center gap-2" :class="selected ? 'text-ink' : 'text-soft/70'">
        <i v-if="selected" class="h-2.5 w-2.5 rounded-full" :style="{ backgroundColor: selected.color }" />
        {{ selected ? selected.name : 'Choose a category' }}
      </span>
      <Icon name="chevron-down" :size="20" class="text-soft" />
    </button>
    <p v-if="error" :id="`${id}-error`" class="mt-1.5 text-sm text-danger">{{ error }}</p>

    <dialog
      ref="dialog"
      aria-label="Choose a category"
      class="m-auto w-[calc(100%-2.5rem)] max-w-xs rounded-card bg-white p-0 text-ink shadow-soft backdrop:bg-black/30 backdrop:backdrop-blur-sm"
      @click="onDialogClick"
    >
      <div class="p-3">
        <p class="px-3 pb-1 pt-2 font-display text-lg font-semibold">Category</p>
        <ul>
          <li v-for="c in categories" :key="c.id">
            <button
              type="button"
              class="flex h-12 w-full items-center gap-3 rounded-2xl px-3 text-left font-medium hover:bg-sand"
              :class="selected?.id === c.id ? 'bg-sand' : ''"
              @click="pick(c)"
            >
              <i class="h-2.5 w-2.5 rounded-full" :style="{ backgroundColor: c.color }" />
              <span class="flex-1">{{ c.name }}</span>
              <Icon v-if="selected?.id === c.id" name="check" :size="18" />
            </button>
          </li>
        </ul>
        <p v-if="!categories.length" class="px-3 py-2 text-sm text-danger">
          No categories loaded. Check that the API is running and the categories are seeded.
        </p>
      </div>
    </dialog>
  </div>
</template>
