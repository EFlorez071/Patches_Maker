<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Patches Maker</title>
    <link rel="stylesheet" href="styles.css/styles.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo-container">
            <svg class="logo-icon" viewBox="0 0 24 24" fill="black"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            Patches Maker
        </div>
        <ul class="nav-links">
            <li><a href="index">Hogar</a></li>
            <li><a href="acerca_de">Acerca de</a></li>
            <li><a href="registro" class="btn-nav-primary">Registrarse</a></li>
        </ul>
    </nav>

    <div class="main-container">
        
        <section class="form-section">
            <h1>Inicia sesión a tu cuenta</h1>
            
            <form action="#" method="POST">
                <div class="form-group">
                    <label for="login_user">Nombre de usuario o correo electrónico</label>
                    <input type="text" id="login_user" class="form-control" placeholder="Introduce tu nombre de usuario o correo" required>
                </div>

                <div class="form-group">
                    <label for="login_pass">Contraseña</label>
                    <input type="password" id="login_pass" class="form-control" placeholder="Introduce tu contraseña" required>
                </div>

                <a href="#" class="forgot-pass">¿Has olvidado tu contraseña?</a>

                <button type="submit" class="btn-block">Acceso</button>
            </form>
        </section>

        <section class="image-section">
            <svg class="big-logo" viewBox="0 0 200 200">
                <circle cx="100" cy="100" r="90" stroke="black" stroke-width="2" fill="white" />
                <path id="curve" d="M 40,100 A 60,60 0 0,1 160,100" fill="none"/>
                <text width="200" text-anchor="middle" font-weight="bold" font-size="20" letter-spacing="4">
                    <textPath href="#curve" startOffset="50%">PATCHES</textPath>
                </text>
                <path d="M100 45 C80 45 65 60 65 80 C65 110 100 150 100 150 C100 150 135 110 135 80 C135 60 120 45 100 45 Z M100 90 C95 90 90 85 90 80 C90 75 95 70 100 70 C105 70 110 75 110 80 C110 85 105 90 100 90 Z" fill="black"/>
                <text x="100" y="170" text-anchor="middle" font-weight="bold" font-size="20" letter-spacing="2">MAKER</text>
            </svg>
        </section>
    </div>

</body>
</html>