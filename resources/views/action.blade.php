@extends('index')
@section('content')
<main>
    <!-- Hero Section Améliorée -->
    <section class="relative py-28 bg-gradient-to-br from-primary via-primary/90 to-secondary overflow-hidden">
        <!-- Éléments décoratifs -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl"></div>
        <div class="absolute bottom-10 right-10 w-32 h-32 bg-accent/20 rounded-full blur-2xl"></div>
        <div class="absolute top-1/2 left-1/4 w-16 h-16 bg-white/5 rounded-full blur-lg"></div>
        
        <div class="relative max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-8 leading-tight">
                Nos <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-accent">Actions</span>
            </h1>
            
            <p class="text-2xl text-white/90 max-w-3xl mx-auto leading-relaxed">
                Découvrez nos 4 piliers d'intervention et les actions concrètes que nous menons 
                pour un <strong>développement humain intégral</strong>.
            </p>
        </div>
        <!-- Vague décorative en bas -->
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-12 text-white fill-current">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="shape-fill"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="shape-fill"></path>
                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Pilier 1: Santé Mère-Enfant Amélioré -->
    <section id="sante" class="py-24 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="order-2 lg:order-1">
                    <div class="inline-flex items-center gap-3 text-primary mb-6">
                        <div class="w-8 h-0.5 bg-primary"></div>
                        <span class="text-sm font-semibold uppercase tracking-wider">Pilier Fondamental</span>
                    </div>
                    
                    <div class="flex items-center gap-6 mb-8">
                        <div class="w-16 h-16 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center">
                            <i class="ri-heart-pulse-line text-3xl text-primary"></i>
                        </div>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900">
                            Santé <span class="text-primary">Mère-Enfant</span>
                        </h2>
                    </div>
                    
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Dans l'esprit de <strong class="text-primary">Marceline DAUBREY</strong>, pionnière sage-femme, nous œuvrons pour améliorer la santé maternelle et infantile dans les communautés vulnérables de <strong>Gnago, Sago, Sassandra</strong> et sur l'ensemble du territoire national.
                    </p>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Actions Concrètes :</h3>
                    
                    <div class="space-y-6 mb-10">
                        <!-- Action 1 -->
                        <div class="flex items-start gap-4 p-6 bg-white rounded-2xl shadow-md hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="ri-building-line text-xl text-primary"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Dons pour la maternité de Gnago 2</h4>
                                <p class="text-gray-600">Contribution directe à l'équipement et au fonctionnement de la maternité locale pour améliorer l'accès aux soins.</p>
                            </div>
                        </div>
                        
                        <!-- Action 2 -->
                        <div class="flex items-start gap-4 p-6 bg-white rounded-2xl shadow-md hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="ri-user-heart-line text-xl text-primary"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Appui aux sages-femmes</h4>
                                <p class="text-gray-600">Soutien matériel et formation continue des sages-femmes dans l'esprit de Marceline DAUBREY.</p>
                            </div>
                        </div>
                        
                        <!-- Action 3 -->
                        <div class="flex items-start gap-4 p-6 bg-white rounded-2xl shadow-md hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 bg-primary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="ri-award-line text-xl text-primary"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Prix du meilleur couple mère-enfant</h4>
                                <p class="text-gray-600">Valorisation du lien familial et encouragement de la participation parentale active dans la santé infantile.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="order-1 lg:order-2">
                    <div class="relative group">
                        <!-- Carrousel -->
                        <div class="carousel-container-sante relative overflow-hidden rounded-2xl shadow-2xl h-full min-h-96">
                            <div class="carousel-slide-sante absolute inset-0 opacity-100 transition-opacity duration-500 ease-in-out" data-index="0">
                                <img alt="Actions santé mère-enfant - Image 1" 
                                     class="object-cover w-full h-full"
                                     src="{{ asset('images/image1.jpg') }}" />
                            </div>
                            <div class="carousel-slide-sante absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="1">
                                <img alt="Actions santé mère-enfant - Image 2" 
                                     class="object-cover w-full h-full"
                                     src="{{ asset('images/image2.jpg') }}" />
                            </div>
                            <div class="carousel-slide-sante absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="2">
                                <img alt="Actions santé mère-enfant - Image 3" 
                                     class="object-cover w-full h-full"
                                     src="{{ asset('images/image3.jpg') }}" />
                            </div>
                            <div class="carousel-slide-sante absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="3">
                                <img alt="Actions santé mère-enfant - Image 4" 
                                     class="object-cover w-full h-full"
                                     src="{{ asset('images/image4.jpg') }}" />
                            </div>
                            <!-- Boutons de navigation -->
                            <button class="carousel-prev-sante absolute left-4 top-1/2 -translate-y-1/2 z-10 bg-white/80 hover:bg-white text-primary rounded-full p-3 transition-all duration-300">
                                <i class="ri-arrow-left-s-line text-xl"></i>
                            </button>
                            <button class="carousel-next-sante absolute right-4 top-1/2 -translate-y-1/2 z-10 bg-white/80 hover:bg-white text-primary rounded-full p-3 transition-all duration-300">
                                <i class="ri-arrow-right-s-line text-xl"></i>
                            </button>
                            <!-- Indicateurs -->
                            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex gap-2">
                                <button class="carousel-dot-sante w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="0"></button>
                                <button class="carousel-dot-sante w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="1"></button>
                                <button class="carousel-dot-sante w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="2"></button>
                                <button class="carousel-dot-sante w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="3"></button>
                            </div>
                        </div>
                        <!-- Overlay décoratif -->
                        <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-primary/10 rounded-2xl -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                        <div class="absolute -top-6 -left-6 w-20 h-20 bg-secondary/10 rounded-2xl -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pilier 2: Agriculture et Financement Amélioré -->
    <section id="agriculture" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="relative group">
                        <!-- Carrousel Agriculture -->
                        <div class="carousel-container-agriculture relative overflow-hidden rounded-2xl shadow-2xl h-full min-h-96">
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-100 transition-opacity duration-500 ease-in-out" data-index="0">
                                <img alt="Actions agriculture - Image 5" class="object-cover w-full h-full" src="{{ asset('images/image5.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="1">
                                <img alt="Actions agriculture - Image 6" class="object-cover w-full h-full" src="{{ asset('images/image6.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="2">
                                <img alt="Actions agriculture - Image 7" class="object-cover w-full h-full" src="{{ asset('images/image7.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="3">
                                <img alt="Actions agriculture - Image 8" class="object-cover w-full h-full" src="{{ asset('images/image8.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="4">
                                <img alt="Actions agriculture - Image 9" class="object-cover w-full h-full" src="{{ asset('images/image9.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="5">
                                <img alt="Actions agriculture - Image 10" class="object-cover w-full h-full" src="{{ asset('images/image10.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="6">
                                <img alt="Actions agriculture - Image 11" class="object-cover w-full h-full" src="{{ asset('images/image11.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="7">
                                <img alt="Actions agriculture - Image 12" class="object-cover w-full h-full" src="{{ asset('images/image12.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="8">
                                <img alt="Actions agriculture - Image 13" class="object-cover w-full h-full" src="{{ asset('images/image13.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="9">
                                <img alt="Actions agriculture - Image 14" class="object-cover w-full h-full" src="{{ asset('images/image14.jpg') }}" />
                            </div>
                             
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="11">
                                <img alt="Actions agriculture - Image 16" class="object-cover w-full h-full" src="{{ asset('images/image16.jpg') }}" />
                            </div>
                            <div class="carousel-slide-agriculture absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="12">
                                <img alt="Actions agriculture - Image 17" class="object-cover w-full h-full" src="{{ asset('images/image17.jpg') }}" />
                            </div>
                            <!-- Boutons de navigation -->
                            <button class="carousel-prev-agriculture absolute left-4 top-1/2 -translate-y-1/2 z-10 bg-white/80 hover:bg-white text-secondary rounded-full p-3 transition-all duration-300">
                                <i class="ri-arrow-left-s-line text-xl"></i>
                            </button>
                            <button class="carousel-next-agriculture absolute right-4 top-1/2 -translate-y-1/2 z-10 bg-white/80 hover:bg-white text-secondary rounded-full p-3 transition-all duration-300">
                                <i class="ri-arrow-right-s-line text-xl"></i>
                            </button>
                            <!-- Indicateurs -->
                            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex gap-2 flex-wrap justify-center">
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="0"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="1"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="2"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="3"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="4"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="5"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="6"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="7"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="8"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="9"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="10"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="11"></button>
                                <button class="carousel-dot-agriculture w-2 h-2 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="12"></button>
                            </div>
                        </div>
                        <!-- Overlay décoratif -->
                        <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-secondary/10 rounded-2xl -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                        <div class="absolute -top-6 -left-6 w-20 h-20 bg-primary/10 rounded-2xl -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    </div>
                </div>
                
                <div>
                    <div class="inline-flex items-center gap-3 text-secondary mb-6">
                        <div class="w-8 h-0.5 bg-secondary"></div>
                        <span class="text-sm font-semibold uppercase tracking-wider">Pilier Stratégique</span>
                    </div>
                    
                    <div class="flex items-center gap-6 mb-8">
                        <div class="w-16 h-16 bg-gradient-to-br from-secondary/10 to-secondary/5 rounded-2xl flex items-center justify-center">
                            <i class="ri-seedling-line text-3xl text-secondary"></i>
                        </div>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900">
                            Agriculture & <span class="text-secondary">Financement</span>
                        </h2>
                    </div>
                    
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Suivant l'héritage d'<strong class="text-secondary">Auguste DAUBREY</strong>, premier ingénieur agronome et président de l'AIAFD, nous promouvons le développement agricole et financier.
                    </p>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Actions Concrètes :</h3>
                    
                    <div class="space-y-6">
                        <!-- Action 1 -->
                        <div class="flex items-start gap-4 p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="ri-global-line text-xl text-secondary"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Journée mondiale des sols</h4>
                                <p class="text-gray-600">Organisation et participation à des événements de sensibilisation sur l'importance de la préservation des sols.</p>
                            </div>
                        </div>
                        
                        <!-- Action 2 -->
                        <div class="flex items-start gap-4 p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="ri-seedling-line text-xl text-secondary"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Promotion de l'agropédologie</h4>
                                <p class="text-gray-600">Réflexion sur la modernisation de l'agriculture et diffusion des bonnes pratiques agropédologiques.</p>
                            </div>
                        </div>
                        
                        <!-- Action 3 -->
                        <div class="flex items-start gap-4 p-6 bg-gray-50 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 bg-secondary/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="ri-lightbulb-flash-line text-xl text-secondary"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Réflexion sur la modernisation de l'agriculture</h4>
                                <p class="text-gray-600">Études et analyses pour l'adoption de technologies agricoles innovantes et durables, visant à améliorer la productivité et la résilience des exploitations agricoles face aux défis climatiques.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Éducation Inclusive des Filles Améliorée -->
