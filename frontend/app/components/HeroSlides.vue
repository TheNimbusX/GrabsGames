<script setup lang="ts">
/**
 * Background of the home hero: the key arts of our games cross-fade into each other.
 * v-model is the index of the visible slide, so the game chips can show and pick it.
 * Only opacity and transform are animated; the slow zoom stops with reduced motion.
 */
export interface HeroSlide {
  src: string
  pixel?: boolean
  position?: string
}

const props = withDefaults(defineProps<{ slides: HeroSlide[], interval?: number }>(), { interval: 7000 })
const active = defineModel<number>({ default: 0 })

let timer: ReturnType<typeof setInterval> | undefined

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

onMounted(start)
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
      <img
        :src="slide.src"
        alt=""
        class="size-full object-cover"
        :class="{ pixelated: slide.pixel }"
        :style="{ objectPosition: slide.position || '50% 50%' }"
        :fetchpriority="i === 0 ? 'high' : 'low'"
        :loading="i === 0 ? 'eager' : 'lazy'"
        decoding="async"
      >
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

.slide img {
  transform: scale(1.02);
  transition: transform 9000ms linear;
}

.slide.is-active img {
  transform: scale(1.08);
}

@media (prefers-reduced-motion: reduce) {
  .slide img,
  .slide.is-active img {
    transform: none;
    transition: none;
  }
}
</style>
