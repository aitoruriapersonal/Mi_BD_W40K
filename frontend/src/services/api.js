const API_BASE = import.meta.env.VITE_API_URL || '/api';

function getToken() {
  return localStorage.getItem('token');
}

export async function apiFetch(endpoint, options = {}) {
  const token = getToken();
  const headers = {
    'Content-Type': 'application/json',
    ...(options.headers || {})
  };

  if (token) {
    headers.Authorization = `Bearer ${token}`;
  }

  const response = await fetch(`${API_BASE}${endpoint}`, {
    ...options,
    headers
  });

  const data = await response.json().catch(() => ({}));
  if (!response.ok) {
    throw new Error(data.error || 'Error en petición API');
  }

  return data;
}

export const getEdiciones = () => apiFetch('/public/ediciones');
export const getFacciones = (params = '') => apiFetch(`/public/facciones${params ? `?${params}` : ''}`);
export const getUnidad = (id) => apiFetch(`/public/unidades/${id}`);
export const login = (email, password) => apiFetch('/admin/auth/login', { method: 'POST', body: JSON.stringify({ email, password }) });
export const createEdicion = (payload) => apiFetch('/admin/ediciones', { method: 'POST', body: JSON.stringify(payload) });
