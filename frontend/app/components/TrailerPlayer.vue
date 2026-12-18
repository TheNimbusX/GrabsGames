<script setup lang="ts">
/** Trailer: a poster with a play button; the video (with sound) loads only after the click. */
const props = defineProps<{ src: string, poster?: string | null, title: string }>()
const { t } = useI18n()
const playing = ref(false)
const video = ref<HTMLVideoElement | null>(null)

async function play() {
  playing.value = true
  await nextTick()
  video.value?.play().catch(() => {})
}
</script>

<template>
  <div class="trailer">
    <video
      v-if="playing"
      ref="video"
      :src="props.src"
      :poster="props.poster || undefined"
      controls
      playsinline
      preload="auto"
      class="size-full bg-black object-contain"
      :aria-label="`${title}: ${t('game.trailer')}`"
    />
    <button v-else type="button" class="trailer__cover group" :aria-label="`${t('game.watchTrailer')}: ${title}`" @click="play">
      <img v-if="poster" :src="poster" :alt="''" loading="lazy" class="trailer__poster size-full object-cover">
      <span class="trailer__shade" aria-hidden="true" />
      <span class="trailer__play">
        <Icon name="lucide:play" class="size-6 shrink-0" aria-hidden="true" />
        <span>{{ t('game.watchTrailer') }}</span>
      </span>
    </button>
  </div>
</template>

<style scoped>
.trailer {
  position: relative;
  aspect-ratio: 16 / 9;
  overflow: hidden;
  background: #07070e;
  border: 3px solid #07070e;
  box-shadow: 10px 10px 0 0 var(--accent);
}

.trailer__cover {
  position: absolute;
  inset: 0;
  display: block;
  width: 100%;
  cursor: pointer;
}

.trailer__poster {
  transition: transform 600ms var(--ease-out-strong);
}

.trailer__cover:hover .trailer__poster {
  transform: scale(1.04);
}

.trailer__shade {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, rgba(15, 16, 28, 0) 40%, rgba(15, 16, 28, 0.7) 100%);
}

.trailer__play {
  position: absolute;
  left: 50%;
  bottom: 8%;
  display: inline-flex;
  align-items: center;
  gap: 0.75rem;
  padding: 1rem 1.6rem;
  font-family: var(--font-display);
  font-weight: 800;
  font-size: clamp(0.9rem, 1.6vw, 1.15rem);
  text-transform: uppercase;
  white-space: nowrap;
  color: var(--on-accent);
  background: var(--accent);
  border: 3px solid #07070e;
  box-shadow: 6px 6px 0 0 var(--accent-2);
  transform: translate(-50%, 0) skewX(-8deg);
  transition: transform 200ms var(--ease-spring), box-shadow 200ms var(--ease-spring);
}

.trailer__cover:hover .trailer__play {
  transform: translate(-50%, 0) skewX(-8deg) scale(1.06);
  box-shadow: 9px 9px 0 0 var(--accent-2);
}
</style>
