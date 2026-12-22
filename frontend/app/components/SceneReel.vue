<script setup lang="ts">
import type { Scene } from '~/types/api'

/**
 * Animated scenes on one big stage: each loops twice, then slowly dissolves into the next.
 * Only the scene on stage and the next one are ever downloaded. Picking a scene by hand keeps it on stage.
 * The change is a plain dissolve, so it also runs with reduced motion, like the hero slides.
 */
const props = defineProps<{ scenes: Scene[], title: string }>()
const { t } = useI18n()

const LOOPS = 2
const root = ref<HTMLElement | null>(null)
const videos = ref<HTMLVideoElement[]>([])
const active = ref(0)
const progress = ref(0)
const playing = ref(false)
const held = ref(false)
const nearby = ref(false)
const small = ref(false)
/** Scenes whose video may load. */
const wanted = ref<Set<number>>(new Set())
let userPaused = false
let onScreen = false
let loops = 0
let lastTime = 0
let touchX: number | null = null
let fadeTimer: ReturnType<typeof setTimeout> | undefined
let io: IntersectionObserver | null = null
let near: IntersectionObserver | null = null

const current = computed(() => props.scenes[active.value])
const videoAt = (i: number) => videos.value.find(v => Number(v.dataset.i) === i)
const source = (s: Scene) => (small.value && s.srcSmall) || s.src

function want(i: number) {
  if (!wanted.value.has(i)) wanted.value = new Set([...wanted.value, i])
}

async function play() {
  want(active.value)
  await nextTick()
  if (!onScreen || userPaused) return
  try {
    await videoAt(active.value)?.play()
    playing.value = true
  }
  catch {
    // Interrupted by a newer pause or scene change, or autoplay is blocked: the button reflects the real state.
    playing.value = !!videoAt(active.value) && !videoAt(active.value)!.paused
  }
}

function pause() {
  videos.value.forEach(v => v.pause())
  playing.value = false
}

function toggle() {
  userPaused = playing.value
  if (userPaused) pause()
  else play()
}

function show(i: number) {
  const next = (i + props.scenes.length) % props.scenes.length
  if (next === active.value) return
  active.value = next
  loops = 0
  lastTime = 0
  progress.value = 0
  const video = videoAt(next)
  if (video) video.currentTime = 0
  play()
  // The previous scene keeps moving while it dissolves, then stops.
  clearTimeout(fadeTimer)
  fadeTimer = setTimeout(() => {
    videos.value.forEach((v) => {
      if (Number(v.dataset.i) !== active.value) v.pause()
    })
  }, 1000)
}

function pick(i: number) {
  held.value = true
  userPaused = false
  if (i === active.value) play()
  else show(i)
}

function onTime(e: Event, i: number) {
  if (i !== active.value) return
  const v = e.target as HTMLVideoElement
  if (!v.duration) return
  if (v.currentTime < lastTime - 0.5) loops++
  lastTime = v.currentTime
  if (held.value || props.scenes.length < 2) return
  progress.value = Math.min(1, (loops + v.currentTime / v.duration) / LOOPS)
  // The next scene starts loading during the last loop.
  if (loops >= LOOPS - 1) want((active.value + 1) % props.scenes.length)
  if (loops >= LOOPS) show(active.value + 1)
}

function onTouchEnd(e: TouchEvent) {
  const dx = (e.changedTouches[0]?.clientX ?? 0) - (touchX ?? 0)
  if (touchX !== null && Math.abs(dx) > 48) pick((active.value + (dx < 0 ? 1 : -1) + props.scenes.length) % props.scenes.length)
  touchX = null
}

onMounted(() => {
  small.value = window.matchMedia('(max-width: 767px)').matches
  io = new IntersectionObserver(([entry]) => {
    onScreen = !!entry?.isIntersecting
    if (!onScreen) pause()
    else if (!userPaused) play()
  }, { threshold: 0.35 })
  near = new IntersectionObserver(([entry]) => {
    if (entry?.isIntersecting) {
      nearby.value = true
      near?.disconnect()
    }
  }, { rootMargin: '400px 0px' })
  if (root.value) {
    io.observe(root.value)
    near.observe(root.value)
  }
})

onBeforeUnmount(() => {
  clearTimeout(fadeTimer)
  io?.disconnect()
  near?.disconnect()
})
</script>

