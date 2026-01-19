// Importem les eines necessàries de React
import { createContext, useContext, useState } from "react";

// Creem el context del carret
const CartContext = createContext();

// Provider que envolta l'app i guarda el carret
export const CartProvider = ({ children }) => {

  // Estat on guardem les pizzes del carret
  const [cart, setCart] = useState([]);

  // Funció per afegir una pizza al carret
  const addToCart = (pizza) => {
    setCart((prev) => {

      // Comprovem si la pizza ja està al carret
      const existing = prev.find((p) => p.id === pizza.id);

      // Si ja existeix, augmentem la quantitat
      if (existing) {
        return prev.map((p) => p.id === pizza.id ? { ...p, quantity: p.quantity + 1 } : p);
      }

      // Si no existeix, l'afegim amb quantitat 1
      return [
        ...prev,
        {
          id: pizza.id,
          name: pizza.name,
          price: Number(pizza.price),
          quantity: 1
        }
      ];
    });
  };

  // Funció per eliminar una pizza del carret
  const removeFromCart = (id) => {
    setCart((prev) => prev.filter((item) => item.id !== id));
  };

  // Funció per buidar tot el carret
  const clearCart = () => {
    setCart([]);
  };

  return (
    // Compartim el carret i les funcions amb tota l'app
    <CartContext.Provider
      value={{ cart, addToCart, removeFromCart, clearCart }}
    >
      {children}
    </CartContext.Provider>
  );
};

// Hook per usar el carret fàcilment en qualsevol component
export const useCart = () => useContext(CartContext);
