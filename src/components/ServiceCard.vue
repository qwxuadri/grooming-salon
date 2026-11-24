<script setup>
import { computed } from 'vue'
import { formatPrice, formatDuration, assetUrl, PET_LABELS } from '@/utils/format.js'

const props = defineProps({
  service: { type: Object, required: true },
  quantity: { type: Number, default: 0 },
})

const emit = defineEmits(['add'])

const imageSrc = computed(() => assetUrl(props.service.image))
const petLabel = computed(() => PET_LABELS[props.service.pet] ?? '')
const buttonText = computed(() =>
  props.quantity ? `Додати ще (у кошику: ${props.quantity})` : 'Додати в кошик',
)
</script>

<template>
  <article class="card">
    <div class="card__media">
      <img
        class="card__image"
        :src="imageSrc"
        :alt="service.name"
        width="400"
        height="300"
        loading="lazy"
      />
      <span class="card__category">{{ service.category }}</span>
      <span v-if="service.badge" class="card__badge">{{ service.badge }}</span>
    </div>

    <div class="card__body">
      <p class="card__pet">{{ petLabel }}</p>
      <h3 class="card__title">{{ service.name }}</h3>
      <p class="card__text">{{ service.description }}</p>

      <div class="card__meta">
        <span class="card__price">{{ formatPrice(service.price) }}</span>
        <span v-if="service.duration" class="card__duration">
          <svg
            viewBox="0 0 24 24"
            width="16"
            height="16"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            aria-hidden="true"
          >
            <circle cx="12" cy="12" r="9" />
            <path d="M12 7v5l3 2" />
          </svg>
          {{ formatDuration(service.duration) }}
        </span>
      </div>

      <button
        class="btn btn--block"
        :class="quantity ? 'btn--outline' : 'btn--primary'"
        type="button"
        @click="emit('add', service)"
      >
        {{ buttonText }}
      </button>
    </div>
  </article>
</template>

<style scoped>
.card {
  display: flex;
  flex-direction: column;
  width: 100%;
  overflow: hidden;
  border: 1px solid var(--color-border);
  border-radius: var(--radius-lg);
  background: var(--color-surface);
  box-shadow: var(--shadow);
  transition:
    transform 0.2s,
    box-shadow 0.2s;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-lg);
}

.card__media {
  position: relative;
  aspect-ratio: 4 / 3;
  background: var(--color-surface-soft);
}

.card__image {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.card__category,
.card__badge {
  position: absolute;
  top: 12px;
  padding: 4px 12px;
  border-radius: 999px;
  font-size: 0.8rem;
}

.card__category {
  left: 12px;
  background: rgba(255, 255, 255, 0.92);
  font-weight: 700;
}

.card__badge {
  right: 12px;
  background: var(--color-primary);
  color: #fff;
  font-weight: 800;
}

.card__body {
  display: flex;
  flex: 1;
  flex-direction: column;
  gap: 8px;
  padding: 18px 20px 20px;
}

.card__pet {
  color: var(--color-accent);
  font-size: 0.8rem;
  font-weight: 700;
  letter-spacing: 0.04em;
  text-transform: uppercase;
}

.card__title {
  font-size: 1.15rem;
  font-weight: 800;
  line-height: 1.25;
}

.card__text {
  flex: 1;
  color: var(--color-muted);
  font-size: 0.95rem;
}

.card__meta {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin: 6px 0 4px;
}

.card__price {
  font-size: 1.3rem;
  font-weight: 800;
}

.card__duration {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  color: var(--color-muted);
  font-size: 0.9rem;
  font-weight: 600;
}
</style>
