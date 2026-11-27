export const API = '/api';
export async function request(path, options = {}) {
  const response = await fetch(API + path, { credentials: 'include', headers: { 'Content-Type': 'application/json' }, ...options });
  const data = await response.json();
  if (!response.ok) throw new Error(data.error || 'Не удалось выполнить запрос');
  return data;
}
