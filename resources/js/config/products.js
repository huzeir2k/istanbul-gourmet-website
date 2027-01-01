/*
 * Links products in the database to a drawing and a translated name.
 * Matching is on the exact product name, so a new product never picks up the
 * wrong picture: it shows its own photo, or a patterned arch, and its own name.
 */
const drawings = Object.fromEntries(
  Object.entries(
    import.meta.glob('../../images/site/products/*.svg', { eager: true, import: 'default' }),
  ).map(([path, url]) => [path.split('/').pop().replace('.svg', ''), url]),
);

const keyByName = {
  'Spinach and Cheese Borek': 'spinach-cheese-borek',
  'Meat Borek': 'meat-borek',
  'Baklava Assortment': 'baklava',
  'Turkish Coffee (1lb)': 'turkish-coffee',
  'Turkish Tea Blend': 'turkish-tea',
  'Pomegranate Juice (1L)': 'pomegranate-juice',
  'Homemade Hummus': 'hummus',
  'Stuffed Grape Leaves': 'stuffed-grape-leaves',
  'Spiced Chickpea Salad': 'chickpea-salad',
  'Pistachio Turkish Delight': 'turkish-delight',
  'Honey Cake': 'honey-cake',
  'Date and Walnut Cookies': 'date-walnut-cookies',
  "Za'atar Spice Blend": 'zaatar',
  'Pomegranate Molasses': 'pomegranate-molasses',
  'Rose Water (8 oz)': 'rose-water',
};

// Arch colours chosen so each drawing stands out.
const grounds = {
  'meat-borek': 'red', baklava: 'pale', 'turkish-tea': 'ink', 'pomegranate-juice': 'ink',
  hummus: 'pale', 'chickpea-salad': 'red', 'turkish-delight': 'ink', 'honey-cake': 'red',
  'date-walnut-cookies': 'ink', zaatar: 'pale', 'rose-water': 'red',
};

// Shown first on the home page when they are in the database.
const featured = ['turkish-tea', 'meat-borek', 'baklava', 'stuffed-grape-leaves'];

export function present(product) {
  const key = keyByName[product.name] ?? null;
  return {
    id: product.id,
    key,
    name: product.name,
    category: product.category ?? null,
    photo: product.image ? `/storage/${product.image}` : null,
    drawing: key ? drawings[key] : null,
    ground: key ? grounds[key] ?? 'turquoise' : null,
  };
}

export function pickFeatured(products, count = 4) {
  const first = featured.map((key) => products.find((p) => p.key === key)).filter(Boolean);
  return [...new Set([...first, ...products])].slice(0, count);
}
