function Hero() {
  return (
    <section
      className="hero d-flex align-items-center"
      style={{
        // Imatge de fons del hero "La meva pagina inici"
        backgroundImage: "url('/pizza-suprema-tradicional-en-piedra-negra 1.png')",
        backgroundSize: "cover",        // L' imatge ocupa tot el espai
        backgroundPosition: "center",   // centrada
        height: "100vh",                // Altura de tota la pantalla
      }}
    >
      {/* Contingut central */}
      <div className="container text-center text-white">
        
        {/* Títol principal */}
        <h1 className="display-3 fw-bold">LA MIA MAMA</h1>

        {/* Subtítol */}
        <p className="lead">Sapore della nostra terra</p>

        {/* Botó que baixa fins al menú */}
        <a href="#menu" className="btn btn-danger btn-lg mt-3"> SEE THE MENU </a>
      </div>
    </section>
  );
}

export default Hero;
