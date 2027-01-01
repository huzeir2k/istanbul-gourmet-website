<template>
  <header class="top">
    <a class="logo" href="/">
      <img class="by-day" :src="logo" alt="Istanbul Gourmet Market" width="226" height="60" />
      <img class="by-night" :src="logoNight" alt="" width="226" height="60" />
    </a>
    <nav :aria-label="words.main">
      <a href="/shop" :aria-current="page === 'shop' ? 'page' : undefined">{{ words.shelves }}</a>
      <a href="/#story">{{ words.story }}</a>
      <a href="/#visit">{{ words.visit }}</a>
      <a :href="shop.phone.href">{{ shop.phone.label }}</a>
    </nav>
    <ThemeSwitch />
  </header>
</template>

<script setup>
import ThemeSwitch from './ThemeSwitch.vue';
import logo from '../../images/site/logo.png';
import logoNight from '../../images/site/night/logo.png';
import { shop } from '../config/shop.js';
import { useLanguage } from '../composables/useLanguage.js';

defineProps({ page: { type: String, required: true } });
const { words } = useLanguage();
</script>
