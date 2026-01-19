// Importem la configuració d'axios ja preparada
import api from "./api";

// Funció per fer login
export const login = (data) => api.post("/login", data);

// Funció per registrar un nou usuari
export const register = (data) => api.post("/register", data);

// Funció per fer logout
export const logout = () => api.post("/logout");

// Funció per obtenir l'usuari autenticat
export const me = () => api.get("/user");
