<script setup lang="ts">
const { t, locale } = useI18n()
const uid = useId()

const topics = ['business', 'press', 'players', 'other'] as const
type Topic = typeof topics[number]

const form = reactive({ name: '', email: '', topic: 'business' as Topic, message: '', website: '' })
const errors = ref<Partial<Record<'name' | 'email' | 'message', string>>>({})
const state = ref<'idle' | 'sending' | 'done' | 'error'>('idle')
const notice = ref('')

function validate() {
  const e: typeof errors.value = {}
  if (!form.name.trim()) e.name = t('contact.required')
  if (!form.email.trim()) e.email = t('contact.required')
  else if (!/^\S+@\S+\.\S+$/.test(form.email)) e.email = t('contact.invalidEmail')
  if (!form.message.trim()) e.message = t('contact.required')
  else if (form.message.trim().length < 10) e.message = t('contact.tooShort')
  errors.value = e
  return !Object.keys(e).length
}

async function submit() {
  if (!validate()) return
  state.value = 'sending'
  const res = await postForm('/api/contact', { ...form }, locale.value)
  if (res.ok) {
    state.value = 'done'
    notice.value = t('contact.success')
    return
  }
  state.value = 'error'
  if ('errors' in res && res.errors) {
    if (res.errors.email) errors.value.email = t('contact.invalidEmail')
    if (res.errors.message) errors.value.message = t('contact.tooShort')
    if (res.errors.name) errors.value.name = t('contact.required')
  }
  notice.value = 'rateLimited' in res && res.rateLimited ? t('contact.rateLimit') : t('contact.error')
}
</script>

<template>
  <div class="panel p-6 md:p-8">
    <div v-if="state === 'done'" class="flex flex-col items-start gap-4" role="status">
      <Icon name="lucide:check-check" class="size-10 text-mint" aria-hidden="true" />
      <p class="text-lg font-semibold">
        {{ notice }}
      </p>
    </div>

    <form v-else novalidate class="grid gap-5" @submit.prevent="submit">
      <fieldset>
        <legend class="field-label">
          {{ t('contact.topic') }}
        </legend>
        <div class="grid grid-cols-2 gap-2 sm:flex sm:flex-wrap">
          <label v-for="tp in topics" :key="tp" class="chip" :class="{ 'is-on': form.topic === tp }">
            <input v-model="form.topic" type="radio" name="topic" :value="tp" class="sr-only">
            <span>{{ t(`contact.topics.${tp}`) }}</span>
          </label>
        </div>
      </fieldset>

      <div class="grid gap-5 sm:grid-cols-2">
        <div>
          <label :for="`${uid}-name`" class="field-label">{{ t('contact.name') }}</label>
          <input
            :id="`${uid}-name`"
            v-model="form.name"
            type="text"
            autocomplete="name"
            maxlength="120"
            class="field"
            :aria-invalid="!!errors.name"
            :aria-describedby="errors.name ? `${uid}-name-err` : undefined"
          >
          <p v-if="errors.name" :id="`${uid}-name-err`" class="field-error">
            {{ errors.name }}
          </p>
        </div>
        <div>
          <label :for="`${uid}-email`" class="field-label">{{ t('contact.email') }}</label>
          <input
            :id="`${uid}-email`"
            v-model="form.email"
            type="email"
            autocomplete="email"
            inputmode="email"
            maxlength="190"
            class="field"
            :aria-invalid="!!errors.email"
            :aria-describedby="errors.email ? `${uid}-email-err` : undefined"
          >
          <p v-if="errors.email" :id="`${uid}-email-err`" class="field-error">
            {{ errors.email }}
          </p>
        </div>
      </div>

      <div>
        <label :for="`${uid}-message`" class="field-label">{{ t('contact.message') }}</label>
        <textarea
          :id="`${uid}-message`"
          v-model="form.message"
          rows="6"
          maxlength="5000"
          :placeholder="t('contact.messagePlaceholder')"
          class="field resize-y"
          :aria-invalid="!!errors.message"
          :aria-describedby="errors.message ? `${uid}-message-err` : undefined"
        />
        <p v-if="errors.message" :id="`${uid}-message-err`" class="field-error">
          {{ errors.message }}
        </p>
      </div>

      <div class="hp" aria-hidden="true">
        <label :for="`${uid}-website`">Website</label>
        <input :id="`${uid}-website`" v-model="form.website" type="text" tabindex="-1" autocomplete="off">
      </div>

      <div class="flex flex-wrap items-center gap-4">
        <UiButton type="submit" size="lg" :disabled="state === 'sending'" icon="lucide:send">
          {{ state === 'sending' ? t('contact.sending') : t('contact.send') }}
        </UiButton>
        <p v-if="state === 'error'" class="field-error !mt-0" role="alert">
          {{ notice }}
        </p>
      </div>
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

.chip {
  cursor: pointer;
  text-align: center;
  padding: 0.5rem 1rem;
  font-family: var(--font-mono);
  font-size: 0.78rem;
  font-weight: 600;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: var(--color-cream);
  border: 1.5px solid var(--color-line);
  transform: skewX(-10deg);
  transition: background-color 200ms, border-color 200ms, color 200ms;
}

.chip > span {
  display: inline-block;
  transform: skewX(10deg);
}

.chip:hover {
  border-color: var(--accent-2);
}

.chip:has(input:focus-visible) {
  outline: 2px solid var(--color-blue);
  outline-offset: 2px;
}

.chip.is-on {
  color: #160a1a;
  background: var(--accent-2);
  border-color: var(--accent-2);
}
</style>
