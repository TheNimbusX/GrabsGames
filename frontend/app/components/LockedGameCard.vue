<script setup lang="ts">
// A game we have not announced yet: blurred art, a padlock, the genre and "???" for the date.
// The blur is baked into the image file, so the sharp art is never sent to the browser.
const { t } = useI18n()
</script>

<template>
  <article class="locked lift" :aria-label="t('games.lockedLabel')">
    <img src="/media/games/locked.webp" alt="" width="1280" height="413" loading="lazy" class="locked__art">
    <div class="locked__shade" aria-hidden="true" />
    <div class="speed-lines locked__lines" style="--sx: 50%; --sy: 46%" aria-hidden="true" />
    <div class="locked__body">
      <span class="locked__badge" aria-hidden="true">
        <Icon name="lucide:lock-keyhole" class="locked__icon" />
      </span>
      <h3 class="locked__genre">
        {{ t('games.lockedGenre') }}
      </h3>
      <!-- Release date: not announced yet. -->
      <p class="tag locked__date">
        <span><span class="sr-only">{{ t('games.release') }}: </span>???</span>
      </p>
    </div>
  </article>
</template>

<style scoped>
.locked {
  --accent: #e2571c;
  --accent-2: #ffb24a;
  position: relative;
  display: grid;
  min-height: clamp(17rem, 31vw, 25rem);
  overflow: hidden;
  isolation: isolate;
  background: #2a0d12;
  border: 3px solid #07070e;
  box-shadow: 8px 8px 0 0 var(--accent);
}

.locked:hover {
  box-shadow: 12px 12px 0 0 var(--accent);
}

.locked__art {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  /* Keeps the figure in frame when a phone crops the wide image. */
  object-position: 46% 50%;
  transition: transform 600ms var(--ease-out-strong);
}

.locked:hover .locked__art {
  transform: scale(1.04);
}

.locked__shade {
  position: absolute;
  inset: 0;
  background: radial-gradient(ellipse at center, rgba(12, 5, 12, 0.62) 0%, rgba(12, 5, 12, 0.3) 55%, rgba(12, 5, 12, 0.6) 100%);
}

.locked__lines {
  position: absolute;
  inset: 0;
  opacity: 0;
  transition: opacity 300ms;
  pointer-events: none;
}

.locked:hover .locked__lines {
  opacity: 1;
}

.locked__body {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 1.25rem;
  padding: 2rem 1.25rem;
  text-align: center;
}

.locked__badge {
  display: grid;
  place-items: center;
  width: clamp(5rem, 9vw, 7rem);
  aspect-ratio: 1;
  color: #180a10;
  background: var(--accent-2);
  border: 3px solid #07070e;
  box-shadow: 6px 6px 0 0 #07070e;
  transform: rotate(-5deg);
}

.locked__icon {
  width: 56%;
  height: 56%;
}

/* The padlock rattles, but stays shut. */
.locked:hover .locked__badge {
  animation: locked-rattle 420ms ease-in-out;
}

.locked__genre {
  font-family: var(--font-display);
  font-weight: 800;
  font-size: clamp(1.35rem, 3.4vw, 2.6rem);
  line-height: 1.1;
  letter-spacing: -0.02em;
  text-transform: uppercase;
  text-shadow: 0 4px 0 rgba(7, 7, 14, 0.7);
}

.locked__date {
  padding: 0.4rem 1.1rem;
  font-size: clamp(0.9rem, 1.4vw, 1.1rem);
}

@keyframes locked-rattle {
  0%, 100% { transform: rotate(-5deg); }
  20% { transform: rotate(-14deg); }
  40% { transform: rotate(5deg); }
  60% { transform: rotate(-11deg); }
  80% { transform: rotate(0deg); }
}

@media (prefers-reduced-motion: reduce) {
  .locked:hover .locked__badge {
    animation: none;
  }
}
</style>
