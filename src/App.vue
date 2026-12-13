<script setup>
import { ref, reactive, computed, onMounted, onUnmounted } from 'vue'
import AppHeader from './components/AppHeader.vue'
import HeroSection from './components/HeroSection.vue'
import CatalogFilters from './components/CatalogFilters.vue'
import ServiceCard from './components/ServiceCard.vue'
import EmptyState from './components/EmptyState.vue'
import AboutSection from './components/AboutSection.vue'
import AppFooter from './components/AppFooter.vue'
import CartPanel from './components/CartPanel.vue'
import BookingForm from './components/BookingForm.vue'
import { useCart, MAX_QUANTITY } from './composables/useCart.js'
import { fetchServices, fetchCategories } from './api.js'

const ALL_CATEGORIES = 'Усі'

const services = ref([])
const serverCategories = ref([])
const isLoading = ref(true)
const loadError = ref('')

const selectedCategory = ref(ALL_CATEGORIES)
const searchQuery = ref('')
const sortOrder = ref('popular')

// reactive() розгортає ref-и з composable, тому в шаблоні пишемо cart.totalCount без .value
const cart = reactive(useCart())
const isCartOpen = ref(false)
const isBookingOpen = ref(false)

const toast = ref('')
let toastTimer = null

// Каталог і категорії приходять з PHP-бекенду (SQLite-база) через fetch
async function loadServices() {
  isLoading.value = true
  loadError.value = ''
  try {
    const [servicesData, categoriesData] = await Promise.all([fetchServices(), fetchCategories()])
    services.value = servicesData
    serverCategories.value = categoriesData
  } catch (error) {
    console.error('Не вдалося завантажити каталог:', error)
    loadError.value =
      'Сервер з каталогом не відповідає. Перевірте, чи запущений бекенд, і спробуйте ще раз.'
  } finally {
    isLoading.value = false
  }
}

const categories = computed(() => [
  ALL_CATEGORIES,
  ...serverCategories.value.filter((category) => category.count > 0).map((category) => category.name),
])

const sorters = {
  'price-asc': (a, b) => a.price - b.price,
  'price-desc': (a, b) => b.price - a.price,
  name: (a, b) => a.name.localeCompare(b.name, 'uk'),
}

// Фільтр за категорією + пошук за назвою + сортування — усе в одному computed
const filteredServices = computed(() => {
  const query = searchQuery.value.trim().toLowerCase()

  const result = services.value.filter((service) => {
    const matchesCategory =
      selectedCategory.value === ALL_CATEGORIES || service.category === selectedCategory.value
    const matchesName = service.name.toLowerCase().includes(query)
    return matchesCategory && matchesName
  })

  const sorter = sorters[sortOrder.value]
  return sorter ? [...result].sort(sorter) : result
})

const isFiltered = computed(
  () => selectedCategory.value !== ALL_CATEGORIES || searchQuery.value.trim() !== '',
)

const emptyText = computed(() => {
  const parts = []
  const query = searchQuery.value.trim()
  if (query) parts.push(`за запитом «${query}»`)
  if (selectedCategory.value !== ALL_CATEGORIES) parts.push(`у категорії «${selectedCategory.value}»`)
  return `Немає послуг ${parts.join(' ')}. Спробуйте інше слово або оберіть іншу категорію.`
})

function resetFilters() {
  selectedCategory.value = ALL_CATEGORIES
  searchQuery.value = ''
}

function showToast(message) {
  toast.value = message
  clearTimeout(toastTimer)
  toastTimer = setTimeout(() => (toast.value = ''), 2200)
}

function addToCart(service) {
  cart.add(service)
  showToast(`«${service.name}» — у кошику`)
}

function openBooking() {
  isCartOpen.value = false
  isBookingOpen.value = true
}

// Запис створено — кошик і промокод більше не потрібні
function handleBooking() {
  cart.clear()
  cart.removePromo()
}

function handleKeydown(event) {
  if (event.key !== 'Escape') return
  if (isBookingOpen.value) isBookingOpen.value = false
  else isCartOpen.value = false
}

onMounted(() => {
  loadServices()
  window.addEventListener('keydown', handleKeydown)
})

onUnmounted(() => {
  window.removeEventListener('keydown', handleKeydown)
  clearTimeout(toastTimer)
})
</script>

