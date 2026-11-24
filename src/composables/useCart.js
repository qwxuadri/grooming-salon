import { ref, computed, watch } from 'vue'

export const MAX_QUANTITY = 10

const CART_KEY = 'hvostyk-cart'
const PROMO_KEY = 'hvostyk-promo'

// Промокоди салону: код → знижка у відсотках
export const PROMO_CODES = {
  HVOSTYK10: { percent: 10, title: 'знижка 10% на всі послуги' },
  PERSHYI15: { percent: 15, title: 'перший візит — мінус 15%' },
}

function readStorage(key) {
  try {
    return JSON.parse(localStorage.getItem(key))
  } catch {
    return null
  }
}

function writeStorage(key, value) {
  try {
    localStorage.setItem(key, JSON.stringify(value))
  } catch {
    // localStorage може бути недоступним (наприклад, приватний режим) — тоді просто не зберігаємо
  }
}

function loadCart() {
  const saved = readStorage(CART_KEY)
  if (!Array.isArray(saved)) return []
  // Відкидаємо пошкоджені записи, якщо хтось змінив localStorage вручну
  return saved.filter(
    (item) =>
      item &&
      typeof item.id === 'number' &&
      typeof item.price === 'number' &&
      Number.isInteger(item.quantity) &&
      item.quantity > 0,
  )
}

function loadPromo() {
  const code = readStorage(PROMO_KEY)
  return typeof code === 'string' && PROMO_CODES[code] ? code : ''
}

export function useCart() {
  // Початковий стан — те, що збереглося з минулого візиту
  const items = ref(loadCart())
  const promoCode = ref(loadPromo())
  const promoError = ref('')

  // deep: true — щоб реагувати не лише на додавання/видалення, а й на зміну кількості
  watch(items, (value) => writeStorage(CART_KEY, value), { deep: true })
  watch(promoCode, (value) => writeStorage(PROMO_KEY, value))

  // Лічильник, сума і тривалість — computed, тому оновлюються одразу після будь-якої зміни
  const totalCount = computed(() => items.value.reduce((sum, item) => sum + item.quantity, 0))
  const subtotal = computed(() =>
    items.value.reduce((sum, item) => sum + item.price * item.quantity, 0),
  )
  const totalDuration = computed(() =>
    items.value.reduce((sum, item) => sum + (item.duration || 0) * item.quantity, 0),
  )

  const promo = computed(() => {
    const info = PROMO_CODES[promoCode.value]
    return info ? { code: promoCode.value, ...info } : null
  })
  const discount = computed(() =>
    promo.value ? Math.round((subtotal.value * promo.value.percent) / 100) : 0,
  )
  const total = computed(() => subtotal.value - discount.value)

  function findItem(id) {
    return items.value.find((item) => item.id === id)
  }

  function add(service) {
    const existing = findItem(service.id)
    if (existing) {
      existing.quantity = Math.min(existing.quantity + 1, MAX_QUANTITY)
      return
    }
    items.value.push({
      id: service.id,
      name: service.name,
      price: service.price,
      duration: service.duration,
      image: service.image,
      quantity: 1,
    })
  }

  function increment(id) {
    const item = findItem(id)
    if (item && item.quantity < MAX_QUANTITY) item.quantity++
  }

  function decrement(id) {
    const item = findItem(id)
    if (item && item.quantity > 1) item.quantity--
  }

  function remove(id) {
    items.value = items.value.filter((item) => item.id !== id)
  }

  function clear() {
    items.value = []
  }

  function quantityOf(id) {
    return findItem(id)?.quantity ?? 0
  }

  function applyPromo(rawCode) {
    const code = String(rawCode ?? '').trim().toUpperCase()
    if (!code) {
      promoError.value = 'Введіть промокод'
      return
    }
    if (!PROMO_CODES[code]) {
      promoError.value = `Промокод «${code}» не знайдено`
      return
    }
    promoCode.value = code
    promoError.value = ''
  }

  function removePromo() {
    promoCode.value = ''
    promoError.value = ''
  }

  return {
    items,
    totalCount,
    subtotal,
    totalDuration,
    promo,
    promoError,
    discount,
    total,
    add,
    increment,
    decrement,
    remove,
    clear,
    quantityOf,
    applyPromo,
    removePromo,
  }
}
