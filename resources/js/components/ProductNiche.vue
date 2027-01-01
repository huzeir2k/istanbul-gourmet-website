<template>
  <article class="item" @pointerenter="lift" @pointerleave="lower">
    <div class="niche" :class="product.ground ? `niche--${product.ground}` : 'tulip'">
      <img v-if="product.photo" class="good good--photo" :src="product.photo" alt="" loading="lazy" />
      <img v-else-if="product.drawing" ref="good" class="good" :src="product.drawing" alt="" />
      <span v-else class="good"></span>
    </div>
    <component :is="heading" class="item-name" :lang="product.key ? undefined : 'en'">{{ productName(product) }}</component>
  </article>
</template>

<script setup>
import { onBeforeUnmount, ref } from 'vue';
import { gsap } from '../composables/motion.js';
import { useLanguage } from '../composables/useLanguage.js';

defineProps({
  product: { type: Object, required: true },
  heading: { type: String, default: 'h3' },
});
const { productName } = useLanguage();
const good = ref(null);

const still = () =>
  !good.value || window.matchMedia('(prefers-reduced-motion: reduce), (hover: none)').matches;

function lift() {
  if (still()) return;
  gsap.to(good.value, { y: -12, rotation: -3, scale: 1.05, transformOrigin: '50% 100%', duration: 0.35, ease: 'power2.out', overwrite: 'auto' });
}
function lower() {
  if (still()) return;
  gsap.to(good.value, { y: 0, rotation: 0, scale: 1, duration: 0.5, ease: 'back.out(2)', overwrite: 'auto' });
}
onBeforeUnmount(() => gsap.killTweensOf(good.value));
</script>
