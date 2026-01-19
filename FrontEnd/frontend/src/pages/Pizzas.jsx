import { useEffect, useState } from "react";
import api from "../services/api";
import { useAuth } from "../context/AuthContext";
import PizzaCard from "../components/PizzaCard";

function Pizzas() {
  // Guardem les pizzes
  const [pizzas, setPizzas] = useState([]);

  // Guardem les categories
  const [categories, setCategories] = useState([]);

  // Categoria seleccionada (null = totes)
  const [selectedCategory, setSelectedCategory] = useState(null);

  // Guardem la mitjana d’estrelles de cada pizza
  // Exemple: { 1: 4.5, 2: 3 }
  const [ratings, setRatings] = useState({});

  const { user } = useAuth();

  // Carreguem pizzes i categories quan entra a la pàgina
  useEffect(() => {
    api.get("/pizzas").then(res => setPizzas(res.data));
    api.get("/categories").then(res => setCategories(res.data));
  }, []);

  // Quan tenim les pizzes, carreguem les reviews de cada una
  useEffect(() => {
    pizzas.forEach(pizza => {
      api.get(`/pizzas/${pizza.id}/reviews`).then(res => {
        if (res.data.length === 0) {
          // Si no té reviews, posem 0 estrelles
          setRatings(prev => ({ ...prev, [pizza.id]: 0 }));
        } else {
          // Calculem la mitjana de les estrelles
          const avg =
            res.data.reduce((sum, r) => sum + r.rating, 0) /
            res.data.length;

          setRatings(prev => ({ ...prev, [pizza.id]: avg }));
        }
      });
    });
  }, [pizzas]);

  // Filtrar pizzes segons la categoria seleccionada
  const filteredPizzas = selectedCategory
    ? pizzas.filter(p => p.category_id === selectedCategory)
    : pizzas;

  return (
    <div className="container mt-5">
      <h2 className="text-center mb-4">Les nostres pizzes 🍕</h2>

      {/* Botons de categories */}
      <div className="d-flex justify-content-center mb-4 gap-2 flex-wrap">
        <button
          className={`btn ${selectedCategory === null ? "btn-danger" : "btn-outline-danger"}`}
          onClick={() => setSelectedCategory(null)}
        >
          Totes
        </button>

        {categories.map(cat => (
          <button
            key={cat.id}
            className={`btn ${selectedCategory === cat.id ? "btn-danger" : "btn-outline-danger"}`}
            onClick={() => setSelectedCategory(cat.id)}
          >
            {cat.name}
          </button>
        ))}
      </div>

      {/* Llistat de pizzes */}
      <div className="row">
        {filteredPizzas.map(pizza => (<PizzaCard key={pizza.id} pizza={pizza} rating={ratings[pizza.id] || 0}/>))}
      </div>

      {/* Missatge si no està loguejat */}
      {!user && (<p className="text-center text-muted mt-4"> Fes login per afegir pizzes al carret </p> )}
    </div>
  );
}

export default Pizzas;