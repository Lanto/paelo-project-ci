{{-- Composant de célébration confetti/feu d'artifice --}}
{{-- Usage : @include('components.confetti-celebration') --}}

<style>
    .confetti-container {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        pointer-events: none;
        z-index: 99999;
        overflow: hidden;
    }

    .confetti-piece {
        position: absolute;
        width: 10px;
        height: 10px;
        top: -20px;
        opacity: 0;
        animation: confetti-fall linear forwards;
    }

    .confetti-piece.circle {
        border-radius: 50%;
    }

    .confetti-piece.rect {
        border-radius: 2px;
    }

    .confetti-piece.star {
        clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
    }

    @keyframes confetti-fall {
        0% {
            opacity: 1;
            top: -10%;
            transform: translateX(0) rotateZ(0deg) scale(1);
        }
        25% {
            opacity: 1;
            transform: translateX(var(--drift-x, 30px)) rotateZ(180deg) scale(1.1);
        }
        50% {
            opacity: 0.9;
            transform: translateX(calc(var(--drift-x, 30px) * -0.5)) rotateZ(360deg) scale(0.9);
        }
        75% {
            opacity: 0.7;
            transform: translateX(var(--drift-x, 30px)) rotateZ(540deg) scale(0.8);
        }
        100% {
            opacity: 0;
            top: 105%;
            transform: translateX(calc(var(--drift-x, 30px) * -1)) rotateZ(720deg) scale(0.6);
        }
    }

    /* Effet de flash lumineux initial */
    .celebration-flash {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle at 50% 30%, rgba(255, 215, 0, 0.3), transparent 70%);
        pointer-events: none;
        z-index: 99998;
        opacity: 0;
        animation: flash-burst 1.5s ease-out forwards;
    }

    @keyframes flash-burst {
        0% { opacity: 0; transform: scale(0.5); }
        15% { opacity: 1; transform: scale(1); }
        100% { opacity: 0; transform: scale(1.5); }
    }

    /* Étoiles scintillantes */
    .sparkle {
        position: fixed;
        pointer-events: none;
        z-index: 99999;
        animation: sparkle-pop 0.8s ease-out forwards;
    }

    .sparkle::before,
    .sparkle::after {
        content: '';
        position: absolute;
        background: gold;
    }

    .sparkle::before {
        width: 3px;
        height: 14px;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        border-radius: 2px;
    }

    .sparkle::after {
        width: 14px;
        height: 3px;
        left: 50%;
        top: 50%;
        transform: translate(-50%, -50%);
        border-radius: 2px;
    }

    @keyframes sparkle-pop {
        0% { opacity: 0; transform: scale(0) rotate(0deg); }
        50% { opacity: 1; transform: scale(1.5) rotate(45deg); }
        100% { opacity: 0; transform: scale(0) rotate(90deg); }
    }
</style>

<script>
    function launchCelebration() {
        const colors = [
            '#FFD700', '#FF6B6B', '#4ECDC4', '#45B7D1', '#96E6A1',
            '#DDA0DD', '#FF8C42', '#98D8C8', '#F7DC6F', '#BB8FCE',
            '#85C1E9', '#F1948A', '#82E0AA', '#F8C471', '#AED6F1'
        ];
        const shapes = ['circle', 'rect', 'star'];

        // Flash lumineux
        const flash = document.createElement('div');
        flash.className = 'celebration-flash';
        document.body.appendChild(flash);
        setTimeout(() => flash.remove(), 1500);

        // Conteneur confetti
        const container = document.createElement('div');
        container.className = 'confetti-container';
        document.body.appendChild(container);

        // Lancer les confettis en plusieurs vagues
        const totalPieces = 120;
        const waves = 3;

        for (let wave = 0; wave < waves; wave++) {
            setTimeout(() => {
                for (let i = 0; i < totalPieces / waves; i++) {
                    setTimeout(() => {
                        const piece = document.createElement('div');
                        const shape = shapes[Math.floor(Math.random() * shapes.length)];
                        piece.className = `confetti-piece ${shape}`;
                        piece.style.left = `${Math.random() * 100}%`;
                        piece.style.backgroundColor = colors[Math.floor(Math.random() * colors.length)];
                        piece.style.width = `${6 + Math.random() * 10}px`;
                        piece.style.height = `${6 + Math.random() * 10}px`;
                        piece.style.setProperty('--drift-x', `${(Math.random() - 0.5) * 200}px`);
                        piece.style.animationDuration = `${2.5 + Math.random() * 2}s`;
                        piece.style.animationDelay = `${Math.random() * 0.3}s`;
                        container.appendChild(piece);
                    }, i * 25);
                }
            }, wave * 600);
        }

        // Étoiles scintillantes
        for (let i = 0; i < 15; i++) {
            setTimeout(() => {
                const sparkle = document.createElement('div');
                sparkle.className = 'sparkle';
                sparkle.style.left = `${10 + Math.random() * 80}%`;
                sparkle.style.top = `${10 + Math.random() * 60}%`;
                document.body.appendChild(sparkle);
                setTimeout(() => sparkle.remove(), 800);
            }, 200 + i * 150);
        }

        // Nettoyage
        setTimeout(() => container.remove(), 6000);
    }

    // Lancer automatiquement au chargement
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(launchCelebration, 300);
    });
</script>
