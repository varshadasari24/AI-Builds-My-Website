<?php

namespace App\Http\Controllers;

use App\Models\Business;
use App\Models\BusinessFact;
use App\Models\Publication;
use App\Models\Source;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $businesses = $user->businesses()->with(['sources', 'facts', 'website.publication'])->latest()->get();

        $businessIds = $businesses->pluck('id');
        $totalBusinesses = $businesses->count();
        $totalSources = Source::whereIn('business_id', $businessIds)->count();
        $totalVerifiedFacts = BusinessFact::whereIn('business_id', $businessIds)->where('verification_status', 'verified')->count();
        $totalPublishedSites = Publication::whereHas('website', function ($q) use ($businessIds) {
            $q->whereIn('business_id', $businessIds);
        })->where('is_active', true)->count();

        return view('dashboard.index', compact(
            'businesses',
            'totalBusinesses',
            'totalSources',
            'totalVerifiedFacts',
            'totalPublishedSites'
        ));
    }
}
