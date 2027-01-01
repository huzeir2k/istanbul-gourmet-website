import { ref } from 'vue';
import axios from 'axios';
import { present } from '../config/products.js';

const products = ref([]);
const status = ref('idle'); // idle, loading, ready, failed
let request = null;

async function fetchAll() {
  const found = [];
  let page = 1;
  let last = 1;
  do {
    const { data } = await axios.get('/api/products', { params: { page, per_page: 100, sort_by: 'created_at' } });
    found.push(...data.data);
    last = data.last_page;
    page += 1;
  } while (page <= last);
  // Keep each department together, oldest product first.
  const department = (p) => p.category?.id ?? Infinity;
  return found.sort((a, b) => department(a) - department(b) || a.id - b.id).map(present);
}

// Both pages share one request.
function load() {
  if (!request) {
    status.value = 'loading';
    request = fetchAll()
      .then((found) => {
        products.value = found;
        status.value = 'ready';
      })
      .catch(() => {
        status.value = 'failed';
        request = null;
      });
  }
  return request;
}

export function useProducts() {
  return { products, status, load };
}
