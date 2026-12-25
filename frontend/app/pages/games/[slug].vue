<script setup lang="ts">
import type { GameFull } from '~/types/api'

const route = useRoute()
const { t, locale } = useI18n()
const localePath = useLocalePath()
const config = useRuntimeConfig()
const slug = computed(() => String(route.params.slug))

const { data: game, error } = await useApi<{ data: GameFull }>(() => `/api/games/${slug.value}`, { key: `game-${slug.value}` })
if (error.value || !game.value) {
  throw createError({ statusCode: 404, statusMessage: 'Game not found', fatal: true })
}

const g = computed(() => game.value!.data)
const { data: site } = await useSite()
const others = computed(() => (site.value?.games || []).filter(o => o.slug !== slug.value))
const isNight = computed(() => g.value.theme === 'night')
const art = computed(() => heroArtFor(g.value.slug, g.value.heroImage || g.value.cover))

const seoTitle = computed(() => g.value.seoTitle || g.value.title)
const seoDescription = computed(() => g.value.seoDescription || g.value.summary || g.value.tagline || '')

useSeoMeta({
  title: () => seoTitle.value,
  // The search title already uses up the room Google shows, so the studio name is left to the site name above it.
  titleTemplate: g.value.seoTitle ? null : undefined,
  description: () => seoDescription.value,
  ogTitle: () => seoTitle.value,
  ogDescription: () => seoDescription.value,
})
const shareImage = useShareImage(() => ({ slug: g.value.slug, fallback: g.value.cover, alt: g.value.title }))

useJsonLd(() => {
  const { siteUrl } = config.public
  const url = `${siteUrl}${localePath(`/games/${g.value.slug}`)}`
  const trailer = g.value.trailer
  return [
    {
      '@type': 'VideoGame',
      '@id': `${url}#game`,
      'name': g.value.title,
      'url': url,
      'description': g.value.summary || seoDescription.value,
      'image': [shareImage.value, ...g.value.screenshots.slice(0, 5).map(src => siteUrl + src)],
      'genre': g.value.genre || undefined,
      'gamePlatform': 'PC',
      'operatingSystem': 'Windows',
      'applicationCategory': 'Game',
      'inLanguage': ['en', 'ru', 'es'].includes(locale.value) ? locale.value : undefined,
      'author': { '@id': `${siteUrl}/#studio` },
      'publisher': g.value.publisher
        ? { '@type': 'Organization', 'name': g.value.publisher.name, 'url': g.value.publisher.url || undefined }
        : { '@id': `${siteUrl}/#studio` },
      'sameAs': [g.value.links.steam, g.value.links.itch].filter(Boolean),
      'trailer': trailer?.poster && trailer.uploadedAt
        ? {
            '@type': 'VideoObject',
            'name': `${g.value.title}: ${t('game.trailer')}`,
            'description': seoDescription.value,
            'thumbnailUrl': siteUrl + trailer.poster,
            'contentUrl': siteUrl + trailer.src,
            'uploadDate': trailer.uploadedAt,
          }
        : undefined,
    },
    ...(g.value.faq.length
      ? [{
          '@type': 'FAQPage',
          'mainEntity': g.value.faq.map(f => ({ '@type': 'Question', 'name': f.question, 'acceptedAnswer': { '@type': 'Answer', 'text': f.answer } })),
        }]
      : []),
    breadcrumbs([{ name: "Grab's Games", url: `${siteUrl}${localePath('/')}` }, { name: g.value.title, url }]),
    studioNode(siteUrl),
  ]
})
</script>

