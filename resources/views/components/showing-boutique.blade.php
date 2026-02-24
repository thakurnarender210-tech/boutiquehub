<section class="bg-white">
  <div class="max-w-[1310px] mx-auto px-4 pb-20">

    <!-- Result Count -->
    <p class="text-sm text-gray-500 mb-6">
      Showing 6 boutiques
    </p>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

      <!-- CARD -->
      <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">

        <!-- Image -->
        <div class="relative h-[260px] overflow-hidden">
          <img
            src="/images/bridal.jpg"
            class="w-full h-full object-cover">

          <!-- Featured -->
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

          <!-- Title + Rating -->
          <div class="flex justify-between items-start mb-1">
            <h3 class="font-display text-lg font-semibold text-black">
              Meera's Bridal Studio
            </h3>
            <span class="flex items-center gap-1 bg-gray-100 text-sm px-2 py-1 rounded-full">
              ⭐ 4.9
            </span>
          </div>

          <!-- Location -->
          <p class="text-sm text-gray-500 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg> 
            Ludhiana, Punjab
          </p>

          <!-- Category -->
          <span class="inline-block bg-pink-100 text-pink-700 text-xs font-medium px-3 py-1 rounded-full mb-4">
            Bridal Wear
          </span>

          <hr class="mb-4">

          <!-- Price + Button -->
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500">Starting from</p>
              <p class="font-semibold text-black">₹25,000</p>
            </div>

            <a href="{{ route('leads.step1') }}"
               class="px-5 py-2 bg-maroon text-white rounded-lg text-sm font-medium">
              Get Quote
            </a>
          </div>

        </div>
      </div>

      <!-- DUPLICATE CARD (Change content/images) -->
      <!-- Royal Designer House -->
      <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
        <div class="relative h-[260px] overflow-hidden">
          <img src="/images/party.jpg" class="w-full h-full object-cover">
          <button class="absolute top-4 right-4 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-heart"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg></button>
        </div>

        <div class="p-6">
          <div class="flex justify-between items-start mb-1">
            <h3 class="font-display text-lg font-semibold text-black">
              Royal Designer House
            </h3>
            <span class="flex items-center gap-1 bg-gray-100 text-sm px-2 py-1 rounded-full">
              ⭐ 4.8
            </span>
          </div>

          <p class="text-sm text-gray-500 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg> 
            Jaipur, Rajasthan
          </p>

          <span class="inline-block bg-pink-100 text-pink-700 text-xs font-medium px-3 py-1 rounded-full mb-4">
            Party Wear
          </span>

          <hr class="mb-4">

          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500">Starting from</p>
              <p class="font-semibold text-black">₹8,000</p>
            </div>

            <a href="{{ route('leads.step1') }}" class="px-5 py-2 bg-maroon text-white rounded-lg text-sm font-medium">
              Get Quote
            </a>
          </div>
        </div>
      </div>

      <!-- Precision Tailors -->
      <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
        <div class="relative h-[260px] overflow-hidden">
          <img src="/images/tailoring.jpg" class="w-full h-full object-cover">
          <span class="absolute top-4 left-4 bg-gold text-black text-xs font-semibold px-3 py-1 rounded-full">Featured</span>
          <button class="absolute top-4 right-4 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-heart"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg></button>
        </div>

        <div class="p-6">
          <div class="flex justify-between items-start mb-1">
            <h3 class="font-display text-lg font-semibold text-black">
              Precision Tailors
            </h3>
            <span class="flex items-center gap-1 bg-gray-100 text-sm px-2 py-1 rounded-full">
              ⭐ 4.7
            </span>
          </div>

          <p class="text-sm text-gray-500 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg> 
            Surat, Gujarat
          </p>

          <span class="inline-block bg-pink-100 text-pink-700 text-xs font-medium px-3 py-1 rounded-full mb-4">
            Custom Tailoring
          </span>

          <hr class="mb-4">

          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500">Starting from</p>
              <p class="font-semibold text-black">₹3,500</p>
            </div>

            <a href="{{ route('leads.step1') }}" class="px-5 py-2 bg-maroon text-white rounded-lg text-sm font-medium">
              Get Quote
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
    <div class="max-w-[1310px] mx-auto px-4 pb-20">

    <!-- Result Count -->
    <p class="text-sm text-gray-500 mb-6">
      Showing <span class="font-medium text-black">6</span> boutiques
    </p>

    <!-- Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

      <!-- CARD -->
      <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">

        <!-- Image -->
        <div class="relative h-[260px] overflow-hidden">
          <img
            src="/images/bridal.jpg"
            class="w-full h-full object-cover">

          <!-- Featured -->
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

          <!-- Title + Rating -->
          <div class="flex justify-between items-start mb-1">
            <h3 class="font-display text-lg font-semibold text-black">
              Meera's Bridal Studio
            </h3>
            <span class="flex items-center gap-1 bg-gray-100 text-sm px-2 py-1 rounded-full">
              ⭐ 4.9
            </span>
          </div>

          <!-- Location -->
          <p class="text-sm text-gray-500 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg>
             Ludhiana, Punjab
          </p>

          <!-- Category -->
          <span class="inline-block bg-pink-100 text-pink-700 text-xs font-medium px-3 py-1 rounded-full mb-4">
            Bridal Wear
          </span>

          <hr class="mb-4">

          <!-- Price + Button -->
          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500">Starting from</p>
              <p class="font-semibold text-black">₹25,000</p>
            </div>

            <a href="{{ route('leads.step1') }}"
               class="px-5 py-2 bg-maroon text-white rounded-lg text-sm font-medium">
              Get Quote
            </a>
          </div>

        </div>
      </div>

      <!-- DUPLICATE CARD (Change content/images) -->
      <!-- Royal Designer House -->
      <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
        <div class="relative h-[260px] overflow-hidden">
          <img src="/images/party.jpg" class="w-full h-full object-cover">
          <button class="absolute top-4 right-4 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-heart"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg></button>
        </div>

        <div class="p-6">
          <div class="flex justify-between items-start mb-1">
            <h3 class="font-display text-lg font-semibold text-black">
              Royal Designer House
            </h3>
            <span class="flex items-center gap-1 bg-gray-100 text-sm px-2 py-1 rounded-full">
              ⭐ 4.8
            </span>
          </div>

          <p class="text-sm text-gray-500 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg> 
            Jaipur, Rajasthan
          </p>

          <span class="inline-block bg-pink-100 text-pink-700 text-xs font-medium px-3 py-1 rounded-full mb-4">
            Party Wear
          </span>

          <hr class="mb-4">

          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500">Starting from</p>
              <p class="font-semibold text-black">₹8,000</p>
            </div>

            <a href="{{ route('leads.step1') }}" class="px-5 py-2 bg-maroon text-white rounded-lg text-sm font-medium">
              Get Quote
            </a>
          </div>
        </div>
      </div>

      <!-- Precision Tailors -->
      <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden shadow-sm hover:shadow-md transition">
        <div class="relative h-[260px] overflow-hidden">
          <img src="/images/tailoring.jpg" class="w-full h-full object-cover">
          <span class="absolute top-4 left-4 bg-gold text-black text-xs font-semibold px-3 py-1 rounded-full">Featured</span>
          <button class="absolute top-4 right-4 w-9 h-9 bg-white rounded-full flex items-center justify-center shadow"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-heart"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572" /></svg></button>
        </div>

        <div class="p-6">
          <div class="flex justify-between items-start mb-1">
            <h3 class="font-display text-lg font-semibold text-black">
              Precision Tailors
            </h3>
            <span class="flex items-center gap-1 bg-gray-100 text-sm px-2 py-1 rounded-full">
              ⭐ 4.7
            </span>
          </div>

          <p class="text-sm text-gray-500 mb-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-map-pin"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 11a3 3 0 1 0 6 0a3 3 0 0 0 -6 0" /><path d="M17.657 16.657l-4.243 4.243a2 2 0 0 1 -2.827 0l-4.244 -4.243a8 8 0 1 1 11.314 0z" /></svg>
             Surat, Gujarat
          </p>

          <span class="inline-block bg-pink-100 text-pink-700 text-xs font-medium px-3 py-1 rounded-full mb-4">
            Custom Tailoring
          </span>

          <hr class="mb-4">

          <div class="flex items-center justify-between">
            <div>
              <p class="text-xs text-gray-500">Starting from</p>
              <p class="font-semibold text-black">₹3,500</p>
            </div>

            <a href="{{ route('leads.step1') }}" class="px-5 py-2 bg-maroon text-white rounded-lg text-sm font-medium">
              Get Quote
            </a>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

