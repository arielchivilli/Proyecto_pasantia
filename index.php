<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasantía | Sistema Principal</title>
    
    <!-- Estilos con rutas relativas CORRECTAS -->
    <link rel="stylesheet" href="./assets/css/load.css">
    <link rel="stylesheet" href="./assets/css/main.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;700&family=Exo+2:wght@300;400;500&display=swap" rel="stylesheet">
    
    <style>
        /* Estilos mínimos para integración */
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            background: #0a0a16;
        }
        
        #loadScreen {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #0a0a16;
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease;
        }
        
        #mainContent {
            display: none;
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        
        #mainContent.show {
            display: block;
            opacity: 1;
        }
        
        /* ===== SCROLL SICOPATA ===== */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: rgba(10, 10, 22, 0.8);
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(45deg, #00f3ff, #b967ff, #ff00ff);
            border-radius: 10px;
            animation: scrollThumbGlow 2s infinite alternate;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(45deg, #ff00ff, #b967ff, #00f3ff);
            box-shadow: 0 0 15px rgba(255, 0, 255, 0.5);
        }
        
        @keyframes scrollThumbGlow {
            0% { box-shadow: 0 0 5px #00f3ff; }
            50% { box-shadow: 0 0 10px #b967ff; }
            100% { box-shadow: 0 0 5px #ff00ff; }
        }
        
        /* Efecto de partículas en scroll */
        .scroll-particles {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        
        /* Efecto de gradiente al hacer scroll */
        .scroll-gradient {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 20%, rgba(0, 243, 255, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(183, 103, 255, 0.08) 0%, transparent 50%),
                radial-gradient(circle at 40% 60%, rgba(255, 0, 255, 0.06) 0%, transparent 50%);
            z-index: -2;
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        
        /* Líneas de escaneo */
        .scan-line {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #00f3ff, transparent);
            box-shadow: 0 0 10px #00f3ff;
            z-index: 9998;
            animation: scan 3s linear infinite;
            display: none;
        }
        
        @keyframes scan {
            0% { top: 0%; }
            100% { top: 100%; }
        }
        
        /* Efecto de texto flotante */
        .floating-text {
            animation: floatText 6s ease-in-out infinite;
        }
        
        @keyframes floatText {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body>
    <!-- ===== PANTALLA DE CARGA ===== -->
    <div id="loadScreen">
        <div class="liquid-background"></div>
        
        <div class="load-container">
            <div class="title-hologram">
                <h1 class="pulsing-text">PASANTÍA</h1>
                <div class="subtitle">Sistema de Gestión</div>
            </div>
            
            <div class="psychedelic-spinner">
                <div class="ring ring-1"></div>
                <div class="ring ring-2"></div>
                <div class="ring ring-3"></div>
                <div class="core"></div>
            </div>
            
            <div class="progress-container">
                <div class="progress-bar">
                    <div class="progress-fill" id="progressFill"></div>
                </div>
                <div class="progress-text" id="progressText">Inicializando sistema...</div>
            </div>
        </div>
    </div>

    <!-- ===== EFECTOS DE SCROLL ===== -->
    <div class="scan-line"></div>
    <div class="scroll-gradient"></div>
    <div class="scroll-particles"></div>

    <!-- ===== CONTENIDO PRINCIPAL ===== -->
    <div id="mainContent">
        <!-- Navegación -->
        <nav class="main-nav">
            <div class="nav-brand">
                <span class="brand-icon">🌀</span>
                <span class="brand-text">PASANTÍA</span>
            </div>
            
            <div class="nav-menu">
                <a href="./subpaginas/nosotros.php" class="nav-link">
                    <i class="fas fa-users"></i>
                    <span>Nosotros</span>
                </a>
                <a href="./subpaginas/empresas.php" class="nav-link">
                    <i class="fas fa-building"></i>
                    <span>Empresas</span>
                </a>
                <a href="./subpaginas/aplicaciones.php" class="nav-link">
                    <i class="fas fa-file-alt"></i>
                    <span>Aplicaciones</span>
                </a>
                <?php if(isset($_SESSION['estudiante_id'])): ?>
                    <a href="./perfil.php" class="nav-link">
                        <i class="fas fa-user"></i>
                        <span>Perfil</span>
                    </a>
                <?php else: ?>
                    <a href="./login.php" class="nav-link">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Ingresar</span>
                    </a>
                <?php endif; ?>
            </div>
        </nav>
        
        <!-- Contenido principal -->
        <main class="content-wrapper">
            <!-- Sección Hero -->
            <section class="hero-section">
                <div class="hero-content">
                    <h1 class="hero-title">
                        <span class="title-word word-1 floating-text">GESTIÓN</span>
                        <span class="title-word word-2 floating-text" style="animation-delay: 0.5s">INTELIGENTE</span>
                        <span class="title-word word-3 floating-text" style="animation-delay: 1s">DE PASANTÍAS</span>
                    </h1>
                    
                    <p class="hero-subtitle">
                        Conectamos talento estudiantil con oportunidades reales
                    </p>
                    
                    <div class="hero-buttons">
                        <?php if(isset($_SESSION['estudiante_id'])): ?>
                            <a href="./subpaginas/empresas.php" class="interactive-btn">
                                <div class="btn-content">
                                    <i class="fas fa-search"></i>
                                    <span>Explorar Empresas</span>
                                </div>
                                <div class="btn-hover-effect"></div>
                            </a>
                            <a href="./subpaginas/aplicaciones.php" class="interactive-btn btn-secondary">
                                <div class="btn-content">
                                    <i class="fas fa-list-check"></i>
                                    <span>Mis Aplicaciones</span>
                                </div>
                                <div class="btn-hover-effect"></div>
                            </a>
                        <?php else: ?>
                            <a href="./registro.php" class="interactive-btn">
                                <div class="btn-content">
                                    <i class="fas fa-rocket"></i>
                                    <span>Comenzar Ahora</span>
                                </div>
                                <div class="btn-hover-effect"></div>
                            </a>
                            <a href="./login.php" class="interactive-btn btn-secondary">
                                <div class="btn-content">
                                    <i class="fas fa-sign-in-alt"></i>
                                    <span>Acceder</span>
                                </div>
                                <div class="btn-hover-effect"></div>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="interactive-3d">
                    <div class="cube">
                        <div class="face front">💼</div>
                        <div class="face back">🎓</div>
                        <div class="face right">⚡</div>
                        <div class="face left">🚀</div>
                        <div class="face top">🌟</div>
                        <div class="face bottom">💻</div>
                    </div>
                </div>
            </section>
            
            <!-- Sección de Estadísticas -->
            <section class="stats-section">
                <h2 class="section-title">ESTADÍSTICAS EN TIEMPO REAL</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="stat-number" data-count="47">0</div>
                        <div class="stat-label">Empresas Aliadas</div>
                        <div class="stat-glow"></div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="stat-number" data-count="215">0</div>
                        <div class="stat-label">Estudiantes Activos</div>
                        <div class="stat-glow"></div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <div class="stat-number" data-count="89">0</div>
                        <div class="stat-label">Pasantías Activas</div>
                        <div class="stat-glow"></div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-number" data-count="96">96</div>
                        <div class="stat-label">% Satisfacción</div>
                        <div class="stat-glow"></div>
                    </div>
                </div>
            </section>
            
            <!-- Sección de Características -->
            <section class="features-section">
                <h2 class="section-title">CARACTERÍSTICAS DEL SISTEMA</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-brain"></i>
                        </div>
                        <h3>IA Inteligente</h3>
                        <p>Sistema de recomendación basado en aprendizaje automático.</p>
                        <div class="feature-tag">NUEVO</div>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Seguridad Avanzada</h3>
                        <p>Encriptación de datos y protección contra fraudes.</p>
                        <div class="feature-tag">PRO</div>
                    </div>
                    
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3>Rendimiento Máximo</h3>
                        <p>Interfaz optimizada para la mejor experiencia.</p>
                        <div class="feature-tag">RÁPIDO</div>
                    </div>
                </div>
            </section>
            
            <!-- Sección CTA -->
            <section class="cta-section">
                <div class="cta-content">
                    <h2>¿LISTO PARA TRANSFORMAR TU FUTURO?</h2>
                    <p>Únete a la plataforma más avanzada para prácticas profesionales</p>
                    <a href="<?php echo isset($_SESSION['estudiante_id']) ? './subpaginas/empresas.php' : './registro.php'; ?>" 
                       class="cta-button">
                        <span><?php echo isset($_SESSION['estudiante_id']) ? 'EXPLORAR EMPRESAS' : 'COMENZAR AHORA'; ?></span>
                        <i class="fas fa-arrow-right"></i>
                        <div class="cta-glow"></div>
                    </a>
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
                  equipo de desarrollo
                </div>
                <div class="footer-year">
                    © 2025 Politécnico Juan Pablo II
                </div>
            </div>
        </footer>
    </div>

    <!-- Scripts con rutas relativas CORRECTAS -->
    <script src="./assets/js/load.js"></script>
    <script src="./assets/js/main.js"></script>
    
    <script>
        // Script inline para efectos de scroll sicopata
        document.addEventListener('DOMContentLoaded', function() {
            console.log('🌐 Sistema Pasantía - Cargando efectos...');
            
            // Inicializar efectos cuando el contenido principal sea visible
            const observer = new MutationObserver(function(mutations) {
                mutations.forEach(function(mutation) {
                    if (mutation.target.id === 'mainContent' && 
                        mutation.target.classList.contains('show')) {
                        console.log('🎮 Inicializando efectos sicopatas...');
                        initScrollEffects();
                        initSicopataEffects();
                    }
                });
            });
            
            observer.observe(document.getElementById('mainContent'), {
                attributes: true,
                attributeFilter: ['class']
            });
        });
        
        function initScrollEffects() {
            // Mostrar línea de escaneo
            const scanLine = document.querySelector('.scan-line');
            if (scanLine) scanLine.style.display = 'block';
            
            // Efecto de gradiente al hacer scroll
            const scrollGradient = document.querySelector('.scroll-gradient');
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const maxScroll = document.body.scrollHeight - window.innerHeight;
                const scrollPercent = scrolled / maxScroll;
                
                if (scrollGradient) {
                    scrollGradient.style.opacity = scrollPercent * 0.5;
                }
                
                // Efecto de partículas al scroll
                createScrollParticles(scrolled);
            });
            
            // Crear partículas iniciales
            createScrollParticles(0);
        }
        
        function createScrollParticles(scrollPosition) {
            const container = document.querySelector('.scroll-particles');
            if (!container) return;
            
            // Limpiar partículas viejas
            container.innerHTML = '';
            
            // Crear nuevas partículas
            const particleCount = Math.floor(window.innerWidth / 50);
            const colors = ['#00f3ff', '#b967ff', '#ff00ff'];
            
            for (let i = 0; i < particleCount; i++) {
                const particle = document.createElement('div');
                particle.className = 'scroll-particle';
                
                // Posición aleatoria
                const left = Math.random() * 100;
                const top = (Math.random() * 100 + scrollPosition / 10) % 100;
                
                particle.style.left = `${left}%`;
                particle.style.top = `${top}%`;
                
                // Tamaño aleatorio
                const size = Math.random() * 4 + 1;
                particle.style.width = `${size}px`;
                particle.style.height = `${size}px`;
                
                // Color aleatorio
                particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                
                // Opacidad aleatoria
                particle.style.opacity = Math.random() * 0.3 + 0.1;
                
                // Animación
                const duration = Math.random() * 10 + 5;
                particle.style.animation = `float ${duration}s ease-in-out infinite`;
                particle.style.animationDelay = `${Math.random() * 5}s`;
                
                container.appendChild(particle);
            }
            
            // Añadir estilos CSS si no existen
            if (!document.querySelector('#scroll-particles-style')) {
                const style = document.createElement('style');
                style.id = 'scroll-particles-style';
                style.textContent = `
                    .scroll-particle {
                        position: absolute;
                        border-radius: 50%;
                        pointer-events: none;
                    }
                    
                    @keyframes float {
                        0%, 100% {
                            transform: translate(0, 0) rotate(0deg);
                        }
                        25% {
                            transform: translate(10px, -10px) rotate(90deg);
                        }
                        50% {
                            transform: translate(0, -20px) rotate(180deg);
                        }
                        75% {
                            transform: translate(-10px, -10px) rotate(270deg);
                        }
                    }
                `;
                document.head.appendChild(style);
            }
        }
        
        function initSicopataEffects() {
            // Efecto de texto brillante
            const titles = document.querySelectorAll('.section-title, .hero-title');
            titles.forEach(title => {
                title.addEventListener('mouseenter', function() {
                    this.style.textShadow = '0 0 20px #00f3ff, 0 0 40px #b967ff';
                });
                
                title.addEventListener('mouseleave', function() {
                    this.style.textShadow = '';
                });
            });
            
            // Efecto de pulso en botones CTA
            const ctaButton = document.querySelector('.cta-button');
            if (ctaButton) {
                setInterval(() => {
                    ctaButton.classList.toggle('pulse');
                }, 2000);
            }
            
            // Efecto de hover en tarjetas
            const cards = document.querySelectorAll('.stat-card, .feature-card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-10px) scale(1.05)';
                    this.style.boxShadow = '0 20px 40px rgba(0, 243, 255, 0.3)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '';
                });
            });
        }
    </script>
</body>
</html>