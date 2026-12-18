<script setup lang="ts">
import type { Publisher } from '~/types/api'

/** Publisher logo on a plate in the publisher's own lime, linked to their site. */
withDefaults(defineProps<{ publisher: Publisher, size?: 'sm' | 'md', label?: boolean }>(), { size: 'md', label: true })
const { t } = useI18n()
</script>

<template>
  <span class="inline-flex items-center gap-3">
    <span v-if="label" class="label-caps text-cream/85">{{ t('games.publishedBy') }}</span>
    <component
      :is="publisher.url ? 'a' : 'span'"
      :href="publisher.url || undefined"
      :target="publisher.url ? '_blank' : undefined"
      :rel="publisher.url ? 'noopener' : undefined"
      class="plate"
      :class="`plate--${size}`"
      :title="publisher.name"
    >
      <img v-if="publisher.logo" :src="publisher.logo" :alt="publisher.name" loading="lazy" class="plate__logo">
      <span v-else class="font-display text-sm font-extrabold text-[#00063e]">{{ publisher.name }}</span>
    </component>
  </span>
</template>

<style scoped>
.plate {
  display: inline-flex;
  align-items: center;
  padding: 0.4rem 0.85rem;
  background: #e6fe52;
  border: 2px solid #07070e;
  box-shadow: 3px 3px 0 0 #00063e;
  transform: skewX(-8deg);
  transition: transform 200ms var(--ease-spring), box-shadow 200ms var(--ease-spring);
}

a.plate:hover {
  transform: skewX(-8deg) translate3d(-2px, -2px, 0);
  box-shadow: 5px 5px 0 0 #00063e;
}

.plate__logo {
  width: auto;
  transform: skewX(8deg);
}

.plate--sm .plate__logo { height: 1.15rem; }
.plate--md .plate__logo { height: 1.6rem; }
</style>