<template>
  <div :data-theme="g.theme" class="game-page">
    <!-- HERO -->
    <section class="ghero grain" aria-labelledby="game-title">
      <div v-if="art" class="absolute inset-0 overflow-hidden" aria-hidden="true">
        <picture>
          <source v-if="art.portrait" media="(orientation: portrait)" :srcset="art.portrait">
          <source v-if="art.medium" media="(max-width: 1600px)" :srcset="art.medium">
          <img
            :src="art.src"
            alt=""
            :width="art.width"
            :height="art.height"
            class="ghero__img calm size-full object-cover"
            :class="{ pixelated: art.pixel, 'has-portrait': !!art.portrait }"
            :style="{ objectPosition: art.position || '50% 50%' }"
            fetchpriority="high"
          >
        </picture>
      </div>
      <div class="ghero__shade" :class="{ 'is-light': !isNight }" aria-hidden="true" />
      <div class="speed-lines ghero__lines" style="--sx: 75%; --sy: 35%" aria-hidden="true" />

      <div class="container-gg relative z-10 flex min-h-[92dvh] flex-col justify-end pb-20 pt-32">
        <NuxtLink :to="localePath('/') + '#games'" class="intro intro--left label-caps mb-8 inline-flex items-center gap-2 self-start text-cream/80 hover:text-cream">
          <Icon name="lucide:arrow-left" aria-hidden="true" />
          {{ t('game.back') }}
        </NuxtLink>

        <h1 id="game-title" class="sr-only">
          {{ g.title }}
        </h1>
        <img v-if="g.logo" :src="g.logoLarge || g.logo" :alt="g.title" class="ghero__logo intro intro--slam" style="--d: 150ms" fetchpriority="high">

        <div class="intro mt-6 flex flex-wrap items-center gap-3" style="--d: 400ms">
          <span v-if="g.release" class="tag"><span>{{ t('games.release') }}: {{ g.release }}</span></span>
          <span v-if="g.genre" class="label-caps text-cream/85">{{ g.genre }}</span>
        </div>

        <div v-if="g.publisher" class="intro mt-5" style="--d: 500ms">
          <PublisherBadge :publisher="g.publisher" />
        </div>

        <p v-if="g.tagline" style="--d: 550ms" class="intro mt-5 max-w-[46ch] text-xl font-semibold text-cream md:text-2xl">
          {{ g.tagline }}
        </p>

        <div class="intro intro--pop mt-9 flex flex-wrap gap-5" style="--d: 700ms">
          <UiButton v-if="g.links.steam" :href="g.links.steam" size="lg" icon-left="simple-icons:steam">
            {{ t('games.wishlist') }}
          </UiButton>
          <UiButton v-else to="#follow" size="lg" icon-left="lucide:bell">
            {{ t('games.subscribe') }}
          </UiButton>
          <UiButton v-if="g.trailer" to="#trailer" variant="gold" size="lg" icon-left="lucide:play">
            {{ t('game.watchTrailer') }}
          </UiButton>
          <UiButton v-if="g.links.itch" :href="g.links.itch" variant="gold" size="lg" icon-left="simple-icons:itchdotio">
            {{ t('games.demo') }}
          </UiButton>
          <UiButton v-if="g.links.discord" :href="g.links.discord" variant="ghost" size="lg" icon-left="simple-icons:discord">
            {{ t('games.discord') }}
          </UiButton>
        </div>
        <p v-if="!g.links.steam" style="--d: 850ms" class="intro label-caps mt-5 inline-flex items-center gap-2 text-cream/85">
          <Icon name="simple-icons:steam" aria-hidden="true" />
          {{ t('games.steamSoon') }}
        </p>
      </div>
    </section>

    <!-- TRAILER -->
    <section v-if="g.trailer" id="trailer" class="section-gap pb-0" aria-labelledby="trailer-title">
      <div class="container-gg">
        <SectionHeading id="trailer-title" :kicker="g.title" :title="t('game.trailer')" />
        <div v-reveal.pop="1" class="mx-auto mt-12 max-w-5xl">
          <TrailerPlayer :src="g.trailer.src" :poster="g.trailer.poster" :title="g.title" />
        </div>
      </div>
    </section>

    <!-- ABOUT -->
    <section class="section-gap" aria-labelledby="about-game">
      <div class="container-gg grid items-center gap-12 md:grid-cols-[1fr_1.15fr] md:gap-16">
        <div>
          <SectionHeading id="about-game" index="01" :kicker="g.genre || ''" :title="t('game.about')" />
          <p v-if="g.summary" v-reveal="2" class="mt-8 text-lg leading-relaxed text-cream/90 md:text-xl">
            {{ g.summary }}
          </p>
          <p v-if="g.description" v-reveal="3" class="mt-5 leading-relaxed text-cream/75">
            {{ g.description }}
          </p>
        </div>
        <div v-if="g.heroVideo" v-reveal.wipe="1" class="media-frame aspect-video">
          <LoopVideo :src="g.heroVideo" :poster="g.coverMedium || g.cover" :label="g.title" />
        </div>
      </div>
    </section>

    <!-- ANIMATED SCENES -->
    <section v-if="g.scenes.length" class="section-gap pt-0" aria-labelledby="scenes-title">
      <div class="container-gg">
        <SectionHeading id="scenes-title" :kicker="t('game.scenesKicker')" :title="t('game.scenes')" />
        <div v-reveal.pop="1" class="mt-12">
          <SceneReel :scenes="g.scenes" :title="g.title" />
        </div>
      </div>
    </section>

    <!-- FEATURES (zig-zag) -->
    <section v-if="g.features.length" class="features cut-top section-gap" aria-labelledby="features-title">
      <div class="container-gg relative pt-10">
        <SectionHeading id="features-title" index="02" :kicker="g.title" :title="t('game.features')" />
        <ol class="mt-16 flex flex-col gap-20 md:gap-28">
          <li v-for="(f, i) in g.features" :key="i" class="feature" :class="{ 'is-flip': i % 2 === 1 }">
            <div v-reveal.wipe class="feature__media media-frame">
              <LoopVideo v-if="isVideo(f.media)" :src="f.media!" :label="f.title || ''" />
              <img v-else-if="f.media" :src="f.media" :alt="f.title || ''" loading="lazy" class="size-full object-cover">
            </div>
            <div class="feature__text">
              <span v-reveal.slam="2" class="feature__num" aria-hidden="true">{{ String(i + 1).padStart(2, '0') }}</span>
              <h3 v-reveal="{ delay: 3, variant: i % 2 ? 'left' : 'right' }" class="text-2xl font-black uppercase md:text-3xl">
                {{ f.title }}
              </h3>
              <p v-reveal="4" class="mt-4 max-w-[52ch] text-lg leading-relaxed text-cream/80">
                {{ f.text }}
              </p>
            </div>
          </li>
        </ol>
      </div>
    </section>

    <!-- HIGHLIGHTS: gods or disciplines -->
    <section v-if="g.highlights.length" class="section-gap" aria-labelledby="hl-title">
      <div class="container-gg">
        <SectionHeading id="hl-title" index="03" :kicker="g.title" :title="g.highlightsTitle || ''" />
        <ul class="hl-grid mt-14" :class="{ 'has-images': g.highlights.some(h => h.image) }">
          <li v-for="(h, i) in g.highlights" :key="i" v-reveal.pop="i % 4" class="hl shake-hover" :class="{ 'is-secret': h.secret }">
            <div v-if="h.image" class="hl__img">
              <img :src="h.image" :alt="h.secret ? '' : h.name || ''" loading="lazy" class="size-full object-cover">
              <span v-if="h.secret" class="hl__stamp" aria-hidden="true">{{ t('game.classified') }}</span>
            </div>
            <div class="hl__body">
              <span class="hl__index" aria-hidden="true">{{ String(i + 1).padStart(2, '0') }}</span>
              <p class="hl__name">
                {{ h.name }}
              </p>
              <p v-if="h.note" class="mt-1 text-sm text-cream/85">
                {{ h.note }}
              </p>
            </div>
          </li>
        </ul>
      </div>
    </section>

    <!-- LOOPS -->
    <section v-if="g.loops.length" class="section-gap pt-0" aria-labelledby="loops-title">
      <div class="container-gg">
        <SectionHeading id="loops-title" index="04" :title="t('game.loops')" />
        <div class="loops mt-12">
          <figure v-for="(l, i) in g.loops" :key="l.src" class="loop">
            <div v-reveal.wipe="i * 2" class="media-frame aspect-video">
              <LoopVideo :src="l.src" :poster="l.poster" :label="l.caption || g.title" />
            </div>
            <figcaption v-if="l.caption" class="label-caps mt-3 text-cream/75">
              {{ l.caption }}
            </figcaption>
          </figure>
        </div>
      </div>
    </section>

    <!-- GALLERY -->
    <section v-if="g.screenshots.length" class="section-gap pt-0" aria-labelledby="gallery-title">
      <div class="container-gg">
        <SectionHeading id="gallery-title" index="05" :title="t('game.gallery')" />
        <div class="mt-12">
          <ScreenshotGallery :images="g.screenshots" :thumbs="g.screenshotThumbs" :title="g.title" />
        </div>
      </div>
    </section>

    <!-- FACTS + PRESS KIT -->
    <section class="facts-wrap cut-diagonal section-gap" aria-labelledby="facts-title">
      <div class="container-gg grid gap-12 py-8 md:grid-cols-[1.2fr_1fr] md:gap-16">
        <div>
          <SectionHeading id="facts-title" index="06" :title="t('game.facts')" />
          <dl class="mt-10 divide-y divide-line-soft border-y border-line-soft">
            <div v-for="(f, i) in g.facts" :key="i" v-reveal.left="i" class="grid grid-cols-[minmax(8rem,0.7fr)_1fr] gap-4 py-4">
              <dt class="label-caps pt-0.5 text-muted">
                {{ f.label }}
              </dt>
              <dd class="font-semibold">
                {{ f.value }}
              </dd>
            </div>
          </dl>
        </div>
        <div v-if="g.presskit" v-reveal.pop="2" class="panel panel-gold self-start p-7 md:p-9">
          <Icon name="lucide:package-open" class="size-10 text-[var(--accent-2)]" aria-hidden="true" />
          <h3 class="mt-4 text-2xl font-black uppercase">
            {{ t('game.presskit') }}
          </h3>
          <p class="mt-3 text-cream/80">
            {{ t('game.presskitText') }}
          </p>
          <div class="mt-7">
            <UiButton :href="g.presskit" variant="gold" icon-left="lucide:download">
              {{ t('game.download') }}
            </UiButton>
          </div>
        </div>
      </div>
    </section>

    <!-- QUESTIONS -->
    <section v-if="g.faq.length" class="section-gap pb-0" aria-labelledby="faq-title">
      <div class="container-gg grid gap-10 md:grid-cols-[0.8fr_1.2fr] md:gap-16">
        <SectionHeading id="faq-title" index="07" :title="t('game.faq')" />
        <FaqList :items="g.faq" />
      </div>
    </section>

    <!-- FOLLOW -->
    <section id="follow" class="section-gap" aria-labelledby="follow-title">
      <div class="container-gg grid items-center gap-10 md:grid-cols-[1fr_1.1fr]">
        <div>
          <p class="label-caps mb-3 text-[var(--accent-2)]">
            {{ t('subscribe.kicker') }}
          </p>
          <h2 id="follow-title" class="display-lg">
            {{ t('game.follow') }}
          </h2>
          <p class="mt-4 max-w-[42ch] text-lg text-cream/80">
            {{ t('subscribe.text') }}
          </p>
        </div>
        <div class="panel p-6 md:p-8">
          <SubscribeForm :source="g.slug" />
        </div>
      </div>
    </section>

    <!-- OTHER GAMES -->
    <section v-if="others.length" class="section-gap pt-0" aria-labelledby="other-title">
      <div class="container-gg">
        <SectionHeading id="other-title" :title="t('game.other')" />
        <div class="mt-12 grid gap-10 md:grid-cols-12">
          <div v-for="o in others" :key="o.slug" class="md:col-span-7">
            <GameCard :game="o" />
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<style scoped>
.game-page {
  background: var(--page);
}

