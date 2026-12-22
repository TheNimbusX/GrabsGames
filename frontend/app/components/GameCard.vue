<script setup lang="ts">
import type { GameBrief } from '~/types/api'

const props = withDefaults(defineProps<{ game: GameBrief, size?: 'lg' | 'md' }>(), { size: 'md' })
const { t } = useI18n()
const localePath = useLocalePath()
// An animated scene is livelier on the card than the menu loop; the light copy is enough at this size.
const scene = computed(() => props.game.scenes[0])
const to = computed(() => localePath(`/games/${props.game.slug}`))
</script>

<template>
  <article class="card lift" :data-theme="game.theme" :class="`card--${size}`">
    <NuxtLink :to="to" class="card__media" tabindex="-1" aria-hidden="true">
      <LoopVideo
        v-if="scene"
        :src="scene.srcSmall || scene.src"
        :poster="scene.posterSmall"
        :controls="false"
      />
      <LoopVideo
        v-else-if="game.heroVideo"
        :src="game.heroVideo"
        :poster="game.coverMedium || game.cover"
        :controls="false"
      />
      <img v-else-if="game.cover" :src="game.coverMedium || game.cover" alt="" loading="lazy" class="size-full object-cover">
      <div class="card__shade" />
      <div class="speed-lines card__lines" style="--sx: 85%; --sy: 15%" />
    </NuxtLink>

    <div class="card__body">
      <div class="flex flex-wrap items-center gap-3">
        <span v-if="game.release" class="tag"><span>{{ game.release }}</span></span>
        <span v-if="game.genre" class="label-caps text-cream/85">{{ game.genre }}</span>
      </div>

      <img v-if="game.logo" :src="game.logoMedium || game.logo" :alt="game.title" loading="lazy" class="card__logo">
      <h3 v-else class="display-lg">
        {{ game.title }}
      </h3>
      <h3 v-if="game.logo" class="sr-only">
        {{ game.title }}
      </h3>

      <p v-if="game.tagline" class="max-w-[46ch] text-base text-cream/85 md:text-lg">
        {{ game.tagline }}
      </p>

      <PublisherBadge v-if="game.publisher" :publisher="game.publisher" size="sm" />

      <div class="mt-2 flex flex-wrap gap-4">
        <UiButton :to="to" icon="lucide:arrow-right">
          {{ t('games.explore') }}
        </UiButton>
        <UiButton v-if="game.links.steam" :href="game.links.steam" variant="ghost" icon-left="simple-icons:steam">
          {{ t('games.wishlist') }}
        </UiButton>
        <UiButton v-else-if="game.links.itch" :href="game.links.itch" variant="ghost" icon-left="simple-icons:itchdotio">
          {{ t('games.demo') }}
        </UiButton>
        <UiButton v-else-if="game.trailer" :to="`${to}#trailer`" variant="ghost" icon-left="lucide:play">
          {{ t('game.trailer') }}
        </UiButton>
      </div>
    </div>
  </article>
</template>

<style scoped>
.card {
  position: relative;
  display: flex;
  flex-direction: column;
  height: 100%;
  overflow: hidden;
  background: var(--surface);
  border: 3px solid #07070e;
  box-shadow: 8px 8px 0 0 var(--accent);
}

.card:hover {
  box-shadow: 12px 12px 0 0 var(--accent);
}

.card__media {
  position: relative;
  display: block;
  aspect-ratio: 16 / 9;
  overflow: hidden;
  border-bottom: 3px solid #07070e;
}

.card--lg .card__media {
  aspect-ratio: 16 / 8.2;
}

.card__media :deep(video),
.card__media img {
  transition: transform 600ms var(--ease-out-strong);
}

.card:hover .card__media :deep(video),
.card:hover .card__media img {
  transform: scale(1.04);
}

.card__shade {
  position: absolute;
  inset: 0;
  background: linear-gradient(180deg, transparent 50%, color-mix(in srgb, var(--surface) 90%, transparent) 100%);
  pointer-events: none;
}

.card__lines {
  position: absolute;
  inset: 0;
  opacity: 0;
  transition: opacity 300ms;
  pointer-events: none;
}

.card:hover .card__lines {
  opacity: 1;
}

.card__body {
  position: relative;
  display: flex;
  flex: 1;
  flex-direction: column;
  gap: 1rem;
  padding: clamp(1.25rem, 2.6vw, 2rem);
  margin-top: -4.5rem;
}

.card__logo {
  width: min(100%, 26rem);
  height: auto;
  filter: drop-shadow(0 6px 0 rgba(7, 7, 14, 0.6));
}

.card--md .card__logo {
  width: min(100%, 20rem);
}
</style>
