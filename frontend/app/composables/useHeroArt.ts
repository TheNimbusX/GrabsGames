import type { HeroSlide } from '~/types/api'

/** Key arts prepared for the hero in light sizes (see tools/import_assets.py and frontend/public/media/hero). */
const HERO_ART: Record<string, HeroSlide> = {
  'olympus-we-have-a-problem': {
    src: '/media/hero/owhap.webp',
    medium: '/media/hero/owhap-1600.webp',
    portrait: '/media/hero/owhap-portrait.webp',
    width: 2464,
    height: 1412,
    pixel: true,
    position: '68% 40%',
  },
  'olympus-games': {
    src: '/media/hero/olympus-games.webp',
    medium: '/media/hero/olympus-games-1600.webp',
    portrait: '/media/hero/olympus-games-portrait.webp',
    width: 2560,
    height: 827,
    position: '55% 40%',
  },
}

export function heroArtFor(slug: string, fallback?: string | null): HeroSlide | null {
  return HERO_ART[slug] || (fallback ? { src: fallback } : null)
}
