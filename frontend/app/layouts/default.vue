<script setup lang="ts">
const { t } = useI18n()
</script>

<template>
  <div id="top" class="flex min-h-dvh flex-col">
    <a href="#main" class="skip-link">{{ t('nav.skip') }}</a>
    <SiteNav />
    <main id="main" class="flex-1">
      <slot />
    </main>
    <SiteFooter />
  </div>
</template>

<style scoped>
.skip-link {
  position: fixed;
  left: 1rem;
  top: -4rem;
  z-index: 500;
  padding: 0.6rem 1rem;
  background: var(--accent-2);
  color: #160a1a;
  font-weight: 700;
  transition: top 200ms;
}

.skip-link:focus {
  top: 1rem;
}
</style>
