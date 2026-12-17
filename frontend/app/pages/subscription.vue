<script setup lang="ts">
const route = useRoute()
const { t } = useI18n()
const localePath = useLocalePath()

const status = computed(() => {
  const s = String(route.query.status || '')
  return (['confirmed', 'unsubscribed', 'invalid'].includes(s) ? s : 'invalid') as 'confirmed' | 'unsubscribed' | 'invalid'
})
const icon = computed(() => ({ confirmed: 'lucide:party-popper', unsubscribed: 'lucide:mail-x', invalid: 'lucide:link-2-off' })[status.value])

useSeoMeta({ title: () => t(`subscription.${status.value}.title`), robots: 'noindex, nofollow' })
</script>

<template>
  <section class="relative grid min-h-[80dvh] place-items-center overflow-hidden px-6 pb-16 pt-32">
    <div class="speed-lines absolute inset-0" style="--sx: 50%; --sy: 50%" aria-hidden="true" />
    <div class="panel relative max-w-lg p-8 text-center md:p-12">
      <Icon :name="icon" class="mx-auto size-14 text-[var(--accent-2)]" aria-hidden="true" />
      <h1 class="display-lg mt-6">
        {{ t(`subscription.${status}.title`) }}
      </h1>
      <p class="mt-4 text-lg text-cream/85">
        {{ t(`subscription.${status}.text`) }}
      </p>
      <div class="mt-8 flex justify-center">
        <UiButton :to="localePath('/')" icon="lucide:arrow-right">
          {{ t('subscription.home') }}
        </UiButton>
      </div>
    </div>
  </section>
</template>
