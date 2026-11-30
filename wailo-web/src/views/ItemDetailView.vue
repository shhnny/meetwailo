<script setup>
import { computed, onMounted, ref, watch } from 'vue'
import { useRoute, useRouter, RouterLink } from 'vue-router'
import api from '@/lib/api'
import Mascot from '@/components/Mascot.vue'
import StatusBadge from '@/components/StatusBadge.vue'
import FilterChips from '@/components/FilterChips.vue'
import BaseButton from '@/components/BaseButton.vue'
import ConfirmDialog from '@/components/ConfirmDialog.vue'
import DetailSkeleton from '@/components/DetailSkeleton.vue'
import Icon from '@/components/Icon.vue'
import { mascotMessages } from '@/lib/mascot'
import { STATUSES, statusLabel } from '@/lib/status'
import { dateStateLabel, formatDate, formatDateTime, plural } from '@/lib/format'
import { parseErrors } from '@/lib/errors'

const route = useRoute()
const router = useRouter()

const item = ref(null)
const loading = ref(true)
const loadError = ref('')
const flash = ref(null) // { text, state }

const selected = ref('')
const note = ref('')
const updating = ref(false)
const statusError = ref('')

const confirmRef = ref(null)
const deleting = ref(false)

const isClosed = computed(() => ['completed', 'cancelled'].includes(item.value?.status))
const backTo = computed(() => ({ name: isClosed.value ? 'history' : 'items' }))
const closedDate = computed(() => (isClosed.value ? formatDate(item.value.histories?.[0]?.changed_at) : ''))

async function load() {
  loading.value = true
  loadError.value = ''
  try {
    item.value = (await api.get(`/waiting-items/${route.params.id}`)).data
    selected.value = item.value.status
  } catch {
    item.value = null
    loadError.value = "We couldn't find that item."
  } finally {
    loading.value = false
  }
}

watch(() => route.params.id, load)
onMounted(async () => {
  await load()
  if (route.query.added && item.value) {
    flash.value = { text: mascotMessages.added, state: 'happy' }
    router.replace({ query: {} })
  }
})

async function updateStatus() {
  updating.value = true
  statusError.value = ''
  try {
    const { data } = await api.post(`/waiting-items/${item.value.id}/status`, {
      status: selected.value,
      notes: note.value.trim() || null,
    })
    item.value = data
    note.value = ''
    flash.value =
      data.status === 'completed'
        ? { text: mascotMessages.completed, state: 'done' }
        : { text: `Status updated to ${statusLabel[data.status]}.`, state: 'waiting' }
  } catch (e) {
    const parsed = parseErrors(e)
    statusError.value = parsed.fields.status || parsed.fields.notes || parsed.message
  } finally {
    updating.value = false
  }
}

async function remove() {
  deleting.value = true
  try {
    await api.delete(`/waiting-items/${item.value.id}`)
    router.replace(backTo.value)
  } catch {
    confirmRef.value?.close()
    statusError.value = "Couldn't delete the item. Please try again."
    deleting.value = false
  }
}

const entryTitle = (h) =>
  h.old_status ? `${statusLabel[h.old_status]} → ${statusLabel[h.new_status]}` : `Created as ${statusLabel[h.new_status]}`
</script>

