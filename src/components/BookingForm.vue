<script setup>
import { reactive, ref, computed, watch } from 'vue'
import FormField from './FormField.vue'
import { formatPrice, formatDuration } from '@/utils/format.js'
import { createBooking } from '@/api.js'

const props = defineProps({
  open: { type: Boolean, default: false },
  items: { type: Array, required: true },
  total: { type: Number, default: 0 },
  totalDuration: { type: Number, default: 0 },
  promoCode: { type: String, default: '' },
})

const emit = defineEmits(['close', 'submit'])

// Графік салону: Вт–Нд з 09:00 до 20:00, понеділок — вихідний
const OPEN_AT = 9 * 60
const CLOSE_AT = 20 * 60
const SLOT_STEP = 30
const DAYS_AHEAD = 30
const COMMENT_LIMIT = 300

const masters = [
  { value: 'any', label: 'Будь-який вільний майстер' },
  { value: 'Олена', label: 'Олена — топ-грумер' },
  { value: 'Андрій', label: 'Андрій — стрижка котів' },
  { value: 'Марта', label: 'Марта — SPA-догляд' },
]

const petTypes = [
  { value: 'dog', label: '🐶 Собака' },
  { value: 'cat', label: '🐱 Кіт' },
]

const petSizes = [
  { value: 'mini', label: 'До 5 кг' },
  { value: 'small', label: '5–15 кг' },
  { value: 'medium', label: '15–30 кг' },
  { value: 'large', label: 'Понад 30 кг' },
]

function createEmptyForm() {
  return {
    ownerName: '',
    phone: '',
    email: '',
    petName: '',
    petType: 'dog',
    petSize: 'small',
    date: '',
    time: '',
    master: 'any',
    comment: '',
    agree: false,
  }
}

const form = reactive(createEmptyForm())
const touched = reactive({})
const submitted = ref(false)
const booking = ref(null)
const isSending = ref(false)
const serverError = ref('')
const serverFieldErrors = ref({})

// Користувач щось виправив — старі помилки від сервера вже неактуальні
watch(form, () => {
  serverError.value = ''
  serverFieldErrors.value = {}
})

function toISODate(date) {
  const month = String(date.getMonth() + 1).padStart(2, '0')
  const day = String(date.getDate()).padStart(2, '0')
  return `${date.getFullYear()}-${month}-${day}`
}

function parseDate(value) {
  return new Date(`${value}T00:00`)
}

function minutesToTime(minutes) {
  const hours = String(Math.floor(minutes / 60)).padStart(2, '0')
  const rest = String(minutes % 60).padStart(2, '0')
  return `${hours}:${rest}`
}

const today = toISODate(new Date())
const lastDay = new Date()
lastDay.setDate(lastDay.getDate() + DAYS_AHEAD)
const maxDate = toISODate(lastDay)

const isMonday = computed(() => Boolean(form.date) && parseDate(form.date).getDay() === 1)

// Вільний час залежить від тривалості обраних процедур: візит має завершитися до закриття
const timeSlots = computed(() => {
  if (!form.date || isMonday.value || form.date < today || form.date > maxDate) return []

  const duration = Math.max(props.totalDuration, SLOT_STEP)
  let start = OPEN_AT

  if (form.date === today) {
    const now = new Date()
    const earliest = now.getHours() * 60 + now.getMinutes() + 60
    start = Math.max(start, Math.ceil(earliest / SLOT_STEP) * SLOT_STEP)
  }

  const slots = []
  for (let time = start; time + duration <= CLOSE_AT; time += SLOT_STEP) {
    slots.push(minutesToTime(time))
  }
  return slots
})

// Якщо після зміни дати чи кошика обраний час став недоступним — скидаємо його
watch(timeSlots, (slots) => {
  if (form.time && !slots.includes(form.time)) form.time = ''
})

