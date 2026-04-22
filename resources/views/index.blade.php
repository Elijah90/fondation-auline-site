<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Fondation AULINE</title>
    <script src="https://cdn.tailwindcss.com/3.4.16"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#6B46C1',
                        secondary: '#8B5CF6',
                        accent: '#F59E0B',
                        dark: '#1F2937',
                        light: '#F9FAFB'
                    },
                    borderRadius: {
                        'none': '0px',
                        'sm': '4px',
                        DEFAULT: '8px',
                        'md': '12px',
                        'lg': '16px',
                        'xl': '20px',
                        '2xl': '24px',
                        '3xl': '32px',
                        'full': '9999px',
                        'button': '8px'
                    },
                    fontFamily: {
                        'sans': ['Inter', 'system-ui', 'sans-serif'],
                        'display': ['Pacifico', 'cursive']
                    },
                    boxShadow: {
                        'soft': '0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03)',
                        'medium': '0 10px 15px -3px rgba(0, 0, 0, 0.07), 0 4px 6px -2px rgba(0, 0, 0, 0.05)',
                        'large': '0 20px 25px -5px rgba(0, 0, 0, 0.08), 0 10px 10px -5px rgba(0, 0, 0, 0.04)'
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.min.css?v=2" rel="stylesheet" />
    
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}" onerror="this.href='/images/logo.png'" />
</head>

