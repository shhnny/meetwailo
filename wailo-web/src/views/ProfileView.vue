<script setup>
import { onBeforeUnmount, reactive, ref, watch } from 'vue'
import { useRouter } from 'vue-router'
import FormField from '@/components/FormField.vue'
import BaseButton from '@/components/BaseButton.vue'
import Icon from '@/components/Icon.vue'
import { useAuth } from '@/stores/auth'
import { parseErrors } from '@/lib/errors'

const auth = useAuth()
const router = useRouter()
const { user } = auth

// Short "Saved." confirmations that fade after 3 seconds
const timers = []
function flash(flag) {
  flag.value = true
  timers.push(setTimeout(() => (flag.value = false), 3000))
}
onBeforeUnmount(() => timers.forEach(clearTimeout))

/* ---------- Account ---------- */
const profile = reactive({ name: user.value?.name ?? '', email: user.value?.email ?? '' })
const profileErrors = ref({})
const profileMessage = ref('')
const profileSaving = ref(false)
const profileSaved = ref(false)

async function saveProfile() {
  profileSaving.value = true
  profileErrors.value = {}
  profileMessage.value = ''
  try {
    await auth.updateProfile({ name: profile.name, email: profile.email })
    flash(profileSaved)
  } catch (e) {
    const parsed = parseErrors(e)
    profileErrors.value = parsed.fields
    profileMessage.value = parsed.message
  } finally {
    profileSaving.value = false
  }
}

/* ---------- Arriving soon window (saves itself) ---------- */
const days = ref(user.value?.settings?.reminder_days_before ?? 3)
const daysError = ref('')
const daysSaved = ref(false)
let daysTimer

function step(delta) {
  days.value = Math.min(30, Math.max(1, days.value + delta))
}

watch(days, (value) => {
  clearTimeout(daysTimer)
  daysTimer = setTimeout(async () => {
    daysError.value = ''
    try {
      await auth.updateSettings({ reminder_days_before: value })
      flash(daysSaved)
    } catch (e) {
      const parsed = parseErrors(e)
      daysError.value = parsed.fields.reminder_days_before || parsed.message
    }
  }, 500)
})

/* ---------- Password ---------- */
const showPassword = ref(false)
const pw = reactive({ current_password: '', password: '', password_confirmation: '' })
const pwErrors = ref({})
const pwMessage = ref('')
const pwSaving = ref(false)
const pwSaved = ref(false)

async function changePassword() {
  pwSaving.value = true
  pwErrors.value = {}
  pwMessage.value = ''
  try {
    await auth.updateProfile({ ...pw })
    Object.assign(pw, { current_password: '', password: '', password_confirmation: '' })
    showPassword.value = false
    flash(pwSaved)
  } catch (e) {
    const parsed = parseErrors(e)
    pwErrors.value = parsed.fields
    pwMessage.value = parsed.message
  } finally {
    pwSaving.value = false
  }
}

async function logout() {
  await auth.logout()
  router.push({ name: 'login' })
}
</script>

<template>
  <div class="flex flex-col gap-3">
    <h1 class="font-display text-3xl font-semibold">My profile</h1>

    <div class="flex items-center gap-3.5">
      <div class="flex h-14 w-14 items-center justify-center rounded-full bg-lime">
        <svg width="32" height="24" viewBox="0 0 26 20" aria-hidden="true">
          <ellipse cx="8" cy="9" rx="2.4" ry="3.6" fill="#2B1D16" />
          <ellipse cx="18" cy="9" rx="2.4" ry="3.6" fill="#2B1D16" />
        </svg>
      </div>
      <div class="min-w-0">
        <p class="truncate font-display text-[22px] font-semibold leading-7">{{ user?.name }}</p>
        <p class="truncate text-sm text-muted">{{ user?.email }}</p>
      </div>
    </div>

    <form class="flex flex-col gap-3 rounded-[28px] bg-white p-4 shadow-soft" novalidate @submit.prevent="saveProfile">
      <FormField v-model="profile.name" label="Name" autocomplete="name" :error="profileErrors.name" />
      <FormField v-model="profile.email" label="Email" type="email" autocomplete="email" :error="profileErrors.email" />
      <p v-if="profileMessage" role="alert" class="text-sm text-danger">{{ profileMessage }}</p>
      <BaseButton type="submit" :loading="profileSaving" class="h-11">Save changes</BaseButton>
      <p v-if="profileSaved" role="status" class="text-center text-sm font-medium text-lime-ink">Saved.</p>
    </form>

    <section class="rounded-[28px] bg-white p-4 shadow-soft">
      <h2 class="font-display text-lg font-semibold leading-[22px]">Arriving soon window</h2>
      <p class="mt-1 text-sm text-muted">Show items due within this many days on your dashboard.</p>
      <div class="mt-3 flex items-center justify-between">
        <button
          type="button"
          aria-label="Fewer days"
          :disabled="days <= 1"
          class="flex h-11 w-11 items-center justify-center rounded-full bg-sand text-ink disabled:opacity-40"
          @click="step(-1)"
        >
          <Icon name="minus" :size="20" />
        </button>
        <p class="font-display text-2xl font-semibold" aria-live="polite">{{ days }} {{ days === 1 ? 'day' : 'days' }}</p>
        <button
          type="button"
          aria-label="More days"
          :disabled="days >= 30"
          class="flex h-11 w-11 items-center justify-center rounded-full bg-sand text-ink disabled:opacity-40"
          @click="step(1)"
        >
          <Icon name="plus-sm" :size="20" />
        </button>
      </div>
      <p v-if="daysError" role="alert" class="mt-2 text-sm text-danger">{{ daysError }}</p>
      <p v-else-if="daysSaved" role="status" class="mt-2 text-center text-sm font-medium text-lime-ink">Saved.</p>
    </section>

    <section>
      <button
        type="button"
        class="flex h-14 w-full items-center justify-between rounded-[28px] bg-white px-5 font-medium shadow-soft"
        :aria-expanded="showPassword"
        aria-controls="password-form"
        @click="showPassword = !showPassword"
      >
        Change password
        <Icon name="chevron" :size="20" class="text-soft transition" :class="showPassword ? 'rotate-90' : ''" />
      </button>
      <form
        v-if="showPassword"
        id="password-form"
        class="mt-2 flex flex-col gap-3 rounded-[28px] bg-white p-4 shadow-soft"
        novalidate
        @submit.prevent="changePassword"
      >
        <FormField v-model="pw.current_password" label="Current password" type="password" autocomplete="current-password" :error="pwErrors.current_password" />
        <FormField v-model="pw.password" label="New password" type="password" autocomplete="new-password" placeholder="At least 8 characters" :error="pwErrors.password" />
        <FormField v-model="pw.password_confirmation" label="Confirm new password" type="password" autocomplete="new-password" :error="pwErrors.password_confirmation" />
        <p v-if="pwMessage" role="alert" class="text-sm text-danger">{{ pwMessage }}</p>
        <BaseButton type="submit" :loading="pwSaving" class="h-11">Update password</BaseButton>
      </form>
      <p v-if="pwSaved" role="status" class="mt-2 text-center text-sm font-medium text-lime-ink">Password changed.</p>
    </section>

    <button
      type="button"
      class="flex h-12 items-center justify-center gap-2 rounded-full font-medium text-danger hover:bg-sand"
      @click="logout"
    >
      <Icon name="logout" :size="20" />
      Log out
    </button>
  </div>
</template>
