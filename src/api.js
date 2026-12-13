// Адреса PHP-бекенду. Можна змінити у файлі .env: VITE_API_URL=http://localhost:8000/api
export const API_URL = (import.meta.env.VITE_API_URL || 'http://localhost:8000/api').replace(/\/$/, '')

async function request(path, { body, ...options } = {}) {
  const response = await fetch(`${API_URL}${path}`, {
    ...options,
    ...(body !== undefined && {
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(body),
    }),
  })

  const data = await response.json().catch(() => null)

  if (!response.ok) {
    const error = new Error(data?.error || `HTTP ${response.status}`)
    error.fields = data?.fields || {}
    throw error
  }

  return data
}

export const fetchServices = () => request('/services')
export const fetchCategories = () => request('/categories')
export const createBooking = (booking) => request('/bookings', { method: 'POST', body: booking })
