/*
 * Facts about the shop, in one place.
 * Leave a value as null until the owner has confirmed it. The page then shows
 * wording that is true without it (for example "Call for today's hours").
 */
export const shop = {
  ownerName: null,
  // e.g. an import of a portrait photo placed in resources/images/site
  ownerPhoto: null,
  // e.g. { en: 'Monday to Saturday 10–8, Sunday 11–6', fr: '…', tr: '…', bs: '…' }
  hours: null,
  phone: { label: '(226) 220-9492', href: 'tel:+12262209492' },
  email: 'info@istanbulgourmet.ca',
  mapUrl:
    'https://www.google.com/maps/search/?api=1&query=Istanbul+Gourmet+Market+6640+Tecumseh+Rd+E+Windsor',
};
