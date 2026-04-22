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
                Notre <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-accent">Histoire</span>
            </h1>
            
            <p class="text-2xl text-white/90 max-w-3xl mx-auto leading-relaxed">
                Découvrez l'héritage des inspirateurs <strong><span class="whitespace-nowrap">Auguste et Marceline DAUBREY</span></strong><br>
                et les valeurs qui guident chaque action de la <strong><span class="whitespace-nowrap">Fondation AULINE</span></strong>.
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

    <!-- Section Notre Histoire Améliorée -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16 items-center">
                <div class="relative">
                    <!-- Image avec effet décoratif -->
                    <div class="relative group">
                        <img alt="Équipe de la Fondation AULINE" 
                             class="rounded-2xl shadow-2xl object-cover w-full group-hover:scale-105 transition-transform duration-700"
                             src="{{ asset('images/image12.jpg') }}" />
                        <!-- Overlay décoratif -->
                        <div class="absolute -bottom-6 -right-6 w-24 h-24 bg-primary/10 rounded-2xl -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                        <div class="absolute -top-6 -left-6 w-20 h-20 bg-secondary/10 rounded-2xl -z-10 group-hover:scale-110 transition-transform duration-500"></div>
                    </div>
                </div>
                
                <div>
                    <div class="inline-flex items-center gap-3 text-primary mb-6">
                        <div class="w-8 h-0.5 bg-primary"></div>
                        <span class="text-sm font-semibold uppercase tracking-wider">Notre Parcours</span>
                    </div>
                    
                    <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-8 leading-tight">
                        Une Fondation <span class="text-primary">Ancrée dans l'Histoire</span>
                    </h2>
                    
                    <div class="space-y-6 mb-8">
                        <p class="text-lg text-gray-600 leading-relaxed">
                            La <strong class="text-primary"><span class="whitespace-nowrap">Fondation AULINE</span></strong> est née d'un héritage de valeurs fortes pour promouvoir et pérenniser les idéaux de ses inspirateurs <strong class="text-primary"><span class="whitespace-nowrap">Auguste et Marceline DAUBREY</span></strong>.
                        </p>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            Depuis <strong class="text-primary">des années</strong>, nous agissons dans les villages de<br>
                            <strong>Gnago, Sous-préfecture de Sago</strong>, département de <strong>Sassandra</strong>,<br>
                            et sur l'ensemble du territoire national via des initiatives<br>
                            discrètes mais concrètes.
                        </p>
                        <p class="text-lg text-gray-600 leading-relaxed">
                            Aujourd'hui, nous franchissons une nouvelle étape en nous dotant<br>
                            d'un <strong class="text-primary">cadre formel</strong> pour accroître notre portée,<br>
                            notre visibilité et mobiliser durablement des partenaires.
                        </p>
                    </div>

                    <!-- Citation améliorée -->
                    <div class="bg-gradient-to-r from-primary/5 to-primary/10 rounded-2xl p-8 border-l-4 border-primary">
                        <div class="flex items-start gap-4">
                            <div class="w-12 h-12 bg-primary/20 rounded-xl flex items-center justify-center flex-shrink-0">
                                <i class="ri-double-quotes-l text-xl text-primary"></i>
                            </div>
                            <p class="text-primary font-semibold text-lg leading-relaxed italic">
                                "Transformer un héritage de valeurs en projets concrets qui impactent durablement l'homme, les communautés et les nations."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Modes d'Intervention Améliorée -->
    <section class="py-24 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <div class="inline-flex items-center gap-3 text-primary mb-4">
                    <div class="w-12 h-0.5 bg-primary"></div>
                    <span class="text-sm font-semibold uppercase tracking-wider">Notre Approche</span>
                    <div class="w-12 h-0.5 bg-primary"></div>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Nos <span class="text-primary">Modes d'Intervention</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Une approche multidimensionnelle et stratégique pour un impact maximal et durable
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Mode 1 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-lightbulb-line text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">Promotion et Sensibilisation</h3>
                    <p class="text-gray-600 leading-relaxed">
