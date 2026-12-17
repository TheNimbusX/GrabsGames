<script setup lang="ts">
const head = useLocaleHead({ dir: true, lang: true, seo: true })
const { t } = useI18n()

useHead(() => ({
  htmlAttrs: { lang: head.value.htmlAttrs?.lang },
  link: [...(head.value.link || [])],
  meta: [...(head.value.meta || [])],
  titleTemplate: (title?: string) => (title ? `${title} · GrabsGames` : `GrabsGames · ${t('meta.tagline')}`),
  // Without JavaScript the scroll entrances never fire, so show everything as is.
  noscript: [{ innerHTML: '<style>.reveal{opacity:1!important;transform:none!important}.reveal--wipe::after{display:none}</style>' }],
}))

useSeoMeta({
  ogSiteName: 'GrabsGames',
  ogType: 'website',
  twitterCard: 'summary_large_image',
})
</script>

<template>
  <NuxtLayout>
    <NuxtPage />
  </NuxtLayout>
</template>
