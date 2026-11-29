import { computed, ref } from 'vue'
import api from '@/lib/api'

/** Loads /waiting-items page by page. getParams() returns the current filters. */
export function usePagedList(getParams) {
  const items = ref([])
  const total = ref(0)
  const page = ref(1)
  const lastPage = ref(1)
  const loading = ref(false)
  const loaded = ref(false)
  const error = ref('')
  let ticket = 0 // ignore slow responses that arrive after a newer request

  async function fetchPage(p, reset) {
    const mine = ++ticket
    loading.value = true
    error.value = ''
    try {
      const { data } = await api.get('/waiting-items', { params: { ...getParams(), page: p } })
      if (mine !== ticket) return
      items.value = reset ? data.data : [...items.value, ...data.data]
      total.value = data.total
      page.value = data.current_page
      lastPage.value = data.last_page
      loaded.value = true
    } catch {
      if (mine === ticket) error.value = "Couldn't load your items. Is the API running?"
    } finally {
      if (mine === ticket) loading.value = false
    }
  }

  return {
    items,
    total,
    loading,
    loaded,
    error,
    hasMore: computed(() => page.value < lastPage.value),
    reload: () => fetchPage(1, true),
    loadMore: () => fetchPage(page.value + 1, false),
  }
}