<body class="bg-light font-sans text-dark antialiased">

    <!-- Header amélioré -->
    <header class="bg-white shadow-soft sticky top-0 z-50 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <!-- Logo avec effet hover -->
                <a href="{{ url('/') }}" class="flex items-center group">
                    <div class="relative">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Fondation AULINE" class="h-16 w-auto transition-transform duration-300 group-hover:scale-105">
                        <span class="absolute -bottom-1 left-0 w-full h-0.5 bg-gradient-to-r from-primary to-accent transform scale-x-0 transition-transform duration-300 group-hover:scale-x-100"></span>
                    </div>
                </a>

                <!-- Desktop navigation améliorée -->
                <nav class="hidden md:flex space-x-1">
                    <a href="{{ url('/') }}" class="relative px-4 py-2 rounded-lg font-medium transition-all duration-300 {{ request()->is('/') ? 'text-primary bg-purple-50' : 'text-gray-600 hover:text-primary hover:bg-purple-50' }}">
                        Accueil
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-primary transition-all duration-300 transform -translate-x-1/2 {{ request()->is('/') ? 'w-4/5' : 'group-hover:w-4/5' }}"></span>
                    </a>
                    <a href="{{ url('apropos') }}" class="relative px-4 py-2 rounded-lg font-medium transition-all duration-300 {{ request()->is('apropos') ? 'text-primary bg-purple-50' : 'text-gray-600 hover:text-primary hover:bg-purple-50' }}">
                        À Propos
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-primary transition-all duration-300 transform -translate-x-1/2 {{ request()->is('apropos') ? 'w-4/5' : 'group-hover:w-4/5' }}"></span>
                    </a>
                    <a href="{{ url('nosactions') }}" class="relative px-4 py-2 rounded-lg font-medium transition-all duration-300 {{ request()->is('nosactions') ? 'text-primary bg-purple-50' : 'text-gray-600 hover:text-primary hover:bg-purple-50' }}">
                        Nos Actions
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-primary transition-all duration-300 transform -translate-x-1/2 {{ request()->is('nosactions') ? 'w-4/5' : 'group-hover:w-4/5' }}"></span>
                    </a>
                    <a href="{{ url('nosperspectives') }}" class="relative px-4 py-2 rounded-lg font-medium transition-all duration-300 {{ request()->is('nosperspectives') ? 'text-primary bg-purple-50' : 'text-gray-600 hover:text-primary hover:bg-purple-50' }}">
                        Nos Perspectives
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-primary transition-all duration-300 transform -translate-x-1/2 {{ request()->is('nosperspectives') ? 'w-4/5' : 'group-hover:w-4/5' }}"></span>
                    </a>
                    <a href="{{ url('noussoutenir') }}" class="relative px-4 py-2 rounded-lg font-medium transition-all duration-300 {{ request()->is('noussoutenir') ? 'text-primary bg-purple-50' : 'text-gray-600 hover:text-primary hover:bg-purple-50' }}">
                        Nous Soutenir
                        <span class="absolute bottom-0 left-1/2 w-0 h-0.5 bg-primary transition-all duration-300 transform -translate-x-1/2 {{ request()->is('noussoutenir') ? 'w-4/5' : 'group-hover:w-4/5' }}"></span>
                    </a>
                </nav>

                <!-- Action buttons améliorés -->
                <div class="flex items-center space-x-4">
                    <a href="{{ url('noussoutenir') }}" class="bg-gradient-to-r from-primary to-secondary text-white px-6 py-3 rounded-button font-medium shadow-medium hover:shadow-large transition-all duration-300 transform hover:-translate-y-0.5 whitespace-nowrap flex items-center">
                        <i class="ri-heart-fill mr-2"></i> Faire un don
                    </a>

                    <!-- Hamburger mobile amélioré -->
                    <button id="mobile-menu-button" class="md:hidden w-12 h-12 flex flex-col justify-center items-center p-2 rounded-lg bg-light hover:bg-gray-100 transition-colors duration-300">
                        <span class="block w-6 h-0.5 bg-gray-700 transition-all duration-300 origin-top-left mb-1.5"></span>
                        <span class="block w-6 h-0.5 bg-gray-700 transition-all duration-300 mb-1.5"></span>
                        <span class="block w-6 h-0.5 bg-gray-700 transition-all duration-300 origin-bottom-left"></span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu amélioré -->
        <nav id="mobile-menu" class="md:hidden absolute top-20 left-0 w-full bg-white shadow-large overflow-hidden max-h-0 transition-all duration-500 ease-in-out z-50">
            <div class="px-4 py-2">
                <a href="{{ url('/') }}" class="flex items-center px-4 py-3 rounded-lg mb-1 transition-all duration-300 {{ request()->is('/') ? 'text-primary bg-purple-50 font-medium' : 'text-gray-700 hover:text-primary hover:bg-purple-50' }}">
                    <i class="ri-home-4-line mr-3 text-lg"></i> Accueil
                </a>
                <a href="{{ url('apropos') }}" class="flex items-center px-4 py-3 rounded-lg mb-1 transition-all duration-300 {{ request()->is('apropos') ? 'text-primary bg-purple-50 font-medium' : 'text-gray-700 hover:text-primary hover:bg-purple-50' }}">
                    <i class="ri-information-line mr-3 text-lg"></i> À Propos
                </a>
                <a href="{{ url('nosactions') }}" class="flex items-center px-4 py-3 rounded-lg mb-1 transition-all duration-300 {{ request()->is('nosactions') ? 'text-primary bg-purple-50 font-medium' : 'text-gray-700 hover:text-primary hover:bg-purple-50' }}">
                    <i class="ri-hand-heart-line mr-3 text-lg"></i> Nos Actions
                </a>
                <a href="{{ url('nosperspectives') }}" class="flex items-center px-4 py-3 rounded-lg mb-1 transition-all duration-300 {{ request()->is('nos-perspectives') ? 'text-primary bg-purple-50 font-medium' : 'text-gray-700 hover:text-primary hover:bg-purple-50' }}">
                    <i class="ri-line-chart-line mr-3 text-lg"></i> Nos Perspectives
                </a>
                <a href="{{ url('noussoutenir') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-300 {{ request()->is('noussoutenir') ? 'text-primary bg-purple-50 font-medium' : 'text-gray-700 hover:text-primary hover:bg-purple-50' }}">
                    <i class="ri-heart-3-line mr-3 text-lg"></i> Nous Soutenir
                </a>
            </div>
        </nav>
    </header>

    <!-- Main content -->
    @yield('content')

 
