export type PlacementUtmUser = {
  name?: string | null
  email?: string | null
  phone?: string | null
  username?: string | null
}

export function getPlacementTestDomain(): string {
  return String(process.env.PLACEMENT_TEST_DOMAIN || "").replace(/\/$/, "")
}

/** Build placement-test URL; append utm_* when user is logged in. */
export function buildPlacementTestUrl(user?: PlacementUtmUser | null): string {
  const base = getPlacementTestDomain()
  if (!base) return "#"

  if (!user) return base

  const params = new URLSearchParams()
  const name = (user.name || "").trim()
  const email = (user.email || "").trim()
  const phone = (user.phone || "").trim()
  const username = (user.username || user.email || "").trim()

  if (name) params.set("utm_name", name)
  if (email) params.set("utm_email", email)
  if (phone) params.set("utm_phone", phone)
  if (username) params.set("utm_username", username)

  const qs = params.toString()
  return qs ? `${base}?${qs}` : base
}

export function goToPlacementTest(user?: PlacementUtmUser | null) {
  const url = buildPlacementTestUrl(user)
  if (!url || url === "#") return
  window.location.href = url
}

export function isPlacementTestHashLink(anchor: HTMLAnchorElement): boolean {
  const href = anchor.getAttribute("href")
  if (!href) return false
  return href === "#test" || href.endsWith("#test")
}
