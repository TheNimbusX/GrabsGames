<script setup lang="ts">
defineProps<{ items: string[] }>()
</script>

<template>
  <div v-if="items.length" class="ticker" role="marquee" aria-live="off">
    <div class="ticker__track">
      <template v-for="copy in 2" :key="copy">
        <ul class="ticker__list" :aria-hidden="copy === 2 || undefined">
          <li v-for="(item, i) in items" :key="`${copy}-${i}`" class="ticker__item">
            <Icon name="lucide:sparkle" class="size-4 shrink-0 text-gold" aria-hidden="true" />
            <span>{{ item }}</span>
          </li>
        </ul>
      </template>
    </div>
  </div>
</template>

<style scoped>
.ticker {
  position: relative;
  z-index: 2;
  overflow: hidden;
  margin-inline: -2vw;
  background: var(--accent);
  border-block: 3px solid #07070e;
  transform: rotate(-1.6deg);
  box-shadow: 0 8px 0 0 color-mix(in srgb, #07070e 70%, transparent);
}

.ticker__track {
  display: flex;
  width: max-content;
  animation: gg-marquee 38s linear infinite;
}

.ticker:hover .ticker__track {
  animation-play-state: paused;
}

.ticker__list {
  display: flex;
  flex-shrink: 0;
}

.ticker__item {
  display: inline-flex;
  align-items: center;
  gap: 1rem;
  padding: 0.95rem 1.5rem;
  font-family: var(--font-display);
  font-weight: 800;
  font-size: clamp(0.85rem, 1.4vw, 1.05rem);
  text-transform: uppercase;
  letter-spacing: 0.02em;
  white-space: nowrap;
  color: var(--on-accent);
}
</style>
