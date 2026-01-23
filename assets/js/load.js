// assets/js/load.js - VERSIÓN SIMPLIFICADA Y FUNCIONAL

console.log('🔧 load.js cargado correctamente');

// Esperar a que el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    console.log('🚀 Iniciando pantalla de carga...');
    
    const loadScreen = document.getElementById('loadScreen');
    const progressFill = document.getElementById('progressFill');
    const progressText = document.getElementById('progressText');
    const mainContent = document.getElementById('mainContent');
    
    // Verificar que los elementos existen
    if (!loadScreen || !progressFill || !progressText || !mainContent) {
        console.error('❌ Elementos del load no encontrados');
        return;
    }
    
    console.log('✅ Elementos del load encontrados');
    
    // Mensajes de progreso
    const messages = [
        'Conectando con servidor...',
        'Cargando módulos...',
        'Preparando interfaz...',
        '¡Listo!'
    ];
    
    let progress = 0;
    let currentStep = 0;
    
    // Función para simular carga rápida (2-3 segundos)
    function simulateLoad() {
        console.log('📈 Simulando carga...');
        
        const interval = setInterval(function() {
            // Incremento variable para simular carga realista
            let increment;
            if (progress < 40) {
                increment = 15; // Rápido al inicio
            } else if (progress < 80) {
                increment = 10; // Medio
            } else {
                increment = 5;  // Lento al final
            }
            
            progress += increment;
            
            // Limitar a 100%
            if (progress >= 100) {
                progress = 100;
                clearInterval(interval);
                finishLoad();
            }
            
            // Actualizar barra de progreso
            progressFill.style.width = progress + '%';
            
            // Cambiar mensaje según progreso
            updateMessage();
            
        }, 60); // Cada 60ms = ~2-3 segundos total
    }
    
    // Función para actualizar mensaje
    function updateMessage() {
        if (progress < 30 && currentStep === 0) {
            progressText.textContent = messages[0];
            currentStep = 1;
        } else if (progress < 60 && currentStep === 1) {
            progressText.textContent = messages[1];
            currentStep = 2;
        } else if (progress < 90 && currentStep === 2) {
            progressText.textContent = messages[2];
            currentStep = 3;
        } else if (progress >= 90 && currentStep === 3) {
            progressText.textContent = messages[3];
            progressText.style.color = '#64ffda';
        }
    }
    
    // Función para finalizar carga
    function finishLoad() {
        console.log('✅ Carga completada al 100%');
        
        // Esperar un momento para mostrar el mensaje final
        setTimeout(function() {
            // Ocultar pantalla de carga con animación
            loadScreen.style.opacity = '0';
            loadScreen.style.transition = 'opacity 0.5s ease';
            
            // Después de la animación, ocultar completamente
            setTimeout(function() {
                loadScreen.style.display = 'none';
                
                // Restaurar scroll del body (load.css lo había deshabilitado)
                try { document.body.style.overflow = 'auto'; } catch (e) { console.warn('No se pudo restaurar overflow:', e); }

                // Mostrar contenido principal
                mainContent.style.display = 'block';
                
                // Pequeño retraso para la transición de opacidad
                setTimeout(function() {
                    mainContent.classList.add('show');
                    
                    // Inicializar contenido principal
                    if (typeof initMainContent === 'function') {
                        console.log('🎮 Inicializando contenido principal...');
                        initMainContent();
                    } else {
                        console.warn('⚠️ initMainContent no definida');
                        // Forzar algunas inicializaciones básicas
                        initializeBasicInteractions();
                    }
                    
                }, 50);
                
            }, 500);
            
        }, 300);
    }
    
    // Inicializar interacciones básicas si main.js falla
    function initializeBasicInteractions() {
        console.log('⚡ Inicializando interacciones básicas...');
        
        // Cubo 3D básico
        const cube = document.querySelector('.cube');
        if (cube) {
            cube.style.animation = 'rotateCube 20s infinite linear';
        }
        
        // Efectos hover en botones
        const buttons = document.querySelectorAll('.interactive-btn');
        buttons.forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    }
    
    // Iniciar la simulación de carga después de un breve retraso
    console.log('⏳ Iniciando simulación de carga en 300ms...');
    setTimeout(simulateLoad, 300);
});
