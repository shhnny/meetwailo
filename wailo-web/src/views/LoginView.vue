<script setup>
import { reactive, ref } from 'vue'
import { useRoute, useRouter, RouterLink } from 'vue-router'
import AuthShell from '@/components/AuthShell.vue'
import FormField from '@/components/FormField.vue'
import BaseButton from '@/components/BaseButton.vue'
import { useAuth } from '@/stores/auth'
import { parseErrors } from '@/lib/errors'

const auth = useAuth()
const router = useRouter()
const route = useRoute()

const form = reactive({ email: '', password: '' })
const errors = ref({})
const message = ref('')
const loading = ref(false)

async function submit() {
  loading.value = true
  errors.value = {}
  message.value = ''
  try {
    await auth.login(form)
    router.push(typeof route.query.redirect === 'string' ? route.query.redirect : { name: 'dashboard' })
  } catch (e) {
    const parsed = parseErrors(e)
    errors.value = parsed.fields
    message.value = parsed.message
  } finally {
    loading.value = false
  }
}
</script>

<template>
  <AuthShell title="Welcome back" subtitle="Log in to see what you're waiting for.">
    <form class="flex flex-col gap-4" novalidate @submit.prevent="submit">
      <FormField v-model="form.email" label="Email" type="email" autocomplete="email" :error="errors.email" />
      <FormField v-model="form.password" label="Password" type="password" autocomplete="current-password" :error="errors.password" />
      <p v-if="message" role="alert" class="text-sm text-danger">{{ message }}</p>
      <BaseButton type="submit" :loading="loading">Log in</BaseButton>
    </form>
    <template #footer>
      New here?
      <RouterLink to="/register" class="font-semibold text-coral underline">Create an account</RouterLink>
    </template>
  </AuthShell>
</template>
