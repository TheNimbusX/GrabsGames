<script setup lang="ts">
import type { HeroSlide, Paginated, PostBrief } from '~/types/api'

const { t, locale } = useI18n()
const localePath = useLocalePath()
const config = useRuntimeConfig()

const { data: site } = await useSite()
const { data: news } = await useApi<Paginated<PostBrief>>('/api/posts', { query: { per_page: 3 }, key: 'home-news' })

const games = computed(() => site.value?.games || [])
const demoUrl = computed(() => games.value.find(g => g.links.itch)?.links.itch)
const posts = computed(() => news.value?.data || [])
const publisher = computed(() => games.value.find(g => g.publisher)?.publisher || null)

// Hero background: the key art of each game, cross-fading. Order follows the games list.
const slides = computed(() => games.value.map(g => heroArtFor(g.slug, g.heroImage || g.cover)).filter((s): s is HeroSlide => !!s))
const activeSlide = ref(0)

// Hero title from the admin: line 1 is the big white name, line 2 the gold subtitle.
const titleParts = computed(() => {
  const title = (site.value?.hero.title || "Grab's Games").trim()
  const [first, ...rest] = title.split(/\r?\n/)
  return [first!.trim(), rest.join(' ').trim()]
})

useSeoMeta({
  title: () => t('meta.homeTitle'),
  titleTemplate: null,
  description: () => t('meta.description'),
  ogTitle: () => t('meta.homeTitle'),
  ogDescription: () => t('meta.description'),
  // Codes from the search consoles, pasted in the admin (Studio profile, Search engines).
  googleSiteVerification: () => site.value?.verification?.google,
})
useHead(() => ({
  meta: [
    { name: 'yandex-verification', content: site.value?.verification?.yandex },
    { name: 'msvalidate.01', content: site.value?.verification?.bing },
  ].filter(m => m.content),
}))
useShareImage(() => ({ alt: "Grab's Games" }))

useJsonLd(() => {
  const { siteUrl } = config.public
  return [
    studioNode(siteUrl, {
      description: t('meta.description'),
      founder: site.value?.founder.name ? { '@type': 'Person', 'name': site.value.founder.name, 'jobTitle': site.value.founder.role || undefined } : undefined,
      address: { '@type': 'PostalAddress', 'addressLocality': 'Barcelona', 'addressCountry': 'ES' },
      sameAs: (site.value?.socials || []).map(s => s.url),
    }),
    {
      '@type': 'WebSite',
      '@id': `${siteUrl}/#website`,
      'name': "Grab's Games",
      'alternateName': ['GrabsGames', 'Grabs Games'],
      'url': siteUrl,
      'inLanguage': locale.value,
      'publisher': { '@id': `${siteUrl}/#studio` },
    },
    {
      '@type': 'ItemList',
      'name': t('games.title'),
      'itemListElement': games.value.map((g, i) => ({
        '@type': 'ListItem',
        'position': i + 1,
        'name': g.title,
        'url': `${siteUrl}${localePath(`/games/${g.slug}`)}`,
      })),
    },
  ]
})
</script>

