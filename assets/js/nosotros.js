// assets/js/nosotros.js - INTERACTIVIDAD PARA NOSOTROS

document.addEventListener('DOMContentLoaded', function() {
    console.log('👥 Inicializando página Nosotros...');
    
    // 1. Partículas de fondo
    createBackgroundParticles();
    
    // 2. Animación de números contadores
    animateCounters();
    
    // 3. Efectos en tarjetas del equipo
    initTeamCards();
    
    // 4. Conexiones entre miembros del equipo
    createTeamConnections();
    
    // 5. Efecto de scroll en timeline
    initTimelineScroll();
    
    // 6. Interactividad en tarjetas de tecnología
    initTechCards();
    
    // 7. Efecto de escritura en títulos
    initTitleTyping();
});

// 1. Partículas de fondo
function createBackgroundParticles() {
    const container = document.querySelector('.particles-bg');
    if (!container) return;
    
    const colors = ['#00f3ff', '#b967ff', '#ff00ff', '#64ffda'];
    
    for (let i = 0; i < 30; i++) {
        const particle = document.createElement('div');
        particle.className = 'background-particle';
        
        // Posición aleatoria
        particle.style.left = Math.random() * 100 + 'vw';
        particle.style.top = Math.random() * 100 + 'vh';
        
        // Tamaño aleatorio
        const size = Math.random() * 5 + 1;
        particle.style.width = size + 'px';
        particle.style.height = size + 'px';
        
        // Color aleatorio
        particle.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
        
        // Opacidad aleatoria
        particle.style.opacity = Math.random() * 0.2 + 0.1;
        
        // Animación
        const duration = Math.random() * 20 + 10;
        particle.style.animation = `floatParticle ${duration}s ease-in-out infinite`;
        particle.style.animationDelay = Math.random() * 5 + 's';
        
        container.appendChild(particle);
    }
    
    // Añadir estilos CSS para las partículas
    const style = document.createElement('style');
    style.textContent = `
        .background-particle {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }
        
        @keyframes floatParticle {
            0%, 100% {
                transform: translate(0, 0) rotate(0deg);
            }
            25% {
                transform: translate(20px, -20px) rotate(90deg);
            }
            50% {
                transform: translate(0, -40px) rotate(180deg);
            }
            75% {
                transform: translate(-20px, -20px) rotate(270deg);
            }
        }
    `;
    document.head.appendChild(style);
}

// 2. Animación de números contadores
function animateCounters() {
    const counters = document.querySelectorAll('.number[data-count]');
    
    counters.forEach(counter => {
        const target = parseInt(counter.getAttribute('data-count'));
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const updateCounter = () => {
            current += step;
            if (current < target) {
                counter.textContent = Math.floor(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.textContent = target;
            }
        };
        
        // Iniciar cuando el elemento sea visible
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                updateCounter();
                observer.unobserve(counter);
            }
        });
        
        observer.observe(counter);
    });
}

// 3. Efectos en tarjetas del equipo
function initTeamCards() {
    const teamCards = document.querySelectorAll('.team-card');
    
    teamCards.forEach(card => {
        // Efecto de rotación 3D mejorado
        card.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateY = (x - centerX) / 20;
            const rotateX = (centerY - y) / 20;
            
            this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0)';
        });
        
        // Efecto de brillo en hover
        const hologram = card.querySelector('.card-hologram');
        if (hologram) {
            card.addEventListener('mouseenter', function() {
                hologram.style.animation = 'hologramScan 2s linear infinite';
            });
            
            card.addEventListener('mouseleave', function() {
                hologram.style.animation = 'none';
            });
            
            // Añadir animación de escaneo
            const scanStyle = document.createElement('style');
            scanStyle.textContent = `
                @keyframes hologramScan {
                    0% { background-position: -100% 0; }
                    100% { background-position: 200% 0; }
                }
            `;
            document.head.appendChild(scanStyle);
        }
    });
}

// 4. Conexiones entre miembros del equipo
function createTeamConnections() {
    const teamCards = document.querySelectorAll('.team-card');
    const container = document.querySelector('.team-grid');
    
    if (!container || teamCards.length < 2) return;
    
    // Crear líneas de conexión
    for (let i = 0; i < teamCards.length - 1; i++) {
        for (let j = i + 1; j < teamCards.length; j++) {
            createConnectionLine(teamCards[i], teamCards[j], container);
        }
    }
}