<template>
  <AppHeader :cart-count="cart.totalCount" @open-cart="isCartOpen = true" />

  <main>
    <HeroSection />

    <section id="services" class="section catalog">
      <div class="container">
        <h2 class="section-title">Послуги та ціни</h2>
        <p class="section-subtitle">
          Оберіть усе потрібне для свого улюбленця — сума й тривалість візиту порахуються
          автоматично.
        </p>

        <CatalogFilters
          v-model:category="selectedCategory"
          v-model:search="searchQuery"
          v-model:sort="sortOrder"
          :categories="categories"
          :can-reset="isFiltered"
          @reset="resetFilters"
        />

        <ul v-if="isLoading" class="catalog__grid" aria-busy="true" aria-label="Завантаження послуг">
          <li v-for="n in 6" :key="n" class="skeleton"></li>
        </ul>

        <EmptyState v-else-if="loadError" icon="😿" title="Ой, щось пішло не так" :text="loadError">
          <button class="btn btn--primary" type="button" @click="loadServices">
            Спробувати ще раз
          </button>
        </EmptyState>

        <template v-else>
          <p class="catalog__count" aria-live="polite">
            Знайдено: <strong>{{ filteredServices.length }}</strong> з {{ services.length }}
          </p>

          <EmptyState
            v-if="!filteredServices.length"
            icon="🔍"
            title="Нічого не знайдено"
            :text="emptyText"
          >
            <button class="btn btn--outline" type="button" @click="resetFilters">
              Скинути фільтри
            </button>
          </EmptyState>

          <TransitionGroup v-else tag="ul" name="list" class="catalog__grid">
            <li v-for="service in filteredServices" :key="service.id" class="catalog__item">
              <ServiceCard
                :service="service"
                :quantity="cart.quantityOf(service.id)"
                @add="addToCart"
              />
            </li>
          </TransitionGroup>
        </template>
      </div>
    </section>

    <AboutSection />
  </main>

  <AppFooter />

  <CartPanel
    :open="isCartOpen"
    :items="cart.items"
    :total-count="cart.totalCount"
    :subtotal="cart.subtotal"
    :discount="cart.discount"
    :total="cart.total"
    :total-duration="cart.totalDuration"
    :promo="cart.promo"
    :promo-error="cart.promoError"
    :max-quantity="MAX_QUANTITY"
    @close="isCartOpen = false"
    @increment="cart.increment"
    @decrement="cart.decrement"
    @remove="cart.remove"
    @clear="cart.clear"
    @apply-promo="cart.applyPromo"
    @remove-promo="cart.removePromo"
    @checkout="openBooking"
  />

  <BookingForm
    :open="isBookingOpen"
    :items="cart.items"
    :total="cart.total"
    :total-duration="cart.totalDuration"
    :promo-code="cart.promo?.code ?? ''"
    @close="isBookingOpen = false"
    @submit="handleBooking"
  />

  <Transition name="toast">
    <div v-if="toast" class="toast" role="status">{{ toast }}</div>
  </Transition>
</template>

<style scoped>
.catalog__count {
  margin-bottom: 16px;
  color: var(--color-muted);
}

.catalog__grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr));
  gap: 24px;
}

.catalog__item {
  display: flex;
}

.list-enter-active {
  transition:
    opacity 0.3s ease,
    transform 0.3s ease;
}

.list-enter-from {
  opacity: 0;
  transform: translateY(12px);
}

.skeleton {
  height: 400px;
  border-radius: var(--radius-lg);
  background: linear-gradient(100deg, #f4ebe4 40%, #fbf5f0 50%, #f4ebe4 60%) 0 0 / 200% 100%;
  animation: shimmer 1.2s linear infinite;
}

@keyframes shimmer {
  to {
    background-position: -200% 0;
  }
}

.toast {
  position: fixed;
  left: 50%;
  bottom: 24px;
  z-index: 60;
  max-width: calc(100% - 32px);
  padding: 12px 20px;
  border-radius: 999px;
  background: var(--color-text);
  box-shadow: var(--shadow-lg);
  color: #fff;
  font-weight: 700;
  text-align: center;
  transform: translateX(-50%);
}

.toast-enter-active,
.toast-leave-active {
  transition:
    opacity 0.25s,
    transform 0.25s;
}

.toast-enter-from,
.toast-leave-to {
  opacity: 0;
  transform: translate(-50%, 12px);
}

@media (max-width: 480px) {
  .catalog__grid {
    gap: 16px;
  }

  .toast {
    bottom: 16px;
    border-radius: var(--radius);
  }
}
</style>
