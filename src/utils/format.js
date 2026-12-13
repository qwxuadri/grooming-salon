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

export function assetUrl(path) {
  return `${import.meta.env.BASE_URL}${path}`
}

export const PET_LABELS = {
  dog: 'Для собак',
  cat: 'Для котів',
  all: 'Для собак і котів',
}
