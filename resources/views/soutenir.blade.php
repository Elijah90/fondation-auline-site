@extends('index')
@section('content')
<main>
    <!-- Hero Section -->
    <section class="relative py-24 bg-gradient-to-br from-primary via-primary/95 to-secondary overflow-hidden">
        <div class="absolute inset-0 bg-black/10"></div>
        <div class="absolute top-10 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl"></div>
        <div class="absolute bottom-10 right-10 w-32 h-32 bg-white/5 rounded-full blur-2xl"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-6xl lg:text-7xl font-bold text-white mb-8 leading-tight">
                Rejoignez notre <span class="text-transparent bg-clip-text bg-gradient-to-r from-white to-accent">aventure solidaire</span>
            </h1>
            <p class="text-xl text-white/90 max-w-3xl mx-auto mb-8 leading-relaxed">
                La Fondation AULINE vous invite à participer à sa mission de développement humain intégral. 
                Ensemble, construisons un avenir meilleur.
            </p>
        </div>
        
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1200 120" preserveAspectRatio="none" class="w-full h-12 text-white fill-current">
                <path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" opacity=".25" class="shape-fill"></path>
                <path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" opacity=".5" class="shape-fill"></path>
                <path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- Section Contact Principal -->
    <section class="py-20 bg-gradient-to-br from-gray-50 to-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <div class="inline-block mb-4">
                    <span class="text-primary font-semibold text-sm uppercase tracking-wider bg-primary/10 px-3 py-1 rounded-full">Nous Contacter</span>
                </div>
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    Envie de <span class="text-primary">nous rejoindre</span> ?
                </h2>
                <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                    Que vous souhaitiez contribuer, devenir partenaire ou simplement en savoir plus sur nos actions, 
                    n'hésitez pas à nous contacter. Notre équipe se fera un plaisir de vous répondre.
                </p>
            </div>

            <!-- Carte de contact principale -->
            <div class="bg-white rounded-3xl shadow-2xl p-10 border border-gray-100">
                <div class="text-center mb-10">
                    <div class="w-24 h-24 bg-gradient-to-br from-primary/20 to-secondary/20 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="ri-hand-heart-line text-4xl text-primary"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-4">
                        Prenez contact avec nous
                    </h3>
                    <p class="text-gray-600 leading-relaxed max-w-xl mx-auto">
                        La Fondation AULINE est à votre écoute pour toute question, proposition de partenariat 
                        ou volonté de soutenir nos actions. Contactez-nous directement !
                    </p>
                </div>

                <!-- Coordonnées de contact -->
                <div class="grid md:grid-cols-2 gap-8 mb-10">
                    <!-- Email -->
                    <a href="mailto:contact@fondationauline.org" class="group flex items-center p-6 bg-gradient-to-br from-primary/5 to-primary/10 rounded-2xl border border-primary/20 hover:border-primary/40 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                        <div class="w-16 h-16 bg-white rounded-xl flex items-center justify-center mr-5 shadow-md group-hover:scale-110 transition-transform duration-300">
                            <i class="ri-mail-line text-2xl text-primary"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Par Email</h4>
                            <p class="text-primary font-medium">contact@fondationauline.org</p>
                            <p class="text-gray-500 text-sm mt-1">Réponse sous 48h</p>
                        </div>
                    </a>

                    <!-- Téléphone -->
                    <a href="tel:+2250757098617" class="group flex items-center p-6 bg-gradient-to-br from-secondary/5 to-secondary/10 rounded-2xl border border-secondary/20 hover:border-secondary/40 transition-all duration-300 hover:shadow-lg hover:-translate-y-1">
                        <div class="w-16 h-16 bg-white rounded-xl flex items-center justify-center mr-5 shadow-md group-hover:scale-110 transition-transform duration-300">
                            <i class="ri-phone-line text-2xl text-secondary"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900 mb-1">Par Téléphone</h4>
                            <p class="text-secondary font-medium">(+225) 07 57 09 86 17</p>
                            <p class="text-gray-500 text-sm mt-1">(+225) 07 02 61 42 02</p>
                        </div>
                    </a>
                </div>

                <!-- Message d'encouragement -->
                <div class="bg-gradient-to-r from-primary/5 via-white to-secondary/5 rounded-2xl p-8 text-center border border-gray-100">
                    <i class="ri-heart-3-fill text-4xl text-primary mb-4"></i>
                    <h4 class="text-xl font-bold text-gray-900 mb-3">Chaque geste compte</h4>
                    <p class="text-gray-600 leading-relaxed max-w-lg mx-auto">
                        Votre intérêt pour notre fondation est déjà une forme de soutien. 
                        Ensemble, nous pouvons transformer des vies et des communautés.
                    </p>
                </div>
            </div>

            <!-- Réseaux sociaux -->
            <div class="mt-12 text-center">
                <p class="text-gray-600 mb-6">Suivez-nous également sur les réseaux sociaux</p>
                <div class="flex justify-center space-x-4">
                    <a href="https://www.facebook.com/profile.php?id=61581208173928" class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-primary hover:text-white transition-all duration-300 transform hover:-translate-y-1 text-gray-600">
                        <i class="ri-facebook-fill text-xl"></i>
                    </a>
                    <a href="https://ci.linkedin.com/company/fondation-auline" class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-primary hover:text-white transition-all duration-300 transform hover:-translate-y-1 text-gray-600">
                        <i class="ri-linkedin-fill text-xl"></i>
                    </a>
                    <a href="https://www.instagram.com/Fondation_Auline/" class="w-12 h-12 bg-white rounded-full flex items-center justify-center shadow-md hover:bg-primary hover:text-white transition-all duration-300 transform hover:-translate-y-1 text-gray-600">
                        <i class="ri-instagram-fill text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Autres formes d'engagement -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-4">
                    Comment <span class="text-primary">s'engager</span> ?
                </h2>
                <p class="text-xl text-gray-600">
                    Plusieurs façons de participer à notre mission
                </p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-8 bg-gradient-to-b from-gray-50 to-white rounded-2xl border border-gray-100 shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-2 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-primary/10 to-primary/5 rounded-full flex items-center justify-center mx-auto mb-6 transition-all duration-300 group-hover:scale-110">
                        <i class="ri-team-line text-2xl text-primary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Partenariat</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Entreprises et organisations, engagez-vous à nos côtés pour un impact durable.
                    </p>
                </div>

                <div class="text-center p-8 bg-gradient-to-b from-gray-50 to-white rounded-2xl border border-gray-100 shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-2 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-secondary/10 to-secondary/5 rounded-full flex items-center justify-center mx-auto mb-6 transition-all duration-300 group-hover:scale-110">
                        <i class="ri-user-heart-line text-2xl text-secondary"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Bénévolat</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Mettez vos compétences au service de notre mission humanitaire.
                    </p>
                </div>

                <div class="text-center p-8 bg-gradient-to-b from-gray-50 to-white rounded-2xl border border-gray-100 shadow-sm transition-all duration-300 hover:shadow-xl hover:-translate-y-2 group">
                    <div class="w-16 h-16 bg-gradient-to-br from-accent/10 to-accent/5 rounded-full flex items-center justify-center mx-auto mb-6 transition-all duration-300 group-hover:scale-110">
                        <i class="ri-share-forward-line text-2xl text-accent"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Sensibilisation</h3>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Parlez de notre action autour de vous et partagez notre mission.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection