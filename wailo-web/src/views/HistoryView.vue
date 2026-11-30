<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { usePagedList } from '@/composables/usePagedList'
import Mascot from '@/components/Mascot.vue'
import ItemCard from '@/components/ItemCard.vue'
import EmptyState from '@/components/EmptyState.vue'
import ListSkeleton from '@/components/ListSkeleton.vue'
import BaseButton from '@/components/BaseButton.vue'
import { mascotMessages } from '@/lib/mascot'

const tab = ref('completed') // completed | cancelled
const tabs = [
  { value: 'completed', label: 'Completed' },
  { value: 'cancelled', label: 'Cancelled' },
]

const { items, total, loading, loaded, error, hasMore, reload, loadMore } = usePagedList(() => ({
  view: 'history',
  status: tab.value,
}))

watch(tab, reload)
onMounted(reload)

const emptyText = computed(() =>
  tab.value === 'completed' ? 'Completed items will show up here.' : 'Cancelled items will show up here.',
)
</script>

<template>
  <div>
    <h1 class="font-display text-3xl font-semibold">History</h1>
    <p class="mt-1 text-sm text-muted">Completed and cancelled items</p>

    <div role="group" aria-label="History type" class="mt-4 flex gap-1 rounded-full bg-sand p-1">
      <button
        v-for="t in tabs"
        :key="t.value"
        type="button"
        :aria-pressed="tab === t.value"
        class="h-11 flex-1 rounded-full text-base font-medium transition"
        :class="tab === t.value ? 'bg-white text-ink shadow-soft' : 'text-muted'"
        @click="tab = t.value"
      >
        {{ t.label }}
      </button>
    </div>

    <div
      v-if="loaded && tab === 'completed' && total > 0"
      role="status"
      class="mt-4 flex items-center gap-3 rounded-3xl bg-lime-soft px-4 py-2 text-lime-ink"
    >
      <Mascot state="done" :size="64" />
      <p>
        <span class="block font-display text-lg font-semibold">{{ mascotMessages.completed }}</span>
        {{ total }} {{ total === 1 ? 'thing' : 'things' }} came through.
      </p>
    </div>

    <div class="mt-4">
      <p v-if="error" role="alert" class="text-danger">
        {{ error }}
        <button type="button" class="font-semibold underline" @click="reload">Try again</button>
      </p>
      <ListSkeleton v-else-if="!loaded" />
      <EmptyState v-else-if="!items.length" title="Nothing here yet" :text="emptyText" />
      <template v-else>
        <ul class="flex flex-col gap-3">
          <li v-for="item in items" :key="item.id"><ItemCard :item="item" mode="history" /></li>
        </ul>
        <div v-if="hasMore" class="mt-4 flex justify-center">
          <BaseButton variant="ghost" :loading="loading" @click="loadMore">Load more</BaseButton>
        </div>
      </template>
    </div>
  </div>
</template>
