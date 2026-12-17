<script setup lang="ts">
/**
 * Layered key art of Olympus, We Have A Problem. Layers drift with the pointer and the scroll.
 * Only transforms are animated; everything stops for prefers-reduced-motion.
 */
const layers = [
  { src: '/media/owhap/parallax/l0.webp', depth: 0.6, cls: '' },
  { src: '/media/owhap/parallax/l1.webp', depth: 1.4, cls: '' },
  { src: '/media/owhap/parallax/l3.webp', depth: 1.1, cls: 'twinkle' },
  { src: '/media/owhap/parallax/l2.webp', depth: 2.0, cls: '' },
  { src: '/media/owhap/parallax/l4.webp', depth: 3.2, cls: 'kronos' },
  { src: '/media/owhap/parallax/l5.webp', depth: 2.6, cls: '' },
  { src: '/media/owhap/parallax/l6.webp', depth: 4.6, cls: '' },
]

const root = ref<HTMLElement | null>(null)
const els = ref<HTMLElement[]>([])
let raf = 0
const target = { x: 0, y: 0 }
const current = { x: 0, y: 0 }
let scrollY = 0
let reduced = false

function frame() {
  current.x += (target.x - current.x) * 0.06
  current.y += (target.y - current.y) * 0.06
  els.value.forEach((el, i) => {
    const d = layers[i]!.depth
    const tx = current.x * d * 4
    const ty = current.y * d * 3 + scrollY * d * 0.06
    el.style.transform = `translate3d(${tx.toFixed(2)}px, ${ty.toFixed(2)}px, 0) scale(1.08)`
  })
  raf = requestAnimationFrame(frame)
}

function onPointer(e: PointerEvent) {
  if (e.pointerType !== 'mouse') return
  target.x = (e.clientX / window.innerWidth) * 2 - 1
  target.y = (e.clientY / window.innerHeight) * 2 - 1
}

function onScroll() {
  scrollY = Math.min(window.scrollY, window.innerHeight)
}

onMounted(() => {
  reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches
  if (reduced) return
  window.addEventListener('pointermove', onPointer, { passive: true })
  window.addEventListener('scroll', onScroll, { passive: true })
  raf = requestAnimationFrame(frame)
})

onBeforeUnmount(() => {
  cancelAnimationFrame(raf)
  window.removeEventListener('pointermove', onPointer)
  window.removeEventListener('scroll', onScroll)
})
</script>

<template>
  <div ref="root" class="absolute inset-0 overflow-hidden bg-[#141532]" aria-hidden="true">
    <div
      v-for="(layer, i) in layers"
      :key="layer.src"
      :ref="(el) => { if (el) els[i] = el as HTMLElement }"
      class="layer"
      :class="layer.cls"
    >
      <img
        :src="layer.src"
        alt=""
        width="2464"
        height="1412"
        class="pixelated size-full object-cover"
        :fetchpriority="i < 2 ? 'high' : 'auto'"
        :loading="i < 5 ? 'eager' : 'lazy'"
        decoding="async"
      >
    </div>
  </div>
</template>

<style scoped>
.layer {
  position: absolute;
  inset: 0;
  transform: scale(1.08);
  will-change: transform;
}

.layer img {
  object-position: 66% 40%;
}

.twinkle {
  animation: gg-flicker 3.2s ease-in-out infinite;
}

.kronos img {
  filter: drop-shadow(0 0 28px rgba(208, 55, 145, 0.45));
}

@media (max-width: 767px) {
  .layer img {
    object-position: 62% 40%;
  }
}
</style>
