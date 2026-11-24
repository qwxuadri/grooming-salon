<script setup>
defineProps({
  cartCount: { type: Number, default: 0 },
})

const emit = defineEmits(['open-cart'])

const links = [
  { href: '#services', label: 'Послуги' },
  { href: '#about', label: 'Про салон' },
  { href: '#contacts', label: 'Контакти' },
]
</script>

<template>
  <header class="header">
    <div class="container header__inner">
      <a href="#top" class="logo" aria-label="Хвостик — на початок сторінки">
        <span class="logo__icon" aria-hidden="true">
          <svg viewBox="0 0 32 32" width="22" height="22" fill="currentColor">
            <ellipse cx="16" cy="20" rx="6" ry="5" />
            <circle cx="8.6" cy="13.4" r="2.6" />
            <circle cx="12.8" cy="8.8" r="2.6" />
            <circle cx="19.2" cy="8.8" r="2.6" />
            <circle cx="23.4" cy="13.4" r="2.6" />
          </svg>
        </span>
        <span class="logo__text">Хвостик</span>
      </a>

      <nav class="nav" aria-label="Основна навігація">
        <a v-for="link in links" :key="link.href" :href="link.href" class="nav__link">
          {{ link.label }}
        </a>
      </nav>

      <button
        class="cart-btn"
        type="button"
        :aria-label="`Відкрити кошик, у кошику: ${cartCount}`"
        @click="emit('open-cart')"
      >
        <svg
          viewBox="0 0 24 24"
          width="22"
          height="22"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
          aria-hidden="true"
        >
          <path d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.7a2 2 0 0 0 2-1.5L21 8H6.2" />
          <circle cx="10" cy="20.5" r="1.3" />
          <circle cx="17" cy="20.5" r="1.3" />
        </svg>
        <span class="cart-btn__label">Кошик</span>
        <!-- :key змушує бейдж перемальовуватись при кожній зміні — так спрацьовує анімація -->
        <span
          :key="cartCount"
          class="cart-btn__badge"
          :class="{ 'cart-btn__badge--empty': !cartCount }"
        >
          {{ cartCount }}
        </span>
      </button>
    </div>
  </header>
</template>

<style scoped>
.header {
  position: sticky;
  top: 0;
  z-index: 20;
  background: rgba(253, 247, 242, 0.9);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid var(--color-border);
}

.header__inner {
  display: flex;
  align-items: center;
  gap: 24px;
  height: var(--header-height);
}

.logo {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-size: 1.35rem;
  font-weight: 800;
  text-decoration: none;
}

.logo__icon {
  display: grid;
  place-items: center;
  width: 38px;
  height: 38px;
  border-radius: 50%;
  background: var(--color-primary);
  color: #fff;
}

.nav {
  display: flex;
  gap: 4px;
  margin-left: auto;
}

.nav__link {
  padding: 8px 14px;
  border-radius: 999px;
  color: var(--color-muted);
  font-weight: 600;
  text-decoration: none;
  transition:
    color 0.2s,
    background-color 0.2s;
}

.nav__link:hover {
  color: var(--color-text);
  background: var(--color-surface-soft);
}

.cart-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  min-height: 44px;
  padding: 8px 12px 8px 16px;
  border: 0;
  border-radius: 999px;
  background: var(--color-text);
  color: #fff;
  font-weight: 700;
  cursor: pointer;
  transition: background-color 0.2s;
}

.cart-btn:hover {
  background: #000;
}

.cart-btn__badge {
  display: inline-grid;
  place-items: center;
  min-width: 26px;
  height: 26px;
  padding: 0 7px;
  border-radius: 999px;
  background: var(--color-primary);
  font-size: 0.85rem;
  font-weight: 800;
  animation: bump 0.35s ease;
}

.cart-btn__badge--empty {
  background: rgba(255, 255, 255, 0.2);
  animation: none;
}

@keyframes bump {
  40% {
    transform: scale(1.35);
  }
}

@media (max-width: 720px) {
  .nav {
    display: none;
  }

  .cart-btn {
    margin-left: auto;
  }
}

@media (max-width: 380px) {
  .logo__text {
    font-size: 1.2rem;
  }

  .cart-btn__label {
    display: none;
  }
}
</style>
