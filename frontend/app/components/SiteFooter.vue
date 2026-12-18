<script setup lang="ts">
const { t } = useI18n()
const localePath = useLocalePath()
const { data: site } = useSite()
const year = new Date().getFullYear()
</script>

<template>
  <footer class="relative overflow-hidden border-t-3 border-[#07070e] bg-ink-2">
    <div class="halftone pointer-events-none absolute -right-24 -top-24 size-96 rotate-12 opacity-30" aria-hidden="true" />
    <div class="container-gg relative grid gap-10 py-14 md:grid-cols-[1.4fr_1fr_1fr]">
      <div>
        <img src="/media/studio/logo-light.webp" alt="Grab's Games" width="200" height="126" loading="lazy" class="h-16 w-auto">
        <p class="mt-4 max-w-xs text-sm text-muted">
          {{ t('meta.description') }}
        </p>
        <p class="label-caps mt-4 inline-flex items-center gap-2 text-cream/85">
          <Icon name="lucide:map-pin" class="size-4 text-[var(--accent-2)]" aria-hidden="true" />
          {{ t('meta.location') }}
        </p>
      </div>

      <nav aria-label="Footer" class="flex flex-col gap-2 text-sm">
        <p class="label-caps mb-2 text-gold">
          GrabsGames
        </p>
        <NuxtLink v-for="g in site?.games || []" :key="g.slug" :to="localePath(`/games/${g.slug}`)" class="footer-link">
          {{ g.title }}
        </NuxtLink>
        <NuxtLink :to="localePath('/news')" class="footer-link">
          {{ t('nav.news') }}
        </NuxtLink>
        <NuxtLink :to="localePath('/') + '#contact'" class="footer-link">
          {{ t('nav.contact') }}
        </NuxtLink>
        <NuxtLink :to="localePath('/privacy')" class="footer-link">
          {{ t('footer.privacy') }}
        </NuxtLink>
      </nav>

      <div>
        <p class="label-caps mb-4 text-gold">
          {{ t('footer.follow') }}
        </p>
        <SocialLinks :links="site?.socials || []" size="sm" />
        <div class="mt-6">
          <LangSwitch />
        </div>
      </div>
    </div>

    <div class="border-t border-line-soft">
      <div class="container-gg flex flex-col items-start justify-between gap-3 py-6 text-xs text-muted sm:flex-row sm:items-center">
        <p>© {{ year }} Grab's Games. {{ t('footer.rights') }} <span class="text-cream/80">{{ t('footer.note') }}</span></p>
        <a href="#top" class="label-caps inline-flex items-center gap-2 hover:text-cream">
          {{ t('footer.top') }}
          <Icon name="lucide:arrow-up" aria-hidden="true" />
        </a>
      </div>
    </div>
  </footer>
</template>

<style scoped>
.footer-link {
  color: color-mix(in srgb, var(--color-cream) 78%, transparent);
  transition: color 200ms;
}

.footer-link:hover {
  color: var(--accent-2);
}
</style>
