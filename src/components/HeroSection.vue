<script setup>
import heroImage from '@/assets/hero.svg'

const stats = [
  { value: '8 років', label: 'доглядаємо за улюбленцями' },
  { value: '4,9 ★', label: 'середня оцінка клієнтів' },
  { value: '3 500+', label: 'задоволених хвостиків' },
]
</script>

<template>
  <section id="top" class="hero">
    <div class="container hero__inner">
      <div class="hero__content">
        <p class="hero__eyebrow">Грумінг-салон для собак і котів</p>
        <h1 class="hero__title">
          Чисті, красиві й <span class="hero__accent">щасливі</span> хвостики
        </h1>
        <p class="hero__text">
          Стрижемо, купаємо й доглядаємо з любов’ю та без поспіху. Оберіть послуги, додайте їх у
          кошик і запишіться онлайн — це займе хвилину.
        </p>
        <div class="hero__actions">
          <a href="#services" class="btn btn--primary">Обрати послуги</a>
          <a href="#about" class="btn btn--outline">Чому ми</a>
        </div>
        <ul class="hero__stats">
          <li v-for="stat in stats" :key="stat.label" class="hero__stat">
            <strong>{{ stat.value }}</strong>
            <span>{{ stat.label }}</span>
          </li>
        </ul>
      </div>

      <img
        class="hero__image"
        :src="heroImage"
        alt="Усміхнені пес і кіт після грумінгу"
        width="520"
        height="440"
      />
    </div>
  </section>
</template>

<style scoped>
.hero {
  padding: 48px 0 24px;
  overflow: hidden;
}

.hero__inner {
  display: grid;
  grid-template-columns: 1.1fr 1fr;
  align-items: center;
  gap: 40px;
}

.hero__eyebrow {
  display: inline-block;
  margin-bottom: 18px;
  padding: 6px 14px;
  border-radius: 999px;
  background: var(--color-accent-soft);
  color: var(--color-accent);
  font-size: 0.9rem;
  font-weight: 700;
}

.hero__title {
  margin-bottom: 18px;
  font-size: clamp(2rem, 1.4rem + 3vw, 3.4rem);
  font-weight: 800;
  line-height: 1.1;
}

.hero__accent {
  color: var(--color-primary);
}

.hero__text {
  max-width: 520px;
  margin-bottom: 28px;
  color: var(--color-muted);
  font-size: 1.1rem;
}

.hero__actions {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
  margin-bottom: 36px;
}

.hero__stats {
  display: flex;
  flex-wrap: wrap;
  gap: 28px;
}

.hero__stat {
  display: flex;
  flex-direction: column;
  max-width: 170px;
}

.hero__stat strong {
  font-size: 1.5rem;
  font-weight: 800;
}

.hero__stat span {
  color: var(--color-muted);
  font-size: 0.9rem;
  line-height: 1.3;
}

.hero__image {
  justify-self: center;
  width: 100%;
  max-width: 520px;
}

@media (max-width: 860px) {
  .hero__inner {
    grid-template-columns: 1fr;
    gap: 24px;
  }

  .hero__image {
    max-width: 340px;
  }
}

@media (max-width: 480px) {
  .hero {
    padding-top: 28px;
  }

  .hero__text {
    font-size: 1rem;
  }

  .hero__actions .btn {
    flex: 1 1 100%;
  }

  .hero__stats {
    gap: 16px 24px;
  }

  .hero__stat {
    max-width: 140px;
  }
}
</style>
