<script setup>
defineProps({
  label: { type: String, required: true },
  inputId: { type: String, required: true },
  error: { type: String, default: '' },
  hint: { type: String, default: '' },
  required: { type: Boolean, default: false },
})
</script>

<template>
  <div class="field">
    <label class="field__label" :for="inputId">
      {{ label }}<span v-if="required" class="field__required" aria-hidden="true"> *</span>
    </label>
    <slot />
    <p v-if="error" :id="`${inputId}-error`" class="field__error">{{ error }}</p>
    <p v-else-if="hint" class="field__hint">{{ hint }}</p>
  </div>
</template>

<style scoped>
.field {
  display: grid;
  gap: 6px;
  min-width: 0;
}

.field__label {
  font-size: 0.9rem;
  font-weight: 700;
}

.field__required {
  color: var(--color-primary);
}

.field__error {
  color: var(--color-danger);
  font-size: 0.85rem;
  font-weight: 600;
}

.field__hint {
  color: var(--color-muted);
  font-size: 0.85rem;
}
</style>
