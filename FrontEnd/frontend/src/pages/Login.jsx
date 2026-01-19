import { useState } from "react";
import { useNavigate } from "react-router-dom";

// Funció per fer login a l'API
import { login } from "../services/auth";

// Context d'autenticació
import { useAuth } from "../context/AuthContext";

function Login() {

  // Estat per guardar l'email
  const [email, setEmail] = useState("");

  // Estat per guardar la contrasenya
  const [password, setPassword] = useState("");

  // Estat per mostrar errors
  const [error, setError] = useState("");

  // Funció del context per guardar l'usuari loguejat
  const { loginUser } = useAuth();

  // Hook per canviar de pàgina
  const navigate = useNavigate();

  // Quan s'envia el formulari
  const handleSubmit = async (e) => {
    e.preventDefault();      
    setError("");            

    try {
      // Cridem a l'API per fer login
      const res = await login({login: email,password: password});

      // Guardem l'usuari i el token al context
      loginUser(res.data);

      // Redirigim al menu de pizzas
      navigate("/pizzas");

    } catch (err) {
      // Si falla el login, mostrem error
      setError("Email o password incorrectes");
    }
  };

  return (
    <div className="container mt-5" style={{ maxWidth: "400px" }}>
      <h2 className="mb-4 text-center">Iniciar sessió</h2>

      {/* Missatge d'error si el login falla */}
      {error && <div className="alert alert-danger">{error}</div>}

      {/* Formulari de login */}
      <form onSubmit={handleSubmit}>

        {/* Input email */}
        <input className="form-control mb-3" type="email" placeholder="Email" value={email}onChange={(e) => setEmail(e.target.value)} required/>

        {/* Input contrasenya */}
        <input className="form-control mb-3" type="password" placeholder="Contrasenya" value={password} onChange={(e) => setPassword(e.target.value)} required/>

        {/* Botó d'enviar */}
        <button className="btn btn-warning w-100"> Entrar </button>
      </form>
    </div>
  );
}

export default Login;