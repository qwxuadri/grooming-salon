import { ref, computed, watch } from 'vue'

export const MAX_QUANTITY = 10

const CART_KEY = 'hvostyk-cart'

function loadCart() {
  try {
    const saved = JSON.parse(localStorage.getItem(CART_KEY))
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
  } catch {
    return []
  }
}

function saveCart(items) {
  try {
    localStorage.setItem(CART_KEY, JSON.stringify(items))
  } catch {
    // localStorage може бути недоступним (наприклад, приватний режим) — тоді просто не зберігаємо
  }
}

export function useCart() {
  // Початковий стан — те, що збереглося з минулого візиту
  const items = ref(loadCart())

  // deep: true — щоб реагувати не лише на додавання/видалення, а й на зміну кількості
  watch(items, (value) => saveCart(value), { deep: true })

  // Лічильник, сума і тривалість — computed, тому оновлюються одразу після будь-якої зміни
  const totalCount = computed(() => items.value.reduce((sum, item) => sum + item.quantity, 0))
  const subtotal = computed(() =>
    items.value.reduce((sum, item) => sum + item.price * item.quantity, 0),
  )
  const totalDuration = computed(() =>
    items.value.reduce((sum, item) => sum + (item.duration || 0) * item.quantity, 0),
  )
  const total = computed(() => subtotal.value)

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

  return {
    items,
    totalCount,
    subtotal,
    totalDuration,
    total,
    add,
    increment,
    decrement,
    remove,
    clear,
    quantityOf,
  }
}
