// // Importem useState per guardar dades del formulari
// import { useState } from "react";

// // Importem la configuració de l’API
// import api from "../services/api";

// // Component per afegir una valoració a una pizza
// // Rep:
// // - pizzaId → id de la pizza que estem valorant
// // - onNewReview → funció per recarregar les estrelles després d’enviar
// function ReviewForm({ pizzaId, onNewReview }) {

//   // Estat per guardar la puntuació (1 a 5)
//   const [rating, setRating] = useState(5);

//   // Estat per guardar el comentari
//   const [comment, setComment] = useState("");

//   // Funció que s’executa quan enviem el formulari
//   const submit = async (e) => {
//     e.preventDefault(); // Evitem que la pàgina es recarregui

//     // Enviem la review al backend
//     await api.post("/reviews", {
//       pizza_id: pizzaId,
//       rating,
//       comment
//     });

//     // Reiniciem el formulari
//     setRating(5);
//     setComment("");

//     // Avisem al component pare que hi ha una nova review
//     onNewReview();
//   };

//   return (
//     <form onSubmit={submit} className="mt-2">

//       {/* Selector de puntuació */}
//       <select
//         className="form-select mb-2"
//         value={rating}
//         onChange={e => setRating(Number(e.target.value))}
//       >
//         <option value="1">1 ⭐</option>
//         <option value="2">2 ⭐</option>
//         <option value="3">3 ⭐</option>
//         <option value="4">4 ⭐</option>
//         <option value="5">5 ⭐</option>
//       </select>

//       {/* Camp per escriure el comentari */}
//       <textarea
//         className="form-control mb-2"
//         placeholder="Escriu un comentari..."
//         value={comment}
//         onChange={e => setComment(e.target.value)}
//       />

//       {/* Botó per enviar la valoració */}
//       <button className="btn btn-sm btn-success"> Enviar valoraci
//       </button>
//     </form>
//   );
// }

// export default ReviewForm;
