<section class="py-20 bg-soft">
    <div class="max-w-[1310px] mx-auto px-4">

        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-semibold">
                    Featured <span class="text-maroon">Boutiques</span>
                </h2>
                <p class="mt-2 text-gray-600">
                    Top-rated boutiques trusted by thousands of happy customers
                </p>
            </div>

            <a href="#"
               class="mt-4 md:mt-0 inline-flex items-center px-6 py-2 rounded-full
                      border border-maroon text-maroon font-medium
                      hover:bg-maroon hover:text-white transition">
                View All Boutiques
            </a>
        </div>

        <!-- Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            <!-- Card -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <!-- Image -->
                <div class="relative h-[260px]">
                    <img src="/images/bridal.jpg" class="w-full h-full object-cover">

                    <!-- Featured badge -->
                    <span class="absolute top-4 left-4 bg-gold text-black text-xs font-semibold px-3 py-1 rounded-full">
                        Featured
                    </span>

                    <!-- Heart -->
                    <button class="absolute top-4 right-4 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-heart"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg>
                    </button>
                </div>

                <!-- Content -->
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold">Meera's Bridal Studio</h3>
                        <span class="flex items-center gap-1 text-sm bg-gray-100 px-2 py-1 rounded-full">
                            ⭐ 4.9 <span class="text-gray-500">(128)</span>
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-gray-600"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg>
                     Ludhiana, Punjab</p>

                    <span class="inline-block mt-3 bg-pink-100 text-pink-700 text-xs px-3 py-1 rounded-full">
                        Bridal Wear
                    </span>

                    <div class="mt-5 pt-4 border-t flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Starting from</p>
                            <p class="font-semibold">₹25,000</p>
                        </div>

                        <a href="{{ route('leads.step1') }}"
                           class="px-5 py-2 bg-maroon text-white rounded-full text-sm transition-all duration-300 hover:shadow-lg hover:scale-[1.03]">
                            Get Quote
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="relative h-[260px]">
                    <img src="/images/party.jpg" class="w-full h-full object-cover">
                    <button class="absolute top-4 right-4 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-heart"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg>
                    </button>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold">Royal Designer House</h3>
                        <span class="flex items-center gap-1 text-sm bg-gray-100 px-2 py-1 rounded-full">
                            ⭐ 4.8 <span class="text-gray-500">(95)</span>
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-gray-600"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg>
                     Jaipur, Rajasthan</p>

                    <span class="inline-block mt-3 bg-blue-100 text-pink-700 text-xs px-3 py-1 rounded-full">
                        Party Wear
                    </span>

                    <div class="mt-5 pt-4 border-t flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Starting from</p>
                            <p class="font-semibold">₹8,000</p>
                        </div>

                        <a href="{{ route('leads.step1') }}"
                           class="px-5 py-2 bg-maroon text-white rounded-full text-sm transition-all duration-300 hover:shadow-lg hover:scale-[1.03]">
                            Get Quote
                        </a>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <div class="relative h-[260px]">
                    <img src="/images/tailoring.jpg" class="w-full h-full object-cover">

                    <span class="absolute top-4 left-4 bg-gold text-black text-xs font-semibold px-3 py-1 rounded-full">
                        Featured
                    </span>

                    <button class="absolute top-4 right-4 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-heart"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg>
                    </button>
                </div>

                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold">Precision Tailors</h3>
                        <span class="flex items-center gap-1 text-sm bg-gray-100 px-2 py-1 rounded-full">
                            ⭐ 4.7 <span class="text-gray-500">(156)</span>
                        </span>
                    </div>

                    <p class="mt-2 text-sm text-gray-600"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg>
                     Surat, Gujarat</p>

                    <span class="inline-block mt-3 bg-purple-100 text-pink-700 text-xs px-3 py-1 rounded-full">
                        Custom Tailoring
                    </span>

                    <div class="mt-5 pt-4 border-t flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-500">Starting from</p>
                            <p class="font-semibold">₹3,500</p>
                        </div>

                        <a href="{{ route('leads.step1') }}"
                           class="px-5 py-2 bg-maroon text-white rounded-full text-sm transition-all duration-300 hover:shadow-lg hover:scale-[1.03]">
                            Get Quote
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
