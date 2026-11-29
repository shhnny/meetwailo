export const STATUSES = [
  { value: 'pending', label: 'Pending' },
  { value: 'processing', label: 'Processing' },
  { value: 'completed', label: 'Completed' },
  { value: 'delayed', label: 'Delayed' },
  { value: 'cancelled', label: 'Cancelled' },
]

export const statusLabel = Object.fromEntries(STATUSES.map((s) => [s.value, s.label]))

export const statusClasses = {
  pending: 'bg-amber-100 text-amber-800',
  processing: 'bg-orange-100 text-orange-800',
  completed: 'bg-lime-soft text-lime-ink',
  delayed: 'bg-rose-100 text-rose-800',
  cancelled: 'bg-sand text-soft',
}