Activités de promotion des œuvres et des valeurs liées aux 4 piliers de la fondation : le social et l’économique.                </div>
                
                <!-- Mode 2 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-secondary/10 to-secondary/5 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-search-line text-2xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-secondary transition-colors">Recherche & Réflexion</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Appui à la recherche, publications, symposiums et cadres de concertation scientifique
                    </p>
                </div>
                
                <!-- Mode 3 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-calendar-event-line text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">Événements & Prix</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Organisation de forums, prix (Awards), récompenses et hommages prestigieux
                    </p>
                </div>
                
                <!-- Mode 4 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500/10 to-purple-500/5 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-team-line text-2xl text-purple-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-purple-500 transition-colors">Partenariats</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Construction de relations stratégiques avec organisations nationales et internationales
                    </p>
                </div>
                
                <!-- Mode 5 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500/10 to-purple-500/5 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-funds-line text-2xl text-purple-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-purple-500 transition-colors">Mobilisation de Ressources</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Identification de partenariats et ressources stratégiques pour nos activités
                    </p>
                </div>
                
                <!-- Mode 6 -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500/10 to-purple-500/5 rounded-2xl flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-store-line text-2xl text-purple-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-purple-500 transition-colors">Conception de projets</h3>
                    <p class="text-gray-600 leading-relaxed">
                       Élaboration, appui, facilitation et mise en œuvre d'activités et programmes innovants
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Nos Inspirateurs Améliorée -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <div class="inline-flex items-center gap-3 text-primary mb-4">
                    <div class="w-12 h-0.5 bg-primary"></div>
                    <span class="text-sm font-semibold uppercase tracking-wider">Notre Héritage</span>
                    <div class="w-12 h-0.5 bg-primary"></div>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Nos <span class="text-primary">Inspirateurs</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Auguste et Marceline DAUBREY, dont les vies exemplaires inspirent chacun de nos piliers d'intervention
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 gap-12">
                <!-- Marceline DAUBREY -->
                <div class="group bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="text-center mb-8">
                        <div class="w-28 h-28 mx-auto mb-6 group-hover:scale-105 transition-transform duration-300 overflow-hidden rounded-full">
                            <img alt="Marceline DAUBREY" class="w-full h-full object-cover" src="{{ asset('images/madamedaubrey.jpg') }}" />
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-2">Marceline DAUBREY</h3>
                     </div>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 bg-primary/5 rounded-xl group-hover:bg-primary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-primary text-xl mt-1 flex-shrink-0"></i>
                            <span class="text-gray-700"><strong>Pionnière sage-femme et puéricultrice</strong> de spécialité</span>
                        </div>
                        <div class="flex items-start gap-4 p-4 bg-primary/5 rounded-xl group-hover:bg-primary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-primary text-xl mt-1 flex-shrink-0"></i>
                            <span class="text-gray-700">A voué sa vie à la cause de la <strong>santé mère-enfant</strong>, parfois au péril de sa vie</span>
                        </div>
                        <div class="flex items-start gap-4 p-4 bg-primary/5 rounded-xl group-hover:bg-primary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-primary text-xl mt-1 flex-shrink-0"></i>
                            <span class="text-gray-700">Grande dévotion Mariale</span>
                        </div>
                    </div>
                    <div class="mt-8 pt-6 border-t border-gray-200 text-center">
    <p class="text-gray-900 font-semibold text-sm">
        Son héritage inspire notre pilier <strong>Santé Mère-Enfant</strong>
    </p>
</div>
                </div>

                <!-- Auguste DAUBREY -->
                <div class="group bg-white rounded-2xl p-8 shadow-xl hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="text-center mb-8">
                        <div class="w-28 h-28 mx-auto mb-6 group-hover:scale-105 transition-transform duration-300 overflow-hidden rounded-full">
                            <img alt="Auguste DAUBREY" class="w-full h-full object-cover" src="{{ asset('images/monsieurdaubrey.jpg') }}" />
                        </div>
                        <h3 class="text-3xl font-bold text-gray-900 mb-2">Auguste DAUBREY</h3>
                     </div>
                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 bg-secondary/5 rounded-xl group-hover:bg-secondary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-secondary text-xl mt-1 flex-shrink-0"></i>
                            <span class="text-gray-700">Un des <strong>premiers ingénieurs agronomes</strong> de Côte d'Ivoire</span>
                        </div>
                        <div class="flex items-start gap-4 p-4 bg-secondary/5 rounded-xl group-hover:bg-secondary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-secondary text-xl mt-1 flex-shrink-0"></i>
                            <span class="text-gray-700">Engagement de premier plan pour <strong>l'Agriculture, le Développement, le Financement</strong> et le laïcat Chrétien</span>
                        </div>
                        <div class="flex items-start gap-4 p-4 bg-secondary/5 rounded-xl group-hover:bg-secondary/10 transition-colors">
                            <i class="ri-checkbox-circle-fill text-secondary text-xl mt-1 flex-shrink-0"></i>
                            <span class="text-gray-700"><strong>Premier Président</strong> de l'Association Africaine des Institutions de Financement du Développement (AIAFD/AADFI)</span>
                        </div>
                    </div>
                    <div class="mt-8 pt-6 border-t border-gray-200 text-center">
    <p class="text-gray-900 font-semibold text-sm">
        Son héritage inspire nos piliers <strong>Agriculture & Financement du Développement</strong>
    </p>
