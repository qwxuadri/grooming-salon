<script setup>
import { ref, watch } from 'vue'
import CartItem from './CartItem.vue'
import EmptyState from './EmptyState.vue'
import { formatPrice, formatDuration } from '@/utils/format.js'

const props = defineProps({
  open: { type: Boolean, default: false },
  items: { type: Array, required: true },
  totalCount: { type: Number, default: 0 },
  subtotal: { type: Number, default: 0 },
  discount: { type: Number, default: 0 },
  total: { type: Number, default: 0 },
  totalDuration: { type: Number, default: 0 },
  promo: { type: Object, default: null },
  promoError: { type: String, default: '' },
  maxQuantity: { type: Number, default: 10 },
})

const emit = defineEmits([
  'close',
  'increment',
  'decrement',
  'remove',
  'clear',
  'apply-promo',
  'remove-promo',
  'checkout',
])

const promoInput = ref('')
const showPromoError = ref(false)

function submitPromo() {
  showPromoError.value = true
  emit('apply-promo', promoInput.value)
}

// Коли промокод застосовано — очищаємо поле
watch(
  () => props.promo,
  (value) => {
    if (value) promoInput.value = ''
  },
)
</script>

<template>
  <Transition name="fade">
    <div v-if="open" class="overlay" @click="emit('close')"></div>
  </Transition>

  <Transition name="slide">
    <aside v-if="open" class="cart" role="dialog" aria-modal="true" aria-labelledby="cart-title">
      <header class="cart__header">
        <h2 id="cart-title" class="cart__title">
          Кошик
          <span v-if="totalCount" class="cart__count">{{ totalCount }}</span>
        </h2>
        <button class="cart__close" type="button" aria-label="Закрити кошик" @click="emit('close')">
          ✕
        </button>
      </header>

      <div class="cart__content">
        <EmptyState
          v-if="!items.length"
          icon="🛁"
          title="Кошик порожній"
          text="Додайте послуги з каталогу — і тут з’явиться ваш майбутній запис."
        >
          <button class="btn btn--primary" type="button" @click="emit('close')">
            Перейти до послуг
          </button>
        </EmptyState>

        <ul v-else class="cart__list">
          <CartItem
            v-for="item in items"
            :key="item.id"
            :item="item"
            :max="maxQuantity"
            @increment="emit('increment', $event)"
            @decrement="emit('decrement', $event)"
            @remove="emit('remove', $event)"
          />
        </ul>
      </div>

      <footer v-if="items.length" class="cart__footer">
        <div v-if="promo" class="promo promo--applied">
          <span>
            🎉 <strong>{{ promo.code }}</strong> — {{ promo.title }}
          </span>
          <button
            class="promo__remove"
            type="button"
            aria-label="Скасувати промокод"
            @click="emit('remove-promo')"
          >
            ✕
          </button>
        </div>

        <form v-else class="promo" novalidate @submit.prevent="submitPromo">
          <label class="visually-hidden" for="promo-code">Промокод</label>
          <input
            id="promo-code"
            v-model="promoInput"
            class="input promo__input"
            :class="{ 'input--error': showPromoError && promoError }"
            placeholder="Промокод, напр. HVOSTYK10"
            autocomplete="off"
            @input="showPromoError = false"
          />
          <button class="btn btn--outline" type="submit">Застосувати</button>
        </form>
        <p v-if="!promo && showPromoError && promoError" class="promo__error" role="alert">
          {{ promoError }}
        </p>

        <dl class="summary">
          <div class="summary__row">
            <dt>Послуги ({{ totalCount }})</dt>
            <dd>{{ formatPrice(subtotal) }}</dd>
          </div>
          <div v-if="discount" class="summary__row summary__row--discount">
            <dt>Знижка {{ promo.percent }}%</dt>
            <dd>−{{ formatPrice(discount) }}</dd>
          </div>
          <div v-if="totalDuration" class="summary__row">
            <dt>Тривалість візиту</dt>
            <dd>≈ {{ formatDuration(totalDuration) }}</dd>
          </div>
          <div class="summary__row summary__row--total">
            <dt>Разом</dt>
            <dd>{{ formatPrice(total) }}</dd>
          </div>
        </dl>

        <button class="btn btn--primary btn--block" type="button" @click="emit('checkout')">
          Оформити запис
        </button>
        <button class="btn btn--ghost btn--block" type="button" @click="emit('clear')">
          Очистити кошик
        </button>
      </footer>
    </aside>
  </Transition>
