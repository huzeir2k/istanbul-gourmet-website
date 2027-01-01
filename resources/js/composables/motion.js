import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { onBeforeUnmount, onMounted } from 'vue';

gsap.registerPlugin(ScrollTrigger);

export { gsap, ScrollTrigger };

/*
 * Runs `build` for visitors who have not asked their device for less motion,
 * and undoes everything it made when the component goes away.
 * Call the returned function to add motion for content that arrives later.
 */
export function useMotion(root, build) {
  let media;
  const add = (make) => {
    if (!media || !root.value) return;
    const all = (selector) => gsap.utils.toArray(root.value.querySelectorAll(selector));
    media.add('(prefers-reduced-motion: no-preference)', () => make(all));
    ScrollTrigger.refresh();
  };

  onMounted(() => {
    media = gsap.matchMedia();
    add(build);
  });
  onBeforeUnmount(() => {
    media?.revert();
    media = null;
  });
  return add;
}

export const onceSeen = (trigger, start = 'top 82%') => ({ trigger, start, once: true });

// Patterned borders and cloth drift as the page scrolls past them.
export function drift(element, vars) {
  gsap.to(element, {
    ...vars,
    ease: 'none',
    scrollTrigger: { trigger: element, start: 'top bottom', end: 'bottom top', scrub: 0.8 },
  });
}

export function riseOntoShelf(items, perRow) {
  items.forEach((item, i) => {
    gsap.from(item.querySelector('.good'), {
      yPercent: 75,
      duration: 0.95,
      delay: (i % perRow) * 0.09,
      ease: 'back.out(1.5)',
      clearProps: 'transform',
      scrollTrigger: onceSeen(item, 'top 86%'),
    });
  });
}
