<script setup lang="ts">
import type { Paginated, PostBrief } from '~/types/api'

const { t, locale } = useI18n()
const page = ref(1)
const posts = ref<PostBrief[]>([])

const { data, status } = await useApi<Paginated<PostBrief>>('/api/posts', { query: { per_page: 9 }, key: 'news-1' })
watch(data, (d) => { posts.value = d?.data || []; page.value = 1 }, { immediate: true })

const lastPage = computed(() => data.value?.meta.last_page || 1)
const loading = ref(false)

async function more() {
  loading.value = true
  try {
    const next = await $fetch<Paginated<PostBrief>>('/api/posts', { query: { per_page: 9, page: page.value + 1, locale: locale.value } })
    posts.value.push(...next.data)
    page.value = next.meta.current_page
  }
  finally {
    loading.value = false
  }
}

useSeoMeta({
  title: () => t('news.pageTitle'),
  description: () => t('news.metaText'),
  ogTitle: () => t('news.pageTitle'),
  ogDescription: () => t('news.metaText'),
})
useShareImage(() => ({ alt: "Grab's Games" }))
</script>

<template>
  <div>
    <section class="relative overflow-hidden pb-12 pt-36 md:pt-44">
      <div class="speed-lines absolute inset-0 opacity-60" style="--sx: 80%; --sy: 20%" aria-hidden="true" />
      <div class="container-gg relative">
        <SectionHeading :kicker="t('news.kicker')" :title="t('news.pageTitle')" as="h1" />
        <p v-reveal="2" class="mt-5 max-w-[48ch] text-lg text-cream/80">
          {{ t('news.pageText') }}
        </p>
      </div>
    </section>

    <section class="container-gg pb-24">
      <div v-if="status === 'pending' && !posts.length" class="grid gap-7 md:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr]">
        <div v-for="i in 3" :key="i" class="skeleton h-80" />
      </div>
      <p v-else-if="!posts.length" class="panel max-w-xl p-8 text-lg">
        {{ t('news.empty') }}
      </p>
      <div v-else class="grid gap-7 md:grid-cols-2 lg:grid-cols-[1.3fr_1fr_1fr]">
        <div v-for="(p, i) in posts" :key="p.slug" v-reveal="i % 3" :class="{ 'md:col-span-2 lg:col-span-1 lg:row-span-2': i === 0 }">
          <NewsCard :post="p" :featured="i === 0" />
        </div>
      </div>
      <div v-if="page < lastPage" class="mt-12 flex justify-center">
        <UiButton variant="ghost" :disabled="loading" icon="lucide:chevrons-down" @click="more">
          {{ t('news.more') }}
        </UiButton>
      </div>
    </section>
  </div>
</template>

<style scoped>
.skeleton {
  background: linear-gradient(100deg, var(--surface) 30%, color-mix(in srgb, var(--surface) 70%, var(--color-cream)) 50%, var(--surface) 70%);
  background-size: 300% 100%;
  border: 3px solid #07070e;
  animation: shimmer 1.4s linear infinite;
}

@keyframes shimmer {
  from { background-position: 100% 0; }
  to { background-position: -100% 0; }
}
</style>
