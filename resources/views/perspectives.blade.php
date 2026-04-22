@extends('index')
@section('content')
<main>
    <!-- Hero Section améliorée -->
    <section class="relative py-24 bg-gradient-to-br from-primary via-primary/90 to-secondary overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <!-- Éléments décoratifs -->
        <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl"></div>
        <div class="absolute bottom-10 right-10 w-32 h-32 bg-accent/20 rounded-full blur-2xl"></div>
        <div class="absolute top-1/2 left-1/4 w-16 h-16 bg-white/5 rounded-full blur-lg"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
             
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-8 leading-tight">
                Nos <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-accent">Perspectives</span>
            </h1>
            <p class="text-xl text-white/90 max-w-3xl mx-auto mb-8 leading-relaxed">
                Élargir notre impact, ensemble. Découvrez notre vision pour l'avenir et comment nous comptons renforcer notre action.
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

    <!-- Section Introduction améliorée -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-block mb-4">
                <span class="text-primary font-semibold text-sm uppercase tracking-wider bg-primary/10 px-3 py-1 rounded-full">Notre vision</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-6 leading-tight">
                Vers un impact <span class="text-primary">durable</span> et <span class="text-secondary">élargi</span>
            </h2>
            <p class="text-lg text-gray-600 mb-8 max-w-3xl mx-auto leading-relaxed">
                Forts de nos premières réalisations, nous aspirons à <strong class="text-primary">élargir notre action</strong> et à <strong class="text-secondary">renforcer notre impact positif</strong> sur l'ensemble des communautés vulnérables.
            </p>
            <div class="bg-gradient-to-r from-primary/5 to-secondary/5 rounded-2xl p-8 border border-primary/10 shadow-sm max-w-2xl mx-auto transform transition-all duration-300 hover:shadow-md">
                <div class="flex items-start">
                    <div class="bg-primary/10 p-3 rounded-xl mr-4 flex-shrink-0">
                        <i class="ri-target-line text-2xl text-primary"></i>
                    </div>
                    <div class="text-left">
                        <p class="text-primary font-semibold text-lg">
                            Objectif : Consolider nos programmes et mobiliser des partenaires engagés pour chaque pilier de la Fondation.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Objectifs par Domaine améliorée -->
    <section id="objectifs" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-block mb-4">
                    <span class="text-primary font-semibold text-sm uppercase tracking-wider bg-primary/10 px-3 py-1 rounded-full">Stratégie</span>
                </div>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    Nos Objectifs <span class="text-primary">Stratégiques</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Une feuille de route claire pour chaque pilier d'intervention
                </p>
            </div>

            <!-- Éducation et Autonomisation des Jeunes Filles -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-12 border-l-4 border-purple-500 transform transition-all duration-300 hover:shadow-xl">
                <div class="flex flex-col md:flex-row md:items-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl flex items-center justify-center mr-6 mb-4 md:mb-0 shadow-md">
                        <i class="ri-women-line text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900">Éducation et Autonomisation des Jeunes Filles</h3>
                        <p class="text-purple-600 font-medium mt-2">Priorité stratégique absolue</p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-gradient-to-br from-purple-50 to-white rounded-xl p-6 border border-purple-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-purple-200">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-graduation-cap-line text-xl text-purple-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Renforcer la scolarisation</h4>
                        <p class="text-gray-600">Augmenter le taux de scolarisation et de maintien des jeunes filles dans le système éducatif.</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-50 to-white rounded-xl p-6 border border-purple-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-purple-200">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-home-8-line text-xl text-purple-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Soutenir les internats</h4>
                        <p class="text-gray-600">Développer et renforcer les infrastructures d'accueil pour les jeunes filles en milieu rural.</p>
                    </div>
                    <div class="bg-gradient-to-br from-purple-50 to-white rounded-xl p-6 border border-purple-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-purple-200">
                        <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-trophy-line text-xl text-purple-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Promouvoir l'excellence et le leadership féminin</h4>
                        <p class="text-gray-600">Encourager l'excellence académique et le développement du leadership chez les jeunes filles.</p>
                    </div>
                </div>
            </div>

            <!-- Santé Mère-Enfant -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-12 border-l-4 border-green-500 transform transition-all duration-300 hover:shadow-xl">
                <div class="flex flex-col md:flex-row md:items-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mr-6 mb-4 md:mb-0 shadow-md">
                        <i class="ri-heart-pulse-line text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900">Santé Mère-Enfant</h3>
                        <p class="text-green-600 font-medium mt-2">Amélioration continue des soins</p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-gradient-to-br from-green-50 to-white rounded-xl p-6 border border-green-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-green-200">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-shield-user-line text-xl text-green-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Développer des programmes de prévention</h4>
                        <p class="text-gray-600">Mettre en place des campagnes de sensibilisation et de prévention sanitaires ciblées.</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-white rounded-xl p-6 border border-green-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-green-200">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-stethoscope-line text-xl text-green-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Renforcer le suivi sanitaire</h4>
                        <p class="text-gray-600">Améliorer les systèmes de suivi médical régulier pour les mères et enfants.</p>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-white rounded-xl p-6 border border-green-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-green-200">
                        <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-hospital-line text-xl text-green-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Améliorer l'accès aux soins essentiels</h4>
                        <p class="text-gray-600">Faciliter l'accès aux soins de santé primaire et spécialisée pour toutes les communautés.</p>
                    </div>
                </div>
            </div>

            <!-- Agriculture et Développement -->
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-12 border-l-4 border-orange-500 transform transition-all duration-300 hover:shadow-xl">
                <div class="flex flex-col md:flex-row md:items-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl flex items-center justify-center mr-6 mb-4 md:mb-0 shadow-md">
                        <i class="ri-seedling-line text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900">Agriculture et Développement</h3>
                        <p class="text-orange-600 font-medium mt-2">Autonomie économique durable</p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div class="bg-gradient-to-br from-orange-50 to-white rounded-xl p-6 border border-orange-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-orange-200">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-community-line text-xl text-orange-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Soutenir les initiatives agricoles locales</h4>
                        <p class="text-gray-600">Accompagner les projets agricoles portés par les communautés locales.</p>
                    </div>
                    <div class="bg-gradient-to-br from-orange-50 to-white rounded-xl p-6 border border-orange-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-orange-200">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-line-chart-line text-xl text-orange-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Renforcer l'autonomie économique</h4>
                        <p class="text-gray-600">Consolider l'autonomie économique des familles rurales.</p>
                    </div>
                    <div class="bg-gradient-to-br from-orange-50 to-white rounded-xl p-6 border border-orange-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-orange-200">
                        <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-funds-line text-xl text-orange-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Financer des projets durables</h4>
                        <p class="text-gray-600">Soutenir financièrement des projets agricoles durables et innovants.</p>
                    </div>
                </div>
            </div>

            <!-- Œuvres et Solidarité -->
            <div class="bg-white rounded-2xl shadow-lg p-8 border-l-4 border-blue-500 transform transition-all duration-300 hover:shadow-xl">
                <div class="flex flex-col md:flex-row md:items-center mb-8">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center mr-6 mb-4 md:mb-0 shadow-md">
                        <i class="ri-team-line text-2xl text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-3xl font-bold text-gray-900">Œuvres et Solidarité</h3>
                        <p class="text-blue-600 font-medium mt-2">Engagement communautaire renforcé</p>
                    </div>
                </div>
                <div class="grid md:grid-cols-2 gap-6">
                    <div class="bg-gradient-to-br from-blue-50 to-white rounded-xl p-6 border border-blue-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-blue-200">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-heart-3-line text-xl text-blue-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Poursuivre et élargir les actions de charité</h4>
                        <p class="text-gray-600">Développer nos programmes de solidarité comme le "Noël de Maman Lina".</p>
                    </div>
                    <div class="bg-gradient-to-br from-blue-50 to-white rounded-xl p-6 border border-blue-100 shadow-sm transition-all duration-300 hover:shadow-md hover:border-blue-200">
                        <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                            <i class="ri-hand-heart-line text-xl text-blue-600"></i>
                        </div>
                        <h4 class="font-bold text-gray-900 mb-3 text-lg">Étendre le soutien social</h4>
                        <p class="text-gray-600">Élargir notre accompagnement des communautés les plus vulnérables.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Mobilisation des Ressources et Partenariats améliorée -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <div class="inline-block mb-4">
                    <span class="text-primary font-semibold text-sm uppercase tracking-wider bg-primary/10 px-3 py-1 rounded-full">Collaboration</span>
                </div>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    Mobilisation de Ressources et <span class="text-primary">Partenariats</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                    Collaborer avec l'ensemble des acteurs pour garantir un impact durable et mesurable
                </p>
            </div>

            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                <div class="text-center group">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-primary/5 rounded-full flex items-center justify-center mx-auto mb-4 transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg">
                        <i class="ri-government-line text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Institutions Publiques</h3>
                    <p class="text-gray-600">Collaboration avec les autorités locales et nationales</p>
                </div>

                <div class="text-center group">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-primary/5 rounded-full flex items-center justify-center mx-auto mb-4 transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg">
                        <i class="ri-bank-line text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Fondations & Bailleurs</h3>
                    <p class="text-gray-600">Partenariats financiers et stratégiques durables</p>
                </div>

                <div class="text-center group">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-primary/5 rounded-full flex items-center justify-center mx-auto mb-4 transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg">
                        <i class="ri-building-line text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Entreprises</h3>
                    <p class="text-gray-600">Engagement du secteur privé dans le développement</p>
                </div>

                <div class="text-center group">
                    <div class="w-20 h-20 bg-gradient-to-br from-primary/10 to-primary/5 rounded-full flex items-center justify-center mx-auto mb-4 transition-all duration-300 group-hover:scale-110 group-hover:shadow-lg">
                        <i class="ri-community-line text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Société Civile</h3>
                    <p class="text-gray-600">Renforcement des collaborations avec les acteurs locaux</p>
                </div>
            </div>

            <div class="bg-gradient-to-r from-primary to-secondary rounded-2xl p-10 text-center relative overflow-hidden">
                <!-- Éléments décoratifs -->
                <div class="absolute top-0 left-0 w-32 h-32 bg-white/10 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
                <div class="absolute bottom-0 right-0 w-40 h-40 bg-white/5 rounded-full translate-x-1/2 translate-y-1/2"></div>
                
                <div class="relative z-10">
                    <h3 class="text-3xl font-bold text-white mb-4">
                        Rejoignez notre réseau de partenaires engagés
                    </h3>
                    <p class="text-white/90 mb-8 max-w-2xl mx-auto text-lg">
                        Ensemble, nous pouvons créer un impact plus significatif et durable pour les communautés que nous servons.
                    </p>
                    <a href="{{ url('noussoutenir') }}" 
                       class="bg-white text-primary px-8 py-4 rounded-button hover:bg-gray-100 transition-all duration-300 font-medium shadow-lg hover:shadow-xl transform hover:-translate-y-1 inline-flex items-center">
                        <span>Devenir partenaire</span>
                        <i class="ri-arrow-right-line ml-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Objectifs de Croissance améliorée -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="inline-block mb-4">
                <span class="text-primary font-semibold text-sm uppercase tracking-wider bg-primary/10 px-3 py-1 rounded-full">Croissance</span>
            </div>
            <h2 class="text-4xl font-bold text-gray-900 mb-6">
                Nos Objectifs de <span class="text-primary">Croissance</span>
            </h2>
            <p class="text-lg text-gray-600 mb-12 max-w-2xl mx-auto">
                Pour réaliser ces ambitions, nous comptons sur la <strong class="text-primary">mobilisation de ressources</strong> et d'<strong class="text-secondary">engagements stratégiques</strong> qui nous permettront d'étendre notre portée et notre impact.
            </p>
            
            <div class="grid md:grid-cols-3 gap-8 mb-16">
                <div class="bg-white rounded-2xl p-8 shadow-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl border border-gray-100">
                    <div class="text-4xl font-bold text-primary mb-4">+50%</div>
                    <div class="text-gray-600 font-medium">Augmentation de notre portée géographique</div>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl border border-gray-100">
                    <div class="text-4xl font-bold text-primary mb-4">×2</div>
                    <div class="text-gray-600 font-medium">Multiplier le nombre de bénéficiaires directs</div>
                </div>
                <div class="bg-white rounded-2xl p-8 shadow-lg transform transition-all duration-300 hover:-translate-y-2 hover:shadow-xl border border-gray-100">
                    <div class="text-4xl font-bold text-primary mb-4">10+</div>
                    <div class="text-gray-600 font-medium">Nouveaux partenariats stratégiques</div>
                </div>
            </div>

            <div class="bg-gradient-to-r from-primary/5 to-secondary/5 rounded-2xl p-10 shadow-sm border border-primary/10 max-w-2xl mx-auto transform transition-all duration-300 hover:shadow-md">
                <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center mx-auto mb-6">
                    <i class="ri-shield-check-line text-2xl text-primary"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-4">Notre Engagement</h3>
                <p class="text-gray-600 text-center text-lg">
                    <strong class="text-primary">Garantir un impact durable et mesurable</strong> grâce à une collaboration étroite avec l'ensemble des parties prenantes et une gestion transparente de toutes nos actions.
                </p>
            </div>
        </div>
    </section>
</main>
@endsection