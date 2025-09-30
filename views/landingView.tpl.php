

@component(head)

<body>
    <header>
        <h1>{{ APP_NAME }}</h1>
        <nav>
            <a href="#">Inicio</a>
            <a href="#">Reportar</a>
            <a href="#">Casos Activos</a>
            <a href="?slug=login">Iniciar</a>
        </nav>
    </header>

    <section class="hero">
        <h2>Ayudemos a encontrar a quienes más importan</h2>
        <p>{{ APP_DESCRIPTION }}</p>
        <div class="botones-accion">
            <button class="btn btn-principal">Reportar Persona</button>
            <button class="btn btn-secundario">Ver Casos</button>
        </div>
    </section>

    <section class="seccion">
        <h3>¿Cómo funciona?</h3>
        <p>Los municipios informan casos y los vecinos aportan datos. Entre todos podemos encontrar más rápido a las personas perdidas.</p>
    </section>

    @component(footer)
</body>
</html>
