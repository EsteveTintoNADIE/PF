// Component que mostra estrelles segons una valoració
function StarRating({ rating }) {

  // arrodonim nota (ex: 4.3 → 4)
  // Així només mostrem estrelles full pintades
  const rounded = Math.round(rating);

  return (
    // Contenidor de les estrelles
    <div className="text-warning mb-1">

      {/* Recorrem un array del 1 al 5 (les 5 estrelles) */}
      {[1, 2, 3, 4, 5].map(star => (

        // Cada estrella és un span
        <span key={star}>
          {/* 
            Si el número de l’estrella és menor o igual
            que la nota arrodonida → estrella plena ★
            Si no → estrella buida ☆
          */}
          {star <= rounded ? "★" : "☆"}
        </span>

      ))}
    </div>
  );
}

// Exportem el component per poder-lo usar a PizzaCard
export default StarRating;
