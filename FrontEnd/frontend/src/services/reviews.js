import api from "./api";

// Obtenir totes les reviews d'una pizza
export const getReviewsByPizza = (pizzaId) => {
  return api.get(`/pizzas/${pizzaId}/reviews`);
};

// // Crear una nova review
// export const addReview = (data) => {
//   return api.post("/reviews", data);
// };
