<script setup>
import { computed, nextTick, ref, watch } from 'vue'
import { RouterLink, useRoute, useRouter } from 'vue-router'
import api from '@/lib/api'
import { parseChatError } from '@/lib/chatErrors'
import Mascot from '@/components/Mascot.vue'
import Icon from '@/components/Icon.vue'
import Skeleton from '@/components/Skeleton.vue'
import BaseButton from '@/components/BaseButton.vue'
import WailoAvatar from '@/components/WailoAvatar.vue'
import ChatBubble from '@/components/ChatBubble.vue'
import TypingIndicator from '@/components/TypingIndicator.vue'
import ChatComposer from '@/components/ChatComposer.vue'

const route = useRoute()
const router = useRouter()

const PROMPTS = ['Help me write a follow-up', "I'm feeling impatient", 'How long should I wait?', 'Cheer me up']

const conversationId = ref(null)
const messages = ref([])
const draft = ref('')
const sending = ref(false)
const loading = ref(false)
const error = ref('')
const loadError = ref('')
const scroller = ref(null)
const composer = ref(null)

// Welcome screen until there is something to show.
const started = computed(() => messages.value.length > 0 || sending.value || loading.value)

function scrollDown() {
  nextTick(() => {
    const el = scroller.value
    if (el) el.scrollTop = el.scrollHeight
  })
}

function reset() {
  conversationId.value = null
  messages.value = []
  draft.value = ''
  error.value = ''
  loadError.value = ''
}

async function load(id) {
  loading.value = true
  loadError.value = ''
  error.value = ''
  try {
    const { data } = await api.get(`/chat/conversations/${id}`)
    conversationId.value = data.conversation.id
    messages.value = data.messages
  } catch {
    conversationId.value = null
    messages.value = []
    loadError.value = "We couldn't find that chat."
  } finally {
    loading.value = false
    scrollDown()
  }
}

// Open a saved chat, or start fresh at /app/chat.
watch(
  () => route.params.id,
  (id) => {
    if (!id) return reset()
    if (String(id) === String(conversationId.value)) return // we just created it ourselves
    load(id)
  },
  { immediate: true },
)

async function send(text = draft.value) {
  const content = text.trim()
  if (!content || sending.value) return

  error.value = ''
  sending.value = true
  const temp = { id: `tmp-${Date.now()}`, role: 'user', content }
  messages.value.push(temp)
  draft.value = ''
  scrollDown()

  try {
    const url = conversationId.value ? `/chat/conversations/${conversationId.value}/messages` : '/chat/conversations'
    const { data } = await api.post(url, { message: content }, { timeout: 60000 })
    messages.value = [...messages.value.filter((m) => m.id !== temp.id), ...data.messages]
    if (!conversationId.value) {
      conversationId.value = data.conversation.id
      router.replace({ name: 'chat-show', params: { id: data.conversation.id } })
    }
  } catch (e) {
    // Nothing was saved on the server: take the bubble back and keep the text for a retry.
    messages.value = messages.value.filter((m) => m.id !== temp.id)
    draft.value = content
    error.value = parseChatError(e)
  } finally {
    sending.value = false
    scrollDown()
    nextTick(() => composer.value?.focus())
  }
}
</script>

<template>
  <div class="flex min-h-0 flex-1 flex-col">
    <header class="flex h-11 shrink-0 items-center gap-2.5">
      <RouterLink :to="{ name: 'dashboard' }" aria-label="Back to dashboard" class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-soft">
        <Icon name="back" :size="20" />
      </RouterLink>
      <div class="flex min-w-0 flex-1 items-center gap-2.5">
        <WailoAvatar :size="36" />
        <div class="min-w-0">
          <p class="font-display text-[17px] font-semibold leading-5">Wailo</p>
          <p class="truncate text-xs text-muted">your little waiting buddy</p>
        </div>
      </div>
      <RouterLink :to="{ name: 'chat-history' }" aria-label="Chat history" class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-soft">
        <Icon name="history" :size="20" />
      </RouterLink>
      <RouterLink :to="{ name: 'chat' }" aria-label="New chat" class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-soft">
        <Icon name="plus-sm" :size="20" />
      </RouterLink>
    </header>

    <!-- Chat not found -->
    <div v-if="loadError" class="mt-6">
      <p role="alert" class="text-danger">{{ loadError }}</p>
      <BaseButton :to="{ name: 'chat' }" variant="ghost" class="mt-4">Start a new chat</BaseButton>
    </div>

    <!-- Welcome -->
    <section v-else-if="!started" class="chat-glow mt-3 flex min-h-0 flex-1 flex-col overflow-y-auto rounded-card bg-white p-5 shadow-soft">
      <div class="flex flex-1 items-center justify-center py-2">
        <Mascot state="happy" :size="200" />
      </div>
      <h1 class="font-display text-[32px] font-medium leading-10 text-muted">How's the waiting going?</h1>
      <div class="mt-4 flex flex-wrap gap-2">
        <button
          v-for="p in PROMPTS"
          :key="p"
          type="button"
          class="h-11 rounded-full bg-sand px-4 text-sm font-medium text-ink hover:brightness-95"
          @click="send(p)"
        >
          {{ p }}
        </button>
      </div>
      <p v-if="error" role="alert" class="mt-4 rounded-2xl bg-white px-4 py-3 text-sm text-danger shadow-soft">{{ error }}</p>
      <div class="mt-4">
        <ChatComposer ref="composer" v-model="draft" :sending="sending" @send="send()" />
      </div>
      <p class="mt-2 text-center text-xs text-soft">
        Wailo is an AI and can make mistakes. Chats are processed by Google Gemini, so please don't share passwords or sensitive details.
      </p>
    </section>

    <!-- Conversation -->
    <template v-else>
      <div ref="scroller" class="mt-3 min-h-0 flex-1 overflow-y-auto py-2" aria-live="polite">
        <div v-if="loading" class="flex flex-col gap-3" aria-hidden="true">
          <div class="flex justify-end"><Skeleton class="h-12 w-3/5 rounded-[22px]" /></div>
          <div class="flex items-end gap-2"><Skeleton class="h-8 w-8 rounded-full" /><Skeleton class="h-24 w-4/5 rounded-[22px]" /></div>
          <div class="flex justify-end"><Skeleton class="h-10 w-2/5 rounded-[22px]" /></div>
        </div>
        <div v-else class="flex flex-col gap-3">
          <ChatBubble v-for="m in messages" :key="m.id" :message="m" />
          <TypingIndicator v-if="sending" />
        </div>
      </div>
      <p v-if="error" role="alert" class="mb-2 rounded-2xl bg-white px-4 py-3 text-sm text-danger shadow-soft">{{ error }}</p>
      <ChatComposer ref="composer" v-model="draft" :sending="sending" @send="send()" />
      <p class="mt-1.5 text-center text-xs text-soft">Wailo is an AI and can make mistakes.</p>
    </template>
  </div>
</template>
