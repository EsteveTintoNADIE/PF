// Importem axios per fer peticions HTTP
import axios from "axios";

// Creem una instància d'axios amb la URL base del backend
const api = axios.create({
  baseURL: "http://localhost/api",
});

// Interceptor: s'executa abans de cada petició
api.interceptors.request.use(config => {

  // Agafem el token guardat al navegador
  const token = localStorage.getItem("token");

  // Si hi ha token, l'afegim a la capçalera Authorization
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }

  // Retornem la configuració perquè la petició continuï
  return config;
});

// Exportem l'axios ja configurat
export default api;