<template>
  <div>
    <!-- HERO -->
    <section class="hero grain" aria-labelledby="hero-title">
      <HeroSlides v-model="activeSlide" :slides="slides" />
      <div class="hero__shade" aria-hidden="true" />
      <div class="speed-lines hero__lines calm" style="--sx: 70%; --sy: 38%" aria-hidden="true" />

      <div class="container-gg relative z-10 flex min-h-dvh flex-col justify-center pb-28 pt-28 md:pb-32">
        <h1 id="hero-title">
          <span class="hero__name intro intro--slam block" style="--d: 150ms">{{ titleParts[0] }}</span>
          <span v-if="titleParts[1]" class="hero__sub glow-gold intro intro--slam block" style="--d: 450ms">{{ titleParts[1] }}</span>
        </h1>
        <p v-if="site?.hero.text" class="hero__text intro mt-6 max-w-[48ch] text-base text-cream md:text-xl" style="--d: 700ms">
          {{ site.hero.text }}
        </p>
        <div class="intro intro--pop mt-10 flex flex-wrap gap-5" style="--d: 900ms">
          <UiButton :to="localePath('/') + '#games'" size="lg" icon="lucide:arrow-down-right">
            {{ t('hero.ourGames') }}
          </UiButton>
          <UiButton v-if="demoUrl" :href="demoUrl" variant="ghost" size="lg" icon-left="lucide:gamepad-2">
            {{ t('hero.playDemo') }}
          </UiButton>
        </div>

        <ul v-if="games.length" class="hero__games intro intro--right" style="--d: 1100ms" :aria-label="t('nav.games')">
          <li v-for="(g, i) in games" :key="g.slug">
            <NuxtLink
              :to="localePath(`/games/${g.slug}`)"
              class="hero__game"
              :class="{ 'is-active': i === activeSlide }"
              @mouseenter="activeSlide = i"
              @focus="activeSlide = i"
            >
              <img v-if="g.logo" :src="g.logoSmall || g.logo" :alt="g.title" height="44" class="h-9 w-auto md:h-11">
              <span v-if="g.release" class="label-caps text-[0.65rem] text-cream/80">{{ g.release }}</span>
              <span v-if="i === activeSlide" :key="`bar-${activeSlide}`" class="hero__bar" aria-hidden="true" />
            </NuxtLink>
          </li>
        </ul>
      </div>

      <a href="#games" class="hero__scroll label-caps calm" :aria-label="t('hero.scroll')">
        <span>{{ t('hero.scroll') }}</span>
        <Icon name="lucide:chevrons-down" class="size-5" aria-hidden="true" />
      </a>
    </section>

    <div class="relative z-20 -mt-8">
      <TickerBand :items="site?.ticker || []" />
    </div>

    <!-- GAMES -->
    <section id="games" class="section-gap relative" aria-labelledby="games-title">
      <div class="halftone pointer-events-none absolute right-0 top-24 h-72 w-1/3 opacity-20" aria-hidden="true" />
      <div class="container-gg relative">
        <SectionHeading id="games-title" index="01" :kicker="t('games.kicker')" :title="t('games.title')" />
        <div class="mt-14 grid gap-10 md:grid-cols-12 md:gap-8">
          <div v-for="(g, i) in games" :key="g.slug" v-reveal.left="i * 2" :class="i === 0 ? 'md:col-span-7' : 'md:col-span-5 md:mt-28'">
            <GameCard :game="g" :size="i === 0 ? 'lg' : 'md'" />
          </div>
          <div v-reveal="1" class="md:col-span-12 md:mt-6">
            <LockedGameCard />
          </div>
        </div>
      </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="about cut-diagonal section-gap" aria-labelledby="about-title">
      <div class="speed-lines pointer-events-none absolute inset-0 opacity-50" style="--sx: 22%; --sy: 50%" aria-hidden="true" />
      <div class="container-gg relative py-8">
        <SectionHeading id="about-title" index="02" :kicker="t('about.kicker')" :title="t('about.title')" />
        <div class="mt-14">
          <FounderBlock v-if="site" :founder="site.founder" />
        </div>
      </div>
    </section>

    <!-- NEWS -->
    <section v-if="posts.length" class="section-gap" aria-labelledby="news-title">
      <div class="container-gg">
        <div class="flex flex-wrap items-end justify-between gap-6">
          <SectionHeading id="news-title" index="03" :kicker="t('news.kicker')" :title="t('news.title')" />
          <UiButton :to="localePath('/news')" variant="ghost" icon="lucide:arrow-right">
            {{ t('news.all') }}
          </UiButton>
        </div>
        <div class="news-grid mt-12" :class="`n${Math.min(posts.length, 3)}`">
          <div v-for="(p, i) in posts" :key="p.slug" v-reveal="i" :class="i === 0 ? 'news-grid__lead' : ''">
            <NewsCard :post="p" :featured="i === 0" :row="posts.length === 1" />
          </div>
        </div>
      </div>
    </section>

    <!-- SUBSCRIBE -->
    <section class="subscribe cut-diagonal" aria-labelledby="subscribe-title">
      <div class="speed-lines absolute inset-0" style="--sx: 85%; --sy: 50%; --sc: rgba(255, 248, 234, 0.16)" aria-hidden="true" />
      <div class="container-gg relative grid items-center gap-10 py-24 md:grid-cols-[1fr_1.1fr] md:py-32">
        <div>
          <p v-reveal class="label-caps mb-3 text-[#160a1a]/80">
            {{ t('subscribe.kicker') }}
          </p>
          <h2 id="subscribe-title" v-reveal.slam="1" class="display-lg text-[#160a1a]">
            {{ t('subscribe.title') }}
          </h2>
          <p v-reveal="2" class="mt-4 max-w-[42ch] text-lg font-medium text-[#160a1a]/85">
            {{ t('subscribe.text') }}
          </p>
        </div>
        <div v-reveal.right="2" class="subscribe__box">
          <SubscribeForm source="home" />
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="section-gap" aria-labelledby="contact-title">
      <div class="container-gg grid gap-12 md:grid-cols-[0.85fr_1.15fr] md:gap-16">
        <div>
          <SectionHeading id="contact-title" index="04" :kicker="t('contact.kicker')" :title="t('contact.title')" />
          <p v-reveal="2" class="mt-6 max-w-[40ch] text-lg text-cream/85">
            {{ t('contact.text') }}
          </p>
          <p v-reveal="2" class="label-caps mt-4 inline-flex items-center gap-2 text-cream/85">
            <Icon name="lucide:map-pin" class="size-4 text-[var(--accent-2)]" aria-hidden="true" />
            {{ t('meta.location') }}
          </p>
          <div v-if="publisher" v-reveal="3" class="publisher-note">
            <PublisherBadge :publisher="publisher" size="sm" :label="false" />
            <p class="mt-3 text-sm leading-relaxed text-cream/85">
              {{ t('contact.publisherNote', { name: publisher.name }) }}
            </p>
          </div>
          <div v-reveal.pop="3" class="mt-10">
            <p class="label-caps mb-4 text-muted">
              {{ t('footer.follow') }}
            </p>
            <SocialLinks :links="site?.socials || []" />
          </div>
        </div>
        <div v-reveal.right="1">
          <ContactForm />
        </div>
      </div>
    </section>
  </div>
