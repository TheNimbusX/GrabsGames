<script setup lang="ts">
import type { PostFull } from '~/types/api'

const route = useRoute()
const { t, locale } = useI18n()
const localePath = useLocalePath()
const config = useRuntimeConfig()
const slug = computed(() => String(route.params.slug))

const { data, error } = await useApi<{ data: PostFull }>(() => `/api/posts/${slug.value}`, { key: `post-${slug.value}` })
if (error.value || !data.value) {
  throw createError({ statusCode: 404, statusMessage: 'Post not found', fatal: true })
}
const post = computed(() => data.value!.data)
const date = computed(() => post.value.publishedAt
  ? new Intl.DateTimeFormat(locale.value, { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(post.value.publishedAt))
  : '')

useSeoMeta({
  title: () => post.value.title,
  description: () => post.value.excerpt || '',
  ogTitle: () => post.value.title,
  ogDescription: () => post.value.excerpt || '',
  ogType: 'article',
  articlePublishedTime: () => post.value.publishedAt || undefined,
  articleModifiedTime: () => post.value.updatedAt || undefined,
})
const shareImage = useShareImage(() => ({ slug: post.value.game?.slug, fallback: post.value.coverFull || post.value.cover, alt: post.value.title }))

useJsonLd(() => {
  const { siteUrl } = config.public
  const url = `${siteUrl}${localePath(`/news/${post.value.slug}`)}`
  return [
    {
      '@type': 'NewsArticle',
      'headline': post.value.title,
      'description': post.value.excerpt || undefined,
      'image': [shareImage.value],
      'datePublished': post.value.publishedAt || undefined,
      'dateModified': post.value.updatedAt || post.value.publishedAt || undefined,
      'inLanguage': locale.value,
      'mainEntityOfPage': url,
      'author': { '@id': `${siteUrl}/#studio` },
      'publisher': { '@id': `${siteUrl}/#studio` },
    },
    breadcrumbs([
      { name: "Grab's Games", url: `${siteUrl}${localePath('/')}` },
      { name: t('news.title'), url: `${siteUrl}${localePath('/news')}` },
      { name: post.value.title, url },
    ]),
    studioNode(siteUrl),
  ]
})
</script>

<template>
  <article class="pb-24">
    <header class="relative overflow-hidden pb-10 pt-36 md:pt-44">
      <div class="speed-lines absolute inset-0 opacity-50" style="--sx: 85%; --sy: 10%" aria-hidden="true" />
      <div class="container-gg relative max-w-4xl">
        <NuxtLink :to="localePath('/news')" class="label-caps mb-8 inline-flex items-center gap-2 text-cream/75 hover:text-cream">
          <Icon name="lucide:arrow-left" aria-hidden="true" />
          {{ t('news.back') }}
        </NuxtLink>
        <div class="flex flex-wrap items-center gap-3">
          <time v-if="post.publishedAt" :datetime="post.publishedAt" class="tag"><span>{{ date }}</span></time>
          <NuxtLink v-if="post.game" :to="localePath(`/games/${post.game.slug}`)" class="label-caps text-[var(--accent-2)] hover:underline">
            {{ post.game.title }}
          </NuxtLink>
        </div>
        <h1 class="display-lg mt-6">
          {{ post.title }}
        </h1>
        <p v-if="post.excerpt" class="mt-5 text-xl text-cream/80">
          {{ post.excerpt }}
        </p>
      </div>
    </header>

    <div class="container-gg max-w-4xl">
      <div v-if="post.cover" class="cover">
        <img :src="post.coverFull || post.cover" :alt="post.title" class="size-full object-cover" fetchpriority="high">
      </div>
      <!-- Body is HTML written by the studio in the admin panel. -->
      <!-- eslint-disable-next-line vue/no-v-html -->
      <div v-if="post.body" class="prose-gg mt-12" v-html="post.body" />
      <div class="mt-16 border-t border-line-soft pt-10">
        <UiButton :to="localePath('/news')" variant="ghost" icon-left="lucide:arrow-left">
          {{ t('news.back') }}
        </UiButton>
      </div>
    </div>
  </article>
</template>

<style scoped>
.cover {
  aspect-ratio: 16 / 8;
  overflow: hidden;
  border: 3px solid #07070e;
  box-shadow: 10px 10px 0 0 var(--accent);
}
</style>
