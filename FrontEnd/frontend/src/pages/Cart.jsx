// Importem el context del carret
import { useCart } from "../context/CartContext";

// Component que rep una pizza per props
function PizzaCard({ pizza }) {

  // Agafem la funció per afegir pizzes al carret
  const { addToCart } = useCart();

  return (
    // Columna Bootstrap (3 cards per fila)
    <div className="col-md-4 mb-4">

      {/* Card de Bootstrap */}
      <div className="card h-100 shadow-sm">

        {/* Imatge de la pizza */}
        <img src={pizza.image || "https://via.placeholder.com/300x200"} className="card-img-top" alt={pizza.name}/>

        {/* Cos de la card */}
        <div className="card-body d-flex flex-column">

          {/* Nom de la pizza */}
          <h5 className="card-title">{pizza.name}</h5>

          {/* Descripció */}
          <p className="card-text"> {pizza.description} </p>

          {/* Preu */}
          <p className="fw-bold">{pizza.price} €</p>

          {/* Botó per afegir al carret */}
          <button className="btn btn-danger mt-auto" onClick={() => addToCart(pizza)}> Afegir al carret 🛒 </button>
        </div>
      </div>
    </div>
  );
}

export default PizzaCard;