<script setup lang="ts">
import type { NuxtError } from '#app'

const props = defineProps<{ error: NuxtError }>()
const { t } = useI18n()
const localePath = useLocalePath()
const notFound = computed(() => props.error.statusCode === 404)

useSeoMeta({ title: () => (notFound.value ? t('error.notFoundTitle') : t('error.genericTitle')), robots: 'noindex' })

const home = () => clearError({ redirect: localePath('/') })
</script>

<template>
  <NuxtLayout>
    <section class="relative grid min-h-[90dvh] place-items-center overflow-hidden px-6 pb-16 pt-32">
      <div class="speed-lines absolute inset-0" style="--sx: 50%; --sy: 45%" aria-hidden="true" />
      <div class="relative text-center">
        <p class="code outline-text" aria-hidden="true">
          {{ error.statusCode }}
        </p>
        <h1 class="display-lg -mt-6">
          {{ notFound ? t('error.notFoundTitle') : t('error.genericTitle') }}
        </h1>
        <p class="mx-auto mt-5 max-w-[40ch] text-lg text-cream/80">
          {{ notFound ? t('error.notFoundText') : t('error.genericText') }}
        </p>
        <div class="mt-9 flex justify-center">
          <UiButton icon="lucide:arrow-right" @click="home">
            {{ t('error.home') }}
          </UiButton>
        </div>
      </div>
    </section>
  </NuxtLayout>
</template>

<style scoped>
.code {
  font-family: var(--font-display);
  font-weight: 900;
  font-size: clamp(7rem, 24vw, 16rem);
  line-height: 1;
  -webkit-text-stroke: 3px var(--accent);
}
</style>
