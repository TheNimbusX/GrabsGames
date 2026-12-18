<script setup lang="ts">
import type { HeroSlide } from '~/types/api'

/**
 * Background of the home hero: the key arts of our games cross-fade into each other.
 * v-model is the index of the visible slide, so the game chips can show and pick it.
 * Only opacity and transform are animated; the slow zoom stops with reduced motion.
 */

const props = withDefaults(defineProps<{ slides: HeroSlide[], interval?: number }>(), { interval: 7000 })
const active = defineModel<number>({ default: 0 })

let timer: ReturnType<typeof setInterval> | undefined

// Only the first key art loads with the page; the others wait so they do not compete with it.
const armed = ref(false)

function start() {
  stop()
  if (props.slides.length < 2) return
  timer = setInterval(() => {
    if (document.visibilityState === 'visible') active.value = (active.value + 1) % props.slides.length
  }, props.interval)
}

function stop() {
  clearInterval(timer)
}

// Picking a slide by hand restarts the countdown.
watch(active, () => start())

onMounted(() => {
  start()
  const arm = () => setTimeout(() => (armed.value = true), 1500)
  if (document.readyState === 'complete') arm()
  else window.addEventListener('load', arm, { once: true })
})
onBeforeUnmount(stop)
</script>

<template>
  <div class="absolute inset-0 overflow-hidden bg-ink" aria-hidden="true">
    <div
      v-for="(slide, i) in slides"
      :key="slide.src"
      class="slide"
      :class="{ 'is-active': i === active }"
    >
      <picture v-if="i === 0 || armed || i === active">
        <source v-if="slide.portrait" media="(orientation: portrait)" :srcset="slide.portrait">
        <source v-if="slide.medium" media="(max-width: 1600px)" :srcset="slide.medium">
        <img
          :src="slide.src"
          :data-portrait="slide.portrait ? '' : undefined"
          alt=""
          :width="slide.width"
          :height="slide.height"
          class="size-full object-cover"
          :class="{ pixelated: slide.pixel }"
          :style="{ objectPosition: slide.position || '50% 50%' }"
          :fetchpriority="i === 0 ? 'high' : 'low'"
          :decoding="i === 0 ? 'sync' : 'async'"
        >
      </picture>
    </div>
  </div>
</template>

<style scoped>
.slide {
  position: absolute;
  inset: 0;
  opacity: 0;
  transition: opacity 1600ms ease-in-out;
}

.slide.is-active {
  opacity: 1;
}

.slide picture {
  display: contents;
}

.slide img {
  transform: scale(1.02);
  transition: transform 9000ms linear;
}

.slide.is-active img {
  transform: scale(1.08);
}

/* The portrait crops are already centred on the subject. */
@media (orientation: portrait) {
  .slide img[data-portrait] {
    object-position: 50% 40% !important;
  }
}

@media (prefers-reduced-motion: reduce) {
  .slide img,
  .slide.is-active img {
    transform: none;
    transition: none;
  }
}
</style>
