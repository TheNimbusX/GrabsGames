<script setup lang="ts">
/**
 * Muted looping clip that plays only while on screen and always has a pause button.
 * Clips are game footage (content), so they play with reduced motion too; decorative motion is what stops.
 */
const props = withDefaults(defineProps<{
  src: string
  poster?: string | null
  label?: string
  controls?: boolean
  fit?: 'cover' | 'contain'
}>(), { controls: true, fit: 'cover' })

const { t } = useI18n()
const video = ref<HTMLVideoElement | null>(null)
const playing = ref(false)
const userPaused = ref(false)
// The poster loads only when the clip comes close to the screen, so far-away clips cost nothing.
const nearby = ref(false)
let io: IntersectionObserver | null = null
let near: IntersectionObserver | null = null

async function play() {
  try {
    await video.value?.play()
    playing.value = true
  }
  catch {
    playing.value = false
  }
}

function pause() {
  video.value?.pause()
  playing.value = false
}

function toggle() {
  if (playing.value) {
    userPaused.value = true
    pause()
  }
  else {
    userPaused.value = false
    play()
  }
}

onMounted(() => {
  io = new IntersectionObserver(([entry]) => {
    if (entry?.isIntersecting && !userPaused.value) play()
    else pause()
  }, { threshold: 0.35 })
  near = new IntersectionObserver(([entry]) => {
    if (entry?.isIntersecting) {
      nearby.value = true
      near?.disconnect()
    }
  }, { rootMargin: '400px 0px' })
  if (video.value) {
    io.observe(video.value)
    near.observe(video.value)
  }
})

onBeforeUnmount(() => {
  io?.disconnect()
  near?.disconnect()
})
</script>

<template>
  <div class="group relative size-full overflow-hidden bg-ink">
    <video
      ref="video"
      class="size-full"
      :class="fit === 'cover' ? 'object-cover' : 'object-contain'"
      :src="props.src"
      :poster="nearby ? props.poster || undefined : undefined"
      :aria-label="label"
      muted
      loop
      playsinline
      preload="none"
      disablepictureinpicture
    />
    <button
      v-if="controls"
      type="button"
      class="vbtn"
      :aria-label="playing ? t('game.pause') : t('game.play')"
      @click="toggle"
    >
      <Icon :name="playing ? 'lucide:pause' : 'lucide:play'" class="size-4" aria-hidden="true" />
    </button>
  </div>
</template>

<style scoped>
.vbtn {
  position: absolute;
  right: 0.75rem;
  bottom: 0.75rem;
  display: grid;
  place-items: center;
  width: 2.25rem;
  height: 2.25rem;
  color: var(--color-cream);
  background: color-mix(in srgb, var(--color-ink) 70%, transparent);
  border: 1.5px solid color-mix(in srgb, var(--color-cream) 45%, transparent);
  backdrop-filter: blur(6px);
  opacity: 0.75;
  transition: opacity 200ms, background-color 200ms;
}

.group:hover .vbtn,
.vbtn:focus-visible {
  opacity: 1;
}

.vbtn:hover {
  background: var(--accent);
}
</style>
