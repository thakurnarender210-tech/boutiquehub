<section class="py-16">
    <div class="container mx-auto px-4">
        <div class="grid md:grid-cols-2 gap-12">

            {{-- LEFT: FORM --}}
            <div>
    <h2 class="font-display text-2xl md:text-3xl font-bold mb-6">
        Send Us a Message
    </h2>

    {{-- Success Message --}}
    @if (session('success'))
        <div class="mb-6 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="mb-6 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('contact') }}">
    @csrf

        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Your Name</label>
                <input
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full h-12 px-4 rounded-lg border border-maroon focus:outline-none focus:ring-2 focus:ring-maroon/30"
                    placeholder="Enter your name">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Phone Number</label>
                <input
                    name="phone"
                    value="{{ old('phone') }}"
                    required
                    class="w-full h-12 px-4 rounded-lg border border-maroon focus:outline-none focus:ring-2 focus:ring-maroon/30"
                    placeholder="+91 XXXXX XXXXX">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email Address</label>
            <input
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                class="w-full h-12 px-4 rounded-lg border border-maroon focus:outline-none focus:ring-2 focus:ring-maroon/30"
                placeholder="you@example.com">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Subject</label>
            <input
                name="subject"
                value="{{ old('subject') }}"
                required
                class="w-full h-12 px-4 rounded-lg border border-maroon focus:outline-none focus:ring-2 focus:ring-maroon/30"
                placeholder="How can we help?">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Message</label>
            <textarea
                name="message"
                rows="5"
                required
                class="w-full px-4 py-3 rounded-lg border border-maroon focus:outline-none focus:ring-2 focus:ring-maroon/30"
                placeholder="Tell us more about your inquiry...">{{ old('message') }}</textarea>
        </div>

        <button
            type="submit"
            class="w-full h-14 rounded-xl
                   bg-[#f5a623] text-black font-semibold
                   shadow-md
                   transition-all duration-300 ease-in-out
                   hover:bg-[#e09b1f] hover:shadow-xl hover:scale-[1.02]">
            Send Message
        </button>
    </form>
</div>


            {{-- RIGHT: WHATSAPP + MAP --}}
            <div class="space-y-8">

                {{-- WhatsApp Card --}}
                <div class="rounded-xl bg-green-500 text-white p-8 text-center shadow-lg">

    <!-- Centered Icon -->
    <div class="flex justify-center mb-4">
        <svg xmlns="http://www.w3.org/2000/svg"
             width="48" height="48"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2"
             stroke-linecap="round"
             stroke-linejoin="round"
             class="text-white">
            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
            <path d="M3 20l1.3 -3.9c-2.324 -3.437 -1.426 -7.872 
                     2.1 -10.374c3.526 -2.501 8.59 -2.296 
                     11.845 .48c3.255 2.777 3.695 7.266 
                     1.029 10.501c-2.666 3.235 -7.615 
                     4.215 -11.574 2.293l-4.7 1"></path>
        </svg>
    </div>

    <!-- Heading -->
    <h3 class="text-2xl font-bold mb-2">
        Chat on WhatsApp
    </h3>

    <!-- Sub text -->
    <p class="mb-6 text-white/90">
        Get instant support from our team.
    </p>

    <!-- Button -->
    <a href="https://wa.me/919876543210" target="_blank"
    class="inline-flex items-center justify-center
            h-12 px-8 bg-white text-green-600
            rounded-xl font-semibold
            transition-colors duration-300
            hover:text-white">
        Start WhatsApp Chat
    </a>


</div>


                {{-- Map --}}
                <div class="rounded-xl overflow-hidden shadow-lg h-[300px]">
                    <iframe
                        src="https://www.google.com/maps?q=Ludhiana,Punjab&output=embed"
                        width="100%" height="100%" loading="lazy"></iframe>
                </div>

            </div>
        </div>
    </div>
</section>
