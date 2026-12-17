// Dynamic sitemap entries (games and published news) for every locale.
const locales = ['', '/ru', '/es']

export default defineSitemapEventHandler(async () => {
  const { apiOrigin } = useRuntimeConfig()
  const urls: { loc: string, lastmod?: string }[] = []
  try {
    const games = await $fetch<{ data: { slug: string }[] }>(`${apiOrigin}/api/games`)
    const posts = await $fetch<{ data: { slug: string, publishedAt: string }[] }>(`${apiOrigin}/api/posts?per_page=24`)
    for (const p of locales) {
      games.data.forEach(g => urls.push({ loc: `${p}/games/${g.slug}` }))
      posts.data.forEach(n => urls.push({ loc: `${p}/news/${n.slug}`, lastmod: n.publishedAt }))
    }
  }
  catch {
    // The API is down: the static pages are still listed.
  }
  return urls
})
