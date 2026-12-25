export interface Loop {
  src: string
  poster: string | null
  caption: string | null
}

export interface Scene {
  src: string
  srcSmall: string | null
  poster: string | null
  posterSmall: string | null
  thumb: string | null
  caption: string | null
}

export interface Publisher {
  name: string
  url: string | null
  logo: string | null
}

export interface GameBrief {
  slug: string
  title: string
  theme: 'night' | 'games'
  tagline: string | null
  summary: string | null
  genre: string | null
  release: string | null
  platforms: string | null
  publisher: Publisher | null
  links: { steam?: string, itch?: string, discord?: string }
  logo: string | null
  logoSmall: string | null
  logoMedium: string | null
  cover: string | null
  coverMedium: string | null
  heroImage: string | null
  heroVideo: string | null
  trailer: { src: string, poster: string | null, uploadedAt: string | null } | null
  loops: Loop[]
  scenes: Scene[]
}

export interface GameFull extends GameBrief {
  description: string | null
  logoLarge: string | null
  screenshots: string[]
  screenshotThumbs: string[]
  features: { title: string | null, text: string | null, media: string | null }[]
  highlightsTitle: string | null
  highlights: { name: string | null, note: string | null, image: string | null, secret?: boolean }[]
  facts: { label: string | null, value: string | null }[]
  presskit: string | null
  seoTitle: string | null
  seoDescription: string | null
  faq: { question: string, answer: string }[]
  updatedAt: string | null
}

export interface SocialLink {
  platform: string
  label: string
  url: string
}

export interface SiteData {
  locale: string
  hero: { title: string | null, text: string | null }
  founder: {
    name: string | null
    role: string | null
    bio: string | null
    photo: string | null
    facts: { value: string | null, label: string | null }[]
  }
  ticker: string[]
  socials: SocialLink[]
  verification: { google?: string, yandex?: string, bing?: string } | null
  games: GameBrief[]
}

export interface PostBrief {
  slug: string
  title: string
  excerpt: string | null
  cover: string | null
  publishedAt: string | null
  updatedAt: string | null
  game: { slug: string, title: string } | null
}

export interface PostFull extends PostBrief {
  coverFull: string | null
  body: string | null
}

export interface Paginated<T> {
  data: T[]
  meta: { current_page: number, last_page: number, total: number }
}

export interface HeroSlide {
  src: string
  /** Smaller copy for screens up to 1600 px wide. */
  medium?: string
  /** Tall crop for phones held upright: the hero only shows a narrow slice there. */
  portrait?: string
  width?: number
  height?: number
  pixel?: boolean
  position?: string
}
