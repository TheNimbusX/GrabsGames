/**
 * Structured data for search engines (schema.org). Empty fields are dropped by JSON.stringify,
 * and "<" is escaped so a text from the admin can never close the script tag.
 */
export function useJsonLd(build: () => Record<string, unknown>[]) {
  useHead(() => ({
    script: [{
      key: 'ld-page',
      type: 'application/ld+json',
      innerHTML: JSON.stringify({ '@context': 'https://schema.org', '@graph': build() }).replace(/</g, '\\u003c'),
    }],
  }))
}

/** The studio, described once on every page and referenced by its @id. */
export function studioNode(siteUrl: string, extra: Record<string, unknown> = {}) {
  return {
    '@type': 'Organization',
    '@id': `${siteUrl}/#studio`,
    'name': "Grab's Games",
    'alternateName': ['GrabsGames', 'Grabs Games'],
    'url': siteUrl,
    'logo': { '@type': 'ImageObject', 'url': `${siteUrl}/icon-512.png`, 'width': 512, 'height': 512 },
    ...extra,
  }
}

export function breadcrumbs(items: { name: string, url: string }[]) {
  return {
    '@type': 'BreadcrumbList',
    'itemListElement': items.map((item, i) => ({ '@type': 'ListItem', 'position': i + 1, 'name': item.name, 'item': item.url })),
  }
}
