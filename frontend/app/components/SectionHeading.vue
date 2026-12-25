<script setup lang="ts">
const props = withDefaults(defineProps<{ kicker?: string, title: string, index?: string, align?: 'left' | 'center', id?: string, as?: 'h1' | 'h2' }>(), { align: 'left', as: 'h2' })
const words = computed(() => props.title.split(/\s+/).filter(Boolean))
</script>

<template>
  <div class="relative" :class="align === 'center' ? 'text-center' : ''">
    <span v-if="index" v-reveal.left class="ghost-index outline-text" aria-hidden="true">{{ index }}</span>
    <p v-if="kicker" v-reveal class="label-caps relative mb-4 inline-flex items-center gap-3 text-[var(--accent-2)]">
      <span class="kicker-bar" aria-hidden="true" />
      {{ kicker }}
    </p>
    <component :is="as" :id="id" class="display-lg relative" :aria-label="title">
      <template v-for="(w, i) in words" :key="i">
        <span v-reveal.slam="i + 1" class="inline-block" aria-hidden="true">{{ w }}</span>{{ i < words.length - 1 ? ' ' : '' }}
      </template>
    </component>
  </div>
</template>

<style scoped>
.ghost-index {
  display: none;
  position: absolute;
  top: -0.35em;
  left: -0.08em;
  font-family: var(--font-display);
  font-weight: 900;
  font-size: clamp(5rem, 13vw, 10rem);
  line-height: 1;
  opacity: 0.35;
  pointer-events: none;
  user-select: none;
}

@media (min-width: 768px) {
  .ghost-index {
    display: block;
  }
}

.text-center .ghost-index {
  left: 50%;
  transform: translateX(-50%);
}

.kicker-bar {
  width: 2.2rem;
  height: 4px;
  background: var(--accent);
  transform: skewX(-30deg) scaleX(0);
  transform-origin: left;
  transition: transform 500ms var(--ease-out-strong) 250ms;
}

.is-visible .kicker-bar {
  transform: skewX(-30deg) scaleX(1);
}

.ghost-index.reveal.is-visible {
  opacity: 0.35;
}
</style>
