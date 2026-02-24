<?php

namespace App\Http\Controllers;

use App\Models\ForBoutiqueHero;
use App\Models\PartnerSection;
use App\Models\PartnerFeature;
use App\Models\PricingPlan;
use App\Models\ConversionBanner;

class ForBoutiqueController extends Controller
{
    public function index()
    {
        return view('for-boutiques', [
            'hero' => ForBoutiqueHero::first(),
            'partnerSection' => PartnerSection::first(),
            'partnerFeatures' => PartnerFeature::all(),
            'pricingPlans' => PricingPlan::orderByDesc('is_popular')->get(),
            'conversionBanner' => ConversionBanner::first(),
        ]);
    }
}
