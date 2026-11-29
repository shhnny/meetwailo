<script setup>
import { reactive, ref } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import AuthShell from '@/components/AuthShell.vue'
import FormField from '@/components/FormField.vue'
import BaseButton from '@/components/BaseButton.vue'
import { useAuth } from '@/stores/auth'
import { parseErrors } from '@/lib/errors'

const auth = useAuth()
const router = useRouter()

const form = reactive({ name: '', email: '', password: '', password_confirmation: '' })
const errors = ref({})
const message = ref('')
const loading = ref(false)

async function submit() {
  loading.value = true
  errors.value = {}
  message.value = ''
  try {
    await auth.register(form)
    router.push({ name: 'dashboard' })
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
  <AuthShell title="Create your account" subtitle="One place for everything you're waiting on." mascot-state="happy">
    <form class="flex flex-col gap-4" novalidate @submit.prevent="submit">
      <FormField v-model="form.name" label="Name" autocomplete="name" :error="errors.name" />
      <FormField v-model="form.email" label="Email" type="email" autocomplete="email" :error="errors.email" />
      <FormField v-model="form.password" label="Password" type="password" autocomplete="new-password" placeholder="At least 8 characters" :error="errors.password" />
      <FormField v-model="form.password_confirmation" label="Confirm password" type="password" autocomplete="new-password" :error="errors.password_confirmation" />
      <p v-if="message" role="alert" class="text-sm text-danger">{{ message }}</p>
      <BaseButton type="submit" :loading="loading">Create account</BaseButton>
    </form>
    <template #footer>
      Already have an account?
      <RouterLink to="/login" class="font-semibold text-coral underline">Log in</RouterLink>
    </template>
  </AuthShell>
</template>
