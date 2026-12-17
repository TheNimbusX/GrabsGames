// v-reveal: play an entrance when the element scrolls into view.
//   v-reveal            rise and fade (default)
//   v-reveal.slam       manga impact: drops in big and lands with a bounce
//   v-reveal.left/right slide in from a side with a slant
//   v-reveal.pop        pops in with a small spin
//   v-reveal.wipe       diagonal panel wipe (images, videos)
// The value staggers the start in 100 ms steps: v-reveal.pop="3".
// An object value picks the variant at runtime: v-reveal="{ delay: 3, variant: flip ? 'left' : 'right' }".
const VARIANTS = ['slam', 'left', 'right', 'pop', 'wipe'] as const

type RevealValue = number | { delay?: number, variant?: string } | undefined

function classesFor(binding: { modifiers: Partial<Record<string, boolean>>, value: RevealValue }) {
  const picked = typeof binding.value === 'object' ? binding.value.variant : undefined
  const variant = VARIANTS.find(v => binding.modifiers[v] || picked === v)
  return variant ? ['reveal', `reveal--${variant}`] : ['reveal']
}

export default defineNuxtPlugin((nuxtApp) => {
  let observer: IntersectionObserver | null = null

  const getObserver = () => {
    if (observer || typeof IntersectionObserver === 'undefined') return observer
    observer = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible')
          observer?.unobserve(entry.target)
        }
      }
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 })
    return observer
  }

  nuxtApp.vueApp.directive<HTMLElement, RevealValue>('reveal', {
    // The server renders elements hidden; the client adds the same classes on mount, so the mismatch is expected.
    getSSRProps: binding => ({ 'class': classesFor(binding).join(' '), 'data-allow-mismatch': 'class' }),
    mounted(el, binding) {
      el.classList.add(...classesFor(binding))
      const delay = typeof binding.value === 'object' ? binding.value.delay : binding.value
      if (delay) el.style.setProperty('--reveal-delay', `${delay * 100}ms`)
      const io = getObserver()
      if (io) io.observe(el)
      else el.classList.add('is-visible')
    },
    unmounted(el) {
      observer?.unobserve(el)
    },
  })
})
