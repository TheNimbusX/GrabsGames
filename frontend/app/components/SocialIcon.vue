<script setup lang="ts">
const props = defineProps<{ platform: string }>()

const icons: Record<string, string> = {
  steam: 'simple-icons:steam',
  itch: 'simple-icons:itchdotio',
  discord: 'simple-icons:discord',
  youtube: 'simple-icons:youtube',
  tiktok: 'simple-icons:tiktok',
  instagram: 'simple-icons:instagram',
  x: 'simple-icons:x',
  reddit: 'simple-icons:reddit',
  telegram: 'simple-icons:telegram',
  bluesky: 'simple-icons:bluesky',
}
const name = computed(() => icons[props.platform] || 'lucide:link')
</script>

<template>
  <Icon :name="name" aria-hidden="true" />
</template>
