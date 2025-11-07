<?php

namespace App\Http\Controllers;

use App\Models\KycSentence;
use Illuminate\Http\Request;

class KycSentenceController extends Controller
{
    /**
     * Get all active KYC sentences ordered by sort_order
     * Returns localized sentences based on the locale from the request
     */
    public function index(Request $request)
    {
        $locale = $request->header('Accept-Language') ?? $request->get('locale') ?? app()->getLocale();
        
        $sentences = KycSentence::active()
            ->ordered()
            ->with(['translations' => function ($query) use ($locale) {
                $query->whereHas('language', function ($q) use ($locale) {
                    $q->where('key', $locale)->where('active', true);
                });
            }])
            ->get()
            ->map(function ($sentence) use ($locale) {
                return [
                    'id' => $sentence->id,
                    'sentence' => $sentence->getLocalizedSentence($locale),
                ];
            });
        
        return response()->json($sentences);
    }
}
