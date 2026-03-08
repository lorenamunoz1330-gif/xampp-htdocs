<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Configuración del Juego</title>
    <link rel="stylesheet" href="api/css/admin.css">
</head>
<body>

    <main class="container">
        <section class="card">
            <header class="card-header">
                <h3>Control del Día del Juego</h3>
            </header>

            <div class="card-body">
                <label for="daySelect">Selecciona el día activo</label>
                <select id="daySelect" name="day">
                    <option value="1">Día 1</option>
                    <option value="2">Día 2</option>
                </select>
                <button type="button" class="btn-primary" onclick="saveDay()">
                    Guardar cambios
                </button>
            </div>
        </section>
    </main>

    <!-- Scripts -->
    <script src="js/game-settings.js"></script>
    <script src="js/game.js"></script>
    <script src="js/game-settings-admin.js"></script>

</body>
</html>
