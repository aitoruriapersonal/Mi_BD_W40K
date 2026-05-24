import { createContext, useContext, useMemo, useState } from 'react';
import { login as loginRequest } from '../services/api.js';

const AuthContext = createContext(null);

const initialToken = localStorage.getItem('token');
const initialUserRaw = localStorage.getItem('user');
const initialUser = initialUserRaw ? JSON.parse(initialUserRaw) : null;

export function AuthProvider({ children }) {
  const [token, setToken] = useState(initialToken || '');
  const [user, setUser] = useState(initialUser);

  const login = async (email, password) => {
    const result = await loginRequest(email, password);
    setToken(result.token);
    setUser(result.user);
    localStorage.setItem('token', result.token);
    localStorage.setItem('user', JSON.stringify(result.user));
    return result;
  };

  const logout = () => {
    setToken('');
    setUser(null);
    localStorage.removeItem('token');
    localStorage.removeItem('user');
  };

  const value = useMemo(
    () => ({ user, token, isAuthenticated: Boolean(token), login, logout }),
    [user, token]
  );

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>;
}

export function useAuth() {
  const context = useContext(AuthContext);
  if (!context) {
    throw new Error('useAuth debe usarse dentro de AuthProvider');
  }
  return context;
}
