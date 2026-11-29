/** Parse 'YYYY-MM-DD' as a LOCAL date (avoids the one-day shift), or an ISO timestamp as-is. */
export function parseDate(value) {
  if (!value) return null
  if (/^\d{4}-\d{2}-\d{2}$/.test(value)) {
    const [y, m, d] = value.split('-').map(Number)
    return new Date(y, m - 1, d)
  }
  return new Date(value)
}

export function formatDate(value) {
  const d = parseDate(value)
  if (!d) return ''
  const sameYear = d.getFullYear() === new Date().getFullYear()
  return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', ...(sameYear ? {} : { year: 'numeric' }) })
}

export function formatDateTime(value) {
  const d = parseDate(value)
  if (!d) return ''
  return d.toLocaleString('en-US', { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' })
}

export function plural(n, word) {
  return `${n} ${word}${n === 1 ? '' : 's'}`
}

/** Today as YYYY-MM-DD in the browser's local time (for date inputs). */
export function todayISO() {
  const d = new Date()
  return `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`
}

/** "6 days left", "Due today", "4 days overdue", or '' once the item is closed. */
export function dateStateLabel(item) {
  switch (item.date_state) {
    case 'overdue': return `${plural(Math.abs(item.days_left), 'day')} overdue`
    case 'due_today': return 'Due today'
    case 'upcoming': return `${plural(item.days_left, 'day')} left`
    default: return ''
  }
}
