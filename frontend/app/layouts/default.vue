<script setup lang="ts">
const { t } = useI18n()
</script>

<template>
  <!-- overflow-x: clip here, not on body: mobile browsers hand body's overflow to the viewport and may ignore it.
       clip (unlike hidden) does not create a scroll container, so the sticky nav keeps working. -->
  <div id="top" class="flex min-h-dvh flex-col overflow-x-clip">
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
