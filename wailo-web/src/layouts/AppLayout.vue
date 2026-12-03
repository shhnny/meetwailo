<script setup>
import { computed } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import AppNav from '@/components/AppNav.vue'
import { useAuth } from '@/stores/auth'

const auth = useAuth()
const router = useRouter()
const route = useRoute()

// Chat screens fill the screen and hide the mobile nav so the message box can sit at the bottom.
const fullscreen = computed(() => !!route.meta.fullscreen)

async function logout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <div :class="fullscreen ? 'h-dvh' : 'min-h-screen'">
    <AppNav :hide-mobile="fullscreen" @logout="logout" />
    <main
      :class="
        fullscreen
          ? 'mx-auto flex h-full w-full max-w-md flex-col px-5 pb-4 pt-4 md:ml-64 md:mr-auto md:max-w-3xl md:px-10'
          : 'mx-auto w-full max-w-md px-5 pb-36 pt-6 md:ml-64 md:mr-auto md:max-w-3xl md:px-10 md:pb-10 md:pt-8'
      "
    >
      <RouterView />
    </main>
  </div>
</template>