</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Vision et Mission Améliorée -->
    <section class="py-24 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-16">
                <!-- Vision -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1">
                    <div class="flex items-center gap-6 mb-8">
                        <div class="w-16 h-16 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="ri-eye-line text-3xl text-primary"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900">Notre Vision</h2>
                            <p class="text-primary font-semibold mt-2">Notre aspiration</p>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-2 h-2 bg-primary rounded-full mt-3 flex-shrink-0"></div>
                            <p class="text-gray-600 leading-relaxed">
                                Être un <strong class="text-primary">acteur d'impact positif reconnu</strong> du développement humain intégral en Côte d'Ivoire et au-delà.
                            </p>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-2 h-2 bg-primary rounded-full mt-3 flex-shrink-0"></div>
                            <p class="text-gray-600 leading-relaxed">
                                Placer <strong class="text-primary">l'homme au centre de chaque initiative</strong>, considérant ses dimensions sociales, économique, éthique et spirituelle.
                            </p>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-2 h-2 bg-primary rounded-full mt-3 flex-shrink-0"></div>
                            <p class="text-gray-600 leading-relaxed">
                                Aspirer à <strong class="text-primary">transformer un héritage de valeurs en projets concrets</strong> qui impactent positivement et durablement l'homme, les communautés et les nations.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Mission -->
                <div class="group bg-white rounded-2xl p-8 shadow-lg hover:shadow-xl transition-all duration-500 transform hover:-translate-y-1">
                    <div class="flex items-center gap-6 mb-8">
                        <div class="w-16 h-16 bg-gradient-to-br from-secondary/10 to-secondary/5 rounded-2xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                            <i class="ri-focus-3-line text-3xl text-secondary"></i>
                        </div>
                        <div>
                            <h2 class="text-3xl font-bold text-gray-900">Notre Mission</h2>
                            <p class="text-secondary font-semibold mt-2">Notre engagement</p>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div class="w-2 h-2 bg-secondary rounded-full mt-3 flex-shrink-0"></div>
                            <p class="text-gray-600 leading-relaxed">
                                <strong class="text-secondary">Contribuer à toucher et transformer des vies</strong>, par les valeurs de service et de partage, pour les personnes et les communautés les plus vulnérables.
                            </p>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-2 h-2 bg-secondary rounded-full mt-3 flex-shrink-0"></div>
                            <p class="text-gray-600 leading-relaxed">
                                <strong class="text-secondary">Mobiliser des ressources, des partenariats et des engagements stratégiques</strong> dans les domaines de la santé, l'éducation, l'agriculture et le financement du développement.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Nos Engagements Améliorée -->
    <section class="py-24 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-20">
                <div class="inline-flex items-center gap-3 text-primary mb-4">
                    <div class="w-12 h-0.5 bg-primary"></div>
                    <span class="text-sm font-semibold uppercase tracking-wider">Nos Principes</span>
                    <div class="w-12 h-0.5 bg-primary"></div>
                </div>
                <h2 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6">
                    Nos <span class="text-primary">Engagements</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Les principes fondamentaux qui guident chacune de nos actions et décisions
                </p>
            </div>
            
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Engagement 1 -->
                <div class="group bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-leaf-line text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">Impact Durable</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Nos actions visent à créer des changements significatifs et pérennes dans les communautés que nous servons.
                    </p>
                </div>

                <!-- Engagement 2 -->
                <div class="group bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-secondary/10 to-secondary/5 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-heart-3-line text-3xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-secondary transition-colors">Valeurs au Cœur</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Le partage, le service et la solidarité guident chacune de nos interventions et décisions stratégiques.
                    </p>
                </div>

                <!-- Engagement 3 -->
                <div class="group bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-primary/5 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-shield-check-line text-3xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-primary transition-colors">Transparence</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Chaque contribution est suivie et utilisée de manière optimale pour un impact réel, mesurable et vérifiable.
                    </p>
                </div>

                <!-- Engagement 4 -->
                <div class="group bg-white rounded-2xl p-8 text-center shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 border border-gray-100">
                    <div class="w-20 h-20 bg-gradient-to-br from-purple-500/10 to-purple-500/5 rounded-2xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 transition-transform duration-300">
                        <i class="ri-links-line text-3xl text-purple-500"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4 group-hover:text-purple-500 transition-colors">Partenariats Solides</h3>
                    <p class="text-gray-600 leading-relaxed">
                        Fédération de partenariats durables avec institutions, fondations, entreprises et société civile.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection