/** A friendly message for a failed chat request. The API sends { message, code } for chat errors. */
export function parseChatError(error) {
  if (error.code === 'ECONNABORTED') return 'That took too long. Please try again.'
  const res = error.response
  if (!res) return "Can't reach the server. Check your connection and try again."
  if (res.data?.code && res.data?.message) return res.data.message
  if (res.status === 429) return "You're sending messages a bit fast. Wait a few seconds and try again."
  if (res.status === 422) return Object.values(res.data?.errors ?? {})[0]?.[0] ?? "That message couldn't be sent."
  return 'Something went wrong. Please try again.'
}