.ghero {
  position: relative;
  overflow: hidden;
  isolation: isolate;
}

@media (orientation: portrait) {
  .ghero__img.has-portrait {
    object-position: 50% 40% !important;
  }
}

.ghero__img {
  animation: kenburns 24s ease-in-out infinite alternate;
}

@keyframes kenburns {
  from { transform: scale(1.02); }
  to { transform: scale(1.1) translate3d(-1.5%, -1%, 0); }
}

.ghero__shade {
  position: absolute;
  inset: 0;
  z-index: 1;
  background:
    linear-gradient(90deg, rgba(15, 16, 28, 0.8) 0%, rgba(15, 16, 28, 0.35) 45%, rgba(15, 16, 28, 0) 75%),
    linear-gradient(180deg, rgba(15, 16, 28, 0.25) 0%, rgba(15, 16, 28, 0) 30%, var(--page) 100%);
}

.ghero__shade.is-light {
  background:
    linear-gradient(90deg, rgba(28, 16, 32, 0.85) 0%, rgba(28, 16, 32, 0.45) 45%, rgba(28, 16, 32, 0) 75%),
    linear-gradient(180deg, rgba(28, 16, 32, 0.3) 0%, rgba(28, 16, 32, 0) 30%, var(--page) 100%);
}

.ghero__lines {
  position: absolute;
  inset: 0;
  z-index: 1;
  opacity: 0.45;
}