</template>

<style scoped>
.hero {
  position: relative;
  min-height: 100dvh;
  overflow: hidden;
  isolation: isolate;
}

.hero__shade {
  position: absolute;
  inset: 0;
  z-index: 1;
  background:
    linear-gradient(90deg, rgba(15, 16, 28, 0.94) 0%, rgba(15, 16, 28, 0.78) 40%, rgba(15, 16, 28, 0) 72%),
    linear-gradient(180deg, rgba(15, 16, 28, 0.35) 0%, rgba(15, 16, 28, 0) 25%, rgba(15, 16, 28, 0) 70%, var(--color-ink) 100%);
}

@media (max-width: 767px) {
  .hero__shade {
    background:
      linear-gradient(180deg, rgba(15, 16, 28, 0.78) 0%, rgba(15, 16, 28, 0.7) 55%, rgba(15, 16, 28, 0.85) 80%, var(--color-ink) 100%);
  }
}

.hero__lines {
  position: absolute;
  inset: 0;
  z-index: 1;
  opacity: 0.55;
  animation: gg-flicker 2.6s steps(3, end) infinite;
}

.hero__name {
  font-family: var(--font-display);
  font-weight: 900;
  font-size: clamp(3rem, 10vw, 8.5rem);
  line-height: 0.9;
  letter-spacing: -0.045em;
  text-transform: uppercase;
  text-shadow: 0 6px 0 rgba(7, 7, 14, 0.55);
}

