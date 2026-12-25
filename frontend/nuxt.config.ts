import tailwindcss from '@tailwindcss/vite'

const apiOrigin = (process.env.NUXT_API_ORIGIN || 'http://127.0.0.1:8000').replace(/\/$/, '')
const siteUrl = (process.env.NUXT_PUBLIC_SITE_URL || 'http://localhost:3000').replace(/\/$/, '')

export default defineNuxtConfig({
  compatibilityDate: '2026-12-01',
  devtools: { enabled: false },

  modules: ['@nuxtjs/i18n', '@nuxt/fonts', '@nuxt/icon', '@nuxtjs/sitemap', '@nuxtjs/robots'],

  css: ['~/assets/css/main.css'],
  vite: { plugins: [tailwindcss()] },

  app: {
    head: {
      htmlAttrs: { class: 'bg-ink' },
      meta: [
        { name: 'viewport', content: 'width=device-width, initial-scale=1, viewport-fit=cover' },
        { name: 'theme-color', content: '#0f101c' },
        { name: 'color-scheme', content: 'dark' },
      ],
      link: [
        { rel: 'icon', type: 'image/png', href: '/favicon.png' },
        { rel: 'apple-touch-icon', href: '/apple-touch-icon.png' },
      ],
    },
    // Page changes use the browser's View Transitions (see experimental.viewTransition), not a Vue fade.
    pageTransition: false,
    // 'always': also with reduced motion; the CSS then shortens it to a quick fade without movement.
    viewTransition: { enabled: 'always' },
  },

  runtimeConfig: {
    apiOrigin,
    public: { siteUrl },
  },

  site: { url: siteUrl, name: 'GrabsGames' },

  routeRules: {
    // Laravel answers the API and serves uploaded files; Nuxt proxies both so there is no CORS.
    // redirect: 'manual' hands Laravel's redirects (subscription confirm links) to the browser.
    '/api/**': { proxy: { to: `${apiOrigin}/api/**`, fetchOptions: { redirect: 'manual' } } },
    '/storage/**': { proxy: `${apiOrigin}/storage/**` },
    // English lives at the root; keep hand-typed /en links working.
    '/en': { redirect: { to: '/', statusCode: 301 } },
    '/en/**': { redirect: { to: '/**', statusCode: 301 } },
  },

  i18n: {
    baseUrl: siteUrl,
    defaultLocale: 'en',
    strategy: 'prefix_except_default',
    detectBrowserLanguage: { useCookie: true, cookieKey: 'gg_lang', redirectOn: 'root', alwaysRedirect: false },
    locales: [
      { code: 'en', language: 'en-US', name: 'English', file: 'en.json' },
      { code: 'ru', language: 'ru-RU', name: 'Русский', file: 'ru.json' },
      { code: 'es', language: 'es-ES', name: 'Español', file: 'es.json' },
    ],
  },

  // Only the weights the design uses: every extra weight is another file per alphabet.
  fonts: {
    defaults: {
      subsets: ['latin', 'latin-ext', 'cyrillic'],
    },
    families: [
      { name: 'Unbounded', provider: 'google', weights: [600, 700, 800, 900] },
      { name: 'Manrope', provider: 'google', weights: [400, 500, 600, 700] },
      { name: 'JetBrains Mono', provider: 'google', weights: [500, 600] },
    ],
  },

  icon: {
    // Keep the icon endpoint outside /api, which is proxied to Laravel.
    localApiEndpoint: '/_nuxt_icon',
    serverBundle: { collections: ['lucide', 'simple-icons'] },
  },

  sitemap: {
    sources: ['/__sitemap__/urls'],
    // Pages marked noindex.
    exclude: ['/subscription', '/ru/subscription', '/es/subscription', '/privacy', '/ru/privacy', '/es/privacy'],
  },

  // The browser snapshots the old page and blends it into the new one when it is ready: no blank frames,
  // no timers. Browsers without support just switch instantly.
  experimental: { viewTransition: true },

  typescript: { strict: true },
})
