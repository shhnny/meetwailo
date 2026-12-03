<script setup>
import { useRoute, RouterLink } from 'vue-router'
import Icon from '@/components/Icon.vue'

defineProps({ hideMobile: { type: Boolean, default: false } })
defineEmits(['logout'])

const route = useRoute()

const items = [
  { name: 'dashboard', label: 'Dashboard', to: '/app', icon: 'home', match: (p) => p === '/app' },
  { name: 'items', label: 'My waiting list', to: '/app/items', icon: 'list', match: (p) => p === '/app/items' || /^\/app\/items\/\d+/.test(p) },
  { name: 'item-new', label: 'Add new item', to: '/app/items/new', icon: 'plus', match: (p) => p === '/app/items/new' },
  { name: 'history', label: 'History', to: '/app/history', icon: 'history', match: (p) => p.startsWith('/app/history') },
]
const chat = { name: 'chat', label: 'Chat with Wailo', to: '/app/chat', icon: 'chat', match: (p) => p.startsWith('/app/chat') }
const profile = { name: 'profile', label: 'My profile', to: '/app/profile', icon: 'user', match: (p) => p.startsWith('/app/profile') }

const isActive = (item) => item.match(route.path)
</script>

<template>
  <!-- Mobile: floating pill + separate profile button -->
  <nav v-if="!hideMobile" aria-label="Main" class="fixed inset-x-5 bottom-6 z-20 flex gap-2.5 md:hidden">
    <div class="flex flex-1 items-center justify-around rounded-full bg-white p-2 shadow-soft">
      <RouterLink
        v-for="item in items"
        :key="item.name"
        :to="item.to"
        :aria-label="item.label"
        :aria-current="isActive(item) ? 'page' : undefined"
        class="flex items-center justify-center rounded-full"
        :class="isActive(item) ? 'ring-gradient h-14 w-14 text-ink' : 'h-12 w-12 text-soft'"
      >
        <Icon :name="item.icon" />
      </RouterLink>
    </div>
    <RouterLink
      :to="profile.to"
      :aria-label="profile.label"
      :aria-current="isActive(profile) ? 'page' : undefined"
      class="flex h-[72px] w-[72px] items-center justify-center rounded-full text-ink"
      :class="isActive(profile) ? 'ring-gradient' : 'bg-sand'"
    >
      <Icon :name="profile.icon" />
    </RouterLink>
  </nav>

  <!-- Desktop: sidebar -->
  <aside class="fixed inset-y-0 left-0 hidden w-64 flex-col justify-between border-r border-line bg-white/60 p-6 md:flex">
    <div>
      <p class="font-display text-2xl font-semibold">WAILO</p>
      <p class="text-sm text-muted">Good things take time.</p>
      <nav aria-label="Main" class="mt-8 flex flex-col gap-1">
        <RouterLink
          v-for="item in [...items, chat, profile]"
          :key="item.name"
          :to="item.to"
          :aria-current="isActive(item) ? 'page' : undefined"
          class="flex h-12 items-center gap-3 rounded-full px-4 text-sm font-medium"
          :class="isActive(item) ? 'bg-white text-ink shadow-soft' : 'text-soft hover:bg-sand'"
        >
          <Icon :name="item.icon" :size="20" />
          {{ item.label }}
        </RouterLink>
      </nav>
    </div>
    <button
      type="button"
      class="flex h-12 items-center gap-3 rounded-full px-4 text-sm text-muted hover:bg-sand"
      @click="$emit('logout')"
    >
      <Icon name="logout" :size="20" />
      Log out
    </button>
  </aside>
</template>
