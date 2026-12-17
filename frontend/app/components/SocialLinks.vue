<script setup lang="ts">
import type { SocialLink } from '~/types/api'

withDefaults(defineProps<{ links: SocialLink[], size?: 'sm' | 'md' }>(), { size: 'md' })
</script>

<template>
  <ul class="flex flex-wrap gap-2 sm:gap-2.5">
    <li v-for="link in links" :key="link.url">
      <a
        :href="link.url"
        target="_blank"
        rel="noopener"
        :aria-label="`${link.label} (${link.platform})`"
        :title="link.label"
        class="social shake-hover"
        :class="size === 'sm' ? 'size-10' : 'size-11 sm:size-12'"
      >
        <SocialIcon :platform="link.platform" class="size-[45%]" />
      </a>
    </li>
  </ul>
</template>

<style scoped>
.social {
  display: grid;
  place-items: center;
  color: var(--color-cream);
  background: color-mix(in srgb, var(--color-cream) 6%, transparent);
  border: 1.5px solid color-mix(in srgb, var(--color-cream) 25%, transparent);
  transform: skewX(-8deg);
  transition: background-color 200ms, color 200ms, border-color 200ms, transform 200ms var(--ease-spring);
}

.social:hover {
  color: #160a1a;
  background: var(--accent-2);
  border-color: var(--accent-2);
  transform: skewX(-8deg) translateY(-2px);
}
</style>
