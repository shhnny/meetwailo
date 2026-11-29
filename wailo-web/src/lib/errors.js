// Friendlier field names than Laravel's defaults ("category id", "submitted at").
const tidy = (message) =>
  message.replace(/category id/g, 'category').replace(/submitted at/g, 'date submitted')

/** Turn an Axios error into { fields: { name: 'first message' }, message: 'general message' }. */
export function parseErrors(error) {
  const res = error.response

  if (res?.status === 422) {
    const fields = Object.fromEntries(
      Object.entries(res.data?.errors ?? {}).map(([key, messages]) => [key, tidy(messages[0])]),
    )
    return { fields, message: '' }
  }
  if (res?.status === 429) {
    return { fields: {}, message: 'Too many attempts. Please wait a minute and try again.' }
  }
  if (!res) {
    return { fields: {}, message: "Can't reach the server. Check that the API is running." }
  }
  return { fields: {}, message: 'Something went wrong. Please try again.' }
}
