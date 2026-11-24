<script setup>
import { ref, onMounted } from 'vue'
import AppHeader from './components/AppHeader.vue'
import HeroSection from './components/HeroSection.vue'
import ServiceCard from './components/ServiceCard.vue'
import AboutSection from './components/AboutSection.vue'
import AppFooter from './components/AppFooter.vue'

const services = ref([])
const isLoading = ref(true)
const loadError = ref('')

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

        <ul v-if="isLoading" class="catalog__grid" aria-busy="true" aria-label="Завантаження послуг">
          <li v-for="n in 6" :key="n" class="skeleton"></li>
        </ul>

        <div v-else-if="loadError" class="catalog__error" role="alert">
          <p>{{ loadError }}</p>
          <button class="btn btn--primary" type="button" @click="loadServices">
            Спробувати ще раз
          </button>
        </div>

        <ul v-else class="catalog__grid">
          <li v-for="service in services" :key="service.id" class="catalog__item">
            <ServiceCard :service="service" />
          </li>
        </ul>
      </div>
    </section>

    <AboutSection />
  </main>

  <AppFooter />
</template>

<style scoped>
.catalog__grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr));
  gap: 24px;
}

.catalog__item {
  display: flex;
}

.catalog__error {
  display: grid;
  justify-items: center;
  gap: 16px;
  padding: 40px 20px;
  text-align: center;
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
