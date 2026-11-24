<script setup>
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
</style>
