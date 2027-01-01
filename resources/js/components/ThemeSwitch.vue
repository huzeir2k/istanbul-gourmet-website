<template>
  <!-- A sun by day, the crescent and star after dark -->
  <button class="sky" type="button" role="switch" :aria-checked="dark" :aria-label="words.dark" :title="words.dark" @click="toggleTheme">
    <svg viewBox="0 0 76 40" width="76" height="40" aria-hidden="true">
      <rect class="sky-track" width="76" height="40" rx="20" />
      <g class="sky-sun">
        <circle cx="20" cy="20" r="6.6" />
        <path v-for="n in 8" :key="n" d="M20 6.5 V9.5" :transform="`rotate(${n * 45} 20 20)`" />
      </g>
      <g class="sky-crescent">
        <path d="M55.14 13.58 A12.00 12.00 0 1 0 55.14 26.42 A9.60 9.60 0 1 1 55.14 13.58Z" />
        <path d="M54.40 20.00 L58.54 18.65 L58.54 14.29 L61.11 17.82 L65.25 16.47 L62.69 20.00 L65.25 23.53 L61.11 22.18 L58.54 25.71 L58.54 21.35Z" />
      </g>
      <rect class="sky-rim" x="1" y="1" width="74" height="38" rx="19" />
    </svg>
  </button>
</template>

<script setup>
import { useLanguage } from '../composables/useLanguage.js';
import { useTheme } from '../composables/useTheme.js';

const { words } = useLanguage();
const { dark, toggleTheme } = useTheme();
</script>
