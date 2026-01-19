// Importem el que necessitem de React
import { createContext, useContext, useEffect, useState } from 'react';

// Funció que crida a l’API per saber quin usuari està loguejat
import { me } from '../services/auth';

// Creem el context d’autenticació
const AuthContext = createContext();

// Provider que envolta tota l’app
export function AuthProvider({ children }) {

  // Guardem l’usuari loguejat
  const [user, setUser] = useState(null);

  // Estat per saber si encara estem carregant dades
  const [loading, setLoading] = useState(true);

  // Aquest useEffect s’executa quan s’inicia l’app
  useEffect(() => {

    // Agafem el token del localStorage
    const token = localStorage.getItem('token');

    // Sense token no tenim user
    if (!token) {
      setLoading(false);
      return;
    }

    // Si hi ha token, amb api busquem l'user
    me()
      .then(res => {
        // Guardem l’usuari rebut
        setUser(res);
      })
      .catch(() => {
        // Si el token no és vàlid, l’eliminem
        localStorage.removeItem('token');
        setUser(null);
      })
      .finally(() => {
        // Ja hem acabat de carregar
        setLoading(false);
      });

  }, []);

  // Funcio per login
  const loginUser = (data) => {
    // Guardem el token
    localStorage.setItem('token', data.token);

    // Guardem usuari
    setUser(data.user);
  };

  // Funció per fer logout
  const logoutUser = () => {
    // Eliminem el token
    localStorage.removeItem('token');

    // Borrem l’usuari
    setUser(null);
  };

  return (
    // Compartim dades i funcions amb tota l’app
    <AuthContext.Provider value={{
      user,
      loginUser,
      logoutUser,
      loading
    }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  return useContext(AuthContext);
}
