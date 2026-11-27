import { Link, NavLink, Outlet } from 'react-router-dom';
export default function Layout({ user, onLogout }) {
  return <><header><Link className="logo" to="/">HOODIE</Link><nav><NavLink to="/">Главная</NavLink><NavLink to="/items">Каталог</NavLink><NavLink to="/about">О нас</NavLink><NavLink to="/contacts">Контакты</NavLink>{user ? <><NavLink to="/cabinet">Кабинет</NavLink>{user.role==='Admin'&&<NavLink to="/admin">Админ</NavLink>}<button className="link" onClick={onLogout}>Выйти</button></> : <><NavLink to="/login">Войти</NavLink><NavLink to="/register">Регистрация</NavLink></>}</nav></header><main><Outlet /></main><footer>HOODIE · Магазин худи</footer></>;
}
