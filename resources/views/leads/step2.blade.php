@extends('layouts.app')

@section('content')
<main class="pt-24 pb-20">
    <div class="container mx-auto px-4">
        <div class="max-w-2xl mx-auto">

            {{-- Header --}}
            <div class="text-center mb-10">
                <div class="inline-flex items-center gap-2 bg-rose-100 text-rose-600 rounded-full px-4 py-2 mb-4">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/>
                    </svg>
                    <span class="text-sm font-medium">Free Consultation</span>
                </div>

                <h1 class="text-3xl md:text-4xl font-bold mb-4">
                    Get Your <span class="text-rose-600">Perfect Match</span>
                </h1>

                <p class="text-gray-500">
                    Fill in your requirements and get connected with the best boutiques
                </p>
            </div>

            {{-- Steps --}}
            <div class="flex items-center justify-center gap-2 mb-10">
                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-yellow-400 text-white flex items-center justify-center">✔</div>
                    <div class="w-12 md:w-20 h-1 mx-2 bg-yellow-400 rounded"></div>
                </div>

                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-rose-600 text-white flex items-center justify-center font-semibold">2</div>
                    <div class="w-12 md:w-20 h-1 mx-2 bg-gray-100 rounded"></div>
                </div>

                <div class="flex items-center">
                    <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center">3</div>
                    <div class="w-12 md:w-20 h-1 mx-2 bg-gray-100 rounded"></div>
                </div>

                <div class="w-10 h-10 rounded-full bg-gray-100 text-gray-400 flex items-center justify-center">4</div>
            </div>

            {{-- Card --}}
            <div class="bg-white rounded-xl shadow-lg">
                <div class="p-6 md:p-8">

                    {{-- Title --}}
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-12 h-12 rounded-full bg-rose-100 flex items-center justify-center">✨</div>
                        <div>
                            <h2 class="text-xl font-semibold">What are you looking for?</h2>
                            <p class="text-sm text-gray-500">Select the type of outfit you need</p>
                        </div>
                    </div>

                    {{-- FORM --}}
                    <form method="POST" action="{{ route('leads.step2') }}">
                        @csrf
                        <input type="hidden" name="category" id="selectedCategory">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            @php
                                $items = [
                                    ['👰','Bridal Wear'],
                                    ['✨','Party Wear'],
                                    ['👗','Designer Suits'],
                                    ['🌸','Daily Wear'],
                                    ['✂️','Custom Tailoring'],
                                ];
                            @endphp

                            @foreach($items as $item)
                                <button type="button"
                                    onclick="selectCategory('{{ $item[1] }}', this)"
                                    class="category-btn p-4 rounded-xl border-2 flex items-center gap-4 hover:border-rose-500 transition">
                                    <span class="text-2xl">{{ $item[0] }}</span>
                                    <span class="font-medium">{{ $item[1] }}</span>
                                </button>
                            @endforeach
                        </div>

                        {{-- Footer --}}
                        <div class="flex items-center justify-between mt-8 pt-6 border-t">
                            <a href="{{ route('leads.step1') }}"
                               class="flex items-center gap-2 px-6 py-2 rounded-lg hover:bg-gray-100">
                                ← Back
                            </a>

                            <button type="submit" id="continueBtn" disabled
                                class="bg-gradient-to-r from-yellow-400 to-yellow-300 px-6 py-2 rounded-lg font-semibold opacity-50 cursor-not-allowed">
                                Continue →
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Trust --}}
            <div class="flex flex-wrap justify-center gap-6 mt-10 text-gray-500 text-sm">
                <span class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg> 100% Free</span>
                <span class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg> No Spam Calls</span>
                <span class="flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M3 12a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" /><path d="M9 12l2 2l4 -4" /></svg> Verified Boutiques</span>
            </div>

        </div>
    </div>
</main>
@include('components.footer')

<script>
function selectCategory(value, el) {
    document.getElementById('selectedCategory').value = value;

    document.querySelectorAll('.category-btn').forEach(btn => {
        btn.classList.remove('border-rose-600','bg-rose-50');
    });

    el.classList.add('border-rose-600','bg-rose-50');

    const btn = document.getElementById('continueBtn');
    btn.disabled = false;
    btn.classList.remove('opacity-50','cursor-not-allowed');
}
</script>
@endsection
