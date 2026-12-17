<script setup lang="ts">
/** Slanted "battle" button with a hard offset shadow. Renders a NuxtLink, an <a> or a <button>. */
const props = withDefaults(defineProps<{
  to?: string
  href?: string
  variant?: 'primary' | 'gold' | 'ghost'
  icon?: string
  iconLeft?: string
  type?: 'button' | 'submit'
  disabled?: boolean
  size?: 'md' | 'lg'
}>(), { variant: 'primary', type: 'button', size: 'md' })

const tag = computed(() => (props.to ? resolveComponent('NuxtLink') : props.href ? 'a' : 'button'))
const attrs = computed(() => {
  if (props.to) return { to: props.to }
  if (props.href) return { href: props.href, target: '_blank', rel: 'noopener' }
  return { type: props.type, disabled: props.disabled }
})
</script>

<template>
  <component
    :is="tag"
    v-bind="attrs"
    class="gg-btn"
    :class="[`gg-btn--${variant}`, `gg-btn--${size}`, { 'is-disabled': disabled }]"
    :aria-disabled="disabled || undefined"
  >
    <span class="gg-btn__inner">
      <Icon v-if="iconLeft" :name="iconLeft" class="size-[1.15em] shrink-0" aria-hidden="true" />
      <span><slot /></span>
      <Icon v-if="icon" :name="icon" class="gg-btn__arrow size-[1.15em] shrink-0" aria-hidden="true" />
    </span>
  </component>
</template>

<style scoped>
.gg-btn {
  --b-bg: var(--accent);
  --b-fg: var(--on-accent);
  --b-shadow: var(--accent-2);
  position: relative;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 3rem;
  padding: 0.75rem 1.4rem;
  font-family: var(--font-display);
  font-weight: 700;
  font-size: 0.86rem;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  color: var(--b-fg);
  background: var(--b-bg);
  border: 3px solid #07070e;
  box-shadow: 5px 5px 0 0 var(--b-shadow);
  transform: skewX(-8deg);
  transition: transform 200ms var(--ease-spring), box-shadow 200ms var(--ease-spring), background-color 200ms, filter 200ms;
  cursor: pointer;
  user-select: none;
  white-space: nowrap;
}

.gg-btn--lg {
  min-height: 3.5rem;
  padding: 0.95rem 1.8rem;
  font-size: 0.95rem;
}

.gg-btn__inner {
  display: inline-flex;
  align-items: center;
  gap: 0.6rem;
  transform: skewX(8deg);
}

.gg-btn:hover {
  filter: brightness(0.92);
  transform: skewX(-8deg) translate3d(-2px, -2px, 0);
  box-shadow: 7px 7px 0 0 var(--b-shadow);
}

.gg-btn:hover .gg-btn__arrow {
  transform: translateX(3px);
}

.gg-btn__arrow {
  transition: transform 200ms var(--ease-spring);
}

.gg-btn:active {
  transform: skewX(-8deg) translate3d(2px, 2px, 0);
  box-shadow: 2px 2px 0 0 var(--b-shadow);
}

.gg-btn--gold {
  --b-bg: var(--accent-2);
  --b-fg: #160a1a;
  --b-shadow: var(--accent);
}

.gg-btn--ghost {
  --b-bg: color-mix(in srgb, var(--color-ink) 55%, transparent);
  --b-fg: var(--color-cream);
  --b-shadow: color-mix(in srgb, var(--color-cream) 22%, transparent);
  border-color: color-mix(in srgb, var(--color-cream) 70%, transparent);
  border-width: 1.5px;
  backdrop-filter: blur(6px);
}

.gg-btn--ghost:hover {
  filter: none;
  background: color-mix(in srgb, var(--color-cream) 10%, transparent);
}

/* Phones: full-width buttons, text may wrap; the width leaves room for the slant and the shadow. */
@media (max-width: 639px) {
  .gg-btn {
    width: calc(100% - 10px);
    white-space: normal;
    text-align: center;
  }
}

.is-disabled {
  opacity: 0.55;
  pointer-events: none;
  box-shadow: none;
}
</style>
