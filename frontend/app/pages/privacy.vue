<script setup lang="ts">
const { t, tm, rt } = useI18n()
const sections = computed(() => (tm('privacy.sections') as unknown as { title: string, text: string }[]).map(s => ({ title: rt(s.title as never), text: rt(s.text as never) })))

useSeoMeta({ title: () => t('privacy.title'), robots: 'noindex, follow' })
</script>

<template>
  <div class="container-gg max-w-3xl pb-24 pt-36 md:pt-44">
    <p class="label-caps mb-3 text-[var(--accent-2)]">
      GrabsGames
    </p>
    <h1 class="display-lg">
      {{ t('privacy.title') }}
    </h1>
    <p class="label-caps mt-4 text-muted">
      {{ t('privacy.updated') }}
    </p>
    <p class="mt-8 text-lg text-cream/85">
      {{ t('privacy.intro') }}
    </p>
    <section v-for="(s, i) in sections" :key="i" class="mt-10">
      <h2 class="text-xl font-extrabold uppercase">
        {{ s.title }}
      </h2>
      <p class="mt-3 leading-relaxed text-cream/80">
        {{ s.text }}
      </p>
    </section>
  </div>
</template>
