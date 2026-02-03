<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>En Maintenance</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
            margin: 0;
        }

        .maintenance-container {
            text-align: center;
            color: white;
            padding: 2rem;
            max-width: 800px;
            animation: fadeIn 1.5s ease-in-out;
        }

        .maintenance-icon {
            font-size: 5rem;
            margin-bottom: 1.5rem;
            animation: bounce 2s infinite;
        }

        .maintenance-title {
            font-size: 3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            opacity: 0;
            animation: slideUp 0.8s forwards 0.3s;
        }

        .maintenance-subtitle {
            font-size: 1.2rem;
            font-weight: 300;
            margin-bottom: 2rem;
            opacity: 0;
            animation: slideUp 0.8s forwards 0.6s;
        }

        .countdown {
            font-size: 1.5rem;
            font-weight: 400;
            margin: 2rem 0;
            opacity: 0;
            animation: slideUp 0.8s forwards 0.9s;
        }

        .loader {
            display: inline-block;
            width: 40px;
            height: 40px;
            border: 4px solid rgba(255,255,255,.3);
            border-radius: 50%;
            border-top-color: #fff;
            animation: spin 1s ease-in-out infinite;
            margin: 1rem auto;
        }

        .btn-back {
            opacity: 0;
            animation: slideUp 0.8s forwards 1.2s;
        }

        /* Animations CSS */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from {
                transform: translateY(30px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Particules de fond (optionnel) */
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
        }

        @media (max-width: 768px) {
            .maintenance-title { font-size: 2rem; }
            .maintenance-icon { font-size: 3.5rem; }
        }
    </style>
</head>
<body>

    <!-- Particules de fond (optionnel mais joli) -->
    <div id="particles-js"></div>

    <div class="maintenance-container">
        <div class="maintenance-icon">🛠️ <br>  <img src="{{ url('assets/images/logos/logo_white.png') }}" alt="Logo" height="100%" style="padding-right: 30px;" /></div>

        <h1 class="maintenance-title">Site en Maintenance</h1>
        <p class="maintenance-subtitle">Nous effectuons des améliorations pour vous offrir une meilleure expérience. Merci de votre patience.</p>

        <div class="countdown" id="countdown">Prochain retour dans : <span id="timer">03:00</span></div>
        
        <a href="{{ route('admin.dashboard', [$locale]) }}" class="btn btn-secondary"> 
            ← Retour à l’accueil
        </a>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Particules JS (optionnel) -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <!-- Script de countdown + animations -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Particules de fond (optionnel)
            if (typeof particlesJS !== 'undefined') {
                particlesJS("particles-js", {
                    "particles": {
                        "number": { "value": 80, "density": { "enable": true, "value_area": 800 } },
                        "color": { "value": "#ffffff" },
                        "shape": { "type": "circle" },
                        "opacity": { "value": 0.2, "random": true },
                        "size": { "value": 3, "random": true },
                        "line_linked": { "enable": true, "distance": 150, "color": "#ffffff", "opacity": 0.2, "width": 1 },
                        "move": { "enable": true, "speed": 2, "direction": "none", "random": false, "straight": false, "out_mode": "out", "bounce": false }
                    },
                    "interactivity": {
                        "events": { "onhover": { "enable": true, "mode": "grab" }, "onclick": { "enable": true, "mode": "push" } }
                    },
                    "retina_detect": true
                });
            }

            // Countdown Timer (3 minutes)
            let totalSeconds = 3 * 60; // 3 minutes
            const timerElement = document.getElementById('timer');

            const countdown = setInterval(() => {
                if (totalSeconds <= 0) {
                    clearInterval(countdown);
                    timerElement.textContent = "Bientôt de retour !";
                    return;
                }

                const minutes = Math.floor(totalSeconds / 60);
                const seconds = totalSeconds % 60;
                timerElement.textContent = `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;

                totalSeconds--;
            }, 1000);

            // Effet "Typewriter" optionnel pour le titre
            const title = document.querySelector('.maintenance-title');
            if (title) {
                const originalText = title.textContent;
                title.textContent = '';
                let i = 0;
                const typeWriter = setInterval(() => {
                    if (i < originalText.length) {
                        title.textContent += originalText.charAt(i);
                        i++;
                    } else {
                        clearInterval(typeWriter);
                    }
                }, 80);
            }

        });
    </script>

</body>
</html>