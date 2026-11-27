import { useEffect, useState } from 'react';
import { Navigate, Route, Routes, useNavigate } from 'react-router-dom';
import Layout from './components/Layout';
import { request } from './api';
import { HomePage, ItemsPage, ItemDetailsPage, AboutPage, ContactsPage, LoginPage, RegisterPage, CabinetPage, MyItemsPage, CreateItemPage, EditItemPage, DeleteItemPage, ProfilePage, ChangePasswordPage, AdminPage, NotFoundPage } from './pages/Pages';

function Protected({ user, loading, role, children }) { if (loading) return <p>Загрузка...</p>; if (!user) return <Navigate to="/login" replace />; if (role && user.role !== role) return <Navigate to="/" replace />; return children; }
export default function App() {
  const [user, setUser] = useState(null); const [loading,setLoading]=useState(true); const go = useNavigate();
  useEffect(() => { request('/auth/me').then(x => setUser(x.user)).catch(() => setUser(null)).finally(()=>setLoading(false)); }, []);
  async function login(form) { const x = await request('/auth/login', { method: 'POST', body: JSON.stringify(form) }); setUser(x.user); go('/cabinet'); }
  async function logout() { await request('/auth/logout', { method: 'POST' }); setUser(null); go('/'); }
  return <Routes><Route element={<Layout user={user} onLogout={logout}/> }>
    <Route path="/" element={<HomePage/>}/><Route path="/items" element={<ItemsPage/>}/><Route path="/items/:id" element={<ItemDetailsPage/>}/><Route path="/about" element={<AboutPage/>}/><Route path="/contacts" element={<ContactsPage/>}/><Route path="/login" element={<LoginPage onLogin={login}/>}/><Route path="/register" element={<RegisterPage/>}/>
    <Route path="/cabinet" element={<Protected user={user} loading={loading}><CabinetPage/></Protected>}/><Route path="/cabinet/items" element={<Protected user={user} loading={loading}><MyItemsPage/></Protected>}/><Route path="/cabinet/items/create" element={<Protected user={user} loading={loading}><CreateItemPage/></Protected>}/><Route path="/cabinet/items/edit/:id" element={<Protected user={user} loading={loading}><EditItemPage/></Protected>}/><Route path="/cabinet/items/delete/:id" element={<Protected user={user} loading={loading}><DeleteItemPage/></Protected>}/><Route path="/cabinet/profile" element={<Protected user={user} loading={loading}><ProfilePage/></Protected>}/><Route path="/cabinet/change-password" element={<Protected user={user} loading={loading}><ChangePasswordPage/></Protected>}/><Route path="/admin" element={<Protected user={user} loading={loading} role="Admin"><AdminPage/></Protected>}/><Route path="*" element={<NotFoundPage/>}/>
  </Route></Routes>;
}
