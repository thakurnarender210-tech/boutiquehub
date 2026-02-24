<?php

namespace App\Http\Controllers;

use App\Models\Boutique;
use Illuminate\Http\Request;

class BoutiqueController extends Controller
{
    public function index(Request $request)
    {
        $boutiques = Boutique::with(['city', 'categories'])

            // 🔍 Search by name
            ->when($request->search, function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            })

            // 🏙 Filter by city (ID, not slug)
            ->when($request->city, function ($q) use ($request) {
                $q->where('city_id', $request->city);
            })

            // 🏷 Filter by category (ID)
            ->when($request->category, function ($q) use ($request) {
                $q->whereHas('categories', function ($q2) use ($request) {
                    $q2->where('categories.id', $request->category);
                });
            })

            // ❌ REMOVED is_active (THIS FIXES THE ERROR)
            ->paginate(12)
            ->withQueryString();

        return view('boutiques', compact('boutiques'));
    }
}