<!-- Footer amélioré -->
<footer class="bg-white text-gray-900 pt-16 pb-8 border-t border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-4 gap-8">
            <!-- Colonne 1 : Logo et description -->
            <div class="text-center">
                <div class="mb-6">
                    <a href="{{ url('/') }}" class="inline-block">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo Fondation AULINE" class="h-16 w-auto mx-auto">
                    </a>
                </div>
                <p class="text-gray-600 mb-6 leading-relaxed text-sm">
                    <span class="whitespace-nowrap">Fondation AULINE - <strong>Auguste et Marceline DAUBREY</strong></span><br>
                    pour un développement humain intégral.
                </p>
                <div class="flex space-x-3 justify-center">
                    <a class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-primary hover:text-white transition-all duration-300 transform hover:-translate-y-1" href="https://www.facebook.com/profile.php?id=61581208173928">
                        <i class="ri-facebook-fill"></i>
                    </a>
                    <a class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-primary hover:text-white transition-all duration-300 transform hover:-translate-y-1" href="https://ci.linkedin.com/company/fondation-auline?trk=public_post_feed-actor-name">
                        <i class="ri-linkedin-fill"></i>
                    </a>
                    <a class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center hover:bg-primary hover:text-white transition-all duration-300 transform hover:-translate-y-1" href="https://www.instagram.com/Fondation_Auline/?fbclid=IwY2xjawNKHn5leHRuA2FlbQIxMABicmlkETFHOThDNEhQSlF6YjA4S1lVAR5Mv50HiSsaIsk9aN0dTuY7wMUVeQ81jJW5z1Y2kIOOfSGSr6AV6lHHfn8ymA_aem_yBiiaASZY9CM-G4akA_oNQ">
                        <i class="ri-instagram-fill"></i>
                    </a>
                </div>
            </div>

            <!-- Colonne 2 : Navigation -->
            <div class="text-center">
                <h3 class="text-lg font-bold mb-6 relative inline-block">
                    Navigation
                    <span class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-primary to-accent"></span>
                </h3>
                <ul class="space-y-4 text-gray-600">
                    <li>
                        <a class="hover:text-primary transition-all duration-300 inline-flex items-center group" href="{{ url('/') }}">
                            <i class="ri-arrow-right-s-line opacity-0 group-hover:opacity-100 transition-all duration-300 mr-2"></i>
                            Accueil
                        </a>
                    </li>
                    <li>
                        <a class="hover:text-primary transition-all duration-300 inline-flex items-center group" href="{{ url('apropos') }}">
                            <i class="ri-arrow-right-s-line opacity-0 group-hover:opacity-100 transition-all duration-300 mr-2"></i>
                            À Propos
                        </a>
                    </li>
                    <li>
                        <a class="hover:text-primary transition-all duration-300 inline-flex items-center group" href="{{ url('nosactions') }}">
                            <i class="ri-arrow-right-s-line opacity-0 group-hover:opacity-100 transition-all duration-300 mr-2"></i>
                            Nos Actions
                        </a>
                    </li>
                    <li>
                        <a class="hover:text-primary transition-all duration-300 inline-flex items-center group" href="{{ url('nosperspectives') }}">
                            <i class="ri-arrow-right-s-line opacity-0 group-hover:opacity-100 transition-all duration-300 mr-2"></i>
                            Perspectives
                        </a>
                    </li>
                    <li>
                        <a class="hover:text-primary transition-all duration-300 inline-flex items-center group" href="{{ url('noussoutenir') }}">
                            <i class="ri-arrow-right-s-line opacity-0 group-hover:opacity-100 transition-all duration-300 mr-2"></i>
                            Nous Soutenir
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Colonne 3 : Contact -->
            <div class="text-center">
                <h3 class="text-lg font-bold mb-6 relative inline-block">
                    Contact
                    <span class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-primary to-accent"></span>
                </h3>
                <ul class="space-y-4 text-gray-600">
                    <li class="flex flex-col items-center">
                        <div class="flex items-center justify-center">
                            <i class="ri-global-line mr-2 text-primary text-lg"></i>
                            <span>www.fondationauline.org</span>
                        </div>
                    </li>
                    <li class="flex flex-col items-center">
                        <div class="flex items-center justify-center">
                            <i class="ri-phone-line mr-2 text-primary text-lg"></i>
                            <div class="text-center">
                                <span class="block">(+225) 07 57 09 86 17</span>
                                <span class="block">(+225) 07 02 61 42 02</span>
                            </div>
                        </div>
                    </li>
                    <li class="flex flex-col items-center">
                        <div class="flex items-center justify-center">
                            <i class="ri-mail-line mr-2 text-primary text-lg"></i>
                            <span>contact@fondationauline.org</span>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Colonne 4 : Newsletter -->
            <div class="text-center">
                <h3 class="text-lg font-bold mb-6 relative inline-block">
                    Newsletter
                    <span class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-primary to-accent"></span>
                </h3>
                <p class="text-gray-600 mb-6">
                    Recevez nos dernières actualités, rapports d'impact et opportunités d'engagement.
                </p>
                <div class="flex justify-center">
                    <input class="flex-1 max-w-xs px-4 py-3 rounded-l-button bg-gray-100 border border-gray-300 text-gray-900 placeholder-gray-500 focus:outline-none focus:border-primary focus:ring-1 focus:ring-primary transition-all duration-300" placeholder="Votre email" type="email" />
                    <button class="bg-gradient-to-r from-primary to-secondary text-white px-4 py-3 rounded-r-button hover:shadow-medium transition-all duration-300 transform hover:-translate-y-0.5 whitespace-nowrap">
                        <i class="ri-send-plane-line"></i>
                    </button>
                </div>    
            </div>
            
        </div>

        <!-- Section bas de footer -->
        <div class="border-t border-gray-300 mt-12 pt-8">
            <div class="flex flex-col lg:flex-row justify-between items-center">
                <div class="text-center lg:text-left mb-4 lg:mb-0">
                    <p class="text-gray-500">
                        © 2026 Fondation AULINE. Tous droits réservés.
                    </p>
                </div>
                
                <div class="text-center lg:text-right">
                    <div class="flex justify-center lg:justify-end space-x-6">
                        <a href="#" class="text-gray-500 hover:text-primary text-sm transition-colors">Mentions légales</a>
                        <a href="#" class="text-gray-500 hover:text-primary text-sm transition-colors">Politique de confidentialité</a>
                        <a href="#" class="text-gray-500 hover:text-primary text-sm transition-colors">Transparence financière</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
    <!-- Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('mobile-menu-button');
            const menu = document.getElementById('mobile-menu');
            const spans = btn.querySelectorAll('span');

            btn.addEventListener('click', () => {
                menu.classList.toggle('max-h-0');
                menu.classList.toggle('max-h-screen');
                menu.classList.toggle('py-2');

                spans[0].classList.toggle('rotate-45');
                spans[0].classList.toggle('translate-y-1');
                spans[1].classList.toggle('opacity-0');
                spans[2].classList.toggle('-rotate-45');
                spans[2].classList.toggle('-translate-y-1');
            });

            // Ajout d'un effet de rétrécissement du header au scroll
            window.addEventListener('scroll', () => {
                const header = document.querySelector('header');
                if (window.scrollY > 50) {
                    header.classList.add('py-2');
                    header.classList.add('shadow-medium');
                } else {
                    header.classList.remove('py-2');
                    header.classList.remove('shadow-medium');
                }
            });
        });
    </script>

</body>

</html>