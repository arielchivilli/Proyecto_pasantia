<?php
// load.php - Pantalla de carga psicodélica
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasantía | Cargando...</title>
    <link rel="stylesheet" href="assets/css/load.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Fondo animado -->
    <div class="liquid-background"></div>
    
    <!-- Contenido principal -->
    <div class="load-container">
        <!-- Logo/Título central -->
        <div class="title-hologram">
            <h1 class="pulsing-text">PASANTÍA</h1>
            <div class="subtitle">Sistema de Gestión</div>
        </div>
        
        <!-- Spinner psicodélico -->
        <div class="psychedelic-spinner">
            <div class="ring ring-1"></div>
            <div class="ring ring-2"></div>
            <div class="ring ring-3"></div>
            <div class="core"></div>
        </div>
        
        <!-- Barra de progreso -->
        <div class="progress-container">
            <div class="progress-bar">
                <div class="progress-fill"></div>
            </div>
            <div class="progress-text">Inicializando sistema...</div>
        </div>
        
        <!-- Mensajes aleatorios -->
        <div class="loading-messages">
            <div class="message active">Conectando con servidor...</div>
            <div class="message">Cargando módulos...</div>
            <div class="message">Verificando datos...</div>
            <div class="message">Preparando interfaz...</div>
            <div class="message">¡Casi listo!</div>
        </div>
        
        <!-- Efecto de partículas -->
        <div class="particles-container"></div>
    </div>
    
    <!-- Audio de ambiente (opcional) -->
    <audio id="ambient-sound" loop>
        <source src="https://assets.mixkit.co/sfx/preview/mixkit-arcade-game-jump-coin-216.mp3" type="audio/mpeg">
    </audio>
    
    <script src="assets/js/load.js"></script>
</body>
</html>