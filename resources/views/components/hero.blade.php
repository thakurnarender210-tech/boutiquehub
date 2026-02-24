<section class="relative min-h-[90vh] flex items-center">

    <!-- Background Image -->
    <div class="absolute inset-0">
        <img src="{{ asset('images/hero-boutique.jpg') }}"
             alt="Boutique Collection"
             class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-maroon/85"></div>
    </div>

    <!-- Content -->
    <div class="relative z-10 max-w-[1310px] mx-auto px-4 w-full">

        <!-- Badge -->
        <span class="inline-flex items-center gap-2 bg-white/10 text-gold px-4 py-1 rounded-full text-sm mb-6">
            ✨ Discover 500+ Boutiques in Your City
        </span>

        <!-- Heading -->
        <h1 class="text-4xl md:text-6xl font-bold text-white leading-tight max-w-3xl">
            Find the Best
            <span class="text-gold">Boutiques</span>
            Near You
        </h1>

        <!-- Description -->
        <p class="mt-5 text-white/80 max-w-2xl text-lg">
            Connect with trusted local designers for bridal lehengas, party wear,
            designer suits, and custom tailoring.
        </p>

        <!-- ✅ SEARCH FORM (WORKING) -->
        <div class="mt-10 bg-white/15 backdrop-blur-md p-4 rounded-2xl max-w-3xl">
            <form action="{{ route('browse') }}" method="GET"
                  class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <!-- City -->
                <select name="city"
                        class="h-12 px-4 rounded-lg bg-white outline-none
                               text-gray-700 font-medium focus:ring-2 focus:ring-gold">
                    <option value="">Select City</option>
                    <option value="Ludhiana">Ludhiana</option>
                    <option value="Jalandhar">Jalandhar</option>
                    <option value="Amritsar">Amritsar</option>
                    <option value="Jaipur">Jaipur</option>
                    <option value="Surat">Surat</option>
                    <option value="Chandigarh">Chandigarh</option>
                    <option value="Delhi">Delhi</option>
                    <option value="Mumbai">Mumbai</option>
                </select>

                <!-- Category -->
                <select name="category"
                        class="h-12 px-4 rounded-lg bg-white outline-none
                               text-gray-700 font-medium focus:ring-2 focus:ring-gold">
                    <option value="">Select Category</option>
                    <option value="Bridal Wear">Bridal Wear</option>
                    <option value="Party Wear">Party Wear</option>
                    <option value="Designer Suits">Designer Suits</option>
                    <option value="Daily Wear">Daily Wear</option>
                    <option value="Custom Tailoring">Custom Tailoring</option>
                </select>

                <!-- Submit -->
                <button type="submit"
                        class="flex items-center justify-center gap-2
                               bg-[#f5a623] hover:bg-[#e39a18]
                               text-black font-semibold px-6 h-12 rounded-xl
                               shadow-md hover:shadow-lg transition-all duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m21 21-4.35-4.35M16 11a5 5 0 1 1-10 0 5 5 0 0 1 10 0Z"/>
                    </svg>

                    Find Boutiques
                </button>

            </form>
        </div>

        <!-- Stats -->
        <div class="mt-12 flex gap-10 text-white flex-wrap">

            <div>
                <h3 class="text-3xl font-bold text-gold">500+</h3>
                <p class="text-sm opacity-80">Boutiques</p>
            </div>

            <div>
                <h3 class="text-3xl font-bold text-gold">20+</h3>
                <p class="text-sm opacity-80">Cities</p>
            </div>

            <div>
                <h3 class="text-3xl font-bold text-gold">10K+</h3>
                <p class="text-sm opacity-80">Happy Customers</p>
            </div>

        </div>

    </div>
</section>
