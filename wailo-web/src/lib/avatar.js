// Soft colors that keep the dark eyes readable. Each user always gets the same one.
export const AVATAR_COLORS = [
  '#D9F277', // lime
  '#FFC9A8', // peach
  '#FDE68A', // sun
  '#BAE6FD', // sky
  '#C7D2FE', // periwinkle
  '#FBCFE8', // pink
  '#A7F3D0', // mint
  '#E9D5FF', // lavender
]

function hash(text) {
  let h = 0
  for (const ch of text) h = (h * 31 + ch.charCodeAt(0)) >>> 0
  return h
}

export function avatarColor(user) {
  const n = AVATAR_COLORS.length
  const index = Number.isInteger(user?.id) ? (((user.id - 1) % n) + n) % n : hash(user?.email ?? '') % n
  return AVATAR_COLORS[index]
}
