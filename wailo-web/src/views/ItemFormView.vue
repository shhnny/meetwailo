<script setup>
import { computed, onMounted, reactive, ref } from 'vue'
import { useRoute, useRouter, RouterLink } from 'vue-router'
import api from '@/lib/api'
import FormField from '@/components/FormField.vue'
import BaseButton from '@/components/BaseButton.vue'
import Icon from '@/components/Icon.vue'
import { parseErrors } from '@/lib/errors'
import { todayISO } from '@/lib/format'

const route = useRoute()
const router = useRouter()

const itemId = computed(() => route.params.id)
const isEdit = computed(() => !!itemId.value)

const form = reactive({ title: '', category_id: '', description: '', submitted_at: todayISO(), expected_date: '' })
const categories = ref([])
const errors = ref({})
const message = ref('')
const saving = ref(false)
const pageLoading = ref(true)
const loadError = ref('')
const today = todayISO()

const categoryOptions = computed(() => [
  { value: '', label: 'Choose a category' },
  ...categories.value.map((c) => ({ value: String(c.id), label: c.name })),
])

onMounted(async () => {
  try {
    categories.value = (await api.get('/categories')).data
    if (isEdit.value) {
      const item = (await api.get(`/waiting-items/${itemId.value}`)).data
      form.title = item.title
      form.category_id = String(item.category_id)
      form.description = item.description ?? ''
      form.submitted_at = item.submitted_at
      form.expected_date = item.expected_date
    }
  } catch {
    loadError.value = isEdit.value ? "We couldn't find that item." : "Couldn't load the form. Is the API running?"
  } finally {
    pageLoading.value = false
  }
})

async function submit() {
  saving.value = true
  errors.value = {}
  message.value = ''
  const payload = {
    ...form,
    category_id: form.category_id ? Number(form.category_id) : null,
    description: form.description.trim() || null,
  }
  try {
    if (isEdit.value) {
      await api.put(`/waiting-items/${itemId.value}`, payload)
      router.push({ name: 'item-show', params: { id: itemId.value } })
    } else {
      const { data } = await api.post('/waiting-items', payload)
      router.push({ name: 'item-show', params: { id: data.id }, query: { added: '1' } })
    }
  } catch (e) {
    const parsed = parseErrors(e)
    errors.value = parsed.fields
    message.value = parsed.message
  } finally {
    saving.value = false
  }
}
</script>

<template>
  <div>
    <div class="flex items-center gap-3">
      <RouterLink
        :to="isEdit ? { name: 'item-show', params: { id: itemId } } : { name: 'items' }"
        aria-label="Back"
        class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-soft"
      >
        <Icon name="back" :size="20" />
      </RouterLink>
      <h1 class="font-display text-3xl font-semibold">{{ isEdit ? 'Edit item' : 'Add waiting item' }}</h1>
    </div>
    <p v-if="!isEdit" class="mt-3 text-muted">What are you waiting for? I'll keep an eye on it.</p>

    <p v-if="pageLoading" class="mt-6 text-muted">Loading…</p>
    <p v-else-if="loadError" role="alert" class="mt-6 text-danger">{{ loadError }}</p>

    <form v-else class="mt-5 flex flex-col gap-4" novalidate @submit.prevent="submit">
      <FormField v-model="form.title" label="Title" placeholder="e.g. Internship application" :error="errors.title" />
      <FormField v-model="form.category_id" label="Category" as="select" :options="categoryOptions" :error="errors.category_id" />
      <FormField v-model="form.description" label="Notes" as="textarea" placeholder="Anything worth remembering (optional)" :error="errors.description" />
      <div class="grid grid-cols-2 gap-3">
        <FormField v-model="form.submitted_at" label="Date submitted" type="date" :max="today" :error="errors.submitted_at" />
        <FormField v-model="form.expected_date" label="Expected date" type="date" :min="form.submitted_at" :error="errors.expected_date" />
      </div>

      <p v-if="!isEdit" class="flex items-center gap-2 rounded-2xl bg-peach/50 px-4 py-3 text-sm text-coral">
        Status starts as Pending. You can update it anytime.
      </p>
      <p v-if="message" role="alert" class="text-sm text-danger">{{ message }}</p>

      <BaseButton type="submit" :loading="saving">{{ isEdit ? 'Save changes' : 'Save waiting item' }}</BaseButton>
      <BaseButton :to="isEdit ? { name: 'item-show', params: { id: itemId } } : { name: 'items' }" variant="ghost">Cancel</BaseButton>
    </form>
  </div>
</template>
