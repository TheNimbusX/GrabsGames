<script setup lang="ts">
defineProps<{ items: { question: string, answer: string }[] }>()
</script>

<template>
  <div class="faq">
    <details v-for="(f, i) in items" :key="f.question" v-reveal="i" class="faq__item" :open="i === 0">
      <summary class="faq__q">
        <h3>{{ f.question }}</h3>
        <Icon name="lucide:plus" class="faq__icon" aria-hidden="true" />
      </summary>
      <p class="faq__a">
        {{ f.answer }}
      </p>
    </details>
  </div>
</template>

<style scoped>
.faq {
  display: grid;
  gap: 1rem;
}

.faq__item {
  background: var(--surface);
  border: 3px solid #07070e;
  box-shadow: 5px 5px 0 0 color-mix(in srgb, var(--accent) 70%, transparent);
}

.faq__item[open] {
  box-shadow: 5px 5px 0 0 var(--accent-2);
}

.faq__q {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1.25rem;
  padding: 1.1rem 1.25rem;
  cursor: pointer;
  list-style: none;
}

.faq__q::-webkit-details-marker {
  display: none;
}

.faq__q h3 {
  font-size: 1.1rem;
  font-weight: 700;
  line-height: 1.35;
}

.faq__q:focus-visible {
  outline: 3px solid var(--accent-2);
  outline-offset: 2px;
}

.faq__icon {
  flex: none;
  width: 1.4rem;
  height: 1.4rem;
  color: var(--accent-2);
  transition: transform 200ms var(--ease-spring);
}

.faq__item[open] .faq__icon {
  transform: rotate(45deg);
}

.faq__a {
  max-width: 68ch;
  padding: 0 1.25rem 1.25rem;
  line-height: 1.65;
  color: color-mix(in srgb, var(--color-cream) 85%, transparent);
}
</style>
