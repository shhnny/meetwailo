<script setup>
import { computed, onMounted, ref } from 'vue'
import Mascot from '@/components/Mascot.vue'
import api from '@/lib/api'
import { useAuth } from '@/stores/auth'
import { mascotMessages, mascotStateFor } from '@/lib/mascot'

// Day 3 version: proves the frontend talks to the API. Day 4 builds the full dashboard.
const { user } = useAuth()
const data = ref(null)
const error = ref('')

onMounted(async () => {
  try {
    data.value = (await api.get('/dashboard')).data
  } catch {
    error.value = "Couldn't load your dashboard. Is the API running?"
  }
})

const message = computed(() => mascotMessages[data.value?.mascot_state] ?? '')
const mascotState = computed(() => mascotStateFor[data.value?.mascot_state] ?? 'waiting')
const stats = computed(() => {
  const c = data.value?.counts
  return c
    ? [
        { label: 'Total', value: c.total },
        { label: 'Pending', value: c.open },
        { label: 'Overdue', value: c.overdue, alert: c.overdue > 0 },
        { label: 'Done', value: c.completed },
      ]
    : []
})
</script>

<template>
  <div>
    <h1 class="font-display text-3xl font-semibold">Hi, {{ user?.name }} !</h1>

    <p v-if="error" role="alert" class="mt-6 text-danger">{{ error }}</p>

    <template v-else-if="data">
      <section class="mt-4 flex flex-col items-center rounded-card bg-linear-to-b from-peach/70 to-transparent pt-4">
        <Mascot :state="mascotState" :size="190" />
      </section>
      <p class="relative z-10 -mt-4 rounded-card bg-white p-5 text-center font-display text-xl shadow-soft">{{ message }}</p>

      <ul class="mt-4 grid grid-cols-4 gap-2">
        <li v-for="s in stats" :key="s.label" class="rounded-2xl bg-white p-3">
          <p class="font-display text-2xl font-semibold" :class="s.alert ? 'text-danger' : ''">{{ s.value }}</p>
          <p class="mt-1 text-xs text-soft">{{ s.label }}</p>
        </li>
      </ul>

      <h2 class="mb-2 mt-6 font-display text-lg font-semibold">Arriving soon</h2>
      <p v-if="!data.arriving_soon.length" class="text-muted">Nothing due in the next {{ data.reminder_days_before }} days.</p>
      <ul v-else class="flex flex-col gap-2">
        <li v-for="item in data.arriving_soon" :key="item.id" class="rounded-2xl bg-white p-4">
          <p class="font-medium">{{ item.title }}</p>
          <p class="text-sm text-muted">{{ item.category.name }} · {{ item.days_left }} days left</p>
        </li>
      </ul>
    </template>

    <p v-else class="mt-6 text-muted">Loading…</p>
  </div>
</template>
