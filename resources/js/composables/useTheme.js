import { ref, watchEffect } from 'vue';

// welcome.blade.php reads the same key before the page is drawn, so a dark page never flashes white.
const STORE = 'igm-theme';

const dark = ref(document.documentElement.dataset.theme === 'dark');

watchEffect(() => {
  document.documentElement.dataset.theme = dark.value ? 'dark' : 'light';
  document.querySelector('meta[name="theme-color"]')?.setAttribute('content', dark.value ? '#0b1f27' : '#44c4d4');
});

function toggleTheme() {
  dark.value = !dark.value;
  try {
    localStorage.setItem(STORE, dark.value ? 'dark' : 'light');
  } catch {
    // private browsing: the choice lasts for this visit
  }
}

export function useTheme() {
  return { dark, toggleTheme };
}
