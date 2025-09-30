<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>{{ APP_SECTION }} - {{ APP_NAME }}</title>
    <style>
        

        :root {
    /* Paleta de colores */
    --color-fondo-principal: {{ COLOR_FONDO_PRINCIPAL }};
    --color-texto-principal: {{ COLOR_TEXTO_PRINCIPAL }};
    --color-texto-secundario: {{ COLOR_TEXTO_SECUNDARIO }};
    --color-acento-alerta: {{ COLOR_ACENTO_ALERTA }}; /* Urgencia / alerta */
    --color-acento-secundario: {{ COLOR_ACENTO_SECUNDARIO }}; /* Confianza / enlaces */
    --color-boton-principal-fondo: var(--color-acento-alerta);
    --color-boton-principal-texto: {{ COLOR_BOTON_PRINCIPAL_TEXTO }};
    --color-boton-secundario-fondo: var(--color-acento-secundario);
    --color-boton-secundario-texto: {{ COLOR_BOTON_SECUNDARIO_TEXTO }};
    --color-header-fondo: {{ COLOR_HEADER_FONDO }};
    --color-footer-fondo: {{ COLOR_FOOTER_FONDO }};
    --color-footer-texto: {{ COLOR_FOOTER_TEXTO }};
}

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: var(--color-fondo-principal);
            color: var(--color-texto-principal);
            line-height: 1.6;
        }


        header {
            background-color: var(--color-header-fondo);
            padding: 1rem 2rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            font-size: 1.5rem;
            color: var(--color-acento-alerta);
        }

        nav a {
            margin-left: 1rem;
            text-decoration: none;
            color: var(--color-texto-secundario);
            font-weight: bold;
        }

        nav a:hover {
            color: var(--color-acento-secundario);
        }

        .hero {
            text-align: center;
            padding: 4rem 2rem;
            background: linear-gradient(rgba(0,0,0,0.4), rgba(0,0,0,0.4)), 
                        url('https://images.unsplash.com/photo-1520975922203-42d2444e6590?auto=format&fit=crop&w=1500&q=80') center/cover no-repeat;
            color: #fff;
        }

        .hero h2 {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        .botones-accion {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border: none;
            cursor: pointer;
            font-size: 1rem;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .btn-principal {
            background-color: var(--color-boton-principal-fondo);
            color: var(--color-boton-principal-texto);
        }

        .btn-principal:hover {
            background-color: #b21f1f;
        }

        .btn-secundario {
            background-color: var(--color-boton-secundario-fondo);
            color: var(--color-boton-secundario-texto);
        }

        .btn-secundario:hover {
            background-color: #35608d;
        }

        .seccion {
            padding: 2rem;
            max-width: 1100px;
            margin: auto;
            text-align: center;
        }

        .seccion h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }

        .seccion p {
            color: var(--color-texto-secundario);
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