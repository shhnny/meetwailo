<script setup>
import { computed, onMounted, ref } from 'vue'
import { RouterLink } from 'vue-router'
import api from '@/lib/api'
import Icon from '@/components/Icon.vue'
import BaseButton from '@/components/BaseButton.vue'
import EmptyState from '@/components/EmptyState.vue'
import ConfirmDialog from '@/components/ConfirmDialog.vue'
import ListSkeleton from '@/components/ListSkeleton.vue'

const items = ref([])
const page = ref(1)
const lastPage = ref(1)
const loaded = ref(false)
const loading = ref(false)
const error = ref('')

const hasMore = computed(() => page.value < lastPage.value)

async function load(p = 1) {
  loading.value = true
  error.value = ''
  try {
    const { data } = await api.get('/chat/conversations', { params: { page: p } })
    items.value = p === 1 ? data.data : [...items.value, ...data.data]
    page.value = data.current_page
    lastPage.value = data.last_page
    loaded.value = true
  } catch {
    error.value = "Couldn't load your chats. Is the API running?"
  } finally {
    loading.value = false
  }
}
onMounted(() => load())

/** Today, Yesterday, a weekday within the last week, or a date. */
function dayLabel(iso) {
  const d = new Date(iso)
  const start = (x) => new Date(x.getFullYear(), x.getMonth(), x.getDate())
  const days = Math.round((start(new Date()) - start(d)) / 86400000)
  if (days <= 0) return 'Today'
  if (days === 1) return 'Yesterday'
  if (days < 7) return d.toLocaleDateString('en-US', { weekday: 'long' })
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric' })
}

const confirmRef = ref(null)
const target = ref(null)
const deleting = ref(false)

function askDelete(item) {
  target.value = item
  confirmRef.value.open()
}

async function remove() {
  deleting.value = true
  try {
    await api.delete(`/chat/conversations/${target.value.id}`)
    items.value = items.value.filter((i) => i.id !== target.value.id)
  } catch {
    error.value = "Couldn't delete that chat. Please try again."
  } finally {
    deleting.value = false
    confirmRef.value.close()
  }
}
</script>

<template>
  <div class="flex min-h-0 flex-1 flex-col">
    <div class="flex items-center gap-3">
      <RouterLink :to="{ name: 'chat' }" aria-label="Back to chat" class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-soft">
        <Icon name="back" :size="20" />
      </RouterLink>
      <h1 class="font-display text-3xl font-semibold">Chats</h1>
    </div>
    <p class="mt-2 text-sm text-muted">Pick up where you left off.</p>

    <div class="mt-4 min-h-0 flex-1 overflow-y-auto">
      <p v-if="error" role="alert" class="mb-3 text-danger">
        {{ error }}
        <button type="button" class="font-semibold underline" @click="load()">Try again</button>
      </p>

      <ListSkeleton v-if="!loaded && !error" />

      <EmptyState v-else-if="loaded && !items.length" title="No chats yet" text="Say hi to Wailo and your chats will show up here." />

      <template v-else-if="loaded">
        <ul class="flex flex-col gap-2.5">
          <li v-for="item in items" :key="item.id" class="flex items-center gap-3 rounded-3xl bg-white p-4 shadow-soft">
            <RouterLink :to="{ name: 'chat-show', params: { id: item.id } }" class="min-w-0 flex-1">
              <p class="truncate font-display text-[17px] font-semibold leading-[22px]">{{ item.title }}</p>
              <p class="truncate text-sm text-muted">{{ item.preview }}</p>
              <p class="mt-0.5 text-xs text-soft">{{ dayLabel(item.last_message_at) }}</p>
            </RouterLink>
            <button
              type="button"
              :aria-label="`Delete chat: ${item.title}`"
              class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-sand text-danger"
              @click="askDelete(item)"
            >
              <Icon name="trash" :size="18" />
            </button>
          </li>
        </ul>
        <div v-if="hasMore" class="mt-4 flex justify-center">
          <BaseButton variant="ghost" :loading="loading" @click="load(page + 1)">Load more</BaseButton>
        </div>
      </template>
    </div>

    <BaseButton :to="{ name: 'chat' }" class="mt-3 shrink-0">New chat with Wailo</BaseButton>

    <ConfirmDialog
      ref="confirmRef"
      title="Delete this chat?"
      text="The whole conversation will be deleted. This can't be undone."
      :loading="deleting"
      @confirm="remove"
    />
  </div>
</template>