<section id="education-filles" class="py-24 bg-gradient-to-br from-gray-50 to-white relative overflow-hidden">
    <!-- Éléments décoratifs -->
    <div class="absolute top-0 left-0 w-32 h-32 bg-primary/5 rounded-full blur-2xl"></div>
    <div class="absolute bottom-0 right-0 w-40 h-40 bg-secondary/10 rounded-full blur-3xl"></div>
    
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <div class="inline-flex items-center gap-3 text-primary mb-4">
                <div class="w-12 h-0.5 bg-primary"></div>
                <span class="text-sm font-semibold uppercase tracking-wider">Sujet Transversal</span>
                <div class="w-12 h-0.5 bg-primary"></div>
            </div>
            
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                Éducation Inclusive <span class="text-primary">des Filles</span>
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Un engagement transversal au cœur de notre mission pour l'autonomisation des jeunes filles
            </p>
        </div>

        <div class="bg-white rounded-3xl p-8 shadow-2xl border border-gray-100">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h3 class="text-3xl font-bold text-gray-900 mb-6">Partenariats Stratégiques</h3>
                    <p class="text-lg text-gray-600 mb-8 leading-relaxed">
                        En collaboration avec les ONG <strong class="text-primary">Cœur d'Esther</strong> et <strong class="text-primary">Taloua Djasso Kognrou</strong>, nous développons des programmes complets pour l'éducation inclusive des filles.
                    </p>
                    
                    <div class="space-y-4">
                        <!-- Point 1 -->
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-xl hover:bg-primary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-primary text-xl"></i>
                            <span class="text-gray-700 font-medium"><strong>Rencontres des partenaires</strong> sur l'éducation inclusive des filles</span>
                        </div>
                        
                        <!-- Point 2 -->
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-xl hover:bg-primary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-primary text-xl"></i>
                            <span class="text-gray-700 font-medium"><strong>Journée mondiale</strong> sur l'éducation des filles</span>
                        </div>
                        
                        <!-- Point 3 -->
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-xl hover:bg-primary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-primary text-xl"></i>
                            <span class="text-gray-700 font-medium"><strong>Appui aux centres d'hébergement</strong> et d'encadrement des filles (ONG Cœur d'Esther, Sœurs Ursulines)</span>
                        </div>
                        
                        <!-- Point 4 -->
                        <div class="flex items-center gap-4 p-4 bg-primary/5 rounded-xl hover:bg-primary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-primary text-xl"></i>
                            <span class="text-gray-700 font-medium"><strong>Appui au Lycée Moderne de Gnago 2</strong></span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <!-- Carrousel Éducation -->
                    <div class="carousel-container-education relative overflow-hidden rounded-2xl shadow-2xl h-full min-h-screen mb-8">
                        <div class="carousel-slide-education absolute inset-0 opacity-100 transition-opacity duration-500 ease-in-out" data-index="0">
                            <img alt="Éducation des filles - Image 1" class="object-cover w-full h-full" src="{{ asset('images/couverture5.jpeg') }}" />
                        </div>
                        <div class="carousel-slide-education absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="1">
                            <img alt="Éducation des filles - Image 2" class="object-cover w-full h-full" src="{{ asset('images/image19.jpg') }}" />
                        </div>
                        <div class="carousel-slide-education absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="2">
                            <img alt="Éducation des filles - Image 3" class="object-cover w-full h-full" src="{{ asset('images/image20.jpg') }}" />
                        </div>
                        <div class="carousel-slide-education absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="3">
                            <img alt="Éducation des filles - Image 4" class="object-cover w-full h-full" src="{{ asset('images/image21.jpg') }}" />
                        </div>
                        <div class="carousel-slide-education absolute inset-0 opacity-0 transition-opacity duration-500 ease-in-out" data-index="4">
                            <img alt="Éducation des filles - Image 5" class="object-cover w-full h-full" src="{{ asset('images/image22.jpg') }}" />
                        </div>
                         
                        <!-- Boutons de navigation -->
                        <button class="carousel-prev-education absolute left-4 top-1/2 -translate-y-1/2 z-10 bg-white/80 hover:bg-white text-primary rounded-full p-3 transition-all duration-300">
                            <i class="ri-arrow-left-s-line text-xl"></i>
                        </button>
                        <button class="carousel-next-education absolute right-4 top-1/2 -translate-y-1/2 z-10 bg-white/80 hover:bg-white text-primary rounded-full p-3 transition-all duration-300">
                            <i class="ri-arrow-right-s-line text-xl"></i>
                        </button>
                        <!-- Indicateurs -->
                        <div class="absolute bottom-4 left-1/2 -translate-x-1/2 z-10 flex gap-2">
                            <button class="carousel-dot-education w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="0"></button>
                            <button class="carousel-dot-education w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="1"></button>
                            <button class="carousel-dot-education w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="2"></button>
                            <button class="carousel-dot-education w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="3"></button>
                            <button class="carousel-dot-education w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="4"></button>
                            <button class="carousel-dot-education w-3 h-3 rounded-full bg-white/50 hover:bg-white transition-all duration-300" data-index="5"></button>
                        </div>
                    </div>
                    
                    <!-- Événement majeur -->
                    <div class="bg-gradient-to-br from-primary to-secondary rounded-2xl p-8 text-white shadow-lg">
                        <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <i class="ri-calendar-event-line text-2xl text-white"></i>
                        </div>
                        <h4 class="text-xl font-bold mb-3">Événement Majeur</h4>
                        <p class="text-white/90 leading-relaxed">
                            <strong>"Rencontre des partenaires sur l'éducation inclusive des filles"</strong><br>
                            <span class="text-accent font-bold">1ère édition : 25 septembre 2025</span><br>
                            Rentrée scolaire 2025-2026
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Pilier 4: Œuvres et Solidarité Amélioré -->
    <section id="solidarite" class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="relative group">
                        <img alt="Action solidarité et œuvres" 
                             class="rounded-2xl shadow-2xl object-cover w-full group-hover:scale-105 transition-transform duration-700"
                             src="{{ asset('images/image23.jpg') }}" />
                        <!-- Overlay décoratif -->
                        <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-purple-500/10 rounded-2xl -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                        <div class="absolute -top-6 -left-6 w-20 h-20 bg-pink-500/10 rounded-2xl -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    </div>
                </div>
                
                <div>
                    <div class="inline-flex items-center gap-3 text-purple-600 mb-6">
                        <div class="w-8 h-0.5 bg-purple-600"></div>
                        <span class="text-sm font-semibold uppercase tracking-wider">Pilier Humanitaire</span>
                    </div>
                    
                    <div class="flex items-center gap-6 mb-8">
                        <div class="w-16 h-16 bg-gradient-to-br from-purple-500/10 to-purple-500/5 rounded-2xl flex items-center justify-center">
                            <i class="ri-team-line text-3xl text-purple-500"></i>
                        </div>
                        <h2 class="text-4xl md:text-5xl font-bold text-gray-900">
                            Œuvres & <span class="text-purple-500">Solidarité</span>
                        </h2>
                    </div>
                    
                    <p class="text-xl text-gray-600 mb-8 leading-relaxed">
                        Des actions de solidarité concrètes qui traduisent notre engagement envers les communautés les plus vulnérables et perpétuent l'esprit de partage.
                    </p>
                    
                    <h3 class="text-2xl font-bold text-gray-900 mb-6">Actions Concrètes :</h3>
                    
                    <div class="space-y-6">
                        <!-- Action 1 -->
                        <div class="flex items-start gap-4 p-6 bg-purple-50 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="ri-calendar-event-line text-xl text-purple-500"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Événement annuel « Noël de Maman Lina »</h4>
                                <p class="text-gray-600">Célébration de la solidarité, du partage et de la convivialité avec les enfants des communautés défavorisées.</p>
                            </div>
                        </div>
                        
                        <!-- Action 2 -->
                        <div class="flex items-start gap-4 p-6 bg-purple-50 rounded-2xl hover:bg-white hover:shadow-lg transition-all duration-300">
                            <div class="w-12 h-12 bg-purple-500/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="ri-building-2-line text-xl text-purple-500"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-900 mb-2">Contribution aux édifices religieux</h4>
                                <p class="text-gray-600">Soutien au développement des infrastructures communautaires et spirituelles pour renforcer la cohésion sociale.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('.carousel-container-sante');
    if (!carousel) return;
    
    const slides = document.querySelectorAll('.carousel-slide-sante');
    const dots = document.querySelectorAll('.carousel-dot-sante');
    const prevBtn = document.querySelector('.carousel-prev-sante');
    const nextBtn = document.querySelector('.carousel-next-sante');
    
    let currentSlide = 0;
    let autoplayInterval;
    
    function showSlide(n) {
        slides.forEach((slide, index) => {
            if (index === n) {
                slide.classList.remove('opacity-0');
                slide.classList.add('opacity-100');
            } else {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0');
            }
        });
        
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
    
    showSlide(0);
    startAutoplay();
});