.hero__sub {
  margin-top: 1rem;
  max-width: 22ch;
  font-family: var(--font-display);
  font-weight: 800;
  font-size: clamp(1.35rem, 3vw, 2.4rem);
  line-height: 1.1;
  letter-spacing: -0.02em;
  text-transform: uppercase;
}

.hero__text {
  text-shadow: 0 2px 10px rgba(7, 7, 14, 0.85);
}

.hero__sub {
  text-shadow: 0 2px 0 rgba(7, 7, 14, 0.6), 0 0 18px color-mix(in srgb, var(--accent-2) 45%, transparent);
}

.hero__label {
  display: inline-flex;
  align-items: center;
  gap: 0.7rem;
  align-self: flex-start;
  padding: 0.45rem 0.9rem;
  color: var(--accent-2);
  background: color-mix(in srgb, var(--color-ink) 65%, transparent);
  border: 1.5px solid color-mix(in srgb, var(--accent-2) 55%, transparent);
  backdrop-filter: blur(6px);
}

.dot {
  width: 0.5rem;
  height: 0.5rem;
  background: var(--accent);
  box-shadow: 0 0 12px var(--accent);
  transform: rotate(45deg);
}

.hero__games {
  display: flex;
  flex-wrap: wrap;
  gap: 1rem;
  margin-top: 3.5rem;
}

.hero__game {
  display: flex;
  flex-direction: column;
  align-items: flex-start;
  gap: 0.35rem;
  padding: 0.75rem 1rem;
  background: color-mix(in srgb, var(--color-ink) 55%, transparent);
  border-left: 3px solid var(--accent);
  backdrop-filter: blur(6px);
  transition: background-color 200ms;
}

.hero__game {
  position: relative;
  overflow: hidden;
  opacity: 0.7;
  transition: background-color 200ms, opacity 300ms, border-color 300ms;
}

.hero__game:hover,
.hero__game.is-active {
  opacity: 1;
  background: color-mix(in srgb, var(--color-ink) 80%, transparent);
}

.hero__game.is-active {
  border-left-color: var(--accent-2);
}

/* Countdown to the next key art. */
.hero__bar {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  height: 2px;
  background: var(--accent-2);
  transform-origin: left;
  animation: hero-bar 7s linear both;
}

@keyframes hero-bar {
  from { transform: scaleX(0); }
  to { transform: scaleX(1); }
}

.hero__scroll {
  position: absolute;
  right: 1.5rem;
  bottom: 3.5rem;
  z-index: 10;
  display: none;
  flex-direction: column;
  align-items: center;
  gap: 0.5rem;
  color: var(--color-cream);
  opacity: 0.7;
  animation: gg-float 2.4s ease-in-out infinite;
}

.hero__scroll span {
  writing-mode: vertical-rl;
}

@media (min-width: 768px) {
  .hero__scroll {
    display: flex;
  }
}

.about {
  position: relative;
  background: linear-gradient(160deg, var(--color-plum) 0%, var(--color-night) 70%);
}

.news-grid {
  display: grid;
  gap: 1.75rem;
}

@media (min-width: 768px) {
  .news-grid.n2 { grid-template-columns: 1.3fr 1fr; }
  .news-grid.n3 { grid-template-columns: 1.3fr 1fr; grid-template-rows: auto auto; }
  .news-grid.n3 .news-grid__lead { grid-row: span 2; }
}

.publisher-note {
  margin-top: 2rem;
  max-width: 40ch;
  padding: 1rem 1.1rem;
  background: color-mix(in srgb, var(--color-night) 70%, transparent);
  border-left: 4px solid #e6fe52;
}

.subscribe {
  position: relative;
  overflow: hidden;
  background: linear-gradient(120deg, var(--color-gold) 0%, #ffb347 55%, var(--color-orange) 100%);
  --accent: #b81f6f;
}

.subscribe__box {
  padding: clamp(1.25rem, 3vw, 2rem);
  background: var(--color-ink);
  border: 3px solid #07070e;
  box-shadow: 10px 10px 0 0 #b81f6f;
}
</style>
