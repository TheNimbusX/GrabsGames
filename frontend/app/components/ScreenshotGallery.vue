<script setup lang="ts">
const props = defineProps<{ images: string[], thumbs?: string[], title: string }>()
const { t } = useI18n()

const index = ref<number | null>(null)
const dialog = ref<HTMLElement | null>(null)
let lastFocus: HTMLElement | null = null
let touchX = 0

const current = computed(() => (index.value === null ? null : props.images[index.value]))

function open(i: number) {
  lastFocus = document.activeElement as HTMLElement
  index.value = i
  document.documentElement.style.overflow = 'hidden'
  nextTick(() => dialog.value?.focus())
}

function close() {
  index.value = null
  document.documentElement.style.overflow = ''
  lastFocus?.focus()
}

function step(d: number) {
  if (index.value === null) return
  const n = props.images.length
  index.value = (index.value + d + n) % n
}

function onKey(e: KeyboardEvent) {
  if (index.value === null) return
  if (e.key === 'Escape') close()
  else if (e.key === 'ArrowRight') step(1)
  else if (e.key === 'ArrowLeft') step(-1)
  else if (e.key === 'Tab') {
    // Keep focus inside the dialog.
    const items = dialog.value?.querySelectorAll<HTMLElement>('button')
    if (!items?.length) return
    const first = items[0]!
    const last = items[items.length - 1]!
    if (e.shiftKey && document.activeElement === first) {
      e.preventDefault()
      last.focus()
    }
    else if (!e.shiftKey && document.activeElement === last) {
      e.preventDefault()
      first.focus()
    }
  }
}

onMounted(() => window.addEventListener('keydown', onKey))
onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKey)
  document.documentElement.style.overflow = ''
})
</script>

<template>
  <div>
    <ul class="gallery">
      <li v-for="(src, i) in images" :key="src" v-reveal.pop="(i % 4)" class="gallery__item" :class="`g${i % 6}`">
        <button type="button" class="size-full" :aria-label="t('lightbox.open', { n: i + 1 })" @click="open(i)">
          <img :src="thumbs?.[i] || src" :alt="`${title}, ${i + 1}`" loading="lazy" decoding="async" class="size-full object-cover">
        </button>
      </li>
    </ul>

    <Teleport to="body">
      <Transition name="lb">
        <div
          v-if="current"
          ref="dialog"
          class="lb"
          role="dialog"
          aria-modal="true"
          :aria-label="title"
          tabindex="-1"
          @click.self="close"
          @touchstart.passive="touchX = $event.touches[0]?.clientX ?? 0"
          @touchend.passive="(e) => { const dx = (e.changedTouches[0]?.clientX ?? 0) - touchX; if (Math.abs(dx) > 50) step(dx < 0 ? 1 : -1) }"
        >
          <img :key="current" :src="current" :alt="`${title}, ${(index ?? 0) + 1}`" class="lb__img">
          <p class="lb__count label-caps">
            {{ t('lightbox.counter', { n: (index ?? 0) + 1, total: images.length }) }}
          </p>
          <button type="button" class="lb__btn lb__close" :aria-label="t('lightbox.close')" @click="close">
            <Icon name="lucide:x" class="size-6" aria-hidden="true" />
          </button>
          <button type="button" class="lb__btn lb__prev" :aria-label="t('lightbox.prev')" @click="step(-1)">
            <Icon name="lucide:chevron-left" class="size-7" aria-hidden="true" />
          </button>
          <button type="button" class="lb__btn lb__next" :aria-label="t('lightbox.next')" @click="step(1)">
            <Icon name="lucide:chevron-right" class="size-7" aria-hidden="true" />
          </button>
        </div>
      </Transition>
    </Teleport>
  </div>
</template>

<style scoped>
.gallery {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  grid-auto-rows: clamp(7rem, 14vw, 12rem);
  grid-auto-flow: dense;
  gap: 0.9rem;
}

.gallery__item {
  overflow: hidden;
  border: 3px solid #07070e;
  background: var(--surface);
  grid-column: span 2;
  grid-row: span 1;
}

.g0 { grid-column: span 4; grid-row: span 2; }
.g3 { grid-column: span 3; grid-row: span 2; }
.g4 { grid-column: span 3; grid-row: span 1; }
.g5 { grid-column: span 3; grid-row: span 1; }

.gallery__item img {
  transition: transform 500ms var(--ease-out-strong), filter 300ms;
  filter: saturate(0.92);
}

.gallery__item:hover img {
  transform: scale(1.05);
  filter: saturate(1.1);
}

@media (max-width: 767px) {
  .gallery {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-auto-rows: 8.5rem;
  }

  .gallery__item,
  .g0, .g3, .g4, .g5 {
    grid-column: span 1;
    grid-row: span 1;
  }

  .g0 {
    grid-column: span 2;
    grid-row: span 2;
  }
}

.lb {
  position: fixed;
  inset: 0;
  z-index: 300;
  display: grid;
  place-items: center;
  padding: 4rem 1rem;
  background: color-mix(in srgb, #07070e 94%, transparent);
  outline: none;
}

.lb__img {
  max-width: min(100%, 1600px);
  max-height: 100%;
  object-fit: contain;
  border: 3px solid #07070e;
  box-shadow: 8px 8px 0 0 var(--accent);
  animation: lb-in 260ms var(--ease-out-strong);
}

@keyframes lb-in {
  from { opacity: 0; transform: scale(0.97); }
}

.lb__count {
  position: absolute;
  top: 1.25rem;
  left: 1.25rem;
  color: var(--color-muted);
}

.lb__btn {
  position: absolute;
  display: grid;
  place-items: center;
  width: 3rem;
  height: 3rem;
  color: var(--color-cream);
  background: color-mix(in srgb, var(--color-ink) 70%, transparent);
  border: 1.5px solid color-mix(in srgb, var(--color-cream) 40%, transparent);
  transition: background-color 200ms, color 200ms;
}

.lb__btn:hover {
  color: #160a1a;
  background: var(--accent-2);
}

.lb__close { top: 1rem; right: 1rem; }
.lb__prev { left: 1rem; top: 50%; translate: 0 -50%; }
.lb__next { right: 1rem; top: 50%; translate: 0 -50%; }

.lb-enter-active,
.lb-leave-active {
  transition: opacity 220ms;
}

.lb-enter-from,
.lb-leave-to {
  opacity: 0;
}
</style>
