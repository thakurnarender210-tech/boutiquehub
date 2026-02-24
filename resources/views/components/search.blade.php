<section class="bg-white border-b border-gray-100">
  <div class="max-w-[1310px] mx-auto px-4 py-14">

    <!-- Heading -->
    <h1 class="font-display text-3xl md:text-4xl font-bold text-black mb-2">
      Browse <span class="text-maroon">Boutiques</span>
    </h1>

    <p class="text-gray-600 mb-8">
      Discover the finest boutiques in your city
    </p>

    <!-- Search & Filters Box -->
    <div class="bg-white rounded-2xl border border-gray-200 p-6">
      <div class="flex flex-col lg:flex-row gap-4 items-center">

        <!-- Search Input -->
        <div class="relative flex-1 w-full">
          <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-search"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0" /><path d="M21 21l-6 -6" /></svg>
          </span>
          <input
            type="text"
            placeholder="Search boutiques..."
            class="w-full h-12 pl-12 pr-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-maroon/30"
          >
        </div>

        <!-- City Filter -->
        <select
          class="h-12 w-full lg:w-[180px] rounded-xl border border-gray-300 px-4 focus:outline-none focus:ring-2 focus:ring-maroon/30">
          <option>All Cities</option>
          <option>Ludhiana</option>
          <option>Jaipur</option>
          <option>Delhi</option>
          <option>Surat</option>
        </select>

        <!-- Category Filter -->
        <select
          class="h-12 w-full lg:w-[200px] rounded-xl border border-gray-300 px-4 focus:outline-none focus:ring-2 focus:ring-maroon/30">
          <option>All Categories</option>
          <option>Bridal Wear</option>
          <option>Party Wear</option>
          <option>Designer Suits</option>
          <option>Custom Tailoring</option>
        </select>

      </div>
    </div>

  </div>
</section>
