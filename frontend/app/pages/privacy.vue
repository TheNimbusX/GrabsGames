<script setup lang="ts">
const { t, tm, rt } = useI18n()
const sections = computed(() => (tm('privacy.sections') as unknown as { title: string, text: string, credit?: string }[]).map(s => ({ title: rt(s.title as never), text: rt(s.text as never), credit: s.credit ? rt(s.credit as never) : '' })))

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
      <p v-if="s.credit" class="mt-3 text-sm text-cream/75">
        <a href="https://db-ip.com" class="underline underline-offset-4 hover:text-cream" rel="noopener" target="_blank">{{ s.credit }}</a>
      </p>
    </section>
  </div>
</template>
