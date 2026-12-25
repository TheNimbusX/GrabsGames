/** Link previews: JPEG 1200x630 with the logo, because some messengers and networks do not show WebP. */
const SHARE_IMAGES = ['olympus-we-have-a-problem', 'olympus-games']

export function useShareImage(image: () => { slug?: string | null, fallback?: string | null, alt: string }) {
  const { siteUrl } = useRuntimeConfig().public
  const own = computed(() => SHARE_IMAGES.includes(image().slug || ''))
  const prepared = computed(() => own.value || !image().fallback)
  const url = computed(() => siteUrl + (own.value ? `/media/share/${image().slug}.jpg` : image().fallback || '/media/share/default.jpg'))

  useSeoMeta({
    ogImage: () => url.value,
    ogImageAlt: () => image().alt,
    ogImageWidth: () => (prepared.value ? 1200 : undefined),
    ogImageHeight: () => (prepared.value ? 630 : undefined),
    twitterImage: () => url.value,
  })
  return url
}
