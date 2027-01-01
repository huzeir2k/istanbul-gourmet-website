import { computed, nextTick, ref, watchEffect } from 'vue';
import { languages, messages } from '../i18n/messages.js';
import { ScrollTrigger } from './motion.js';

const STORE = 'igm-lang';

function saved() {
  try {
    const id = localStorage.getItem(STORE);
    return messages[id] ? id : 'en';
  } catch {
    return 'en';
  }
}

const lang = ref(saved());
const words = computed(() => messages[lang.value].ui);

watchEffect(() => {
  document.documentElement.lang = lang.value;
});

function setLanguage(id) {
  lang.value = id;
  try {
    localStorage.setItem(STORE, id);
  } catch {
    // private browsing: the choice lasts for this visit
  }
  nextTick(() => ScrollTrigger.refresh());
}

const productName = (product) => messages[lang.value].products[product.key] ?? product.name;
const categoryName = (category) => messages[lang.value].categories[category.slug] ?? category.name;

export function useLanguage() {
  return { lang, languages, words, setLanguage, productName, categoryName };
}
