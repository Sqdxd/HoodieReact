import { Link } from 'react-router-dom';
export default function ItemCard({ item }) { return <article className="card"><img src="/hoodie.png" alt="Худи"/><h3>{item.title}</h3><p>{item.description}</p><Link to={'/items/' + item.id}>Подробнее →</Link></article>; }