function createConnectionLine(card1, card2, container) {
    const line = document.createElement('div');
    line.className = 'connection-line';
    
    // Calcular posición y ángulo
    const rect1 = card1.getBoundingClientRect();
    const rect2 = card2.getBoundingClientRect();
    
    const x1 = rect1.left + rect1.width / 2;
    const y1 = rect1.top + rect1.height / 2;
    const x2 = rect2.left + rect2.width / 2;
    const y2 = rect2.top + rect2.height / 2;
    
    const length = Math.sqrt(Math.pow(x2 - x1, 2) + Math.pow(y2 - y1, 2));
    const angle = Math.atan2(y2 - y1, x2 - x1) * (180 / Math.PI);
    
    // Establecer propiedades de la línea
    line.style.width = `${length}px`;
    line.style.left = `${x1}px`;
    line.style.top = `${y1}px`;
    line.style.transform = `rotate(${angle}deg)`;
    
    // Animación de pulso
    line.style.animation = `pulseLine 2s ease-in-out infinite`;
    line.style.animationDelay = `${Math.random() * 2}s`;
    
    container.appendChild(line);
    
    // Actualizar posición en resize
    window.addEventListener('resize', function updateLine() {
        const newRect1 = card1.getBoundingClientRect();
        const newRect2 = card2.getBoundingClientRect();
        
        const newX1 = newRect1.left + newRect1.width / 2;
        const newY1 = newRect1.top + newRect1.height / 2;
        const newX2 = newRect2.left + newRect2.width / 2;
        const newY2 = newRect2.top + newRect2.height / 2;
        
        const newLength = Math.sqrt(Math.pow(newX2 - newX1, 2) + Math.pow(newY2 - newY1, 2));
        const newAngle = Math.atan2(newY2 - newY1, newX2 - newX1) * (180 / Math.PI);
        
        line.style.width = `${newLength}px`;
        line.style.left = `${newX1}px`;
        line.style.top = `${newY1}px`;
        line.style.transform = `rotate(${newAngle}deg)`;
    });
    
    // Añadir animación CSS
    const style = document.createElement('style');
    if (!document.querySelector('#connection-styles')) {
        style.id = 'connection-styles';
        style.textContent = `
            @keyframes pulseLine {
                0%, 100% { opacity: 0.2; }
                50% { opacity: 0.6; }
            }
        `;
        document.head.appendChild(style);
    }
}

// 5. Efecto de scroll en timeline
function initTimelineScroll() {
    const timelineItems = document.querySelectorAll('.timeline-item');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                
                // Animación para el punto de timeline
                const dot = entry.target.querySelector('.timeline-dot');
                if (dot) {
                    dot.style.animation = 'dotPulse 1s ease-out';
                }
            }
        });
    }, {
        threshold: 0.3
    });
    
    timelineItems.forEach(item => {
        item.style.opacity = '0';
        item.style.transform = 'translateY(30px)';
        item.style.transition = 'all 0.6s ease';
        observer.observe(item);
    });
    
    // Añadir animación para los puntos
    const style = document.createElement('style');
    style.textContent = `
        @keyframes dotPulse {
            0% { transform: translate(-50%, -50%) scale(1); }
            50% { transform: translate(-50%, -50%) scale(1.5); }
            100% { transform: translate(-50%, -50%) scale(1); }
        }
    `;
    document.head.appendChild(style);
}

// 6. Interactividad en tarjetas de tecnología
function initTechCards() {
    const techCards = document.querySelectorAll('.tech-card');
    
    techCards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            const icon = this.querySelector('.tech-icon');
            const progressBar = this.querySelector('.progress-bar');
            
            if (icon) {
                icon.style.transform = 'scale(1.2) rotate(10deg)';
                icon.style.transition = 'transform 0.3s ease';
            }
            
            if (progressBar) {
                progressBar.style.animation = 'progressGlow 1s infinite alternate';
            }
        });
        
        card.addEventListener('mouseleave', function() {
            const icon = this.querySelector('.tech-icon');
            const progressBar = this.querySelector('.progress-bar');
            
            if (icon) {
                icon.style.transform = 'scale(1) rotate(0deg)';
            }
            
            if (progressBar) {
                progressBar.style.animation = 'none';
            }
        });
    });
    
    // Añadir animación de brillo para progress bars
    const style = document.createElement('style');
    style.textContent = `
        @keyframes progressGlow {
            0% { box-shadow: 0 0 5px #00f3ff; }
            100% { box-shadow: 0 0 15px #00f3ff; }
        }
    `;
    document.head.appendChild(style);
}

// 7. Efecto de escritura en títulos
function initTitleTyping() {
    const mainTitle = document.querySelector('.hero-nosotros .hero-title');
    if (!mainTitle) return;
    
    const text = mainTitle.textContent;
    mainTitle.textContent = '';
    
    let i = 0;
    function typeWriter() {
        if (i < text.length) {
            mainTitle.textContent += text.charAt(i);
            i++;
            setTimeout(typeWriter, 50);
        }
    }
    
    // Iniciar después de un breve retraso
    setTimeout(typeWriter, 500);
}

// Inicializar efectos cuando la página esté lista
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAllEffects);
} else {
    initAllEffects();
}

function initAllEffects() {
    console.log('🚀 Inicializando todos los efectos de Nosotros...');
}