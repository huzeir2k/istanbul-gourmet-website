<template>
  <div ref="root">
    <section class="shop-head">
      <div class="hero-copy">
        <h1>{{ words.onShelves }}</h1>
        <p>{{ words.few }} <a :href="shop.phone.href">{{ shop.phone.label }}</a> {{ words.check }}</p>
      </div>
    </section>

    <div v-if="departments.length > 1" class="departments" role="group" :aria-label="words.departments">
      <button type="button" :aria-pressed="chosen === null" @click="choose(null)">{{ words.all }}</button>
      <button v-for="d in departments" :key="d.id" type="button" :aria-pressed="chosen === d.id" @click="choose(d.id)">
        {{ categoryName(d) }}
      </button>
    </div>

    <div class="shop-body" :aria-busy="status === 'loading'">
      <div v-if="visible.length" class="goods">
        <ProductNiche v-for="p in visible" :key="p.id" :product="p" heading="h2" />
      </div>
      <p v-else class="shop-note" role="status">{{ waiting ? words.loading : words.unavailable }}</p>
    </div>

    <section class="rest cintamani">
      <div class="rest-card">
        <h2>{{ words.rest }}</h2>
        <a class="button button--red" :href="shop.mapUrl">{{ words.directions }}</a>
      </div>
    </section>
  </div>
</template>

<script setup>
import { computed, nextTick, onMounted, ref } from 'vue';
import ProductNiche from './ProductNiche.vue';
import { shop } from '../config/shop.js';
import { drift, gsap, riseOntoShelf, ScrollTrigger, useMotion } from '../composables/motion.js';
import { useLanguage } from '../composables/useLanguage.js';
import { useProducts } from '../composables/useProducts.js';

const root = ref(null);
const chosen = ref(null);
const { words, categoryName } = useLanguage();
const { products, status, load } = useProducts();

const waiting = computed(() => status.value === 'idle' || status.value === 'loading');
// Only departments that have something in them.
const departments = computed(() => [
  ...new Map(products.value.filter((p) => p.category).map((p) => [p.category.id, p.category])).values(),
]);
const visible = computed(() =>
  chosen.value === null ? products.value : products.value.filter((p) => p.category?.id === chosen.value),
);

const addMotion = useMotion(root, (all) => {
  gsap.from(all('.hero-copy > *'), { y: 40, duration: 0.9, stagger: 0.1, ease: 'power3.out', clearProps: 'transform' });
  all('.cintamani').forEach((cloth) => drift(cloth, { backgroundPositionY: '+=90' }));
});

async function choose(id) {
  if (id === chosen.value) return;
  chosen.value = id;
  await nextTick();
  ScrollTrigger.refresh();
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  gsap.fromTo(
    root.value.querySelectorAll('.good'),
    { yPercent: 75 },
    { yPercent: 0, duration: 0.7, stagger: 0.05, ease: 'back.out(1.5)', overwrite: true, clearProps: 'transform' },
  );
}

onMounted(async () => {
  await load();
  await nextTick();
  addMotion((all) => riseOntoShelf(all('.item'), 5));
});
</script>