</template>

<style scoped>
.overlay {
  position: fixed;
  inset: 0;
  z-index: 40;
  background: rgba(47, 42, 43, 0.45);
}

.cart {
  position: fixed;
  top: 0;
  right: 0;
  bottom: 0;
  z-index: 50;
  display: flex;
  flex-direction: column;
  width: min(440px, 100%);
  background: var(--color-surface);
  box-shadow: var(--shadow-lg);
}

.cart__header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  padding: 18px 24px;
  border-bottom: 1px solid var(--color-border);
}

.cart__title {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 1.4rem;
  font-weight: 800;
}

.cart__count {
  display: inline-grid;
  place-items: center;
  min-width: 28px;
  height: 28px;
  padding: 0 8px;
  border-radius: 999px;
  background: var(--color-primary);
  color: #fff;
  font-size: 0.9rem;
}

.cart__close {
  width: 40px;
  height: 40px;
  border: 0;
  border-radius: 50%;
  background: var(--color-surface-soft);
  font-size: 1.1rem;
  cursor: pointer;
}

.cart__close:hover {
  background: var(--color-primary-soft);
}

.cart__content {
  flex: 1;
  overflow-y: auto;
  overscroll-behavior: contain;
  padding: 16px 24px;
}

.cart__list {
  display: grid;
  gap: 12px;
}

.cart__footer {
  display: grid;
  gap: 12px;
  padding: 18px 24px 24px;
  border-top: 1px solid var(--color-border);
  background: var(--color-bg);
}

.promo {
  display: flex;
  gap: 8px;
}

.promo__input {
  flex: 1;
  min-width: 0;
  text-transform: uppercase;
}

.promo__input::placeholder {
  text-transform: none;
}

.promo--applied {
  align-items: center;
  justify-content: space-between;
  padding: 10px 14px;
  border-radius: var(--radius-sm);
  background: var(--color-accent-soft);
  color: var(--color-accent);
}

.promo__remove {
  flex-shrink: 0;
  width: 30px;
  height: 30px;
  border: 0;
  border-radius: 50%;
  background: transparent;
  color: inherit;
  cursor: pointer;
}

.promo__remove:hover {
  background: rgba(42, 127, 116, 0.15);
}

.promo__error {
  margin-top: -4px;
  color: var(--color-danger);
  font-size: 0.9rem;
  font-weight: 600;
}

.summary__row--discount dd {
  color: var(--color-success);
}

.summary {
  display: grid;
  gap: 6px;
  margin: 0;
}

.summary__row {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  color: var(--color-muted);
}

.summary__row dd {
  margin: 0;
  color: var(--color-text);
  font-weight: 700;
  white-space: nowrap;
}

.summary__row--total {
  margin-top: 6px;
  padding-top: 10px;
  border-top: 1px dashed var(--color-border);
  color: var(--color-text);
  font-size: 1.2rem;
  font-weight: 800;
}

.summary__row--total dd {
  font-weight: 800;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.25s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

.slide-enter-active,
.slide-leave-active {
  transition: transform 0.3s ease;
}

.slide-enter-from,
.slide-leave-to {
  transform: translateX(100%);
}

@media (max-width: 480px) {
  .cart__header,
  .cart__content,
  .cart__footer {
    padding-left: 16px;
    padding-right: 16px;
  }

  .promo__input::placeholder {
    font-size: 0.9rem;
  }
}
</style>
