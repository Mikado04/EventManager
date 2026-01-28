<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <title>@yield('title') - EventManager</title>
  
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  
  <style>
    /* Animation pour les notifications */
    @keyframes slideInDown {
      from {
        transform: translateY(-100%);
        opacity: 0;
      }
      to {
        transform: translateY(0);
        opacity: 1;
      }
    }

    .notification {
      animation: slideInDown 0.5s ease-out;
    }

    /* Smooth scroll */
    html {
      scroll-behavior: smooth;
    }

    /* Mobile menu transitions */
    .mobile-menu {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease-in-out;
    }

    .mobile-menu.active {
      max-height: 100vh;
    }

    /* Dropdown mobile */
    .dropdown-content {
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.3s ease-in-out;
    }

    .dropdown-content.active {
      max-height: 500px;
    }
  </style>
</head>

<body class="bg-linear-to-br from-gray-50 to-gray-100 min-h-screen">

  <!-- Notifications Toast -->
  <div class="fixed top-20 right-4 z-50 space-y-3 max-w-md">
    @if ($errors->any())
      <div class="notification bg-red-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-start gap-3 border-l-4 border-red-700" role="alert">
        <i class="fa-solid fa-circle-exclamation text-2xl mt-1"></i>
        <div class="flex-1">
          <strong class="font-bold block mb-1">Erreur !</strong>
          <span class="block text-sm">{{ $errors->first() }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
    @endif

    @if (session('success'))
      <div class="notification bg-green-500 text-white px-6 py-4 rounded-xl shadow-2xl flex items-start gap-3 border-l-4 border-green-700" role="alert">
        <i class="fa-solid fa-circle-check text-2xl mt-1"></i>
        <div class="flex-1">
          <strong class="font-bold block mb-1">Succès !</strong>
          <span class="block text-sm">{{ session('success') }}</span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-white/80 hover:text-white">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
    @endif
  </div>

  @auth
    <!-- Navbar connecté -->
    <nav class="bg-white/95 backdrop-blur-lg fixed w-full z-30 top-0 shadow-lg border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between py-3">
          <!-- Logo -->
          <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            
            <span class="text-2xl font-bold bg-linear-to-r from-primaire-0 to-cta-0 bg-clip-text text-transparent">
              EventManager
            </span>
          </a>

          <!-- Mobile menu button -->
          <button id="mobile-menu-button" type="button"
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-gray-600 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-primaire-200 transition-all">
            <i class="fa-solid fa-bars text-xl" id="menu-icon"></i>
          </button>

          <!-- Desktop menu -->
          <div class="hidden md:flex items-center gap-2">
            <ul class="flex items-center gap-2 font-medium">
              <!-- Dropdown Événements -->
              <li class="relative group">
                <button
                  class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:text-primaire-0 hover:bg-primaire-50 rounded-lg transition-all duration-300">
                  <span>Événements</span>
                  <i class="fa-solid fa-chevron-down text-xs group-hover:rotate-180 transition-transform duration-300"></i>
                </button>
                
                <!-- Dropdown content -->
                <div class="absolute left-0 top-full mt-2 w-56 bg-white rounded-xl shadow-2xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2">
                  <ul class="py-2">
                    <li>
                      <a href="{{ route('events.index') }}"
                        class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-primaire-50 hover:text-primaire-0 transition-colors">
                        <i class="fa-solid fa-user-gear w-5"></i>
                        <span>Mon Espace</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{ route('events.published') }}"
                        class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-primaire-50 hover:text-primaire-0 transition-colors">
                        <i class="fa-solid fa-fire w-5"></i>
                        <span>À venir</span>
                      </a>
                    </li>
                    <li>
                      <a href="{{ route('myTicket') }}"
                        class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-primaire-50 hover:text-primaire-0 transition-colors">
                        <i class="fa-solid fa-ticket w-5"></i>
                        <span>Mes Tickets</span>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>

              <!-- Créer un événement -->
              <li>
                <a href="{{ route('events.create') }}"
                  class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:text-primaire-0 hover:bg-primaire-50 rounded-lg transition-all duration-300">
                  <i class="fa-solid fa-plus-circle"></i>
                  <span>Créer</span>
                </a>
              </li>

              <!-- User dropdown -->
              <li class="relative group">
                <button
                  class="flex items-center gap-3 px-4 py-2 bg-linear-to-r from-primaire-0 to-cta-0 text-white rounded-lg hover:shadow-lg hover:scale-105 transition-all duration-300">
                  <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-user"></i>
                  </div>
                  <span class="font-semibold">{{ Auth::user()->name }}</span>
                  <i class="fa-solid fa-chevron-down text-xs group-hover:rotate-180 transition-transform duration-300"></i>
                </button>

                <!-- User dropdown content -->
                <div class="absolute right-0 top-full mt-2 w-56 bg-white rounded-xl shadow-2xl border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 transform group-hover:translate-y-0 translate-y-2">
                  <div class="p-4 border-b border-gray-200">
                    <p class="text-sm text-gray-600">Connecté en tant que</p>
                    <p class="font-semibold text-gray-900 truncate">{{ Auth::user()->email }}</p>
                  </div>
                  <ul class="py-2">
                    <li>
                      <a href="{{ route('auth.profile') }}"
                        class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-primaire-50 hover:text-primaire-0 transition-colors">
                        <i class="fa-solid fa-user-circle w-5"></i>
                        <span>Mon Profil</span>
                      </a>
                    </li>
                    <li>
                      <form action="{{ route('auth.logout') }}" method="post" class="w-full">
                        @csrf
                        @method('delete')
                        <button type="submit"
                          class="w-full flex items-center gap-3 px-4 py-3 text-red-600 hover:bg-red-50 transition-colors">
                          <i class="fa-solid fa-right-from-bracket w-5"></i>
                          <span>Déconnexion</span>
                        </button>
                      </form>
                    </li>
                  </ul>
                </div>
              </li>
            </ul>
          </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" class="mobile-menu md:hidden">
          <ul class="py-4 space-y-2">
            <!-- Dropdown Événements Mobile -->
            <li>
              <button id="events-dropdown-mobile" class="w-full flex items-center justify-between px-4 py-3 text-gray-700 hover:bg-primaire-50 rounded-lg transition-colors">
                <div class="flex items-center gap-2">
                  <i class="fa-solid fa-calendar-days"></i>
                  <span>Événements</span>
                </div>
                <i class="fa-solid fa-chevron-down text-xs transition-transform duration-300" id="events-icon"></i>
              </button>
              
              <div id="events-dropdown-content" class="dropdown-content">
                <ul class="pl-8 py-2 space-y-1">
                  <li>
                    <a href="{{ route('events.index') }}"
                      class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-primaire-0 hover:bg-primaire-50 rounded-lg transition-colors">
                      <i class="fa-solid fa-user-gear"></i>
                      <span>Mon Espace</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('events.published') }}"
                      class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-primaire-0 hover:bg-primaire-50 rounded-lg transition-colors">
                      <i class="fa-solid fa-fire"></i>
                      <span>À venir</span>
                    </a>
                  </li>
                  <li>
                    <a href="{{ route('myTicket') }}"
                      class="flex items-center gap-2 px-4 py-2 text-gray-600 hover:text-primaire-0 hover:bg-primaire-50 rounded-lg transition-colors">
                      <i class="fa-solid fa-ticket"></i>
                      <span>Mes Tickets</span>
                    </a>
                  </li>
                </ul>
              </div>
            </li>

            <!-- Créer un événement -->
            <li>
              <a href="{{ route('events.create') }}"
                class="flex items-center gap-2 px-4 py-3 text-gray-700 hover:bg-primaire-50 rounded-lg transition-colors">
                <i class="fa-solid fa-plus-circle"></i>
                <span>Créer un événement</span>
              </a>
            </li>

            <!-- Profil Mobile -->
            <li>
              <button id="user-dropdown-mobile" class="w-full flex items-center justify-between px-4 py-3 bg-linear-to-r from-primaire-0 to-cta-0 text-white rounded-lg">
                <div class="flex items-center gap-2">
                  <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                    <i class="fa-solid fa-user"></i>
                  </div>
                  <span class="font-semibold">{{ Auth::user()->name }}</span>
                </div>
                <i class="fa-solid fa-chevron-down text-xs transition-transform duration-300" id="user-icon"></i>
              </button>

              <div id="user-dropdown-content" class="dropdown-content">
                <div class="bg-gray-50 px-4 py-3 rounded-lg my-2">
                  <p class="text-xs text-gray-600">Connecté en tant que</p>
                  <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->email }}</p>
                </div>
                <ul class="space-y-1">
                  <li>
                    <a href="{{ route('auth.profile') }}"
                      class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:bg-primaire-50 rounded-lg transition-colors">
                      <i class="fa-solid fa-user-circle"></i>
                      <span>Mon Profil</span>
                    </a>
                  </li>
                  <li>
                    <form action="{{ route('auth.logout') }}" method="post">
                      @csrf
                      @method('delete')
                      <button type="submit"
                        class="w-full flex items-center gap-2 px-4 py-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                        <i class="fa-solid fa-right-from-bracket"></i>
                        <span>Déconnexion</span>
                      </button>
                    </form>
                  </li>
                </ul>
              </div>
            </li>
          </ul>
        </div>
      </div>
    </nav>

  @else
    <!-- Navbar non connecté -->
    <nav class="bg-white/95 backdrop-blur-lg fixed w-full z-30 top-0 shadow-lg border-b border-gray-200">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex items-center justify-between py-3">
          <!-- Logo -->
          <a href="{{ route('home') }}" class="flex items-center gap-3 group">
            <span class="text-2xl font-bold bg-linear-to-r from-primaire-0 to-cta-0 bg-clip-text text-transparent">
              EventManager
            </span>
          </a>

          <!-- Mobile menu button -->
          <button id="mobile-menu-button-guest" type="button"
            class="inline-flex items-center p-2 w-10 h-10 justify-center text-gray-600 rounded-lg md:hidden hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-primaire-200 transition-all">
            <i class="fa-solid fa-bars text-xl" id="menu-icon-guest"></i>
          </button>

          <!-- Desktop menu -->
          <div class="hidden md:flex items-center gap-3">
            <ul class="flex items-center gap-3 font-medium">
              <li>
                <a href="{{ route('events.published') }}"
                  class="flex items-center gap-2 px-4 py-2 text-gray-700 hover:text-primaire-0 hover:bg-primaire-50 rounded-lg transition-all duration-300">
                  <span>Événements</span>
                </a>
              </li>
              <li>
                <a href="{{ route('auth.login') }}"
                  class="flex items-center gap-2 px-5 py-2.5 bg-linear-to-r from-primaire-0 to-cta-0 text-white rounded-lg hover:shadow-lg hover:scale-105 transition-all duration-300 font-semibold">
                  <i class="fa-solid fa-right-to-bracket"></i>
                  <span>Connexion</span>
                </a>
              </li>
              <li>
                <a href="{{ route('auth.register') }}"
                  class="flex items-center gap-2 px-5 py-2.5 border-2 border-primaire-0 text-primaire-0 rounded-lg hover:bg-primaire-0 hover:text-white transition-all duration-300 font-semibold">
                  <i class="fa-solid fa-user-plus"></i>
                  <span>Inscription</span>
                </a>
              </li>
            </ul>
          </div>
        </div>

        <!-- Mobile menu guest -->
        <div id="mobile-menu-guest" class="mobile-menu md:hidden">
          <ul class="py-4 space-y-2">
            <li>
              <a href="{{ route('events.published') }}"
                class="flex items-center gap-2 px-4 py-3 text-gray-700 hover:bg-primaire-50 rounded-lg transition-colors">
                <span>Événements</span>
              </a>
            </li>
            <li>
              <a href="{{ route('auth.login') }}"
                class="flex items-center gap-2 px-4 py-3 bg-linear-to-r from-primaire-0 to-cta-0 text-white rounded-lg font-semibold justify-center">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span>Connexion</span>
              </a>
            </li>
            <li>
              <a href="{{ route('auth.register') }}"
                class="flex items-center gap-2 px-4 py-3 border-2 border-primaire-0 text-primaire-0 rounded-lg font-semibold justify-center hover:bg-primaire-0 hover:text-white transition-colors">
                <i class="fa-solid fa-user-plus"></i>
                <span>Inscription</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
    </nav>
  @endauth

  <!-- Main Content -->
  <main class="min-h-screen pt-16">
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="bg-gray-900 text-white mt-20">
    <div class="max-w-7xl mx-auto px-4 py-12">
      <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <!-- À propos -->
        <div>
          <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
            À propos
          </h3>
          <p class="text-gray-400 text-sm">
            EventManager est votre plateforme de gestion d'événements tout-en-un. Créez, gérez et participez aux meilleurs événements.
          </p>
        </div>

        <!-- Liens rapides -->
        <div>
          <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
            Liens rapides
          </h3>
          <ul class="space-y-2 text-sm">
            <li><a href="{{ route('events.published') }}" class="text-gray-400 hover:text-white transition-colors">Événements</a></li>
            <li><a href="{{ route('events.create') }}" class="text-gray-400 hover:text-white transition-colors">Créer un événement</a></li>
            @auth
              <li><a href="{{ route('myTicket') }}" class="text-gray-400 hover:text-white transition-colors">Mes tickets</a></li>
            @endauth
          </ul>
        </div>

        <!-- Contact -->
        <div>
          <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
            Contact
          </h3>
          <ul class="space-y-2 text-sm text-gray-400">
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-phone"></i>
              <span>+229 01 58 50 85 60</span>
            </li>
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-envelope"></i>
              <span>amichee98@gmail.com</span>
            </li>
            <li class="flex items-center gap-2">
              <i class="fa-solid fa-location-dot"></i>
              <span>Cotonou, Bénin</span>
            </li>
          </ul>
        </div>

        <!-- Réseaux sociaux -->
        <div>
          <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
            Suivez-nous
          </h3>
          <div class="flex gap-3">
            <a href="https://www.facebook.com/share/1BF1ofFNa2/" class="w-10 h-10 bg-gray-800 hover:bg-primaire-0 rounded-lg flex items-center justify-center transition-colors">
              <i class="fa-brands fa-facebook-f"></i>
            </a>
            <a href="https://x.com/MAvihoue" class="w-10 h-10 bg-gray-800 hover:bg-primaire-0 rounded-lg flex items-center justify-center transition-colors">
              <i class="fa-brands fa-twitter"></i>
            </a>
            <a href="https://www.instagram.com/kavmic?igsh=MTk5N2NuZzAzZWRsbw==" class="w-10 h-10 bg-gray-800 hover:bg-primaire-0 rounded-lg flex items-center justify-center transition-colors">
              <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="https://www.linkedin.com/in/michee-avihoue-53a3bb211?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" class="w-10 h-10 bg-gray-800 hover:bg-primaire-0 rounded-lg flex items-center justify-center transition-colors">
              <i class="fa-brands fa-linkedin-in"></i>
            </a>
          </div>
        </div>
      </div>

      <div class="border-t border-gray-800 mt-8 pt-8 text-center text-sm text-gray-400">
        <p>&copy; {{ date('Y') }} EventManager. Tous droits réservés.</p>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <script>
    // Auto-hide notifications after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
      const notifications = document.querySelectorAll('.notification');
      notifications.forEach(notification => {
        setTimeout(() => {
          notification.style.opacity = '0';
          notification.style.transform = 'translateX(400px)';
          setTimeout(() => notification.remove(), 300);
        }, 5000);
      });

      // Mobile menu toggle (authenticated)
      const mobileMenuButton = document.getElementById('mobile-menu-button');
      const mobileMenu = document.getElementById('mobile-menu');
      const menuIcon = document.getElementById('menu-icon');

      if (mobileMenuButton) {
        mobileMenuButton.addEventListener('click', function() {
          mobileMenu.classList.toggle('active');
          if (mobileMenu.classList.contains('active')) {
            menuIcon.classList.remove('fa-bars');
            menuIcon.classList.add('fa-xmark');
          } else {
            menuIcon.classList.remove('fa-xmark');
            menuIcon.classList.add('fa-bars');
          }
        });
      }

      // Mobile menu toggle (guest)
      const mobileMenuButtonGuest = document.getElementById('mobile-menu-button-guest');
      const mobileMenuGuest = document.getElementById('mobile-menu-guest');
      const menuIconGuest = document.getElementById('menu-icon-guest');

      if (mobileMenuButtonGuest) {
        mobileMenuButtonGuest.addEventListener('click', function() {
          mobileMenuGuest.classList.toggle('active');
          if (mobileMenuGuest.classList.contains('active')) {
            menuIconGuest.classList.remove('fa-bars');
            menuIconGuest.classList.add('fa-xmark');
          } else {
            menuIconGuest.classList.remove('fa-xmark');
            menuIconGuest.classList.add('fa-bars');
          }
        });
      }

      // Events dropdown mobile
      const eventsDropdownMobile = document.getElementById('events-dropdown-mobile');
      const eventsDropdownContent = document.getElementById('events-dropdown-content');
      const eventsIcon = document.getElementById('events-icon');

      if (eventsDropdownMobile) {
        eventsDropdownMobile.addEventListener('click', function() {
          eventsDropdownContent.classList.toggle('active');
          eventsIcon.classList.toggle('rotate-180');
        });
      }

      // User dropdown mobile
      const userDropdownMobile = document.getElementById('user-dropdown-mobile');
      const userDropdownContent = document.getElementById('user-dropdown-content');
      const userIcon = document.getElementById('user-icon');

      if (userDropdownMobile) {
        userDropdownMobile.addEventListener('click', function() {
          userDropdownContent.classList.toggle('active');
          userIcon.classList.toggle('rotate-180');
        });
      }
    });
  </script>

</body>

</html>