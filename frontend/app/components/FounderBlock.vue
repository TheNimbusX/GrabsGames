<script setup lang="ts">
import type { SiteData } from '~/types/api'

const props = defineProps<{ founder: SiteData['founder'] }>()
const paragraphs = computed(() => (props.founder.bio || '').split(/\n\s*\n/).map(p => p.trim()).filter(Boolean))
</script>

<template>
  <div class="grid items-center gap-12 md:grid-cols-[0.9fr_1.1fr] md:gap-16">
    <div v-reveal.pop class="relative mx-auto w-full max-w-sm md:max-w-none">
      <div class="halftone absolute -left-6 -top-6 size-2/3 opacity-40" aria-hidden="true" />
      <div class="speed-lines absolute -inset-10 opacity-70" style="--sx: 50%; --sy: 45%" aria-hidden="true" />
      <figure class="photo">
        <img
          v-if="founder.photo"
          :src="founder.photo"
          :alt="founder.name || ''"
          width="900"
          height="1100"
          loading="lazy"
          class="size-full object-cover"
        >
        <figcaption class="photo__name">
          <span>{{ founder.name }}</span>
        </figcaption>
      </figure>
    </div>

    <div>
      <p v-if="founder.role" v-reveal class="label-caps mb-3 text-[var(--accent-2)]">
        {{ founder.role }}
      </p>
      <h3 v-reveal.slam="1" class="display-lg mb-8">
        {{ founder.name }}
      </h3>
      <div class="space-y-5 text-base leading-relaxed text-cream/85 md:text-lg">
        <p v-for="(p, i) in paragraphs" :key="i" v-reveal="i + 2" class="max-w-[62ch]">
          {{ p }}
        </p>
      </div>

      <dl v-if="founder.facts.length" class="mt-10 grid grid-cols-2 gap-4 sm:grid-cols-3">
        <div v-for="(f, i) in founder.facts" :key="i" v-reveal.pop="i + 3" class="fact">
          <dt class="order-2 text-sm text-muted">
            {{ f.label }}
          </dt>
          <dd class="fact__value">
            {{ f.value }}
          </dd>
        </div>
      </dl>
    </div>
  </div>
</template>

<style scoped>
.photo {
  position: relative;
  aspect-ratio: 4 / 5;
  overflow: hidden;
  border: 3px solid #07070e;
  box-shadow: 10px 10px 0 0 var(--accent), 18px 18px 0 0 color-mix(in srgb, var(--accent-2) 70%, transparent);
  transform: rotate(-2deg);
}

.photo img {
  filter: saturate(1.05) contrast(1.05);
}

.photo__name {
  position: absolute;
  left: -0.5rem;
  bottom: 1.25rem;
  padding: 0.5rem 1.2rem 0.5rem 1.5rem;
  font-family: var(--font-display);
  font-weight: 800;
  text-transform: uppercase;
  color: #160a1a;
  background: var(--accent-2);
  transform: skewX(-10deg);
}

.photo__name > span {
  display: inline-block;
  transform: skewX(10deg);
}

.fact {
  display: flex;
  flex-direction: column;
  gap: 0.25rem;
  padding: 1rem 1.1rem;
  background: color-mix(in srgb, var(--surface) 80%, transparent);
  border-left: 4px solid var(--accent);
}

.fact__value {
  font-family: var(--font-display);
  font-weight: 900;
  font-size: clamp(1.4rem, 2.4vw, 1.9rem);
  line-height: 1.1;
  color: var(--accent-2);
}
</style>
