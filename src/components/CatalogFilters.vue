<script setup>
defineProps({
  categories: { type: Array, required: true },
  category: { type: String, required: true },
  search: { type: String, default: '' },
  sort: { type: String, default: 'popular' },
  canReset: { type: Boolean, default: false },
})

const emit = defineEmits(['update:category', 'update:search', 'update:sort', 'reset'])

const sortOptions = [
  { value: 'popular', label: 'Спочатку популярні' },
  { value: 'price-asc', label: 'Ціна: від дешевших' },
  { value: 'price-desc', label: 'Ціна: від дорожчих' },
  { value: 'name', label: 'За назвою (А–Я)' },
]
</script>

<template>
  <div class="filters">
    <div class="filters__row">
      <label class="search">
        <span class="visually-hidden">Пошук послуги за назвою</span>
        <svg
          class="search__icon"
          viewBox="0 0 24 24"
          width="20"
          height="20"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          aria-hidden="true"
        >
          <circle cx="11" cy="11" r="7" />
          <path d="m20 20-3.5-3.5" />
        </svg>
        <input
          class="input search__input"
          type="search"
          placeholder="Пошук: стрижка, купання, кігті…"
          autocomplete="off"
          :value="search"
          @input="emit('update:search', $event.target.value)"
        />
        <button
          v-if="search"
          class="search__clear"
          type="button"
          aria-label="Очистити пошук"
          @click="emit('update:search', '')"
        >
          ✕
        </button>
      </label>

      <label class="sort">
        <span class="sort__label">Сортування</span>
        <select
          class="input sort__select"
          :value="sort"
          @change="emit('update:sort', $event.target.value)"
        >
          <option v-for="option in sortOptions" :key="option.value" :value="option.value">
            {{ option.label }}
          </option>
        </select>
      </label>
    </div>

    <div class="chips" role="group" aria-label="Категорії послуг">
      <button
        v-for="item in categories"
        :key="item"
        type="button"
        class="chip"
        :class="{ 'chip--active': item === category }"
        :aria-pressed="item === category"
        @click="emit('update:category', item)"
      >
        {{ item }}
      </button>
      <button v-if="canReset" type="button" class="chips__reset" @click="emit('reset')">
        Скинути фільтри
      </button>
    </div>
  </div>
</template>

<style scoped>
.filters {
  display: grid;
  gap: 16px;
  margin-bottom: 20px;
}

.filters__row {
  display: flex;
  flex-wrap: wrap;
  gap: 12px;
}

.search {
  position: relative;
  flex: 1 1 320px;
  min-width: 0;
}

.search__icon {
  position: absolute;
  top: 50%;
  left: 14px;
  color: var(--color-muted);
  transform: translateY(-50%);
  pointer-events: none;
}

.search__input {
  padding-left: 44px;
  padding-right: 44px;
}

.search__input::-webkit-search-cancel-button {
  display: none;
}

.search__clear {
  position: absolute;
  top: 50%;
  right: 6px;
  width: 34px;
  height: 34px;
  border: 0;
  border-radius: 50%;
  background: transparent;
  color: var(--color-muted);
  cursor: pointer;
  transform: translateY(-50%);
}

.search__clear:hover {
  background: var(--color-surface-soft);
  color: var(--color-text);
}

.sort {
  display: flex;
  align-items: center;
  gap: 10px;
}

.sort__label {
  color: var(--color-muted);
  font-size: 0.9rem;
  font-weight: 600;
  white-space: nowrap;
}

.sort__select {
  width: auto;
  cursor: pointer;
}

.chips {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 8px;
}

.chip {
  min-height: 40px;
  padding: 8px 18px;
  border: 1.5px solid var(--color-border);
  border-radius: 999px;
  background: var(--color-surface);
  font-weight: 700;
  cursor: pointer;
  transition:
    background-color 0.2s,
    border-color 0.2s,
    color 0.2s;
}

.chip:hover {
  border-color: var(--color-primary);
}

.chip--active {
  border-color: var(--color-primary);
  background: var(--color-primary);
  color: #fff;
}

.chips__reset {
  padding: 8px 12px;
  border: 0;
  background: transparent;
  color: var(--color-primary);
  font-weight: 700;
  text-decoration: underline;
  cursor: pointer;
}

@media (max-width: 560px) {
  .search {
    flex-basis: 100%;
  }

  .sort {
    width: 100%;
  }

  .sort__select {
    flex: 1;
    min-width: 0;
  }

  .chip {
    padding: 6px 14px;
    font-size: 0.95rem;
  }
}
</style>
