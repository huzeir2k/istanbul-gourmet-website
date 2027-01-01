<template>
  <div ref="root" class="site" @click="follow">
    <a class="skip" href="#content">{{ words.skip }}</a>
    <Header :page="page" />
    <div class="frieze" aria-hidden="true"></div>
    <main id="content" tabindex="-1">
      <ShopPage v-if="page === 'shop'" />
      <HomePage v-else />
    </main>
    <div class="frieze" aria-hidden="true"></div>
    <Footer />
  </div>
</template>

<script setup>
import { onMounted, ref, watchEffect } from 'vue';
import Header from './Header.vue';
import Footer from './Footer.vue';
import HomePage from './HomePage.vue';
import ShopPage from './ShopPage.vue';
import { drift, ScrollTrigger, useMotion } from '../composables/motion.js';
import { useLanguage } from '../composables/useLanguage.js';
import { useRoute } from '../composables/useRoute.js';

const root = ref(null);
const { words } = useLanguage();
const { page, follow, settle } = useRoute();

useMotion(root, (all) => {
  all('.frieze').forEach((frieze) => drift(frieze, { backgroundPositionX: '+=136' }));
});

onMounted(() => {
  if (window.location.hash) settle();
  document.fonts?.ready.then(() => ScrollTrigger.refresh());
});

watchEffect(() => {
  document.title =
    page.value === 'shop'
      ? `${words.value.onShelves} | Istanbul Gourmet Market`
      : 'Istanbul Gourmet Market | Windsor, Ontario';
});
</script>
