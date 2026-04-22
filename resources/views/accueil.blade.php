@extends('index')
@section('content')
<main>
   <!-- Hero Section -->
<section class="relative min-h-screen flex items-center" style="background-image: url('{{ asset('images/acceuil.jpg') }}'); background-size: cover; background-position: center;">
        <div class="absolute inset-0 bg-gradient-to-r from-white/85 via-white/70 to-white/40"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-2xl">
                <h1 class="text-5xl font-bold text-gray-900 mb-6 drop-shadow-lg">
                    Fondation AULINE  <span class="whitespace-nowrap text-3xl"> <em>Pour un <span class="whitespace-nowrap">Développement Humain Intégral</span></em></span>
                </h1>
                <p class="text-xl text-gray-700 mb-8 leading-relaxed drop-shadow-md">
                    Née d'un héritage de valeurs fortes pour promouvoir les idéaux, les œuvres et les valeurs d'<strong>Auguste et Marceline DAUBREY</strong>,<br>
                    <span class="whitespace-nowrap">la Fondation AULINE</span> à pour ambition depuis quelques années à transformer des vies et des communautés<br>
                    par <span class="whitespace-nowrap">le <strong>service</strong>, le <strong>partage</strong> et la <strong>solidarité</strong></span>.
                </p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ url('nosactions') }}"
                        class="bg-primary text-white px-8 py-4 !rounded-button hover:bg-secondary transition-colors text-lg whitespace-nowrap">
                        Découvrir nos actions
                    </a>
                    <a href="{{ url('noussoutenir') }}"
                        class="border-2 border-primary text-primary px-8 py-4 !rounded-button hover:bg-primary hover:text-white transition-colors text-lg whitespace-nowrap">
                        Nous soutenir
                    </a>
                </div>
            </div>
        </div>
        
    </section>
    
    <!-- Section Nos 4 Piliers Améliorée -->
    <section class="py-24 bg-gradient-to-b from-white to-gray-50/30">
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- En-tête section -->
            <div class="text-center mb-20">
                <div class="inline-flex items-center gap-3 text-primary mb-4">
                    <div class="w-12 h-0.5 bg-primary"></div>
                    <span class="text-sm font-semibold uppercase tracking-wider">Nos Domaines d'Intervention</span>
                    <div class="w-12 h-0.5 bg-primary"></div>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Nos 4 Piliers Fondamentaux
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Quatre domaines d'action complémentaires pour un développement humain intégral, 
                    plaçant <strong>l'homme au centre de chaque initiative</strong>.
                </p>
            </div>

            <!-- Grille des piliers améliorée -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Pilier 1 -->
                <a href="{{ url('nosactions') }}#sante" class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 text-center border border-gray-100 block">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-heart-pulse-line text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors duration-300">
                        Santé Mère-Enfant
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Dons pour la maternité de Gnago 2, appui aux sages-femmes et prix du meilleur couple mère-enfant, dans l'esprit de 
                        <strong class="text-primary">Marceline DAUBREY</strong>, pionnière sage-femme.
                    </p>
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <span class="text-sm text-primary font-semibold">En savoir plus →</span>
                    </div>
                </a>

                <!-- Pilier 2 -->
                <a href="{{ url('nosactions') }}#agriculture" class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 text-center border border-gray-100 block">
                    <div class="w-20 h-20 bg-gradient-to-br from-secondary/10 to-secondary/5 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-seedling-line text-3xl text-secondary"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-secondary transition-colors duration-300">
                        Agriculture & Financement
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Journée mondiale des sols, promotion de l'agropédologie, collaboration avec l'AIAFD et hommage de l'AFD à 
                        <strong class="text-secondary">Auguste DAUBREY</strong>, ingénieur agronome.
                    </p>
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <span class="text-sm text-secondary font-semibold">En savoir plus →</span>
                    </div>
                </a>

                <!-- Pilier 3 -->
                <a href="{{ url('nosactions') }}#education-filles" class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 text-center border border-gray-100 block">
                    <div class="w-20 h-20 bg-gradient-to-br from-secondary/10 to-secondary/5 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-graduation-cap-line text-3xl text-secondary"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-secondary transition-colors duration-300">
                        Éducation & Excellence
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Rencontres sur l'éducation inclusive des filles, appui aux centres d'hébergement (ONG Cœur d'Esther, Sœurs Ursulines) et au Lycée Moderne de Gnago 2.
                    </p>
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <span class="text-sm text-secondary font-semibold">En savoir plus →</span>
                    </div>
                </a>

                <!-- Pilier 4 -->
                <a href="{{ url('nosactions') }}#solidarite" class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 text-center border border-gray-100 block">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500/10 to-purple-500/5 rounded-2xl flex items-center justify-center mb-6 mx-auto group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-team-line text-3xl text-purple-500"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-purple-500 transition-colors duration-300">
                        Œuvres & Solidarité
                    </h3>
                    <p class="text-gray-600 leading-relaxed">
                        Actions de solidarité concrètes et soutien aux communautés 
                        les plus vulnérables.
                    </p>
                    <div class="mt-6 pt-6 border-t border-gray-100">
                        <span class="text-sm text-purple-500 font-semibold">En savoir plus →</span>
                    </div>
                </a>
            </div>
        </div>
    </section>

    <!-- Section Notre Mission Améliorée -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="relative">
                    <!-- Carrousel avec effet -->
                    <div class="relative group">
                        <!-- Images du carrousel -->
                        <div class="carousel-container relative overflow-hidden rounded-2xl shadow-2xl h-full min-h-96">
                            <div class="carousel-slide absolute inset-0 opacity-100 transition-opacity duration-500 ease-in-out" data-index="0">
                                <img alt="Actions de la Fondation AULINE - Image 1" 
                                     class="object-cover w-full h-full"
                                     src="{{ asset('images/image4.jpg') }}" />
                            </div>
                            <div class="carousel-slide absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="1">
                                <img alt="Actions de la Fondation AULINE - Image 2" 
                                     class="object-cover w-full h-full"
                                     src="{{ asset('images/image21.jpg') }}" />
                            </div>
                            <div class="carousel-slide absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="2">
                                <img alt="Actions de la Fondation AULINE - Image 3" 
                                     class="object-cover w-full h-full"
                                     src="{{ asset('images/image23.jpg') }}" />
                            </div>
                            <div class="carousel-slide absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="3">
                                <img alt="Actions de la Fondation AULINE - Image 4" 
                                     class="object-cover w-full h-full"
                                     src="{{ asset('images/image11.jpg') }}" />
                            </div>
                        </div>
                        
                        <!-- Boutons de navigation -->
                        <button class="carousel-prev absolute left-4 top-1/2 -translate-y-1/2 z-10 bg-white/80 hover:bg-white text-primary p-3 rounded-full shadow-lg transition-all duration-300 opacity-0 group-hover:opacity-100">
                            <i class="ri-arrow-left-s-line text-xl"></i>
                        </button>
                        <button class="carousel-next absolute right-4 top-1/2 -translate-y-1/2 z-10 bg-white/80 hover:bg-white text-primary p-3 rounded-full shadow-lg transition-all duration-300 opacity-0 group-hover:opacity-100">
                            <i class="ri-arrow-right-s-line text-xl"></i>
                        </button>
                        
                        <!-- Indicateurs de points -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex gap-2">
                            <button class="carousel-dot active w-2 h-2 rounded-full bg-white shadow-lg transition-all duration-300" data-slide="0"></button>
                            <button class="carousel-dot w-2 h-2 rounded-full bg-white/50 shadow-lg transition-all duration-300 hover:bg-white" data-slide="1"></button>
                            <button class="carousel-dot w-2 h-2 rounded-full bg-white/50 shadow-lg transition-all duration-300 hover:bg-white" data-slide="2"></button>
                            <button class="carousel-dot w-2 h-2 rounded-full bg-white/50 shadow-lg transition-all duration-300 hover:bg-white" data-slide="3"></button>
                        </div>
                        
                        <!-- Overlay décoratif -->
                        <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-primary/10 rounded-2xl -z-10 pointer-events-none"></div>
                        <div class="absolute -top-6 -left-6 w-20 h-20 bg-secondary/10 rounded-2xl -z-10 pointer-events-none"></div>
                    </div>
                </div>
                
                <div>
                    <div class="inline-flex items-center gap-3 text-primary mb-6">
                        <div class="w-8 h-0.5 bg-primary"></div>
                        <span class="text-sm font-semibold uppercase tracking-wider">Notre Histoire</span>
                    </div>
                    
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-8 leading-tight">
                        Des actions <span class="text-primary">Concrètes</span>
                    </h2>
                    
                    <div class="space-y-6 mb-10">
                        <div class="border-l-4 border-primary pl-4">
                            <p class="text-lg text-gray-700 leading-relaxed font-semibold mb-2">Sur l'éducation inclusive de la fille</p>
                            <p class="text-gray-600">Près de <strong>100 jeunes filles</strong> sensibilisées, coachées, appuyées et/ou prises en charge</p>
                        </div>
                        <div class="border-l-4 border-secondary pl-4">
                            <p class="text-lg text-gray-700 leading-relaxed font-semibold mb-2">Sur l'éducation et l'excellence</p>
                            <p class="text-gray-600">Près de <strong>300 collégiens</strong> soutenus à travers la remise de kits scolaires et l'appui à l'encadrement et <strong>20 prix d'excellence</strong> octroyés</p>
                        </div>
                        <div class="border-l-4 border-primary pl-4">
                            <p class="text-lg text-gray-700 leading-relaxed font-semibold mb-2">Sur la santé mère-enfant</p>
                            <p class="text-gray-600">Près de <strong>100 mamans</strong> soutenues et/ou prises en charge à travers l'appui à la réhabilitation et à la construction de maternités</p>
                        </div>
                        <div class="border-l-4 border-purple-500 pl-4">
                            <p class="text-lg text-gray-700 leading-relaxed font-semibold mb-2">Sur les œuvres et la solidarité</p>
                            <p class="text-gray-600">Près de <strong>500 enfants</strong> impliqués dans des repas et des dons autour du "Noël de maman Lina"</p>
                        </div>
                    </div>

                    
                    <a href="{{ url('apropos') }}" 
                       class="group bg-primary text-white px-8 py-4 rounded-button hover:bg-secondary transition-all duration-300 transform hover:-translate-y-1 font-semibold inline-flex items-center gap-3 shadow-lg">
                        En savoir plus sur nous
                        <i class="ri-arrow-right-line group-hover:translate-x-1 transition-transform duration-300"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Partenaires Améliorée -->
    <section class="py-24 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <div class="inline-flex items-center gap-3 text-primary mb-4">
                    <div class="w-12 h-0.5 bg-primary"></div>
                    <span class="text-sm font-semibold uppercase tracking-wider">Collaborations</span>
                    <div class="w-12 h-0.5 bg-primary"></div>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Nos Partenaires <span class="text-primary">Stratégiques</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Des collaborations durables pour maximiser notre impact et créer un changement positif.
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Partenaire 1 -->
                <div class="group text-center bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-24 h-24 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-global-line text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors">AFIDEP</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Institut Africain sur les Politiques de Développement
                    </p>
                </div>

                <!-- Partenaire 2 -->
                <div class="group text-center bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-24 h-24 bg-gradient-to-br from-secondary/10 to-secondary/5 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-bank-line text-3xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-secondary transition-colors">AIAFD/AADFI</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        Association Africaine des Institutions de Financement
                    </p>
                </div>

                <!-- Partenaire 3 -->
                <div class="group text-center bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-24 h-24 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-heart-line text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary transition-colors">Cœur d'Esther</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        ONG partenaire éducation inclusive
                    </p>
                </div>

                <!-- Partenaire 4 -->
                <div class="group text-center bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2">
                    <div class="w-24 h-24 bg-gradient-to-br from-purple-500/10 to-purple-500/5 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-team-line text-3xl text-purple-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3 group-hover:text-purple-500 transition-colors">Taloua Djasso Kognrou</h3>
                    <p class="text-gray-600 text-sm leading-relaxed">
                        ONG partenaire éducation des filles
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('.carousel-container');
    if (!carousel) return;
    
    const slides = document.querySelectorAll('.carousel-slide');
    const dots = document.querySelectorAll('.carousel-dot');
    const prevBtn = document.querySelector('.carousel-prev');
    const nextBtn = document.querySelector('.carousel-next');
    
    let currentSlide = 0;
    let autoplayInterval;
    
    function showSlide(n) {
        // Masquer tous les slides
        slides.forEach((slide, index) => {
            if (index === n) {
                slide.classList.remove('opacity-0');
                slide.classList.add('opacity-100');
            } else {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0');
            }
        });
        
        // Mettre à jour les dots
        dots.forEach((dot, index) => {
            if (index === n) {
                dot.classList.add('active');
                dot.classList.remove('bg-white/50');
                dot.classList.add('bg-white');
            } else {
                dot.classList.remove('active');
                dot.classList.add('bg-white/50');
                dot.classList.remove('bg-white');
            }
        });
        
        currentSlide = n;
    }
    
    function nextSlide() {
        showSlide((currentSlide + 1) % slides.length);
    }
    
    function prevSlide() {
        showSlide((currentSlide - 1 + slides.length) % slides.length);
    }
    
    function startAutoplay() {
        autoplayInterval = setInterval(nextSlide, 5000);
    }
    
    function stopAutoplay() {
        clearInterval(autoplayInterval);
    }
    
    // Event listeners
    if (prevBtn) {
        prevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            stopAutoplay();
            prevSlide();
            startAutoplay();
        });
    }
    
    if (nextBtn) {
        nextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            stopAutoplay();
            nextSlide();
            startAutoplay();
        });
    }
    
    dots.forEach((dot, index) => {
        dot.addEventListener('click', (e) => {
            e.preventDefault();
            stopAutoplay();
            showSlide(index);
            startAutoplay();
        });
    });
    
    carousel.addEventListener('mouseenter', stopAutoplay);
    carousel.addEventListener('mouseleave', startAutoplay);
    
    // Initialiser
    showSlide(0);
    startAutoplay();
});
</script>

@endsection