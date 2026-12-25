// Visit counting without tracking cookies (see backend HitController). Small beacons only: a page was opened,
// how long it was on screen, and which outside link was followed. Hash-only jumps are not counted.
export default defineNuxtPlugin((nuxtApp) => {
  // Automated browsers.
  if (navigator.webdriver) return

  const router = useRouter()
  let path = ''
  let shownAt = 0
  let shownFor = 0

  function send(data: Record<string, unknown>) {
    const body = JSON.stringify(data)
    const blob = new Blob([body], { type: 'application/json' })
    if (!navigator.sendBeacon?.('/api/hit', blob)) {
      fetch('/api/hit', { method: 'POST', body, headers: { 'Content-Type': 'application/json' }, keepalive: true }).catch(() => {})
    }
  }

  function leave() {
    if (shownAt) shownFor += Date.now() - shownAt
    shownAt = 0
    const seconds = Math.round(shownFor / 1000)
    if (path && seconds > 0) send({ type: 'leave', path, seconds })
  }

  function view(next: string, referrer: string, source: string | null) {
    if (next === path) return
    leave()
    path = next
    shownFor = 0
    shownAt = document.visibilityState === 'visible' ? Date.now() : 0
    send({
      path,
      referrer,
      source,
      locale: (nuxtApp.$i18n as { locale: { value: string } }).locale.value,
      w: window.innerWidth,
    })
  }

  function sourceOf(query: Record<string, unknown>) {
    const s = query.utm_source ?? query.ref ?? query.source
    return typeof s === 'string' ? s : null
  }

  nuxtApp.hook('app:mounted', () => {
    const route = router.currentRoute.value
    view(route.path, document.referrer, sourceOf(route.query))
  })

  router.afterEach((to, from) => {
    if (from.matched.length && to.path !== from.path) view(to.path, '', sourceOf(to.query))
  })

  // Hiding the tab is the last moment a browser promises to run this, on phones especially.
  document.addEventListener('visibilitychange', () => {
    if (document.visibilityState === 'hidden') leave()
    else shownAt = Date.now()
  })

  document.addEventListener('click', (event) => {
    const link = (event.target as Element | null)?.closest?.('a[href]') as HTMLAnchorElement | null
    if (link && /^https?:$/.test(link.protocol) && link.host !== location.host) send({ type: 'click', path, to: link.href })
  }, { capture: true, passive: true })
})
