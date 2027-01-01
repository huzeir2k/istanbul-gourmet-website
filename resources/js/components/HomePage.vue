<template>
  <div ref="root">
    <section class="hero">
      <div class="hero-inner">
        <div class="hero-copy">
          <h1>{{ words.hero }}</h1>
          <p>{{ words.intro }}</p>
          <div class="actions">
            <a class="button button--red" :href="shop.mapUrl">{{ words.directions }}</a>
            <a class="button" :href="shop.phone.href">{{ words.call }}</a>
          </div>
        </div>
        <BazaarScene />
      </div>
    </section>

    <section class="halves" :aria-label="words.origins">
      <div class="half tulip">
        <div class="plaque">
          <h2>{{ words.turkish }}</h2>
          <p>{{ words.turkishText }}</p>
        </div>
      </div>
      <div class="half kilim">
        <div class="plaque">
          <h2>{{ words.balkan }}</h2>
          <p>{{ words.balkanText }}</p>
        </div>
      </div>
    </section>

    <section v-if="featured.length" class="shelf">
      <div class="shelf-head">
        <h2>{{ words.onShelves }}</h2>
        <a href="/shop">{{ words.seeAll }}</a>
      </div>
      <div class="goods goods--few">
        <ProductNiche v-for="p in featured" :key="p.id" :product="p" />
      </div>
    </section>

    <section class="ask">
      <div class="ask-copy">
        <h2 class="rise">{{ words.looking }}</h2>
        <p>{{ words.lookingText }}</p>
        <a class="button button--on-red" :href="shop.phone.href">{{ shop.phone.label }}</a>
      </div>
      <div class="ask-cloth cintamani" aria-hidden="true"></div>
    </section>

    <section id="story" class="story">
      <div class="window night">
        <img v-if="shop.ownerPhoto" :src="shop.ownerPhoto" :alt="shop.ownerName ?? ''" />
        <div v-else class="window-tiles tulip" aria-hidden="true"></div>
      </div>
      <div class="story-copy">
        <h2 class="rise">{{ words.since }}</h2>
        <p>{{ shop.ownerName ? words.openedBy.replace('{name}', shop.ownerName) : words.opened }}</p>
        <p>{{ words.community }}</p>
      </div>
    </section>

    <section id="visit" class="visit night">
      <div class="visit-card">
        <h2>6640 Tecumseh&nbsp;Rd&nbsp;E, Unit&nbsp;140</h2>
        <p>Windsor, Ontario N8T 1E6</p>
        <p>{{ shop.hours ? words.hours.replace('{hours}', shop.hours[lang] ?? shop.hours.en) : words.hoursCall }}</p>
        <div class="actions">
          <a class="button button--red" :href="shop.mapUrl">{{ words.directions }}</a>
          <a class="button" :href="`mailto:${shop.email}`">{{ words.email }}</a>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { computed, nextTick, onMounted, ref } from 'vue';
import BazaarScene from './BazaarScene.vue';
import ProductNiche from './ProductNiche.vue';
import { shop } from '../config/shop.js';
import { pickFeatured } from '../config/products.js';
import { drift, gsap, onceSeen, riseOntoShelf, ScrollTrigger, useMotion } from '../composables/motion.js';
import { useLanguage } from '../composables/useLanguage.js';
import { useProducts } from '../composables/useProducts.js';

const root = ref(null);
const { lang, words } = useLanguage();
const { products, load } = useProducts();
const featured = computed(() => pickFeatured(products.value));

const settle = { duration: 1.3, ease: 'power3.out', clearProps: 'transform' };

const addMotion = useMotion(root, (all) => {
  // The passage opens arch by arch, the lamps settle and the ferry comes in.
  gsap
    .timeline()
    .from(all('.vault'), { scale: 0.55, stagger: 0.13, ...settle }, 0)
    .from(all('.hang'), { scale: 0.55, ...settle }, 0)
    .from(all('.hero-copy > *'), { ...settle, y: 46, duration: 1, stagger: 0.1 }, 0.05)
    .from(all('.lamp'), { rotation: (i) => [13, -11, 8][i], duration: 4.2, ease: 'elastic.out(1.1, 0.22)', stagger: 0.1 }, 0.5)
    .from(all('.ferry'), { xPercent: -36, duration: 7, ease: 'power1.out' }, 0.7);

  // Scrolling walks you into it: the far arches grow faster than the near ones.
  const growth = [1, 1.03, 1.07, 1.12, 1.16];
  all('.depth').forEach((layer) => {
    gsap.to(layer, {
      scale: growth[Number(layer.dataset.depth)],
      ease: 'none',
      scrollTrigger: { trigger: layer.parentElement, start: 'top top', end: 'bottom top', scrub: 0.6 },
    });
  });

  // The tile wall unrolls; the kilim appears row by row, as if woven.
  all('.half').forEach((half) => {
    const woven = half.classList.contains('kilim');
    gsap.fromTo(
      half,
      { clipPath: 'inset(0% 0 70% 0)' },
      { clipPath: 'inset(0% 0 0% 0)', duration: woven ? 1.7 : 1.3, ease: woven ? 'steps(14)' : 'power3.inOut', clearProps: 'clipPath', scrollTrigger: onceSeen(half) },
    );
    gsap.from(half.querySelector('.plaque'), { ...settle, yPercent: 55, duration: 1.2, delay: 0.25, scrollTrigger: onceSeen(half) });
  });

  all('.rise').forEach((title) => gsap.from(title, { ...settle, y: 44, duration: 1, scrollTrigger: onceSeen(title, 'top 90%') }));
  all('.window').forEach((arch) => gsap.from(arch, { ...settle, scale: 0.93, transformOrigin: '50% 100%', scrollTrigger: onceSeen(arch, 'top 75%') }));
  all('.cintamani').forEach((cloth) => drift(cloth, { backgroundPositionY: '+=90' }));
  all('.visit').forEach((wall) => drift(wall, { backgroundPositionY: '-=80' }));
});

onMounted(async () => {
  await load();
  await nextTick();
  addMotion((all) => riseOntoShelf(all('.item'), 4));
  ScrollTrigger.refresh();
});
</script>
