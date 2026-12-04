<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'MentalHealth & Care - Portal de Salud Mental y Bienestar Emocional')</title>
  <meta name="description" content="Espacio seguro y profesional de atención psicológica, psicoterapia y bienestar emocional. Modalidad presencial y en línea.">
  
  <!-- Google Fonts: Plus Jakarta Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome 6 Icons -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- Tailwind CSS via CDN con Configuración de Psicología del Color -->
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            calma: {
              50: '#F0F7FA',
              100: '#E1F0F5',
              200: '#B8DEE8',
              300: '#7EBFD5',
              400: '#46A0C0',
              500: '#2B93B2', // Color principal de marca
              600: '#22768F',
              700: '#1E6C84',
              800: '#154B5C',
              900: '#0E333E',
            },
            salvia: {
              50: '#F3F8F5',
              100: '#E3F0E8',
              200: '#C4E0D0',
              300: '#9ECAB2',
              400: '#6FA98E',
              500: '#4E8777', // Verde salvia relajante
              600: '#3D6C5F',
              700: '#30544B',
              800: '#233E37',
            },
            lavanda: {
              50: '#F7F6FC',
              100: '#EFEBF8',
              200: '#DFD8F1',
              300: '#C6BBE6',
              400: '#A493D4',
              500: '#7C6FA0', // Lavanda equilibrio emocional
              600: '#67588B',
            },
            alivio: {
              50: '#FFF8F6',
              100: '#FEEDDC',
              500: '#E06D53', // Alerta cálida no agresiva
              600: '#C9553C',
            },
            arena: {
              50: '#FAF9F6',
              100: '#F4F2EC',
              200: '#E7E4DC',
            }
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'Inter', 'system-ui', '-apple-system', 'sans-serif'],
          },
          boxShadow: {
            'suave': '0 4px 20px -2px rgba(43, 147, 178, 0.08), 0 2px 6px -1px rgba(0, 0, 0, 0.04)',
            'tarjeta': '0 10px 25px -5px rgba(30, 108, 132, 0.06), 0 8px 10px -6px rgba(0, 0, 0, 0.03)',
            'flotante': '0 20px 30px -10px rgba(43, 147, 178, 0.15)',
          }
        }
      }
    }
  </script>

  <style>
    /* Estilos globales y animaciones de calma */
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      -webkit-font-smoothing: antialiased;
    }
    
    /* Animación de respiración para mindfulness */
    @keyframes pulseCalm {
      0%, 100% { transform: scale(1); opacity: 0.9; }
      50% { transform: scale(1.15); opacity: 1; }
    }
    .animate-pulse-calm {
      animation: pulseCalm 6s ease-in-out infinite;
    }

    /* Clase explícita para ocultar elementos en filtrado JS */
    .oculto {
      display: none !important;
    }

    /* Scrollbar sutil y amigable */
    ::-webkit-scrollbar {
      width: 8px;
    }
    ::-webkit-scrollbar-track {
      background: #F0F7FA;
    }
    ::-webkit-scrollbar-thumb {
      background: #B8DEE8;
      border-radius: 4px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #2B93B2;
    }
  </style>

  @stack('styles')
</head>
<body class="bg-arena-50 text-slate-800 text-base leading-relaxed flex flex-col min-h-screen selection:bg-calma-100 selection:text-calma-800">

  <!-- Header con Barra de Crisis 24/7 y Navegación Principal -->
  @include('includes.header')

  <!-- Contenido Dinámico inyectado por las vistas -->
  <main class="flex-grow w-full">
    @yield('content')
  </main>

  <!-- Footer Institucional y Canales de Ayuda -->
  @include('includes.footer')

  <!-- Scripts Globales -->
  <script>
    // Menú móvil interactivo
    document.addEventListener('DOMContentLoaded', function () {
      const mobileMenuBtn = document.getElementById('mobile-menu-btn');
      const mobileMenu = document.getElementById('mobile-menu');
      const menuIconOpen = document.getElementById('menu-icon-open');
      const menuIconClose = document.getElementById('menu-icon-close');

      if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', function () {
          const isExpanded = mobileMenuBtn.getAttribute('aria-expanded') === 'true';
          mobileMenuBtn.setAttribute('aria-expanded', !isExpanded);
          mobileMenu.classList.toggle('hidden');
          if (menuIconOpen && menuIconClose) {
            menuIconOpen.classList.toggle('hidden');
            menuIconClose.classList.toggle('hidden');
          }
        });
      }
    });
  </script>

  @stack('scripts')
</body>
</html>