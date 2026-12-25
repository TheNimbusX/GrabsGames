// A short plain-text map of the site for AI assistants (https://llmstxt.org).
interface Game { slug: string, title: string, tagline: string | null, genre: string | null, release: string | null, platforms: string | null, links: { itch?: string, steam?: string } }

export default defineEventHandler(async (event) => {
  const { apiOrigin, public: { siteUrl } } = useRuntimeConfig()
  setHeader(event, 'Content-Type', 'text/plain; charset=utf-8')
  setHeader(event, 'Cache-Control', 'public, max-age=3600')

  const [games, posts] = await Promise.all([
    $fetch<{ data: Game[] }>(`${apiOrigin}/api/games?locale=en`),
    $fetch<{ data: { slug: string, title: string, excerpt: string | null }[] }>(`${apiOrigin}/api/posts?per_page=10&locale=en`),
  ])

  return [
    "# Grab's Games (GrabsGames)",
    '',
    '> Indie game studio from Barcelona, Spain. PC games about the myths of Ancient Greece.',
    '',
    '## Games',
    '',
    ...games.data.map(g => `- [${g.title}](${siteUrl}/games/${g.slug}): ${[g.genre, g.platforms, g.release && `release ${g.release}`, g.links.itch && `free demo: ${g.links.itch}`].filter(Boolean).join(', ')}. ${g.tagline || ''}`.trim()),
    '',
    '## News',
    '',
    ...posts.data.map(p => `- [${p.title}](${siteUrl}/news/${p.slug})${p.excerpt ? `: ${p.excerpt}` : ''}`),
    '',
    '## Other languages',
    '',
    `- [Русский](${siteUrl}/ru)`,
    `- [Español](${siteUrl}/es)`,
    '',
  ].join('\n')
})