const NAME_PATTERN = /^[A-Za-zА-Яа-яІіЇїЄєҐґ'’ʼ\- ]{2,40}$/
const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/
const PHONE_PATTERN = /^(380\d{9}|0\d{9})$/

// Усі помилки рахуються одним computed — форма перевіряється на кожну зміну полів
const errors = computed(() => {
  const result = {}

  const name = form.ownerName.trim()
  if (!name) result.ownerName = 'Вкажіть ваше ім’я'
  else if (!NAME_PATTERN.test(name)) result.ownerName = 'Лише літери, від 2 до 40 символів'

  const digits = form.phone.replace(/\D/g, '')
  if (!digits) result.phone = 'Вкажіть номер телефону'
  else if (!PHONE_PATTERN.test(digits)) result.phone = 'Формат: +380 XX XXX XX XX'

  const email = form.email.trim()
  if (email && !EMAIL_PATTERN.test(email)) result.email = 'Перевірте адресу пошти'

  const pet = form.petName.trim()
  if (!pet) result.petName = 'Як звати улюбленця?'
  else if (pet.length < 2 || pet.length > 20) result.petName = 'Кличка — від 2 до 20 символів'

  if (!form.date) result.date = 'Оберіть дату візиту'
  else if (form.date < today) result.date = 'Дата не може бути в минулому'
  else if (form.date > maxDate) result.date = `Запис відкритий на ${DAYS_AHEAD} днів уперед`
  else if (isMonday.value) result.date = 'У понеділок салон не працює'
  else if (!timeSlots.value.length) result.date = 'На цей день уже немає часу для обраних процедур'

  if (!result.date && !form.time) result.time = 'Оберіть час'

  if (form.comment.length > COMMENT_LIMIT) result.comment = `Не більше ${COMMENT_LIMIT} символів`
  if (!form.agree) result.agree = 'Потрібна ваша згода'

  return result
})

const isValid = computed(() => Object.keys(errors.value).length === 0)

// Помилку поля показуємо після того, як користувач з нього пішов, або після спроби відправити
function errorFor(field) {
  if (serverFieldErrors.value[field]) return serverFieldErrors.value[field]
  return submitted.value || touched[field] ? (errors.value[field] ?? '') : ''
}

function touch(field) {
  touched[field] = true
}

const dateFormatter = new Intl.DateTimeFormat('uk-UA', {
  weekday: 'long',
  day: 'numeric',
  month: 'long',
})

function itemLabel(item) {
  return item.quantity > 1 ? `${item.name} × ${item.quantity}` : item.name
}

// Запис відправляється на PHP-бекенд і зберігається в базі; номер і суму повертає сервер
async function handleSubmit() {
  submitted.value = true
  if (!isValid.value || !props.items.length || isSending.value) return

  isSending.value = true
  serverError.value = ''

  try {
    const saved = await createBooking({
      ...form,
      promoCode: props.promoCode,
      items: props.items.map((item) => ({ id: item.id, quantity: item.quantity })),
    })

    booking.value = {
      number: saved.number,
      ownerName: form.ownerName.trim(),
      phone: form.phone.trim(),
      petName: form.petName.trim(),
      dateLabel: dateFormatter.format(parseDate(form.date)),
      time: form.time,
      master: form.master === 'any' ? 'перший вільний майстер' : form.master,
      services: props.items.map(itemLabel).join(', '),
      total: saved.total,
    }
    emit('submit', booking.value)
  } catch (error) {
    serverFieldErrors.value = error.fields || {}
    serverError.value = error.fields
      ? error.message
      : 'Не вдалося надіслати запис: сервер не відповідає. Спробуйте ще раз.'
  } finally {
    isSending.value = false
  }
}

function resetForm() {
  Object.assign(form, createEmptyForm())
  for (const key of Object.keys(touched)) delete touched[key]
  submitted.value = false
  booking.value = null
  serverError.value = ''
  serverFieldErrors.value = {}
}

// Після успішного запису наступного разу відкриваємо вже чисту форму
watch(
  () => props.open,
  (isOpen) => {
    if (isOpen && booking.value) resetForm()
  },
)
</script>

<template>
  <Transition name="modal">
    <div v-if="open" class="modal" @click.self="emit('close')">
      <div class="modal__dialog" role="dialog" aria-modal="true" aria-labelledby="booking-title">
        <button class="modal__close" type="button" aria-label="Закрити" @click="emit('close')">
          ✕
        </button>

        <div v-if="booking" class="success">
          <span class="success__icon" aria-hidden="true">🎉</span>
          <h2 id="booking-title" class="success__title">Дякуємо, {{ booking.ownerName }}!</h2>
          <p class="success__text">
            Запис <strong>{{ booking.number }}</strong> створено. Ми зателефонуємо на
            {{ booking.phone }}, щоб підтвердити візит.
          </p>
          <dl class="success__details">
            <div>
              <dt>Улюбленець</dt>
              <dd>{{ booking.petName }}</dd>
            </div>
            <div>
              <dt>Дата і час</dt>
              <dd>{{ booking.dateLabel }}, {{ booking.time }}</dd>
            </div>
            <div>
              <dt>Майстер</dt>
              <dd>{{ booking.master }}</dd>
            </div>
            <div>
              <dt>Послуги</dt>
              <dd>{{ booking.services }}</dd>
            </div>
            <div>
              <dt>До сплати в салоні</dt>
              <dd>{{ formatPrice(booking.total) }}</dd>
            </div>
          </dl>
          <button class="btn btn--primary" type="button" @click="emit('close')">Чудово!</button>
        </div>

        <template v-else>
          <h2 id="booking-title" class="modal__title">Оформлення запису</h2>
          <p class="modal__subtitle">
            Заповніть кілька полів — і ми чекатимемо на вашого улюбленця.
          </p>

          <div class="booking">
            <form class="booking__form" novalidate @submit.prevent="handleSubmit">
              <fieldset class="fieldset">
                <legend class="fieldset__legend">Власник</legend>
                <div class="grid-2">
                  <FormField
                    label="Ім’я"
                    input-id="owner-name"
                    :error="errorFor('ownerName')"
                    required
                  >
                    <input
                      id="owner-name"
                      v-model="form.ownerName"
                      class="input"
                      :class="{ 'input--error': errorFor('ownerName') }"
                      autocomplete="given-name"
                      :aria-invalid="Boolean(errorFor('ownerName'))"
                      aria-describedby="owner-name-error"
                      @blur="touch('ownerName')"
                    />
                  </FormField>

                  <FormField label="Телефон" input-id="phone" :error="errorFor('phone')" required>
                    <input
                      id="phone"
                      v-model="form.phone"
                      class="input"
                      :class="{ 'input--error': errorFor('phone') }"
                      type="tel"
                      inputmode="tel"
                      autocomplete="tel"
                      placeholder="+380 67 123 45 67"
                      :aria-invalid="Boolean(errorFor('phone'))"
                      aria-describedby="phone-error"
                      @blur="touch('phone')"
                    />
                  </FormField>
                </div>

                <FormField
                  label="Email"
                  input-id="email"
                  :error="errorFor('email')"
                  hint="Необов’язково — надішлемо нагадування й фото «після»"
                >
                  <input
                    id="email"
                    v-model="form.email"
                    class="input"
                    :class="{ 'input--error': errorFor('email') }"
                    type="email"
                    autocomplete="email"
                    placeholder="name@example.com"
                    :aria-invalid="Boolean(errorFor('email'))"
                    aria-describedby="email-error"
                    @blur="touch('email')"
                  />
                </FormField>
              </fieldset>

              <fieldset class="fieldset">
                <legend class="fieldset__legend">Улюбленець</legend>
                <div class="grid-2">
                  <FormField
                    label="Кличка"
                    input-id="pet-name"
                    :error="errorFor('petName')"
                    required
                  >
                    <input
                      id="pet-name"
                      v-model="form.petName"
                      class="input"
                      :class="{ 'input--error': errorFor('petName') }"
                      placeholder="Наприклад, Бублик"
                      :aria-invalid="Boolean(errorFor('petName'))"
                      aria-describedby="pet-name-error"
                      @blur="touch('petName')"
                    />
                  </FormField>

                  <FormField label="Вага" input-id="pet-size">
                    <select id="pet-size" v-model="form.petSize" class="input">
                      <option v-for="size in petSizes" :key="size.value" :value="size.value">
                        {{ size.label }}
                      </option>
                    </select>
                  </FormField>
                </div>

                <div class="segmented" role="radiogroup" aria-label="Вид тварини">
                  <label
                    v-for="type in petTypes"
                    :key="type.value"
                    class="segmented__option"
                    :class="{ 'segmented__option--active': form.petType === type.value }"
                  >
                    <input
                      v-model="form.petType"
                      class="visually-hidden"
                      type="radio"
                      name="pet-type"
                      :value="type.value"
                    />
                    {{ type.label }}
                  </label>
                </div>
              </fieldset>

              <fieldset class="fieldset">
                <legend class="fieldset__legend">Візит</legend>
                <div class="grid-2">
                  <FormField
                    label="Дата"
                    input-id="visit-date"
                    :error="errorFor('date')"
                    hint="Пн — вихідний"
                    required
                  >
                    <input
                      id="visit-date"
                      v-model="form.date"
                      class="input"
                      :class="{ 'input--error': errorFor('date') }"
                      type="date"
                      :min="today"
                      :max="maxDate"
                      :aria-invalid="Boolean(errorFor('date'))"
                      aria-describedby="visit-date-error"
                      @blur="touch('date')"
                    />
                  </FormField>

                  <FormField
                    label="Час"
                    input-id="visit-time"
                    :error="errorFor('time')"
                    :hint="timeSlots.length ? `Вільних слотів: ${timeSlots.length}` : ''"
                    required
                  >
                    <select
                      id="visit-time"
                      v-model="form.time"
                      class="input"
                      :class="{ 'input--error': errorFor('time') }"
                      :disabled="!timeSlots.length"
                      :aria-invalid="Boolean(errorFor('time'))"
                      aria-describedby="visit-time-error"
                      @blur="touch('time')"
                    >
                      <option value="" disabled>
                        {{ timeSlots.length ? 'Оберіть час' : 'Спочатку оберіть дату' }}
                      </option>
                      <option v-for="slot in timeSlots" :key="slot" :value="slot">
                        {{ slot }}
                      </option>
                    </select>
                  </FormField>
                </div>

                <FormField label="Майстер" input-id="master">
                  <select id="master" v-model="form.master" class="input">
                    <option v-for="master in masters" :key="master.value" :value="master.value">
                      {{ master.label }}
                    </option>
                  </select>
                </FormField>

                <FormField
                  label="Коментар"
                  input-id="comment"
                  :error="errorFor('comment')"
                  :hint="`${form.comment.length}/${COMMENT_LIMIT}`"
                >
                  <textarea
                    id="comment"
                    v-model="form.comment"
                    class="input textarea"
                    :class="{ 'input--error': errorFor('comment') }"
                    rows="3"
                    placeholder="Алергії, характер, побажання до стрижки…"
                    aria-describedby="comment-error"
                    @blur="touch('comment')"
                  ></textarea>
                </FormField>
              </fieldset>

              <div class="agree">
                <label class="agree__label">
                  <input v-model="form.agree" type="checkbox" @change="touch('agree')" />
                  Погоджуюся на обробку персональних даних для запису
                </label>
                <p v-if="errorFor('agree')" class="agree__error">{{ errorFor('agree') }}</p>
              </div>

              <p v-if="submitted && !isValid" class="booking__alert" role="alert">
                Перевірте поля, позначені червоним.
              </p>
              <p v-else-if="serverError" class="booking__alert" role="alert">
                {{ serverError }}
              </p>

              <button class="btn btn--primary btn--block" type="submit" :disabled="isSending">
                {{ isSending ? 'Надсилаємо…' : `Підтвердити запис · ${formatPrice(total)}` }}
              </button>
            </form>

            <aside class="booking__summary" aria-label="Обрані послуги">
              <h3 class="booking__summary-title">Ваш кошик</h3>
              <ul class="booking__items">
                <li v-for="item in items" :key="item.id" class="booking__item">
                  <span>{{ itemLabel(item) }}</span>
                  <strong>{{ formatPrice(item.price * item.quantity) }}</strong>
                </li>
              </ul>
              <dl class="booking__totals">
                <div v-if="totalDuration">
                  <dt>Тривалість</dt>
                  <dd>≈ {{ formatDuration(totalDuration) }}</dd>
                </div>
                <div class="booking__total">
                  <dt>Разом</dt>
                  <dd>{{ formatPrice(total) }}</dd>
                </div>
              </dl>
              <p class="booking__note">Оплата — у салоні після процедур, готівкою або карткою.</p>
            </aside>
          </div>
        </template>
      </div>
    </div>
  </Transition>
</template>

<style scoped>
.modal {
  position: fixed;
  inset: 0;
  z-index: 70;
  display: flex;
  padding: 32px 16px;
  overflow-y: auto;
  overscroll-behavior: contain;
  background: rgba(47, 42, 43, 0.5);
}

.modal__dialog {
  position: relative;
  width: min(980px, 100%);
  margin: auto;
  padding: 32px;
  border-radius: var(--radius-lg);
  background: var(--color-surface);
  box-shadow: var(--shadow-lg);
}

.modal__close {
  position: absolute;
  top: 16px;
  right: 16px;
  width: 40px;
  height: 40px;
  border: 0;
  border-radius: 50%;
  background: var(--color-surface-soft);
  font-size: 1.1rem;
  cursor: pointer;
}

.modal__close:hover {
  background: var(--color-primary-soft);
}

.modal__title {
  padding-right: 48px;
  font-size: 1.7rem;
  font-weight: 800;
}

.modal__subtitle {
  margin: 4px 0 24px;
  color: var(--color-muted);
}

.booking {
  display: grid;
  grid-template-columns: 1.6fr 1fr;
  align-items: start;
  gap: 28px;
}

.booking__form {
  display: grid;
  gap: 20px;
  min-width: 0;
}

.fieldset {
  display: grid;
  gap: 14px;
  min-width: 0;
  margin: 0;
  padding: 0;
  border: 0;
}

.fieldset__legend {
  margin-bottom: 4px;
  padding: 0;
  color: var(--color-accent);
  font-size: 0.85rem;
  font-weight: 800;
  letter-spacing: 0.05em;
  text-transform: uppercase;
}

.grid-2 {
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 14px;
}

.textarea {
  resize: vertical;
}

select.input:disabled {
  background: var(--color-bg);
  color: var(--color-muted);
  cursor: not-allowed;
}

.segmented {
  display: inline-flex;
  justify-self: start;
  padding: 4px;
  border-radius: 999px;
  background: var(--color-bg);
}

.segmented__option {
  padding: 8px 18px;
  border-radius: 999px;
  font-weight: 700;
  cursor: pointer;
  transition:
    background-color 0.2s,
    color 0.2s;
}

.segmented__option:focus-within {
  outline: 3px solid var(--color-accent);
  outline-offset: 2px;
}

.segmented__option--active {
  background: var(--color-surface);
  box-shadow: var(--shadow);
  color: var(--color-primary);
}

.agree {
  display: grid;
  gap: 4px;
}

.agree__label {
  display: flex;
  align-items: flex-start;
  gap: 10px;
  cursor: pointer;
}

.agree__label input {
  flex-shrink: 0;
  width: 20px;
  height: 20px;
  margin: 2px 0 0;
  accent-color: var(--color-primary);
}

.agree__error,
.booking__alert {
  color: var(--color-danger);
  font-size: 0.9rem;
  font-weight: 600;
}

.booking__summary {
  position: sticky;
  top: 0;
  display: grid;
  gap: 14px;
  padding: 20px;
  border-radius: var(--radius);
  background: var(--color-bg);
}

.booking__summary-title {
  font-size: 1.1rem;
  font-weight: 800;
}

.booking__items {
  display: grid;
  gap: 10px;
}

.booking__item {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  font-size: 0.95rem;
}

.booking__item strong {
  white-space: nowrap;
}

.booking__totals {
  display: grid;
  gap: 6px;
  margin: 0;
  padding-top: 12px;
  border-top: 1px dashed var(--color-border);
}

.booking__totals div {
  display: flex;
  justify-content: space-between;
  gap: 12px;
  color: var(--color-muted);
}

.booking__totals dd {
  margin: 0;
  color: var(--color-text);
  font-weight: 700;
}

.booking__total {
  font-size: 1.15rem;
  font-weight: 800;
}

.booking__total dt,
.booking__total dd {
  color: var(--color-text);
  font-weight: 800;
}

.booking__note {
  color: var(--color-muted);
  font-size: 0.85rem;
}

.success {
  display: grid;
  justify-items: center;
  gap: 14px;
  max-width: 560px;
  margin: 0 auto;
  text-align: center;
}

.success__icon {
  font-size: 3.4rem;
}

.success__title {
  font-size: 1.8rem;
  font-weight: 800;
}

.success__text {
  color: var(--color-muted);
}

.success__details {
  display: grid;
  gap: 10px;
  width: 100%;
  margin: 8px 0;
  padding: 18px 20px;
  border-radius: var(--radius);
  background: var(--color-bg);
  text-align: left;
}

.success__details div {
  display: grid;
  grid-template-columns: 160px 1fr;
  gap: 12px;
}

.success__details dt {
  color: var(--color-muted);
}

.success__details dd {
  margin: 0;
  font-weight: 700;
}

.modal-enter-active,
.modal-leave-active {
  transition: opacity 0.25s;
}

.modal-enter-active .modal__dialog,
.modal-leave-active .modal__dialog {
  transition: transform 0.25s;
}

.modal-enter-from,
.modal-leave-to {
  opacity: 0;
}

.modal-enter-from .modal__dialog,
.modal-leave-to .modal__dialog {
  transform: translateY(16px) scale(0.98);
}

@media (max-width: 820px) {
  .booking {
    grid-template-columns: 1fr;
  }

  /* На вузьких екранах підсумок кошика показуємо над формою */
  .booking__summary {
    position: static;
    order: -1;
  }
}

@media (max-width: 560px) {
  .modal {
    padding: 0;
  }

  .modal__dialog {
    min-height: 100%;
    padding: 24px 16px 32px;
    border-radius: 0;
  }

  .modal__title {
    font-size: 1.4rem;
  }

  .grid-2 {
    grid-template-columns: 1fr;
  }

  .success__details div {
    grid-template-columns: 1fr;
    gap: 2px;
  }
}
</style>
