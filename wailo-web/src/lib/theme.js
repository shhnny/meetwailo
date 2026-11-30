import { computed, ref } from 'vue'

const KEY = 'wailo_theme'

function stored() {
  try {
    const value = localStorage.getItem(KEY)
    return value === 'light' || value === 'dark' ? value : null
  } catch {
    return null
  }
}

const prefersDark = () => window.matchMedia?.('(prefers-color-scheme: dark)').matches

const theme = ref(stored() ?? (prefersDark() ? 'dark' : 'light'))

function apply() {
  document.documentElement.dataset.theme = theme.value
}

/** Call once before the app mounts. */
export function initTheme() {
  apply()
}

export function useTheme() {
  return {
    theme,
    isDark: computed(() => theme.value === 'dark'),
    toggle() {
      theme.value = theme.value === 'dark' ? 'light' : 'dark'
      apply()
      try {
        localStorage.setItem(KEY, theme.value)
      } catch {
        /* storage unavailable: the choice just won't be remembered */
      }
    },
  }
}
