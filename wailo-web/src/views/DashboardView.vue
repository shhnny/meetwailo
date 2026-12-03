<script setup>
import { computed, onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import api from '@/lib/api'
import Mascot from '@/components/Mascot.vue'
import Icon from '@/components/Icon.vue'
import BaseButton from '@/components/BaseButton.vue'
import ItemCard from '@/components/ItemCard.vue'
import DashboardSkeleton from '@/components/DashboardSkeleton.vue'
import Avatar from '@/components/Avatar.vue'
import { useAuth } from '@/stores/auth'
import { useTheme } from '@/lib/theme'
import { mascotStateFor } from '@/lib/mascot'
import { dateStateLabel, formatDate } from '@/lib/format'

const data = ref(null)
const error = ref('')
const index = ref(0) // which "Arriving soon" item is showing

const { user } = useAuth()
const { isDark, toggle } = useTheme()

async function load() {
  error.value = ''
  try {
    data.value = (await api.get('/dashboard')).data
    index.value = 0
  } catch {
    error.value = "Couldn't load your dashboard. Is the API running?"
  }
}
onMounted(load)

const counts = computed(() => data.value?.counts ?? { total: 0, open: 0, overdue: 0, completed: 0 })
const state = computed(() => data.value?.mascot_state ?? 'waiting')
const mascotState = computed(() => mascotStateFor[state.value] ?? 'waiting')

const heroTitle = 'meet WAILO!'
const heroText = 'your little waiting buddy.'

const stats = computed(() => {
  const c = counts.value
  return [
    { label: 'Total', value: c.total },
    { label: 'Pending', value: c.open, to: { name: 'items' } },
    { label: 'Overdue', value: c.overdue, alert: c.overdue > 0, to: { name: 'items', query: { filter: 'overdue' } } },
    { label: 'Done', value: c.completed, to: { name: 'history' } },
  ]
})

const soon = computed(() => data.value?.arriving_soon ?? [])
const current = computed(() => soon.value[index.value])
function step(delta) {
  const n = soon.value.length
  index.value = (index.value + delta + n) % n
}

const recent = computed(() => (data.value?.recently_updated ?? []).slice(0, 3))
const isClosed = (item) => ['completed', 'cancelled'].includes(item.status)
</script>

<template>
  <div>
    <p v-if="error" role="alert" class="text-danger">
      {{ error }}
      <button type="button" class="font-semibold underline" @click="load">Try again</button>
    </p>

    <DashboardSkeleton v-else-if="!data" />

    <template v-else>
      <!-- Top row -->
      <div class="flex items-center justify-between">
        <RouterLink to="/app/profile" aria-label="My profile" class="rounded-full">
          <Avatar :user="user" :size="44" />
        </RouterLink>
        <div class="flex items-center gap-2.5">
          <RouterLink
            v-if="counts.overdue"
            :to="{ name: 'items', query: { filter: 'overdue' } }"
            class="flex h-11 items-center rounded-full bg-white px-5 font-medium text-danger shadow-soft"
          >
            Overdue · {{ counts.overdue }}
          </RouterLink>
          <span v-else class="flex h-11 items-center rounded-full bg-white px-5 font-medium text-lime-ink shadow-soft">All on time</span>
          <RouterLink to="/app/chat" aria-label="Chat with Wailo" class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-soft">
            <Icon name="chat" :size="22" />
          </RouterLink>
          <button
            type="button"
            :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
            class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-soft"
            @click="toggle"
          >
            <Icon :name="isDark ? 'sun' : 'moon'" :size="22" />
          </button>
        </div>
      </div>

      <!-- Hero: mascot peeking over the card -->
      <section class="mt-3">
        <div class="flex justify-center rounded-card bg-linear-to-b from-peach/60 to-transparent pt-4">
          <Mascot :state="mascotState" :size="230" />
        </div>
        <div class="relative z-10 -mt-5 rounded-card bg-linear-to-br from-white from-55% to-peach p-5 shadow-soft">
          <h1 class="font-display text-3xl font-semibold leading-9">{{ heroTitle }}</h1>
          <p class="mt-1 text-muted">{{ heroText }}</p>
          <BaseButton to="/app/items/new" class="mt-4 gap-2">
            <Icon name="plus-sm" :size="18" />
            Add item
          </BaseButton>
        </div>
      </section>

      <!-- Counts -->
      <ul class="mt-3 grid grid-cols-4 gap-2">
        <li v-for="s in stats" :key="s.label">
          <component
            :is="s.to ? RouterLink : 'div'"
            :to="s.to"
            class="block h-[76px] rounded-2xl bg-white px-3.5 py-3 shadow-soft"
          >
            <span class="block font-display text-2xl font-semibold leading-none" :class="s.alert ? 'text-danger' : ''">{{ s.value }}</span>
            <span class="mt-1.5 block text-xs text-soft">{{ s.label }}</span>
          </component>
        </li>
      </ul>

      <!-- Arriving soon -->
      <h2 class="mb-2.5 mt-6 font-display text-lg font-semibold">Arriving soon</h2>
      <section v-if="current" aria-roledescription="carousel" aria-label="Arriving soon" class="rounded-card bg-white p-5 shadow-soft">
        <RouterLink :to="{ name: 'item-show', params: { id: current.id } }" class="block" aria-live="polite">
          <span class="inline-flex h-8 items-center rounded-full bg-peach/50 px-3 text-sm font-medium text-coral">
            {{ dateStateLabel(current) }}
          </span>
          <h3 class="mt-3 font-display text-2xl font-semibold leading-8">{{ current.title }}</h3>
          <p class="mt-1 text-muted">{{ current.category.name }} · Expected {{ formatDate(current.expected_date) }}</p>
        </RouterLink>
        <div v-if="soon.length > 1" class="mt-4 flex items-center justify-between">
          <button type="button" aria-label="Previous item" class="flex h-11 w-11 items-center justify-center rounded-full bg-sand text-ink" @click="step(-1)">
            <Icon name="back" :size="20" />
          </button>
          <div class="flex items-center gap-1.5" aria-hidden="true">
            <span
              v-for="(_, i) in soon"
              :key="i"
              class="h-2 rounded-full transition-all"
              :class="i === index ? 'w-5 bg-ink' : 'w-2 bg-line'"
            />
          </div>
          <button type="button" aria-label="Next item" class="flex h-11 w-11 items-center justify-center rounded-full bg-ink text-white" @click="step(1)">
            <Icon name="chevron" :size="20" />
          </button>
        </div>
      </section>
      <p v-else class="rounded-card bg-white p-5 text-muted shadow-soft">
        Nothing due in the next {{ data.reminder_days_before }} days.
      </p>

      <!-- Recently updated -->
      <template v-if="recent.length">
        <h2 class="mb-2.5 mt-6 font-display text-lg font-semibold">Recently updated</h2>
        <ul class="flex flex-col gap-3">
          <li v-for="item in recent" :key="item.id"><ItemCard :item="item" :mode="isClosed(item) ? 'history' : 'open'" /></li>
        </ul>
      </template>
    </template>
  </div>
</template>