// Carrousel Agriculture & Financement
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('.carousel-container-agriculture');
    if (!carousel) return;
    
    const slides = document.querySelectorAll('.carousel-slide-agriculture');
    const dots = document.querySelectorAll('.carousel-dot-agriculture');
    const prevBtn = document.querySelector('.carousel-prev-agriculture');
    const nextBtn = document.querySelector('.carousel-next-agriculture');
    
    let currentSlide = 0;
    let autoplayInterval;
    
    function showSlide(n) {
        slides.forEach((slide, index) => {
            if (index === n) {
                slide.classList.remove('opacity-0');
                slide.classList.add('opacity-100');
            } else {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0');
            }
        });
        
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
    
    showSlide(0);
    startAutoplay();
});

// Carrousel Éducation Inclusive des Filles
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.querySelector('.carousel-container-education');
    if (!carousel) return;
    
    const slides = document.querySelectorAll('.carousel-slide-education');
    const dots = document.querySelectorAll('.carousel-dot-education');
    const prevBtn = document.querySelector('.carousel-prev-education');
    const nextBtn = document.querySelector('.carousel-next-education');
    
    let currentSlide = 0;
    let autoplayInterval;
    
    function showSlide(n) {
        slides.forEach((slide, index) => {
            if (index === n) {
                slide.classList.remove('opacity-0');
                slide.classList.add('opacity-100');
            } else {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0');
            }
        });
        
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
    
    showSlide(0);
    startAutoplay();
});
</script>

@endsection