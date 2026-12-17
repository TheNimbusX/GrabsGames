import type { SiteData } from '~/types/api'

/**
 * useFetch against the Laravel API (through the Nuxt proxy), keyed by locale.
 * Data already loaded in this visit is reused, so going back to a page shows it instantly.
 */
export function useApi<T>(path: string | (() => string), opts: { query?: Record<string, unknown>, key?: string } = {}) {
  const { locale } = useI18n()
  const url = typeof path === 'function' ? path : () => path
  return useFetch<T>(url, {
    key: () => `${opts.key || url()}:${locale.value}`,
    query: computed(() => ({ ...(opts.query || {}), locale: locale.value })),
    getCachedData: (key, nuxtApp, ctx) => (ctx.cause === 'refresh:manual' ? undefined : nuxtApp.payload.data[key] ?? nuxtApp.static.data[key]),
  })
}

/** Shared site data (studio profile, socials, games). Fetched once per locale and reused by every page. */
export function useSite() {
  return useApi<SiteData>('/api/site', { key: 'site' })
}

export function isVideo(src?: string | null): boolean {
  return !!src && /\.(mp4|webm)(\?|$)/i.test(src)
}

/** POST a form to the API. Returns field errors from Laravel validation (422) or a status. */
export async function postForm(path: string, body: Record<string, unknown>, locale: string) {
  try {
    await $fetch(path, { method: 'POST', body: { ...body, locale }, headers: { Accept: 'application/json' } })
    return { ok: true as const }
  }
  catch (e: unknown) {
    const err = e as { status?: number, data?: { errors?: Record<string, string[]> } }
    if (err.status === 422) return { ok: false as const, errors: err.data?.errors || {} }
    if (err.status === 429) return { ok: false as const, rateLimited: true }
    return { ok: false as const }
  }
}
