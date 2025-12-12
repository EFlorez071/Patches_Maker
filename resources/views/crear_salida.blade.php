<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Salida - Patches Maker</title>
    <link rel="stylesheet" href="styles.css/styles.css">
</head>
<body>

    <nav class="navbar">
        <div class="logo-container">
            <svg class="logo-icon" viewBox="0 0 24 24" fill="black"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
            Patches Maker
        </div>
        <ul class="nav-links">
            <li><a href="dashboard">Mis salidas</a></li>
            <li><a href="#">Explorar</a></li>
            <li><input type="search" placeholder="Q Buscar" style="padding: 5px 10px; border-radius: 5px; border: 1px solid #ccc;"></li>
            <li><a href="#" aria-label="Notificaciones"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path><path d="M13.73 21a2 2 0 0 1-3.46 0"></path></svg></a></li>
            <li><img src="avatar.jpg" alt="Perfil" style="width: 30px; height: 30px; border-radius: 50%; object-fit: cover;"></li>
        </ul>
    </nav>

    <div class="dashboard-container">
        
        <section class="explore-section">
            <h1 class="welcome-header">¿A dónde vas?</h1>
            
            <input type="search" placeholder="Q Buscar un lugar o dirección" class="search-bar-lg">
            
            <h3>Destinos populares</h3>
            
            <div class="destinations-grid">
                <div class="destination-card">
                    <img src="https://via.placeholder.com/400x300/87CEEB/FFFFFF?text=Central+Park" alt="Central Park">
                    <p>Central Park</p>
                </div>
                <div class="destination-card">
                    <img src="https://via.placeholder.com/400x300/000000/FFFFFF?text=Times+Square" alt="Times Square">
                    <p>Times Square</p>
                </div>
                <div class="destination-card">
                    <img src="https://via.placeholder.com/400x300/CD5C5C/FFFFFF?text=Puente+Brooklyn" alt="Puente de Brooklyn">
                    <p>Puente de Brooklyn</p>
                </div>
                <div class="destination-card">
                    <img src="https://via.placeholder.com/400x300/A9A9A9/FFFFFF?text=El+Met" alt="El Met">
                    <p>El Met</p>
                </div>
            </div>
            
            <h3>Explorar en el mapa</h3>
            <div style="height: 300px; background-color: #e0e0e0; border-radius: 10px; margin-bottom: 3rem; display: flex; align-items: center; justify-content: center; color: #666;">
                Mapa interactivo de la zona
            </div>

        </section>

        <hr style="border: none; border-top: 1px solid #eee; margin: 4rem 0;">

        <div class="main-container" style="justify-content: space-around; padding: 0;">
            <section class="create-form-section">
                <h1>Crear una nueva salida</h1>
                
                <form action="#" method="POST">
                    <div class="form-group">
                        <label for="location">Ubicación</label>
                        <input type="text" id="location" class="form-control" placeholder="¿Dónde se realizaría la salida?" required>
                    </div>

                    <div class="form-group">
                        <label for="date">Fecha</label>
                        <input type="date" id="date" class="form-control" placeholder="¿Cuándo se realizaría la salida?" required>
                    </div>

                    <div class="form-group">
                        <label for="time">Tiempo</label>
                        <input type="time" id="time" class="form-control" placeholder="¿A qué hora comenzará la salida?" required>
                    </div>

                    <div class="form-group">
                        <label for="budget">Presupuesto</label>
                        <input type="number" id="budget" class="form-control" placeholder="¿Cuál es el presupuesto para la salida?" required>
                    </div>
                    
                    <div style="text-align: right; margin-top: 2rem;">
                        <button type="submit" class="btn-nav-primary" style="padding: 10px 30px;">Crear salida</button>
                    </div>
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
    </div>

</body>
</html>