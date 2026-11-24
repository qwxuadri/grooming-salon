<script setup>
const year = new Date().getFullYear()
</script>

<template>
  <footer id="contacts" class="footer">
    <div class="container footer__inner">
      <div>
        <p class="footer__logo">🐾 Хвостик</p>
        <p class="footer__text">
          Грумінг-салон для собак і котів. Доглядаємо за хвостиками з любов’ю з 2018 року.
        </p>
      </div>

      <div>
        <h3 class="footer__title">Контакти</h3>
        <ul class="footer__list">
          <li>м. Київ, вул. Садова, 12</li>
          <li><a href="tel:+380440000000">+380 (44) 000-00-00</a></li>
          <li><a href="mailto:hello@hvostyk.example">hello@hvostyk.example</a></li>
        </ul>
      </div>

      <div>
        <h3 class="footer__title">Графік роботи</h3>
        <ul class="footer__list">
          <li>Вт–Нд: 09:00–20:00</li>
          <li>Пн: вихідний</li>
        </ul>
      </div>
    </div>

    <div class="container footer__bottom">
      <p>© {{ year }} Хвостик. Навчальний проєкт на Vue 3.</p>
    </div>
  </footer>
</template>

<style scoped>
.footer {
  padding-top: 48px;
  background: #2f2a2b;
  color: #f3ebe6;
}

.footer__inner {
  display: grid;
  grid-template-columns: 1.4fr 1fr 1fr;
  gap: 32px;
  padding-bottom: 32px;
}

.footer__logo {
  margin-bottom: 8px;
  font-size: 1.4rem;
  font-weight: 800;
}

.footer__text {
  max-width: 320px;
  color: #c9bdb7;
}

.footer__title {
  margin-bottom: 10px;
  font-size: 1rem;
  font-weight: 800;
}

.footer__list {
  display: grid;
  gap: 6px;
  color: #c9bdb7;
}

.footer__list a {
  text-decoration: none;
}

.footer__list a:hover {
  color: #fff;
  text-decoration: underline;
}

.footer__bottom {
  padding-top: 18px;
  padding-bottom: 18px;
  border-top: 1px solid rgba(255, 255, 255, 0.12);
  color: #a99d97;
  font-size: 0.9rem;
}

@media (max-width: 720px) {
  .footer__inner {
    grid-template-columns: 1fr;
    gap: 24px;
  }
}
</style>
