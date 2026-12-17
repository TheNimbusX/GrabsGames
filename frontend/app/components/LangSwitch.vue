<script setup lang="ts">
const { locale, locales, t } = useI18n()
const switchLocalePath = useSwitchLocalePath()
</script>

<template>
  <nav :aria-label="t('nav.language')" class="flex items-center">
    <NuxtLink
      v-for="l in locales"
      :key="l.code"
      :to="switchLocalePath(l.code)"
      :lang="l.language"
      :hreflang="l.language"
      :aria-current="l.code === locale ? 'true' : undefined"
      :title="l.name"
      class="lang"
      :class="{ 'is-active': l.code === locale }"
    >
      {{ l.code }}
    </NuxtLink>
  </nav>
</template>

<style scoped>
.lang {
  padding: 0.35rem 0.5rem;
  font-family: var(--font-mono);
  font-size: 0.75rem;
  font-weight: 600;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--color-muted);
  transition: color 200ms;
}

.lang:hover {
  color: var(--color-cream);
}

.lang.is-active {
  color: #160a1a;
  background: var(--accent-2);
  transform: skewX(-10deg);
}
</style>
