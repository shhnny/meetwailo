<script setup>
import { computed } from 'vue'
import { RouterLink } from 'vue-router'
import StatusBadge from '@/components/StatusBadge.vue'
import { dateStateLabel, formatDate, plural } from '@/lib/format'
import { statusLabel } from '@/lib/status'

const props = defineProps({
  item: { type: Object, required: true },
  mode: { type: String, default: 'open' }, // open | history
})

const dateLabel = computed(() => dateStateLabel(props.item))
const closedLine = computed(
  () => `${statusLabel[props.item.status]} ${formatDate(props.item.updated_at)} · Waited ${plural(props.item.days_waiting, 'day')}`,
)
</script>

<template>
  <RouterLink
    :to="{ name: 'item-show', params: { id: item.id } }"
    class="block rounded-3xl bg-white p-4 shadow-soft transition hover:-translate-y-0.5"
  >
    <div class="flex items-center justify-between gap-3">
      <span class="flex items-center gap-2 text-sm text-muted">
        <i class="h-2.5 w-2.5 rounded-full" :style="{ backgroundColor: item.category.color }" />
        {{ item.category.name }}
      </span>
      <StatusBadge :status="item.status" />
    </div>
    <h3 class="mt-2 font-display text-lg font-semibold leading-6">{{ item.title }}</h3>
    <p class="mt-1 text-sm text-muted">
      <template v-if="mode === 'history'">{{ closedLine }}</template>
      <template v-else>
        Expected {{ formatDate(item.expected_date) }} ·
        <span :class="item.date_state === 'overdue' ? 'font-semibold text-danger' : ''">{{ dateLabel }}</span>
      </template>
    </p>
  </RouterLink>
</template>
