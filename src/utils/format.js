const priceFormatter = new Intl.NumberFormat('uk-UA')

export function formatPrice(value) {
  return `${priceFormatter.format(value)} грн`
}

export function formatDuration(minutes) {
  if (!minutes) return ''
  const hours = Math.floor(minutes / 60)
  const rest = minutes % 60
  if (!hours) return `${rest} хв`
  return rest ? `${hours} год ${rest} хв` : `${hours} год`
}

// Файли з public/ підключаємо через BASE_URL, щоб шляхи працювали і на GitHub Pages
export function assetUrl(path) {
  return `${import.meta.env.BASE_URL}${path}`
}

export const PET_LABELS = {
  dog: 'Для собак',
  cat: 'Для котів',
  all: 'Для собак і котів',
}
