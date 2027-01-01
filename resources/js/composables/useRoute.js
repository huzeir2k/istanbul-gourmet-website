import { nextTick, ref } from 'vue';

const pages = { '/': 'home', '/shop': 'shop' };
const current = () => pages[window.location.pathname.replace(/(.)\/$/, '$1')] ?? 'home';
const page = ref(current());

async function settle() {
  page.value = current();
  await nextTick();
  const target = window.location.hash && document.getElementById(window.location.hash.slice(1));
  if (target) target.scrollIntoView();
  else window.scrollTo(0, 0);
}

// Same-site links switch page without a reload; anything else behaves normally.
function follow(event) {
  const link = event.target.closest('a[href^="/"]');
  if (!link || event.defaultPrevented || event.button !== 0) return;
  if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || link.target) return;
  const url = new URL(link.href);
  if (!pages[url.pathname]) return;
  event.preventDefault();
  if (url.href !== window.location.href) window.history.pushState({}, '', url);
  settle();
}

window.addEventListener('popstate', () => {
  page.value = current();
});

export function useRoute() {
  return { page, follow, settle };
}
