<script setup>
import { ref, computed, onMounted } from 'vue'
import AppHeader from './components/AppHeader.vue'
import HeroSection from './components/HeroSection.vue'
import CatalogFilters from './components/CatalogFilters.vue'
import ServiceCard from './components/ServiceCard.vue'
import EmptyState from './components/EmptyState.vue'
import AboutSection from './components/AboutSection.vue'
import AppFooter from './components/AppFooter.vue'

const ALL_CATEGORIES = 'Усі'

const services = ref([])
const isLoading = ref(true)
const loadError = ref('')

const selectedCategory = ref(ALL_CATEGORIES)
const searchQuery = ref('')
const sortOrder = ref('popular')

// Каталог лежить у public/data/services.json і завантажується через fetch
async function loadServices() {
  isLoading.value = true
  loadError.value = ''
  try {
    const response = await fetch(`${import.meta.env.BASE_URL}data/services.json`)
    if (!response.ok) throw new Error(`HTTP ${response.status}`)
    services.value = await response.json()
  } catch (error) {
    console.error('Не вдалося завантажити каталог:', error)
    loadError.value = 'Не вдалося завантажити каталог послуг. Перевірте з’єднання та спробуйте ще раз.'
  } finally {
    isLoading.value = false
  }
}

onMounted(loadServices)

// Категорії беремо з самих даних, щоб не дублювати їх вручну
const categories = computed(() => [
  ALL_CATEGORIES,
  ...new Set(services.value.map((service) => service.category)),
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
</script>

<template>
  <AppHeader />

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
              <ServiceCard :service="service" />
            </li>
          </TransitionGroup>
        </template>
      </div>
    </section>

    <AboutSection />
  </main>

  <AppFooter />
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
</style>
