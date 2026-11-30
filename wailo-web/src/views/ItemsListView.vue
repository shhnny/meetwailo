<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import api from '@/lib/api'
import { usePagedList } from '@/composables/usePagedList'
import FilterChips from '@/components/FilterChips.vue'
import ItemCard from '@/components/ItemCard.vue'
import EmptyState from '@/components/EmptyState.vue'
import ListSkeleton from '@/components/ListSkeleton.vue'
import BaseButton from '@/components/BaseButton.vue'
import Icon from '@/components/Icon.vue'

const route = useRoute()

const search = ref('')
const filter = ref(typeof route.query.filter === 'string' ? route.query.filter : '') // '', overdue, or a status
const category = ref('')
const categories = ref([])

const statusOptions = [
  { value: '', label: 'All' },
  { value: 'overdue', label: 'Overdue' },
  { value: 'pending', label: 'Pending' },
  { value: 'processing', label: 'Processing' },
  { value: 'delayed', label: 'Delayed' },
]
const categoryOptions = computed(() => [
  { value: '', label: 'All categories' },
  ...categories.value.map((c) => ({ value: String(c.id), label: c.name })),
])

function params() {
  const p = { view: 'open' }
  if (search.value.trim()) p.search = search.value.trim()
  if (category.value) p.category_id = category.value
  if (filter.value === 'overdue') p.overdue = 1
  else if (filter.value) p.status = filter.value
  return p
}

const { items, total, loading, loaded, error, hasMore, reload, loadMore } = usePagedList(params)
const hasFilters = computed(() => !!(search.value.trim() || category.value || filter.value))

let timer
watch(search, () => {
  clearTimeout(timer)
  timer = setTimeout(reload, 300)
})
watch([filter, category], reload)
onBeforeUnmount(() => clearTimeout(timer))

onMounted(async () => {
  reload()
  try {
    categories.value = (await api.get('/categories')).data
  } catch {
    /* the category chips just won't show */
  }
})
</script>

<template>
  <div>
    <div class="flex items-start justify-between gap-4">
      <div>
        <h1 class="font-display text-3xl font-semibold">My waiting list</h1>
        <p v-if="loaded" class="mt-1 text-sm text-muted">
          {{ total }} {{ hasFilters ? 'matching' : 'open' }} {{ total === 1 ? 'item' : 'items' }}
        </p>
      </div>
      <BaseButton to="/app/items/new" class="hidden md:inline-flex">Add item</BaseButton>
    </div>

    <div class="relative mt-4">
      <label for="search" class="sr-only">Search by title</label>
      <Icon name="search" :size="20" class="pointer-events-none absolute left-4 top-3.5 text-soft" />
      <input
        id="search"
        v-model="search"
        type="search"
        placeholder="Search by title"
        class="h-12 w-full rounded-full border-[1.5px] border-line bg-white pl-11 pr-4 text-base text-ink outline-none placeholder:text-soft/70 focus:border-coral focus:ring-2 focus:ring-coral/20"
      />
    </div>

    <div class="mt-3 flex flex-col gap-2">
      <FilterChips v-model="filter" :options="statusOptions" label="Filter by status" />
      <FilterChips v-if="categories.length" v-model="category" :options="categoryOptions" label="Filter by category" />
    </div>

    <div class="mt-4">
      <p v-if="error" role="alert" class="text-danger">
        {{ error }}
        <button type="button" class="font-semibold underline" @click="reload">Try again</button>
      </p>

      <ListSkeleton v-else-if="!loaded" />

      <EmptyState
        v-else-if="!items.length && hasFilters"
        title="Nothing matches"
        text="Try a different search or clear the filters."
      />
      <EmptyState
        v-else-if="!items.length"
        title="Nothing on your plate yet!"
        text="Add the first thing you're waiting for."
      >
        <BaseButton to="/app/items/new">Add waiting item</BaseButton>
      </EmptyState>

      <template v-else>
        <ul class="flex flex-col gap-3">
          <li v-for="item in items" :key="item.id"><ItemCard :item="item" /></li>
        </ul>
        <div v-if="hasMore" class="mt-4 flex justify-center">
          <BaseButton variant="ghost" :loading="loading" @click="loadMore">Load more</BaseButton>
        </div>
      </template>
    </div>
  </div>
</template>
