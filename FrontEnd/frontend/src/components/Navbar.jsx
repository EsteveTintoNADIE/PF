// Importem Link per navegar sense recarregar la pàgina
import { Link } from "react-router-dom";

// Context d’autenticació (usuari i logout)
import { useAuth } from "../context/AuthContext";

// Context del carret
import { useCart } from "../context/CartContext";

// Logo del restaurant
import logo from "../assets/logo.png";

function Navbar() {
  // Agafem l’usuari loguejat i la funció de logout
  const { user, logoutUser } = useAuth();

  // Agafem el carret
  const { cart } = useCart();

  // Calculem el nombre total d’items del carret
  const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0 );

  return (
    // Navbar de Bootstrap
    <nav className="navbar navbar-expand-lg navbar-dark bg-dark">
      <div className="container">

        {/* LEl logo + nom del restaurant "la mia mama" */}
        <Link className="navbar-brand d-flex align-items-center" to="/">
        <img src={logo} alt="La Mia Mama" height="40" className="me-2"/> La Mia Mama </Link>

        {/* Contingut del menú */}
        <div className="collapse navbar-collapse">
          <ul className="navbar-nav ms-auto">

            {/* Enllaç al menú de pizzes */}
            <li className="nav-item">
              <Link className="nav-link" to="/">Pizzes</Link>
            </li>

            {/* Si NO hi ha usuari loguejat */}
            {!user && (
              <>
                <li className="nav-item">
                  <Link className="nav-link" to="/login">Login</Link>
                </li>

                <li className="nav-item">
                  <Link className="nav-link" to="/register">Registre</Link>
                </li>
              </>
            )}

            {/* Si HI ha usuari loguejat */}
            {user && (
              <>
                {/* Enllaç al carret amb el nombre d’items */}
                <li className="nav-item">
                  <Link className="nav-link" to="/cart">
                    🛒 Carret ({totalItems})
                  </Link>
                </li>

                {/* Botó de logout */}
                <li className="nav-item">
                  <button className="btn btn-danger ms-3" onClick={logoutUser}> Logout </button>
                </li>
              </>
            )}

          </ul>
        </div>
      </div>
    </nav>
  );
}

export default Navbar;
