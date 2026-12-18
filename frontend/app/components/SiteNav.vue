<script setup lang="ts">
const { t } = useI18n()
const localePath = useLocalePath()
const route = useRoute()

const open = ref(false)
const scrolled = ref(false)

const links = computed(() => [
  { to: localePath('/') + '#games', label: t('nav.games'), anchor: true },
  { to: localePath('/news'), label: t('nav.news'), anchor: false },
  { to: localePath('/') + '#about', label: t('nav.about'), anchor: true },
  { to: localePath('/') + '#contact', label: t('nav.contact'), anchor: true },
])

watch(() => route.fullPath, () => (open.value = false))

const onScroll = () => (scrolled.value = window.scrollY > 24)
onMounted(() => {
  onScroll()
  window.addEventListener('scroll', onScroll, { passive: true })
})
onBeforeUnmount(() => window.removeEventListener('scroll', onScroll))

watch(open, (v) => {
  if (import.meta.client) document.documentElement.style.overflow = v ? 'hidden' : ''
})
</script>

<template>
  <header class="nav" :class="{ 'is-solid': scrolled || open }">
    <div class="container-gg flex h-16 items-center justify-between gap-6 md:h-20">
      <NuxtLink :to="localePath('/')" class="shrink-0" :aria-label="t('nav.home')">
        <img src="/media/studio/logo-light.webp" alt="Grab's Games" width="132" height="83" class="h-10 w-auto md:h-12">
      </NuxtLink>

      <nav class="hidden items-center gap-1 md:flex" aria-label="Main">
        <NuxtLink
          v-for="l in links"
          :key="l.label"
          :to="l.to"
          class="nav-link"
          :active-class="l.anchor ? 'no-active' : 'is-active'"
          :exact-active-class="l.anchor ? 'no-active' : 'is-active'"
        >
          {{ l.label }}
        </NuxtLink>
      </nav>

      <div class="hidden md:block">
        <LangSwitch />
      </div>

      <button
        class="burger"
        :aria-expanded="open"
        aria-controls="mobile-menu"
        :aria-label="open ? t('nav.close') : t('nav.menu')"
        @click="open = !open"
      >
        <Icon :name="open ? 'lucide:x' : 'lucide:menu'" class="size-6" aria-hidden="true" />
      </button>
    </div>

    <!-- Teleported: the bar's backdrop-filter would otherwise become the containing block of this fixed panel. -->
    <Teleport to="body">
      <Transition name="drawer">
        <div v-if="open" id="mobile-menu" class="drawer md:hidden">
        <div class="speed-lines absolute inset-0 opacity-60" style="--sx: 100%; --sy: 0%" aria-hidden="true" />
        <nav class="relative flex flex-col gap-2 p-6" aria-label="Mobile">
          <NuxtLink v-for="(l, i) in links" :key="l.label" :to="l.to" class="drawer-link" :style="{ '--i': i }">
            {{ l.label }}
          </NuxtLink>
          <div class="mt-6">
            <LangSwitch />
          </div>
        </nav>
        </div>
      </Transition>
    </Teleport>
  </header>
</template>

<style scoped>
@media (min-width: 768px) {
  .burger {
    display: none !important;
  }

  /* header.nav outranks the plain .nav rule below */
  header.nav {
    --nav-h: 5rem;
  }
}

/*
 * Sticky, not fixed: in-app browsers (Telegram, Instagram) and mobile Safari move fixed bars around
 * while their toolbars collapse. The negative margin lets the page start under the bar, as before.
 */
.nav {
  --nav-h: 4rem;
  position: sticky;
  top: 0;
  z-index: 100;
  margin-bottom: calc(-1 * var(--nav-h) - 1px); /* 1px: the bottom border */
  view-transition-name: site-nav;
  transition: background-color 250ms, border-color 250ms, backdrop-filter 250ms;
  border-bottom: 1px solid transparent;
  /* Keeps the links readable over bright key art before the bar turns solid. */
  background: linear-gradient(180deg, rgba(15, 16, 28, 0.72) 0%, rgba(15, 16, 28, 0) 100%);
}

.nav.is-solid {
  background: color-mix(in srgb, var(--color-ink) 82%, transparent);
  backdrop-filter: blur(12px);
  border-bottom-color: var(--color-line-soft);
}

.nav-link {
  position: relative;
  padding: 0.5rem 0.9rem;
  font-family: var(--font-display);
  font-weight: 600;
  font-size: 0.78rem;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: color-mix(in srgb, var(--color-cream) 80%, transparent);
  transition: color 200ms;
}

.nav-link::after {
  content: "";
  position: absolute;
  left: 0.9rem;
  right: 0.9rem;
  bottom: 0.2rem;
  height: 3px;
  background: var(--accent);
  transform: scaleX(0) skewX(-20deg);
  transform-origin: left;
  transition: transform 220ms var(--ease-out-strong);
}

.nav-link:hover,
.nav-link.is-active {
  color: var(--color-cream);
}

.nav-link:hover::after,
.nav-link.is-active::after {
  transform: scaleX(1) skewX(-20deg);
}

.burger {
  display: grid;
  flex-shrink: 0;
  place-items: center;
  width: 2.75rem;
  height: 2.75rem;
  color: var(--color-cream);
  border: 1.5px solid color-mix(in srgb, var(--color-cream) 40%, transparent);
}

.drawer {
  position: fixed;
  inset: 4rem 0 0 0;
  z-index: 200;
  overflow: hidden;
  background: var(--color-ink-2);
  border-top: 3px solid var(--accent);
}

.drawer-link {
  font-family: var(--font-display);
  font-weight: 900;
  font-size: 2.2rem;
  text-transform: uppercase;
  letter-spacing: -0.02em;
  animation: drawer-in 380ms var(--ease-out-strong) both;
  animation-delay: calc(var(--i) * 70ms);
}

@keyframes drawer-in {
  from { opacity: 0; transform: translate3d(-24px, 0, 0); }
}

.drawer-enter-active,
.drawer-leave-active {
  transition: opacity 220ms, transform 260ms var(--ease-out-strong);
}

.drawer-enter-from,
.drawer-leave-to {
  opacity: 0;
  transform: translate3d(0, -12px, 0);
}
</style>
