import { NavLink } from 'react-router-dom';
export default function CabinetMenu() { return <nav className="cabinet-menu"><NavLink to="/cabinet">Обзор</NavLink><NavLink to="/cabinet/items">Мои худи</NavLink><NavLink to="/cabinet/items/create">Добавить худи</NavLink><NavLink to="/cabinet/profile">Профиль</NavLink><NavLink to="/cabinet/change-password">Смена пароля</NavLink></nav>; }
