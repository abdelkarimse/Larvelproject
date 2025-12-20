<!-- Hero Section -->
<div class="relative overflow-hidden bg- to-base-100 min-h-screen">

    <div class="relative container mx-auto px-6 py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="space-y-8 animate-fade-in transition-all duration-1000">
                <div class="inline-flex items-center gap-2 bg-primary/10 text-primary px-4 py-2 rounded-full hover:bg-primary/20 transition-all duration-300 hover:scale-105">
                    <x-icon name="o-academic-cap" class="w-5 h-5 transition-transform duration-300" />
                    <span class="text-sm font-semibold transition-colors duration-300">Bibliothèque Numérique</span>
                </div>

                <h1 class="text-5xl lg:text-6xl font-bold text-primary leading-tight transition-all duration-500 hover:scale-105">
                    Bienvenue sur la Plateforme
                    <span class="text-secondary transition-colors duration-300">Bibliothèque</span>
                </h1>

                <p class="text-lg text-base-content/80 leading-relaxed transition-all duration-500 hover:text-base-content">
                    Explorez des ressources éducatives exceptionnelles et augmentez vos capacités d apprentissage avec notre collection complète de livres numériques.
                </p>

                <!-- Features List -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="flex items-center gap-3 hover:translate-x-2 transition-all duration-300 cursor-pointer">
                        <x-icon name="o-clock" class="w-6 h-6 text-secondary transition-transform duration-300 hover:rotate-12" />
                        <span class="text-base-content/70 transition-colors duration-300 hover:text-base-content">Accès 24/7</span>
                    </div>
                    <div class="flex items-center gap-3 hover:translate-x-2 transition-all duration-300 cursor-pointer">
                        <x-icon name="o-sparkles" class="w-6 h-6 text-primary transition-transform duration-300 hover:scale-110" />
                        <span class="text-base-content/70 transition-colors duration-300 hover:text-base-content">Contenu de qualité</span>
                    </div>
                    <div class="flex items-center gap-3 hover:translate-x-2 transition-all duration-300 cursor-pointer">
                        <x-icon name="o-cpu-chip" class="w-6 h-6 text-secondary transition-transform duration-300 hover:rotate-180" />
                        <span class="text-base-content/70 transition-colors duration-300 hover:text-base-content">Résumer avec IA</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex flex-wrap gap-4 animate-fade-in transition-all duration-1000 delay-500">
                    <x-button
                        label="Explorer"
                        icon="o-book-open"
                        class="btn-primary btn-lg hover:scale-105 transition-transform duration-300 shadow-lg"
                    />

                </div>
            </div>

            <!-- Right: Image with Animation -->
            <div class="flex justify-center lg:justify-end">
                <div class="relative transition-all duration-700 hover:scale-105">
                    <!-- Decorative Circle Behind Animation -->
                    <div class="absolute inset-0 bg-gradient-to-br from-primary/20 to-secondary/20 rounded-full blur-2xl scale-110 transition-all duration-700 hover:scale-125"></div>

                    <lottie-player
                        src="{{ asset('assets/Working Online.json') }}"
                        background="transparent"
                        speed="1"
                        style="width: 500px; height: 500px;"
                        class="transition-all duration-500 hover:drop-shadow-2xl"
                        loop
                        autoplay>
                    </lottie-player>
                </div>
            </div>
        </div>

        <!-- Stats Section -->
        <div class="mt-20 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div class="text-center space-y-2 transition-all duration-500 hover:scale-110 hover:-translate-y-2 cursor-pointer">
                <div class="flex items-center justify-center">
                    <x-icon name="o-book-open" class="w-8 h-8 text-primary transition-transform duration-300 hover:rotate-12" />
                </div>
                <div class="text-3xl font-bold text-primary transition-all duration-500 hover:text-primary/80">5000+</div>
                <div class="text-sm text-base-content/60 transition-colors duration-300 hover:text-base-content">Livres disponibles</div>
            </div>
            <div class="text-center space-y-2 transition-all duration-500 hover:scale-110 hover:-translate-y-2 cursor-pointer">
                <div class="flex items-center justify-center">
                    <x-icon name="o-users" class="w-8 h-8 text-secondary transition-transform duration-300 hover:scale-125" />
                </div>
                <div class="text-3xl font-bold text-secondary transition-all duration-500 hover:text-secondary/80">2000+</div>
                <div class="text-sm text-base-content/60 transition-colors duration-300 hover:text-base-content">Lecteurs actifs</div>
            </div>
            <div class="text-center space-y-2 transition-all duration-500 hover:scale-110 hover:-translate-y-2 cursor-pointer">
                <div class="flex items-center justify-center">
                    <x-icon name="o-star" class="w-8 h-8 text-primary transition-transform duration-300 hover:rotate-180" />
                </div>
                <div class="text-3xl font-bold text-primary transition-all duration-500 hover:text-primary/80">50+</div>
                <div class="text-sm text-base-content/60 transition-colors duration-300 hover:text-base-content">Catégories</div>
            </div>
        </div>
    </div>
</div>
