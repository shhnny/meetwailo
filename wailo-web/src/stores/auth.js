import { reactive, computed } from 'vue'
import api, { tokenStorage } from '@/lib/api'

const state = reactive({ token: tokenStorage.get(), user: null })

const isLoggedIn = computed(() => !!state.token)
const user = computed(() => state.user)

function setSession({ user, token }) {
  state.token = token
  state.user = user
  tokenStorage.set(token)
}

function clearSession() {
  state.token = null
  state.user = null
  tokenStorage.clear()
}

export function useAuth() {
  return {
    isLoggedIn,
    user,
    clearSession,
    async login(credentials) {
      const { data } = await api.post('/login', credentials)
      setSession(data)
    },
    async register(payload) {
      const { data } = await api.post('/register', payload)
      setSession(data)
    },
    async fetchUser() {
      const { data } = await api.get('/user')
      state.user = data
    },
    /** PATCH /user: name, email, or password (+ password_confirmation + current_password). */
    async updateProfile(payload) {
      const { data } = await api.patch('/user', payload)
      state.user = data
    },
    /** PATCH /settings: { reminder_days_before }. */
    async updateSettings(payload) {
      const { data } = await api.patch('/settings', payload)
      if (state.user) state.user.settings = data
    },
    async logout() {
      try {
        await api.post('/logout')
      } catch {
        /* the token may already be invalid; clear it anyway */
      } finally {
        clearSession()
      }
    },
  }
}