.ghero__logo {
  width: min(92%, 38rem);
  height: auto;
  filter: drop-shadow(0 8px 0 rgba(7, 7, 14, 0.55)) drop-shadow(0 0 40px color-mix(in srgb, var(--accent) 35%, transparent));
}

.media-frame {
  overflow: hidden;
  border: 3px solid #07070e;
  box-shadow: 8px 8px 0 0 var(--accent);
  background: var(--surface);
}

.features {
  position: relative;
  background: linear-gradient(170deg, var(--surface-2) 0%, var(--surface) 60%, var(--page) 100%);
}

.feature {
  display: grid;
  align-items: center;
  gap: 2rem;
}

@media (min-width: 768px) {
  .feature {
    grid-template-columns: 1.25fr 1fr;
    gap: 4rem;
  }

  .feature.is-flip {
    grid-template-columns: 1fr 1.25fr;
  }

  .feature.is-flip .feature__media {
    order: 2;
  }
}

.feature__media {
  aspect-ratio: 16 / 9;
  transform: rotate(-0.8deg);
}

.feature.is-flip .feature__media {
  transform: rotate(0.8deg);
  box-shadow: 8px 8px 0 0 var(--accent-2);
}

.feature__num {
  display: block;
  margin-bottom: 0.5rem;
  font-family: var(--font-display);
  font-weight: 900;
  font-size: 3.2rem;
  line-height: 1;
  color: transparent;
  -webkit-text-stroke: 2px var(--accent);
}

