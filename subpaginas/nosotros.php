<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nosotros | Sistema de Pasantías</title>
    
    <!-- Estilos -->
    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/nosotros.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Exo+2:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        /* Estilos específicos para Nosotros */
        body {
            background: #0a0a16;
            color: #fff;
            overflow-x: hidden;
        }
        
        /* Scroll personalizado */
        ::-webkit-scrollbar {
            width: 12px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(10, 10, 22, 0.8);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(45deg, #00f3ff, #b967ff, #ff00ff);
            border-radius: 10px;
            animation: scrollGlow 2s infinite alternate;
        }
        
        @keyframes scrollGlow {
            0% { box-shadow: 0 0 5px #00f3ff; }
            50% { box-shadow: 0 0 10px #b967ff; }
            100% { box-shadow: 0 0 5px #ff00ff; }
        }
        
        /* Efecto de partículas en fondo */
        .particles-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        /* Líneas de conexión entre equipo */
        .connection-line {
            position: absolute;
            height: 2px;
            background: linear-gradient(90deg, #00f3ff, #b967ff);
            transform-origin: left center;
            z-index: 1;
            opacity: 0.3;
        }
    </style>
</head>
<body>
    <!-- Partículas de fondo -->
    <div class="particles-bg"></div>
    
    <!-- Navegación -->
    <nav class="main-nav">
        <div class="nav-brand">
            <a href="../index.php" class="nav-link" style="background: transparent; padding: 0;">
                <span class="brand-icon">🌀</span>
                <span class="brand-text">PASANTÍA</span>
            </a>
        </div>
        
        <div class="nav-menu">
            <a href="../index.php" class="nav-link">
                <i class="fas fa-home"></i>
                <span>Inicio</span>
            </a>
            <a href="nosotros.php" class="nav-link active">
                <i class="fas fa-users"></i>
                <span>Nosotros</span>
            </a>
            <a href="empresas.php" class="nav-link">
                <i class="fas fa-building"></i>
                <span>Empresas</span>
            </a>
            <a href="aplicaciones.php" class="nav-link">
                <i class="fas fa-file-alt"></i>
                <span>Aplicaciones</span>
            </a>
            <?php if(isset($_SESSION['estudiante_id'])): ?>
                <a href="../perfil.php" class="nav-link">
                    <i class="fas fa-user"></i>
                    <span>Perfil</span>
                </a>
            <?php else: ?>
                <a href="../login.php" class="nav-link">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Ingresar</span>
                </a>
            <?php endif; ?>
        </div>
    </nav>
    
    <!-- Contenido principal -->
    <main class="nosotros-container">
        <!-- Hero Section con efecto 3D -->
        <section class="hero-nosotros">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="title-word">EL EQUIPO</span>
                    <span class="title-word highlight">DETRÁS DE LA</span>
                    <span class="title-word">REVOLUCIÓN</span>
                </h1>
                
                <div class="hero-subtitle">
                    <p>Transformando el futuro de las pasantías con innovación, tecnología y pasión</p>
                    <div class="hero-stats">
                        <div class="stat">
                            <div class="number" data-count="1000">0</div>
                            <div class="label">Líneas de código</div>
                        </div>
                        <div class="stat">
                            <div class="number" data-count="200">0</div>
                            <div class="label">Horas de desarrollo</div>
                        </div>
                        <div class="stat">
                            <div class="number" data-count="1">0</div>
                            <div class="label">Visión compartida</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Elemento 3D interactivo -->
            <div class="hologram-team">
                <div class="hologram-circle">
                    <div class="hologram-person" style="--delay: 0s">
                        <div class="avatar">A</div>
                    </div>
                    <div class="hologram-person" style="--delay: 1s">
                        <div class="avatar">X</div>
                    </div>
                    <div class="hologram-person" style="--delay: 2s">
                        <div class="avatar">B</div>
                    </div>
                    <div class="hologram-core">
                        <i class="fas fa-brain"></i>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Sección de Misión y Visión -->
        <section class="mission-vision">
            <div class="section-header">
                <h2 class="section-title">NUESTRA <span class="highlight">MISIÓN</span></h2>
                <div class="section-subtitle">Y lo que nos impulsa cada día</div>
            </div>
            
            <div class="mv-grid">
                <div class="mv-card mission">
                    <div class="mv-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>MISIÓN</h3>
                    <p>Revolucionar el sistema de pasantías del Politécnico Juan Pablo II mediante tecnología innovadora que conecte eficientemente a estudiantes con oportunidades reales de crecimiento profesional.</p>
                    <div class="mv-glow"></div>
                </div>
                
                <div class="mv-card vision">
                    <div class="mv-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>VISIÓN</h3>
                    <p>Ser el sistema de gestión de pasantías más avanzado de la región, reconocido por su innovación, eficiencia y capacidad para transformar la experiencia educativa-profesional de los estudiantes.</p>
                    <div class="mv-glow"></div>
                </div>
                
                <div class="mv-card values">
                    <div class="mv-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>VALORES</h3>
                    <ul>
                        <li><i class="fas fa-code"></i> Innovación tecnológica</li>
                        <li><i class="fas fa-shield-alt"></i> Integridad académica</li>
                        <li><i class="fas fa-bolt"></i> Eficiencia operativa</li>
                        <li><i class="fas fa-users"></i> Colaboración estudiantil</li>
                    </ul>
                    <div class="mv-glow"></div>
                </div>
            </div>
        </section>
        
        <!-- Sección del Equipo - ESTILO SICOPATA -->
        <section class="team-section">
            <div class="section-header">
                <h2 class="section-title">EL <span class="highlight">EQUIPO</span></h2>
                <div class="section-subtitle">Mentes creativas detrás del sistema</div>
            </div>
            
            <div class="team-grid">
                <!-- Miembro 1 -->
                <div class="team-card" data-member="ariel">
                    <div class="card-inner">
                        <div class="card-front">
                            <div class="member-avatar">
                                <div class="avatar-image" style="background: linear-gradient(45deg, #00f3ff, #0077ff);">
                                    <span>A</span>
                                </div>
                                <div class="avatar-glow"></div>
                            </div>
                            <h3 class="member-name">Ariel Chivilli</h3>
                            <p class="member-role">Arquitecto Principal</p>
                            <div class="member-skills">
                                <span class="skill">PHP</span>
                                <span class="skill">JavaScript</span>
                                <span class="skill">MySQL</span>
                            </div>
                        </div>
                        <div class="card-back">
                            <h4>Especialidades</h4>
                            <ul>
                                <li>Backend Development</li>
                                <li>Base de Datos</li>
                                <li>Seguridad Web</li>
                                <li>API Design</li>
                            </ul>
                            <div class="member-quote">
                                "La innovación no tiene límites cuando la tecnología se une con la educación"
                            </div>
                        </div>
                    </div>
                    <div class="card-hologram"></div>
                </div>
                
                <!-- Miembro 2 -->
                <div class="team-card" data-member="xavier">
                    <div class="card-inner">
                        <div class="card-front">
                            <div class="member-avatar">
                                <div class="avatar-image" style="background: linear-gradient(45deg, #b967ff, #ff00ff);">
                                    <span>X</span>
                                </div>
                                <div class="avatar-glow"></div>
                            </div>
                            <h3 class="member-name">Xavier Soto</h3>
                            <p class="member-role">Diseñador UI/UX</p>
                            <div class="member-skills">
                                <span class="skill">CSS3</span>
                                <span class="skill">Animaciones</span>
                                <span class="skill">Figma</span>
                            </div>
                        </div>
                        <div class="card-back">
                            <h4>Especialidades</h4>
                            <ul>
                                <li>Diseño de Interfaz</li>
                                <li>Experiencia de Usuario</li>
                                <li>Animaciones Web</li>
                                <li>Prototipado</li>
                            </ul>
                            <div class="member-quote">
                                "Cada píxel cuenta cuando se trata de crear experiencias memorables"
                            </div>
                        </div>
                    </div>
                    <div class="card-hologram"></div>
                </div>
                
                <!-- Miembro 3 -->
                <div class="team-card" data-member="brashlly">
                    <div class="card-inner">
                        <div class="card-front">
                            <div class="member-avatar">
                                <div class="avatar-image" style="background: linear-gradient(45deg, #ff6b9d, #ff00ff);">
                                    <span>B</span>
                                </div>
                                <div class="avatar-glow"></div>
                            </div>
                            <h3 class="member-name">Brashlly Hernández</h3>
                            <p class="member-role">Frontend Developer</p>
                            <div class="member-skills">
                                <span class="skill">HTML5</span>
                                <span class="skill">JavaScript</span>
                                <span class="skill">React</span>
                            </div>
                        </div>
                        <div class="card-back">
                            <h4>Especialidades</h4>
                            <ul>
                                <li>Desarrollo Frontend</li>
                                <li>Interactividad</li>
                                <li>Optimización</li>
                                <li>Cross-browser</li>
                            </ul>
                            <div class="member-quote">
                                "El código no solo funciona, cuenta una historia y crea una experiencia"
                            </div>
                        </div>
                    </div>
                    <div class="card-hologram"></div>
                </div>
            </div>
        </section>
        
        <!-- Sección Tecnologías -->
        <section class="tech-section">
            <div class="section-header">
                <h2 class="section-title">TECNOLOGÍAS <span class="highlight">IMPLEMENTADAS</span></h2>
                <div class="section-subtitle">El stack tecnológico que potencia nuestro sistema</div>
            </div>
            
            <div class="tech-grid">
                <div class="tech-card" data-tech="php">
                    <div class="tech-icon">
                        <i class="fab fa-php"></i>
                    </div>
                    <h3>PHP 8.2</h3>
                    <p>Backend robusto y seguro para procesamiento de datos</p>
                    <div class="tech-progress">
                        <div class="progress-bar" style="width: 95%"></div>
                    </div>
                </div>
                
                <div class="tech-card" data-tech="js">
                    <div class="tech-icon">
                        <i class="fab fa-js"></i>
                    </div>
                    <h3>JavaScript ES6+</h3>
                    <p>Interactividad avanzada y experiencias dinámicas</p>
                    <div class="tech-progress">
                        <div class="progress-bar" style="width: 90%"></div>
                    </div>
                </div>
                
                <div class="tech-card" data-tech="mysql">
                    <div class="tech-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <h3>MySQL 8.0</h3>
                    <p>Gestión eficiente de datos estudiantiles y empresariales</p>
                    <div class="tech-progress">
                        <div class="progress-bar" style="width: 88%"></div>
                    </div>
                </div>
                
                <div class="tech-card" data-tech="html">
                    <div class="tech-icon">
                        <i class="fab fa-html5"></i>
                    </div>
                    <h3>HTML5</h3>
                    <p>Estructura semántica y accesible para todos</p>
                    <div class="tech-progress">
                        <div class="progress-bar" style="width: 98%"></div>
                    </div>
                </div>
                
                <div class="tech-card" data-tech="css">
                    <div class="tech-icon">
                        <i class="fab fa-css3-alt"></i>
                    </div>
                    <h3>CSS3 + SASS</h3>
                    <p>Diseños responsivos y experiencias visuales únicas</p>
                    <div class="tech-progress">
                        <div class="progress-bar" style="width: 92%"></div>
                    </div>
                </div>
                
                <div class="tech-card" data-tech="ai">
                    <div class="tech-icon">
                        <i class="fas fa-robot"></i>
                    </div>
                    <h3>IA Integrada</h3>
                    <p>Recomendaciones inteligentes para estudiantes</p>
                    <div class="tech-progress">
                        <div class="progress-bar" style="width: 75%"></div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Sección Historia -->
        <section class="history-section">
            <div class="section-header">
                <h2 class="section-title">NUESTRA <span class="highlight">HISTORIA</span></h2>
                <div class="section-subtitle">Desde una idea hasta una realidad impactante</div>
            </div>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">Enero 2025</div>
                    <div class="timeline-content">
                        <h3>Nace la Idea</h3>
                        <p>Identificamos los problemas del sistema actual de pasantías y comenzamos a esbozar la solución.</p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">Febrero 2025</div>
                    <div class="timeline-content">
                        <h3>Diseño del Sistema</h3>
                        <p>Creación de wireframes y arquitectura de la base de datos. Planificación detallada de cada módulo.</p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">Marzo 2025</div>
                    <div class="timeline-content">
                        <h3>Desarrollo Intensivo</h3>
                        <p>+200 horas de código. Implementación de backend, frontend y sistema de evaluación.</p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">Abril 2025</div>
                    <div class="timeline-content">
                        <h3>Pruebas y Optimización</h3>
                        <p>Testing exhaustivo, corrección de bugs y optimización de rendimiento.</p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">Mayo 2025</div>
                    <div class="timeline-content">
                        <h3>Lanzamiento Oficial</h3>
                        <p>Presentación en la feria tecnológica del Politécnico. ¡El sistema está listo para revolucionar!</p>
                    </div>
                    <div class="timeline-dot"></div>
                </div>
            </div>
        </section>
        
        <!-- Sección CTA Final -->
        <section class="cta-final">
            <div class="cta-content">
                <h2>¿LISTO PARA SER PARTE DEL CAMBIO?</h2>
                <p>Únete a la revolución de las pasantías y transforma tu experiencia profesional</p>
                <div class="cta-buttons">
                    <a href="../index.php" class="cta-btn primary">
                        <i class="fas fa-rocket"></i>
                        <span>VOLVER AL INICIO</span>
                    </a>
                    <a href="empresas.php" class="cta-btn secondary">
                        <i class="fas fa-building"></i>
                        <span>VER EMPRESAS</span>
                    </a>
                </div>
            </div>
        </section>
    </main>
    
    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-brand">
                <span class="footer-icon">🌀</span>
                <span>SISTEMA DE PASANTÍAS</span>
            </div>
            <div class="footer-team">
                <span>Ariel Chivilli</span>
                <span class="divider">•</span>
                <span>Xavier Soto</span>
                <span class="divider">•</span>
                <span>Brashlly Hernández</span>
            </div>
            <div class="footer-year">
                © 2025 Politécnico Juan Pablo II | Todos los derechos reservados
            </div>
            <div class="footer-social">
                <a href="#" class="social-link">
                    <i class="fab fa-github"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="social-link">
                    <i class="fas fa-envelope"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="../assets/js/main.js"></script>
    <script src="../assets/js/nosotros.js"></script>
</body>
</html>