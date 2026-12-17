<script setup lang="ts">
withDefaults(defineProps<{ kicker?: string, title: string, index?: string, align?: 'left' | 'center', id?: string }>(), { align: 'left' })
</script>

<template>
  <div class="relative" :class="align === 'center' ? 'text-center' : ''">
    <span v-if="index" class="ghost-index outline-text" aria-hidden="true">{{ index }}</span>
    <p v-if="kicker" v-reveal class="label-caps relative mb-4 inline-flex items-center gap-3 text-[var(--accent-2)]">
      <span class="kicker-bar" aria-hidden="true" />
      {{ kicker }}
    </p>
    <h2 :id="id" v-reveal="1" class="display-lg relative">
      {{ title }}
    </h2>
  </div>
</template>

<style scoped>
.ghost-index {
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

.text-center .ghost-index {
  left: 50%;
  transform: translateX(-50%);
}

.kicker-bar {
  width: 2.2rem;
  height: 4px;
  background: var(--accent);
  transform: skewX(-30deg);
}
</style>
