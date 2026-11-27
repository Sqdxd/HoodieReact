import { useState } from 'react';
export default function ItemForm({ initial = {}, onSave, button = 'Сохранить' }) {
  const [form, setForm] = useState({ title: initial.title || '', description: initial.description || '' });
  const change = e => setForm({ ...form, [e.target.name]: e.target.value });
  return <form onSubmit={e => { e.preventDefault(); onSave(form); }}><label>Название<input name="title" value={form.title} onChange={change} required maxLength="100"/></label><label>Описание<textarea name="description" value={form.description} onChange={change} required maxLength="1000"/></label><button>{button}</button></form>;
}
