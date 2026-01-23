// assets/js/main.js - VERSIÓN CORREGIDA

console.log('🔧 main.js cargado correctamente');

// Función para inicializar el contenido principal
function initMainContent() {
    console.log('🎮 Inicializando contenido principal...');
    
    try {
        // 1. Cubo 3D interactivo
        initCube3D();
        
        // 2. Efectos en botones
        initButtonEffects();
        
        // 3. Efecto de escritura
        initTypingEffect();
        
        // 4. Navegación responsive
        initResponsiveNav();
        
        console.log('✅ Contenido principal inicializado correctamente');
    } catch (error) {
        console.error('❌ Error al inicializar contenido:', error);
    }
}

// 1. Cubo 3D interactivo
function initCube3D() {
    const cube = document.querySelector('.cube');
    if (!cube) {
        console.warn('⚠️ Cubo 3D no encontrado');
        return;
    }
    
    console.log('🌀 Inicializando cubo 3D...');
    
    // Rotación automática
    cube.style.animation = 'rotateCube 20s infinite linear';
    
    let isDragging = false;
    let lastX = 0;
    let lastY = 0;
    let rotateX = 0;
    let rotateY = 0;
    
    // Mouse events
    cube.addEventListener('mousedown', function(e) {
        isDragging = true;
        lastX = e.clientX;
        lastY = e.clientY;
        cube.style.animationPlayState = 'paused';
        e.preventDefault();
    });
    
    document.addEventListener('mousemove', function(e) {
        if (!isDragging) return;
        
        const deltaX = e.clientX - lastX;
        const deltaY = e.clientY - lastY;
        
        rotateY += deltaX * 0.5;
        rotateX -= deltaY * 0.5;
        
        cube.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        
        lastX = e.clientX;
        lastY = e.clientY;
    });
    
    document.addEventListener('mouseup', function() {
        isDragging = false;
        setTimeout(() => {
            cube.style.animationPlayState = 'running';
        }, 1000);
    });
}

// 2. Efectos en botones
function initButtonEffects() {
    console.log('🔄 Inicializando efectos en botones...');
    
    // Botones interactivos
    const interactiveBtns = document.querySelectorAll('.interactive-btn');
    
    interactiveBtns.forEach(btn => {
        btn.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-5px)';
            const effect = this.querySelector('.btn-hover-effect');
            if (effect) effect.style.opacity = '1';
        });
        
        btn.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            const effect = this.querySelector('.btn-hover-effect');
            if (effect) effect.style.opacity = '0';
        });
    });
    
    // Enlaces de navegación
    const navLinks = document.querySelectorAll('.nav-link');
    
    navLinks.forEach(link => {
        link.addEventListener('mouseenter', function() {
            this.style.color = '#00f3ff';
            this.style.background = 'rgba(0, 243, 255, 0.1)';
        });
        
        link.addEventListener('mouseleave', function() {
            this.style.color = '';
            this.style.background = '';
        });
    });
}

// 3. Efecto de escritura
function initTypingEffect() {
    const subtitle = document.querySelector('.hero-subtitle');
    if (!subtitle) return;
    
    const originalText = subtitle.textContent;
    subtitle.textContent = '';
    
    let i = 0;
    function typeWriter() {
        if (i < originalText.length) {
            subtitle.textContent += originalText.charAt(i);
            i++;
            setTimeout(typeWriter, 50);
        }
    }
    
    // Iniciar después de un breve retraso
    setTimeout(typeWriter, 800);
}

// 4. Navegación responsive
function initResponsiveNav() {
    // Por ahora, solo un console log
    console.log('📱 Navegación responsive lista');
}

// Verificar si ya estamos en el contenido principal
if (document.getElementById('mainContent') && 
    document.getElementById('mainContent').classList.contains('show')) {
    console.log('⚡ Contenido principal ya visible, inicializando...');
    initMainContent();
}
