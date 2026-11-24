<script setup>
const features = [
  {
    icon: '🧴',
    title: 'Гіпоалергенна косметика',
    text: 'Професійні засоби, які підходять навіть для чутливої шкіри.',
  },
  {
    icon: '✂️',
    title: 'Досвідчені грумери',
    text: 'Майстри із сертифікатами та стажем від п’яти років.',
  },
  {
    icon: '💛',
    title: 'Без стресу',
    text: 'Працюємо спокійно, з перервами на смаколики та обійми.',
  },
  {
    icon: '📸',
    title: 'Фото «до» і «після»',
    text: 'Надсилаємо фото улюбленця, щойно він стане красенем.',
  },
]
</script>

<template>
  <section id="about" class="section about">
    <div class="container">
      <h2 class="section-title">Чому обирають «Хвостик»</h2>
      <p class="section-subtitle">
        Ми любимо тварин і ставимося до кожного хвостика як до свого.
      </p>

      <ul class="about__grid">
        <li v-for="feature in features" :key="feature.title" class="about__item">
          <span class="about__icon" aria-hidden="true">{{ feature.icon }}</span>
          <h3 class="about__title">{{ feature.title }}</h3>
          <p class="about__text">{{ feature.text }}</p>
        </li>
      </ul>
    </div>
  </section>
</template>

<style scoped>
.about {
  background: var(--color-surface);
}

.about__grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(min(100%, 230px), 1fr));
  gap: 20px;
}

.about__item {
  padding: 24px;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  background: var(--color-bg);
}

.about__icon {
  display: grid;
  place-items: center;
  width: 52px;
  height: 52px;
  margin-bottom: 14px;
  border-radius: 16px;
  background: var(--color-primary-soft);
  font-size: 1.6rem;
}

.about__title {
  margin-bottom: 6px;
  font-size: 1.1rem;
  font-weight: 800;
}

.about__text {
  color: var(--color-muted);
}
</style>
