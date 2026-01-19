// Importem l'axios configurat amb baseURL i token
import api from "./api";

// Funció per obtenir totes les pizzes del backend
export const getPizzas = () => api.get("/pizzas");
