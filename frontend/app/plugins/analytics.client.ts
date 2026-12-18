// Cookie-free visit counting (see backend HitController). Sends one small beacon per page view;
// nothing is stored in the browser. Hash-only jumps on the same page are not counted.
export default defineNuxtPlugin((nuxtApp) => {
  const router = useRouter()
  let lastPath = ''

  function hit(path: string, referrer: string, source: string | null) {
    if (path === lastPath) return
    lastPath = path
    const body = JSON.stringify({
      path,
      referrer,
      source,
      locale: (nuxtApp.$i18n as { locale: { value: string } }).locale.value,
      w: window.innerWidth,
    })
    const blob = new Blob([body], { type: 'application/json' })
    if (!navigator.sendBeacon?.('/api/hit', blob)) {
      fetch('/api/hit', { method: 'POST', body, headers: { 'Content-Type': 'application/json' }, keepalive: true }).catch(() => {})
    }
  }

  function sourceOf(query: Record<string, unknown>) {
    const s = query.utm_source ?? query.ref ?? query.source
    return typeof s === 'string' ? s : null
  }

  nuxtApp.hook('app:mounted', () => {
    const route = router.currentRoute.value
    hit(route.path, document.referrer, sourceOf(route.query))
  })

  router.afterEach((to, from) => {
    if (!from.matched.length || to.path === from.path) return
    hit(to.path, '', sourceOf(to.query))
  })
})
