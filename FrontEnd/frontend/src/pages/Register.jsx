import { useState } from "react";
import { useNavigate } from "react-router-dom";

// Funció per registrar usuari a l'API
import { register } from "../services/auth";

function Register() {

  // Estat pel nom
  const [name, setName] = useState("");

  // Estat per l'email
  const [email, setEmail] = useState("");

  // Estat per la contrasenya
  const [password, setPassword] = useState("");

  // Estat per mostrar errors
  const [error, setError] = useState("");

  // Hook per redirigir
  const navigate = useNavigate();

  // Quan s'envia el formulari
  const handleSubmit = async (e) => {
    e.preventDefault();
    setError("");

    try {
      // Cridem a l'API per crear l'usuari
      await register({
        name,
        email,
        password,
        password_confirmation: password // Laravel ho demana
      });

      // Si tot va bé, anem al login
      navigate("/login");

    } catch (err) {
      // Si falla el registre
      setError("Error al registrar usuari");
    }
  };

  return (
    <div className="container mt-5" style={{ maxWidth: "400px" }}>
      <h2 className="mb-4 text-center">Crear compte</h2>

      {/* Missatge d'error */}
      {error && <div className="alert alert-danger">{error}</div>}

      {/* Formulari de registre */}
      <form onSubmit={handleSubmit}>

        {/* Nom */}
        <input
          className="form-control mb-3"
          placeholder="Nom"
          value={name}
          onChange={e => setName(e.target.value)}
          required
        />

        {/* Email */}
        <input
          className="form-control mb-3"
          type="email"
          placeholder="Email"
          value={email}
          onChange={e => setEmail(e.target.value)}
          required
        />

        {/* Contrasenya */}
        <input
          className="form-control mb-3"
          type="password"
          placeholder="Contrasenya"
          value={password}
          onChange={e => setPassword(e.target.value)}
          required
        />

        {/* Botó */}
        <button className="btn btn-warning w-100"> Registrar-me </button>
      </form>
    </div>
  );
}

export default Register;