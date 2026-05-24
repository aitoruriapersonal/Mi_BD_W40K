import { Link, Navigate, Route, Routes, useNavigate, useParams } from 'react-router-dom';
import { useEffect, useState } from 'react';
import { getEdiciones, getFacciones, getUnidad } from './services/api.js';
import { useAuth } from './context/AuthContext.jsx';

function HomePage() {
  const [ediciones, setEdiciones] = useState([]);
  const [facciones, setFacciones] = useState([]);

  useEffect(() => {
    getEdiciones().then(setEdiciones).catch(() => setEdiciones([]));
    getFacciones().then(setFacciones).catch(() => setFacciones([]));
  }, []);

  return (
    <main>
      <h1>My_W40K_DB</h1>
      <h2>Ediciones</h2>
      <ul>{ediciones.map((e) => <li key={e.id}>{e.nombre}</li>)}</ul>
      <h2>Facciones</h2>
      <ul>
        {facciones.map((f) => (
          <li key={f.id}>
            <Link to={`/faccion/${f.id}`}>{f.nombre}</Link>
          </li>
        ))}
      </ul>
    </main>
  );
}

function FaccionDetailPage() {
  const { id } = useParams();
  const [unidades, setUnidades] = useState([]);

  useEffect(() => {
    fetch(`/api/public/facciones/${id}/unidades`)
      .then((r) => r.json())
      .then(setUnidades)
      .catch(() => setUnidades([]));
  }, [id]);

  return (
    <main>
      <h1>Facción #{id}</h1>
      <ul>
        {unidades.map((u) => (
          <li key={u.id}>
            <Link to={`/unidad/${u.id}`}>{u.nombre}</Link>
          </li>
        ))}
      </ul>
    </main>
  );
}

function UnidadDetailPage() {
  const { id } = useParams();
  const [unidad, setUnidad] = useState(null);

  useEffect(() => {
    getUnidad(id).then(setUnidad).catch(() => setUnidad(null));
  }, [id]);

  if (!unidad) return <main><h1>Unidad no encontrada</h1></main>;

  return (
    <main>
      <h1>{unidad.nombre}</h1>
      <p>{unidad.descripcion}</p>
      <h3>Perfiles</h3>
      <ul>{(unidad.perfiles || []).map((p) => <li key={p.id}>{p.nombre_perfil}</li>)}</ul>
      <h3>Armas</h3>
      <ul>{(unidad.armas || []).map((a) => <li key={a.id}>{a.nombre}</li>)}</ul>
    </main>
  );
}

function AdminLoginPage() {
  const { login } = useAuth();
  const navigate = useNavigate();
  const [email, setEmail] = useState('admin@w40k.local');
  const [password, setPassword] = useState('');
  const [error, setError] = useState('');

  const submit = async (event) => {
    event.preventDefault();
    setError('');
    try {
      await login(email, password);
      navigate('/admin/dashboard');
    } catch (e) {
      setError(e.message);
    }
  };

  return (
    <main>
      <h1>Login administrador</h1>
      <form onSubmit={submit}>
        <input value={email} onChange={(e) => setEmail(e.target.value)} placeholder="Email" />
        <input value={password} onChange={(e) => setPassword(e.target.value)} type="password" placeholder="Password" />
        <button type="submit">Entrar</button>
      </form>
      {error && <p>{error}</p>}
    </main>
  );
}

function ProtectedRoute({ children }) {
  const { isAuthenticated } = useAuth();
  if (!isAuthenticated) return <Navigate to="/admin/login" replace />;
  return children;
}

function AdminDashboardPage() {
  const { user, logout } = useAuth();
  return (
    <main>
      <h1>Panel admin</h1>
      <p>Sesión iniciada como: {user?.email}</p>
      <button onClick={logout}>Cerrar sesión</button>
    </main>
  );
}

export default function App() {
  return (
    <>
      <nav>
        <Link to="/">Inicio</Link> | <Link to="/admin/login">Admin</Link>
      </nav>
      <Routes>
        <Route path="/" element={<HomePage />} />
        <Route path="/faccion/:id" element={<FaccionDetailPage />} />
        <Route path="/unidad/:id" element={<UnidadDetailPage />} />
        <Route path="/admin/login" element={<AdminLoginPage />} />
        <Route
          path="/admin/dashboard"
          element={
            <ProtectedRoute>
              <AdminDashboardPage />
            </ProtectedRoute>
          }
        />
      </Routes>
    </>
  );
}
