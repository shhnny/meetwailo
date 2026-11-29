<script setup>
import { useRouter } from 'vue-router'
import AppNav from '@/components/AppNav.vue'
import { useAuth } from '@/stores/auth'

const auth = useAuth()
const router = useRouter()

async function logout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <div class="min-h-screen">
    <AppNav @logout="logout" />
    <main class="mx-auto w-full max-w-md px-5 pb-36 pt-4 md:ml-64 md:mr-auto md:max-w-3xl md:px-10 md:pb-10 md:pt-8">
      <div class="mb-2 flex justify-end md:hidden">
        <button type="button" class="h-11 rounded-full px-4 text-sm text-muted hover:bg-sand" @click="logout">
          Log out
        </button>
      </div>
      <RouterView />
    </main>
  </div>
</template>
