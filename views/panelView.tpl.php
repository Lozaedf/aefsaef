


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel - Personas Perdidas</title>
    <style>
        :root {
            --color-fondo-principal: #f9f9f9;
            --color-texto-principal: #222;
            --color-texto-secundario: #555;
            --color-acento-alerta: #d62828;
            --color-acento-secundario: #457b9d;
            --color-boton-principal-texto: #fff;
            --color-header-fondo: #fff;
            --color-footer-fondo: #222;
            --color-footer-texto: #fff;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--color-fondo-principal);
            color: var(--color-texto-principal);
            margin: 0;
        }

        header {
            background-color: var(--color-header-fondo);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        header h1 {
            margin: 0;
            font-size: 1.5rem;
            color: var(--color-acento-secundario);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-logout {
            background-color: var(--color-acento-alerta);
            color: var(--color-boton-principal-texto);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            cursor: pointer;
        }

        nav {
            background-color: var(--color-acento-secundario);
            padding: 0.5rem 1rem;
            display: flex;
            gap: 1rem;
        }

        nav a {
            color: #fff;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            padding: 2rem;
        }

        .welcome {
            margin-bottom: 2rem;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .stat-card {
            background: #fff;
            padding: 1rem;
            border-radius: 8px;
            box-shadow: 0px 2px 6px rgba(0,0,0,0.1);
            text-align: center;
        }

        .stat-card h3 {
            margin: 0;
            font-size: 1.2rem;
            color: var(--color-acento-secundario);
        }

        .stat-card p {
            font-size: 1.5rem;
            font-weight: bold;
            margin-top: 0.5rem;
        }

        footer {
            background-color: var(--color-footer-fondo);
            color: var(--color-footer-texto);
            text-align: center;
            padding: 1rem;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <header>
        <h1>Panel de Control</h1>
        <div class="user-info">
            <span>Bienvenido, <strong>{{ USUARIO_NOMBRE }}</strong></span>
            <form action="?slug=logout" method="POST">
                <button class="btn-logout" type="submit">Cerrar sesión</button>
            </form>
        </div>
    </header>

    <nav>
        <a href="?slug=dashboard">Inicio</a>
        <a href="?slug=reportar">Reportar Persona</a>
        <a href="?slug=casos">Casos Activos</a>
        <a href="?slug=perfil">Mi Perfil</a>
    </nav>

    <main>
        <div class="welcome">
            <h2>Hola {{ USUARIO_NOMBRE }}</h2>
            <p>Este es tu panel de control en <strong>Personas Perdidas</strong>. Aquí puedes gestionar reportes, ver casos y actualizar tu información.</p>
        </div>

        <div class="stats">
            <div class="stat-card">
                <h3>Casos Activos</h3>
                <p>{{ TOTAL_CASOS_ACTIVOS }}</p>
            </div>
            <div class="stat-card">
                <h3>Reportes Realizados</h3>
                <p>{{ TOTAL_REPORTES_USUARIO }}</p>
            </div>
            <div class="stat-card">
                <h3>Personas Encontradas</h3>
                <p>{{ TOTAL_PERSONAS_ENCONTRADAS }}</p>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Personas Perdidas | Todos los derechos reservados</p>
    </footer>
</body>
</html>
