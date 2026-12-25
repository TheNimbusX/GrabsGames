import type { SitemapUrlInput } from '#sitemap/types'

// Dynamic sitemap entries (games and published news) for every locale, with their pictures and trailers.
const locales = [['', 'en'], ['/ru', 'ru'], ['/es', 'es']] as const

interface Game { slug: string, title: string, cover: string | null, screenshots: string[], seoDescription: string | null, summary: string | null, updatedAt: string | null, trailer: { src: string, poster: string | null, uploadedAt: string | null } | null }
interface Post { slug: string, title: string, coverFull: string | null, publishedAt: string, updatedAt: string | null }

export default defineSitemapEventHandler(async () => {
  const { apiOrigin, public: { siteUrl } } = useRuntimeConfig()
  const urls: SitemapUrlInput[] = []
  const full = (path: string) => siteUrl + path
  try {
    const { data: games } = await $fetch<{ data: { slug: string }[] }>(`${apiOrigin}/api/games`)
    for (const [prefix, locale] of locales) {
      for (const { slug } of games) {
        const { data: g } = await $fetch<{ data: Game }>(`${apiOrigin}/api/games/${slug}`, { query: { locale } })
        urls.push({
          loc: `${prefix}/games/${slug}`,
          lastmod: g.updatedAt || undefined,
          images: [g.cover, ...g.screenshots].filter((src): src is string => !!src).slice(0, 20).map(src => ({ loc: full(src), title: g.title })),
          videos: g.trailer?.poster
            ? [{
                title: g.title,
                description: g.seoDescription || g.summary || g.title,
                thumbnail_loc: full(g.trailer.poster),
                content_loc: full(g.trailer.src),
                publication_date: g.trailer.uploadedAt || undefined,
              }]
            : undefined,
        })
      }
      const { data: posts } = await $fetch<{ data: Post[] }>(`${apiOrigin}/api/posts`, { query: { per_page: 24, locale } })
      for (const n of posts) {
        urls.push({
          loc: `${prefix}/news/${n.slug}`,
          lastmod: n.updatedAt || n.publishedAt,
          images: n.coverFull ? [{ loc: full(n.coverFull), title: n.title }] : undefined,
        })
      }
    }
  }
  catch {
    // The API is down: the static pages are still listed.
  }
  return urls
})
