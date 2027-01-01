<template>
  <footer class="foot">
    <span>Istanbul Gourmet Market, 6640 Tecumseh Rd E, Windsor</span>
    <div role="group" :aria-label="words.language">
      <button
        v-for="l in languages"
        :key="l.id"
        type="button"
        :lang="l.id"
        :title="l.name"
        :aria-label="`${l.hello}, ${l.name}`"
        :aria-pressed="l.id === lang"
        @click="setLanguage(l.id)"
      >
        {{ l.hello }}
      </button>
    </div>
    <BuiltWith />
  </footer>
</template>

<script setup>
import BuiltWith from './BuiltWith.vue';
import { useLanguage } from '../composables/useLanguage.js';

const { lang, languages, words, setLanguage } = useLanguage();
</script>
