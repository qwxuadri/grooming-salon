<script setup>
defineProps({
  icon: { type: String, default: '🐾' },
  title: { type: String, required: true },
  text: { type: String, default: '' },
})
</script>

<template>
  <div class="empty" role="status">
    <span class="empty__icon" aria-hidden="true">{{ icon }}</span>
    <h3 class="empty__title">{{ title }}</h3>
    <p v-if="text" class="empty__text">{{ text }}</p>
    <div v-if="$slots.default" class="empty__actions">
      <slot />
    </div>
  </div>
</template>

<style scoped>
.empty {
  display: grid;
  justify-items: center;
  gap: 10px;
  padding: 48px 20px;
  border: 2px dashed var(--color-border);
  border-radius: var(--radius-lg);
  text-align: center;
}

.empty__icon {
  display: grid;
  place-items: center;
  width: 80px;
  height: 80px;
  margin-bottom: 6px;
  border-radius: 50%;
  background: var(--color-primary-soft);
  font-size: 2.4rem;
}

.empty__title {
  font-size: 1.3rem;
  font-weight: 800;
}

.empty__text {
  max-width: 420px;
  color: var(--color-muted);
}

.empty__actions {
  margin-top: 10px;
}
</style>