<template>
  <div>
    <DetailSkeleton v-if="loading" />

    <div v-else-if="loadError">
      <p role="alert" class="text-danger">{{ loadError }}</p>
      <BaseButton to="/app/items" variant="ghost" class="mt-4">Back to my list</BaseButton>
    </div>

    <template v-else-if="item">
      <div class="flex items-center justify-between">
        <RouterLink :to="backTo" aria-label="Back" class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-soft">
          <Icon name="back" :size="20" />
        </RouterLink>
        <div class="flex gap-2.5">
          <RouterLink
            :to="{ name: 'item-edit', params: { id: item.id } }"
            aria-label="Edit item"
            class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-soft"
          >
            <Icon name="edit" :size="20" />
          </RouterLink>
          <button
            type="button"
            aria-label="Delete item"
            class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-danger shadow-soft"
            @click="confirmRef.open()"
          >
            <Icon name="trash" :size="20" />
          </button>
        </div>
      </div>

      <div v-if="flash" role="status" class="mt-4 flex items-center gap-3 rounded-3xl bg-lime-soft p-3 pr-5 text-lime-ink">
        <Mascot :state="flash.state" :size="72" />
        <p class="font-display text-lg font-semibold">{{ flash.text }}</p>
      </div>

      <section class="mt-4 rounded-card bg-linear-to-br from-white from-50% to-peach p-5 shadow-soft">
        <div class="flex items-center justify-between gap-3">
          <span class="flex items-center gap-2 text-sm text-muted">
            <i class="h-2.5 w-2.5 rounded-full" :style="{ backgroundColor: item.category.color }" />
            {{ item.category.name }}
          </span>
          <StatusBadge :status="item.status" />
        </div>
        <h1 class="mt-3 font-display text-3xl font-semibold leading-9">{{ item.title }}</h1>

        <dl class="mt-4 grid grid-cols-3 gap-3">
          <div><dt class="text-xs text-soft">Submitted</dt><dd class="mt-0.5 font-medium">{{ formatDate(item.submitted_at) }}</dd></div>
          <div><dt class="text-xs text-soft">Expected</dt><dd class="mt-0.5 font-medium">{{ formatDate(item.expected_date) }}</dd></div>
          <div>
            <dt class="text-xs text-soft">{{ isClosed ? 'Waited' : 'Waiting' }}</dt>
            <dd class="mt-0.5 font-medium">{{ plural(item.days_waiting, 'day') }}</dd>
          </div>
        </dl>

        <p v-if="item.date_state" class="mt-3 text-sm font-medium" :class="item.date_state === 'overdue' ? 'text-danger' : 'text-muted'">
          {{ dateStateLabel(item) }}
        </p>
        <p v-else-if="isClosed" class="mt-3 text-sm font-medium text-muted">
          {{ statusLabel[item.status] }} {{ closedDate }}
        </p>
        <p v-if="item.description" class="mt-3 whitespace-pre-line text-muted">{{ item.description }}</p>
      </section>

      <h2 class="mb-2 mt-6 font-display text-lg font-semibold">Update status</h2>
      <FilterChips v-model="selected" :options="STATUSES" label="New status" />
      <div class="mt-2 flex gap-2">
        <label for="note" class="sr-only">Note for this change</label>
        <input
          id="note"
          v-model="note"
          type="text"
          maxlength="500"
          placeholder="Add a note (optional)"
          class="h-12 min-w-0 flex-1 rounded-full border-[1.5px] border-line bg-white px-4 text-base outline-none placeholder:text-soft/70 focus:border-coral focus:ring-2 focus:ring-coral/20"
        />
        <BaseButton :loading="updating" :disabled="selected === item.status" class="shrink-0" @click="updateStatus">Update</BaseButton>
      </div>
      <p v-if="statusError" role="alert" class="mt-2 text-sm text-danger">{{ statusError }}</p>

      <h2 class="mb-3 mt-7 font-display text-lg font-semibold">Status history</h2>
      <ol class="ml-2">
        <li v-for="(h, i) in item.histories" :key="h.id" class="relative border-l-2 border-line pb-5 pl-5 last:pb-0">
          <span class="absolute -left-[9px] top-1 h-4 w-4 rounded-full" :class="i === 0 ? 'bg-coral' : 'bg-line'" />
          <p class="font-medium leading-5">{{ entryTitle(h) }}</p>
          <p class="text-sm text-soft">{{ formatDateTime(h.changed_at) }}</p>
          <p v-if="h.notes" class="mt-0.5 text-sm text-muted">{{ h.notes }}</p>
        </li>
      </ol>

      <ConfirmDialog
        ref="confirmRef"
        title="Delete this item?"
        text="Its status history will be deleted too. This can't be undone."
        :loading="deleting"
        @confirm="remove"
      />
    </template>
  </div>
</template>
