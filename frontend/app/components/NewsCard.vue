<script setup lang="ts">
import type { PostBrief } from '~/types/api'

const props = defineProps<{ post: PostBrief, featured?: boolean, row?: boolean }>()
const { t, locale } = useI18n()
const localePath = useLocalePath()

const date = computed(() => props.post.publishedAt
  ? new Intl.DateTimeFormat(locale.value, { day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(props.post.publishedAt))
  : '')
</script>

<template>
  <article class="news lift shake-hover" :class="{ 'news--featured': featured, 'news--row': row }">
    <NuxtLink :to="localePath(`/news/${post.slug}`)" class="news__link">
      <div class="news__media">
        <img v-if="post.cover" :src="post.cover" alt="" loading="lazy" class="size-full object-cover">
        <div v-else class="speed-lines size-full" />
      </div>
      <div class="flex flex-1 flex-col gap-3 p-5 md:p-6">
        <div class="flex flex-wrap items-center gap-3 text-xs">
          <time v-if="post.publishedAt" :datetime="post.publishedAt" class="label-caps text-muted">{{ date }}</time>
          <span v-if="post.game" class="label-caps text-[var(--accent-2)]">{{ post.game.title }}</span>
        </div>
        <h3 class="news__title">
          {{ post.title }}
        </h3>
        <p v-if="post.excerpt" class="line-clamp-3 text-sm text-cream/75">
          {{ post.excerpt }}
        </p>
        <span class="label-caps mt-auto inline-flex items-center gap-2 pt-2 text-[var(--accent-2)]">
          {{ t('news.readMore') }}
          <Icon name="lucide:arrow-right" aria-hidden="true" />
        </span>
      </div>
    </NuxtLink>
  </article>
</template>

<style scoped>
.news {
  height: 100%;
  overflow: hidden;
  background: var(--surface);
  border: 3px solid #07070e;
  box-shadow: 6px 6px 0 0 color-mix(in srgb, var(--accent) 85%, transparent);
}

.news__link {
  display: flex;
  flex-direction: column;
  height: 100%;
}

@media (min-width: 768px) {
  .news--row .news__link {
    display: grid;
    grid-template-columns: 1.2fr 1fr;
  }

  .news--row .news__media {
    aspect-ratio: auto;
    min-height: 18rem;
    border-bottom: 0;
    border-right: 3px solid #07070e;
  }
}

.news__media {
  aspect-ratio: 16 / 9;
  overflow: hidden;
  border-bottom: 3px solid #07070e;
  background: var(--surface-2);
}

.news__media img {
  transition: transform 500ms var(--ease-out-strong);
}

.news:hover .news__media img {
  transform: scale(1.05);
}

.news__title {
  font-family: var(--font-display);
  font-weight: 800;
  font-size: 1.15rem;
  line-height: 1.2;
}

.news--featured .news__title {
  font-size: clamp(1.3rem, 2.2vw, 1.75rem);
}
</style>
