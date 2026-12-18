<script setup lang="ts">
const props = withDefaults(defineProps<{ source?: string, compact?: boolean }>(), { source: 'site' })
const { t, locale } = useI18n()
const localePath = useLocalePath()
const uid = useId()

const email = ref('')
const consent = ref(false)
const website = ref('') // honeypot
const state = ref<'idle' | 'sending' | 'done' | 'error'>('idle')
const errors = ref<{ email?: string, consent?: string }>({})
const message = ref('')

async function submit() {
  errors.value = {}
  if (!email.value.trim()) errors.value.email = t('contact.required')
  else if (!/^\S+@\S+\.\S+$/.test(email.value)) errors.value.email = t('contact.invalidEmail')
  if (!consent.value) errors.value.consent = t('subscribe.consentRequired')
  if (Object.keys(errors.value).length) return

  state.value = 'sending'
  const res = await postForm('/api/subscribe', { email: email.value, consent: consent.value, source: props.source, website: website.value }, locale.value)
  if (res.ok) {
    state.value = 'done'
    message.value = t('subscribe.success')
    return
  }
  state.value = 'error'
  if ('errors' in res && res.errors?.email) errors.value.email = t('contact.invalidEmail')
  message.value = 'rateLimited' in res && res.rateLimited ? t('contact.rateLimit') : t('subscribe.error')
}
</script>

<template>
  <div>
    <p v-if="state === 'done'" class="done" role="status">
      <Icon name="lucide:mail-check" class="size-6 shrink-0" aria-hidden="true" />
      {{ message }}
    </p>
    <form v-else novalidate class="flex flex-col gap-4" @submit.prevent="submit">
      <div class="flex flex-col gap-4 sm:flex-row sm:items-start">
        <div class="flex-1">
          <label :for="`${uid}-email`" class="field-label">{{ t('subscribe.email') }}</label>
          <input
            :id="`${uid}-email`"
            v-model="email"
            type="email"
            autocomplete="email"
            inputmode="email"
            :placeholder="t('subscribe.placeholder')"
            class="field"
            :aria-invalid="!!errors.email"
            :aria-describedby="errors.email ? `${uid}-email-err` : undefined"
          >
          <p v-if="errors.email" :id="`${uid}-email-err`" class="field-error">
            {{ errors.email }}
          </p>
        </div>
        <div class="sm:pt-[1.55rem]">
          <UiButton type="submit" variant="gold" :disabled="state === 'sending'" icon="lucide:send">
            {{ state === 'sending' ? t('subscribe.sending') : t('subscribe.button') }}
          </UiButton>
        </div>
      </div>

      <div class="hp" aria-hidden="true">
        <label :for="`${uid}-website`">Website</label>
        <input :id="`${uid}-website`" v-model="website" type="text" tabindex="-1" autocomplete="off">
      </div>

      <div>
        <label class="flex cursor-pointer items-start gap-3 text-sm text-cream/80">
          <input
            v-model="consent"
            type="checkbox"
            class="check"
            :aria-invalid="!!errors.consent"
            :aria-describedby="errors.consent ? `${uid}-consent-err` : undefined"
          >
          <span>
            {{ t('subscribe.consentStart') }}
            <NuxtLink :to="localePath('/privacy')" class="underline underline-offset-2 hover:text-[var(--accent-2)]">{{ t('subscribe.consentLink') }}</NuxtLink>.
          </span>
        </label>
        <p v-if="errors.consent" :id="`${uid}-consent-err`" class="field-error">
          {{ errors.consent }}
        </p>
      </div>

      <p v-if="state === 'error'" class="field-error" role="alert">
        {{ message }}
      </p>
    </form>
  </div>
</template>

<style scoped>
.hp {
  position: absolute;
  width: 1px;
  height: 1px;
  overflow: hidden;
  clip-path: inset(50%);
  white-space: nowrap;
}

.check {
  flex-shrink: 0;
  width: 1.25rem;
  height: 1.25rem;
  margin-top: 0.1rem;
  accent-color: var(--accent);
}

.done {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 1rem 1.25rem;
  font-weight: 600;
  color: #160a1a;
  background: var(--color-mint);
  border: 3px solid #07070e;
  box-shadow: 5px 5px 0 0 var(--accent);
}
</style>
