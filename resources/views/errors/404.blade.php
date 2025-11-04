<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page non trouvée</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #51a2c7ff 0%, #0087e0ff 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
            margin: 0;
            color: white;
        }

        .error-container {
            text-align: center;
            padding: 2rem;
            max-width: 600px;
            animation: fadeIn 1.2s ease-in-out;
        }

        .error-code {
            font-size: 8rem;
            font-weight: 600;
            margin: 0;
            line-height: 1;
            opacity: 0;
            animation: popIn 0.8s forwards 0.3s;
        }

        .error-message {
            font-size: 1.5rem;
            font-weight: 300;
            margin: 1rem 0 2rem;
            opacity: 0;
            animation: slideUp 0.8s forwards 0.6s;
        }

        .error-subtext {
            font-size: 1rem;
            opacity: 0;
            animation: slideUp 0.8s forwards 0.9s;
        }

        .btn-home {
            margin-top: 2rem;
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
            opacity: 0;
            animation: slideUp 0.8s forwards 1.2s;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes popIn {
            0% { transform: scale(0.5); opacity: 0; }
            70% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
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

        /* Particules de fond */
        #particles-js {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            z-index: -1;
        }

        @media (max-width: 768px) {
            .error-code { font-size: 5rem; }
            .error-message { font-size: 1.2rem; }
        }
    </style>
</head>
<body>

    <!-- Particules de fond (optionnel) -->
    <div id="particles-js"></div>

    <div class="error-container">
      <div  class="error-code"><img src="{{ url('assets/images/logos/logo_white.png') }}" alt="Logo" height="100%" /></div> 
        <h1 class="error-code">404</h1>
        <p class="error-message" id="typewriter">Page non trouvée</p>
        <p class="error-subtext">La page que vous cherchez a disparu dans le cyberespace.</p>

        <a href="{{ route('admin.dashboard', [$locale]) }}" class="btn btn-secondary"> 
            ← Retour à l’accueil
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Particules JS -->
    <script src="https://cdn.jsdelivr.net/particles.js/2.0.0/particles.min.js"></script>

    <!-- Animations JS -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Particules de fond
            if (typeof particlesJS !== 'undefined') {
                particlesJS("particles-js", {
                    "particles": {
                        "number": { "value": 60, "density": { "enable": true, "value_area": 800 } },
                        "color": { "value": "#ffffff" },
                        "shape": { "type": "circle" },
                        "opacity": { "value": 0.2, "random": true },
                        "size": { "value": 4, "random": true },
                        "line_linked": { "enable": true, "distance": 150, "color": "#ffffff", "opacity": 0.1, "width": 1 },
                        "move": { "enable": true, "speed": 1.5, "direction": "none", "random": true, "straight": false, "out_mode": "out", "bounce": false }
                    },
                    "interactivity": {
                        "events": {
                            "onhover": { "enable": true, "mode": "grab" },
                            "onclick": { "enable": true, "mode": "push" }
                        }
                    },
                    "retina_detect": true
                });
            }

            // Typewriter effect
            const typewriterElement = document.getElementById('typewriter');
            if (typewriterElement) {
                const text = typewriterElement.textContent;
                typewriterElement.textContent = '';
                let i = 0;
                const typing = setInterval(() => {
                    if (i < text.length) {
                        typewriterElement.textContent += text.charAt(i);
                        i++;
                    } else {
                        clearInterval(typing);
                    }
                }, 80);
            }

        });
    </script>

</body>
</html>