<template>
  <div class="reel">
    <div
      ref="root"
      class="stage group"
      @touchstart.passive="touchX = $event.touches[0]?.clientX ?? null"
      @touchend.passive="onTouchEnd"
    >
      <div v-for="(s, i) in scenes" :key="s.src" class="layer" :class="{ 'is-active': i === active }" :aria-hidden="i !== active">
        <img v-if="nearby && s.poster" :src="(small && s.posterSmall) || s.poster" alt="" class="absolute inset-0 size-full object-cover">
        <video
          ref="videos"
          :data-i="i"
          class="absolute inset-0 size-full object-cover"
          :src="wanted.has(i) ? source(s) : undefined"
          :aria-label="`${title}: ${s.caption || ''}`"
          muted
          loop
          playsinline
          preload="auto"
          disablepictureinpicture
          @timeupdate="onTime($event, i)"
        />
      </div>
      <div class="stage__shade" aria-hidden="true" />
      <Transition name="caption" mode="out-in">
        <p v-if="current?.caption" :key="active" class="stage__caption">
          {{ current.caption }}
        </p>
      </Transition>
      <button type="button" class="stage__btn" :aria-label="playing ? t('game.pause') : t('game.play')" @click="toggle">
        <Icon :name="playing ? 'lucide:pause' : 'lucide:play'" class="size-4" aria-hidden="true" />
      </button>
    </div>

    <ul v-if="scenes.length > 1" class="thumbs">
      <li v-for="(s, i) in scenes" :key="s.src">
        <button
          type="button"
          class="thumb"
          :class="{ 'is-active': i === active }"
          :aria-label="t('game.showScene', { n: i + 1 }) + (s.caption ? `: ${s.caption}` : '')"
          :aria-current="i === active"
          @click="pick(i)"
        >
          <img v-if="s.thumb" :src="s.thumb" alt="" loading="lazy" width="320" height="180" class="size-full object-cover">
          <span v-if="i === active" class="thumb__bar" :style="{ transform: `scaleX(${held ? 1 : progress})` }" aria-hidden="true" />
        </button>
      </li>
    </ul>
  </div>
</template>

<style scoped>
/* Stage and thumbnails fit one screen together. */
.reel {
  max-width: max(20rem, calc((100dvh - 15.5rem) * 16 / 9));
  margin-inline: auto;
}

.stage {
  position: relative;
  aspect-ratio: 16 / 9;
  overflow: hidden;
  isolation: isolate;
  background: #07070e;
  border: 3px solid #07070e;
  box-shadow: 10px 10px 0 0 var(--accent);
  touch-action: pan-y;
}

/* The new scene fades in on top; the old one stays solid underneath until it is covered, so nothing flashes dark. */
.layer {
  position: absolute;
  inset: 0;
  z-index: 0;
  opacity: 0;
  transition: opacity 0ms linear 900ms;
}

.layer.is-active {
  z-index: 1;
  opacity: 1;
  transition: opacity 900ms ease-in-out;
}

.stage__shade {
  position: absolute;
  inset: 0;
  z-index: 2;
  background: linear-gradient(180deg, rgba(15, 16, 28, 0) 62%, rgba(15, 16, 28, 0.72) 100%);
  pointer-events: none;
}

.stage__caption {
  position: absolute;
  left: clamp(0.9rem, 3vw, 2.25rem);
  right: 4rem;
  bottom: clamp(0.8rem, 2.6vw, 1.9rem);
  z-index: 3;
  font-family: var(--font-display);
  font-weight: 800;
  font-size: clamp(0.95rem, 2.6vw, 2rem);
  line-height: 1.2;
  color: var(--color-cream);
  text-shadow: 0 2px 0 rgba(7, 7, 14, 0.75), 0 0 18px rgba(7, 7, 14, 0.6);
  pointer-events: none;
}

.caption-enter-active,
.caption-leave-active {
  transition: opacity 350ms ease;
}

.caption-enter-from,
.caption-leave-to {
  opacity: 0;
}

.stage__btn {
  position: absolute;
  right: 0.75rem;
  bottom: 0.75rem;
  z-index: 3;
  display: grid;
  place-items: center;
  width: 2.5rem;
  height: 2.5rem;
  color: var(--color-cream);
  background: color-mix(in srgb, var(--color-ink) 70%, transparent);
  border: 1.5px solid color-mix(in srgb, var(--color-cream) 45%, transparent);
  opacity: 0.8;
  transition: opacity 200ms, background-color 200ms;
}

.stage__btn:hover,
.stage__btn:focus-visible {
  opacity: 1;
  background: var(--accent);
}

.thumbs {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 0.6rem;
  margin-top: 1.6rem;
}

@media (min-width: 768px) {
  .thumbs {
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 0.9rem;
    margin-top: 2rem;
  }
}

.thumb {
  position: relative;
  display: block;
  width: 100%;
  aspect-ratio: 16 / 9;
  overflow: hidden;
  cursor: pointer;
  background: var(--surface);
  border: 3px solid #07070e;
  transition: transform 250ms var(--ease-out-strong), box-shadow 250ms;
}

.thumb img {
  filter: brightness(0.6) saturate(0.85);
  transition: filter 300ms;
}

.thumb:hover img,
.thumb.is-active img {
  filter: none;
}

.thumb:hover {
  transform: translateY(-3px);
}

.thumb.is-active {
  box-shadow: 4px 4px 0 0 var(--accent-2);
}

.thumb__bar {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  height: 5px;
  background: var(--accent-2);
  transform-origin: left;
  transition: transform 260ms linear;
}
</style>
