// Importem el context del carret
import { useCart } from "../context/CartContext";

// Component que mostra les estrelles
import StarRating from "./StarRating";

// - pizza -> dades de la pizza (nom, preu, descripció, imatge ...) 
// - rating -> mitjana d’estrelles d’aquesta pizza
function PizzaCard({ pizza, rating }) {

  // Agafem la funcio per afegir al carret
  const { addToCart } = useCart();

  return (
    // Columna Bootstrap (3 pizzes per fila)
    <div className="col-md-4 mb-4">
      <div className="card h-100 shadow-sm">

        {/* Imatge de la pizza */}
        {/* Si no té imatge, mostrem una per defecte */}
        <img src={pizza.image || "/pizza.jpeg"} className="card-img-top" alt={pizza.name} />

        {/* Cos de la card amb tota la info del la pizza*/}
        <div className="card-body d-flex flex-column">

          <h5 className="card-title">{pizza.name}</h5>
 
          <p className="card-text">{pizza.description}</p>
   
          <StarRating rating={rating} />

          <p className="fw-bold mt-auto">{pizza.price} €</p>

          {/* Botó per afegir la pizza al carret */}
          <button className="btn btn-danger mt-2" onClick={() => addToCart(pizza)} > Afegir al carret 🛒 </button>
        </div>
      </div>
    </div>
  );
}

export default PizzaCard;
