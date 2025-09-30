@component(head)

<style>
       body {
         
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.1);
            max-width: 400px;
            width: 100%;
        }

        .login-container h2 {
            margin-bottom: 1rem;
            text-align: center;
            color: var(--color-texto-principal, #222);
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.3rem;
            font-weight: bold;
            color: var(--color-texto-secundario, #555);
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }

        input[type="submit"] {
            background-color: var(--color-acento-secundario, #457b9d);
            color: var(--color-boton-principal-texto, #fff);
            border: none;
            width: 100%;
            padding: 0.8rem;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #35608d;
        }

        .error-message {
            color: var(--color-acento-alerta, #d62828);
            text-align: center;
            margin-bottom: 1rem;
            font-weight: bold;
        }
    </style>

<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        <div class="error-message">{{ ERROR_LOGIN }}</div>
        <form action="?slug=login" method="POST">
            <div class="form-group">
                <label for="txt_email">Email</label>
                <input type="email" id="txt_email" name="txt_email" placeholder="Ingresa tu correo" required>
            </div>
            <div class="form-group">
                <label for="txt_password">Contraseña</label>
                <input type="password" id="txt_password" name="txt_password" placeholder="Ingresa tu contraseña" required>
            </div>
            <input type="submit" id="btn_ingresar" name="btn_ingresar" value="Ingresar">
        </form>
    </div>
</body>
</html>
