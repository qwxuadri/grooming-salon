<script setup>
import { computed } from 'vue'
import { formatPrice, formatDuration, assetUrl } from '@/utils/format.js'

const props = defineProps({
  item: { type: Object, required: true },
  max: { type: Number, default: 10 },
})

const emit = defineEmits(['increment', 'decrement', 'remove'])

const lineTotal = computed(() => props.item.price * props.item.quantity)
</script>

<template>
  <li class="cart-item">
    <img class="cart-item__image" :src="assetUrl(item.image)" alt="" width="72" height="54" />

    <div class="cart-item__info">
      <p class="cart-item__name">{{ item.name }}</p>
      <p class="cart-item__meta">
        {{ formatPrice(item.price) }}
        <template v-if="item.duration"> · {{ formatDuration(item.duration) }}</template>
      </p>

      <div class="cart-item__controls">
        <div class="qty" role="group" :aria-label="`Кількість: ${item.name}`">
          <button
            class="qty__btn"
            type="button"
            aria-label="Зменшити кількість"
            :disabled="item.quantity <= 1"
            @click="emit('decrement', item.id)"
          >
            −
          </button>
          <span class="qty__value" aria-live="polite">{{ item.quantity }}</span>
          <button
            class="qty__btn"
            type="button"
            aria-label="Збільшити кількість"
            :disabled="item.quantity >= max"
            @click="emit('increment', item.id)"
          >
            +
          </button>
        </div>
        <strong class="cart-item__total">{{ formatPrice(lineTotal) }}</strong>
      </div>
    </div>

    <button
      class="cart-item__remove"
      type="button"
      :aria-label="`Видалити «${item.name}» з кошика`"
      @click="emit('remove', item.id)"
    >
      <svg
        viewBox="0 0 24 24"
        width="18"
        height="18"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        aria-hidden="true"
      >
        <path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-12M9 7V4h6v3" />
      </svg>
    </button>
  </li>
</template>

<style scoped>
.cart-item {
  display: grid;
  grid-template-columns: 72px 1fr auto;
  align-items: start;
  gap: 12px;
  padding: 12px;
  border: 1px solid var(--color-border);
  border-radius: var(--radius);
  background: var(--color-surface);
}

.cart-item__image {
  width: 72px;
  height: 54px;
  border-radius: 10px;
  object-fit: cover;
}

.cart-item__info {
  display: grid;
  gap: 2px;
  min-width: 0;
}

.cart-item__name {
  font-weight: 800;
  line-height: 1.25;
}

.cart-item__meta {
  color: var(--color-muted);
  font-size: 0.85rem;
}

.cart-item__controls {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: space-between;
  gap: 10px;
  margin-top: 8px;
}

.qty {
  display: inline-flex;
  align-items: center;
  overflow: hidden;
  border: 1.5px solid var(--color-border);
  border-radius: 999px;
}

.qty__btn {
  width: 36px;
  height: 34px;
  border: 0;
  background: transparent;
  font-size: 1.2rem;
  font-weight: 700;
  cursor: pointer;
}

.qty__btn:hover:not(:disabled) {
  background: var(--color-primary-soft);
  color: var(--color-primary);
}

.qty__btn:disabled {
  opacity: 0.35;
  cursor: not-allowed;
}

.qty__value {
  min-width: 28px;
  font-weight: 800;
  text-align: center;
}

.cart-item__total {
  font-weight: 800;
}

.cart-item__remove {
  display: grid;
  place-items: center;
  width: 34px;
  height: 34px;
  border: 0;
  border-radius: 50%;
  background: transparent;
  color: var(--color-muted);
  cursor: pointer;
}

.cart-item__remove:hover {
  background: #fde2e2;
  color: var(--color-danger);
}

@media (max-width: 380px) {
  .cart-item {
    grid-template-columns: 56px 1fr auto;
    gap: 10px;
    padding: 10px;
  }

  .cart-item__image {
    width: 56px;
    height: 42px;
  }
}
</style>