.hl-grid {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 1rem;
}

@media (min-width: 768px) {
  .hl-grid {
    grid-template-columns: repeat(4, minmax(0, 1fr));
  }

  .hl-grid.has-images > :nth-child(6n + 1) {
    grid-column: span 2;
    grid-row: span 2;
  }
}

.hl {
  position: relative;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  background: var(--surface);
  border: 3px solid #07070e;
  box-shadow: 5px 5px 0 0 color-mix(in srgb, var(--accent) 80%, transparent);
  transition: box-shadow 200ms;
}

.hl:hover {
  box-shadow: 5px 5px 0 0 var(--accent-2);
}

.hl__img {
  flex: 1;
  min-height: 8rem;
  overflow: hidden;
  border-bottom: 3px solid #07070e;
}

.hl__img img {
  transition: transform 500ms var(--ease-out-strong);
}

.hl:hover .hl__img img {
  transform: scale(1.06);
}

.hl__img {
  position: relative;
}

/* Classified discipline: pixelated picture under a rubber stamp. */
.hl__stamp {
  position: absolute;
  top: 50%;
  left: 50%;
  padding: 0.35rem 0.9rem;
  font-family: var(--font-display);
  font-weight: 900;
  font-size: clamp(0.9rem, 1.6vw, 1.25rem);
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #ff4d5e;
  border: 3px solid #ff4d5e;
  background: rgba(15, 16, 28, 0.55);
  transform: translate(-50%, -50%) rotate(-12deg);
  box-shadow: 0 0 0 2px rgba(15, 16, 28, 0.55);
  white-space: nowrap;
}

.hl.is-secret .hl__name {
  letter-spacing: 0.04em;
}

.hl.is-secret .hl__body p:last-child {
  font-style: italic;
}

.hl__body {
  position: relative;
  padding: 1rem 1.1rem 1.1rem;
}

.hl__index {
  font-family: var(--font-mono);
  font-size: 0.72rem;
  color: var(--accent-2);
}

.hl__name {
  font-family: var(--font-display);
  font-weight: 800;
  font-size: 1.02rem;
  line-height: 1.2;
  text-transform: uppercase;
}

.loops {
  display: grid;
  gap: 1.75rem;
}

@media (min-width: 768px) {
  .loops {
    grid-template-columns: 1.4fr 1fr;
  }

  .loops > :first-child {
    grid-row: span 2;
  }
}

.facts-wrap {
  position: relative;
  background: var(--surface-2);
}
</style>
