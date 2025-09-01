<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class ExportController extends Controller
{
    public function export(string $locale): JsonResponse
    {
        $cacheKey = "translations.{$locale}";
        
        $translations = Cache::remember($cacheKey, 300, function() use ($locale) {
            return Translation::byLocale($locale)
                ->get()
                ->groupBy('group')
                ->map(function($group) {
                    return $group->pluck('text', 'key');
                });
        });
        
        return response()->json($translations);
    }

    public function exportByGroup(string $locale, string $group): JsonResponse
    {
        $cacheKey = "translations.{$locale}.{$group}";
        
        $translations = Cache::remember($cacheKey, 300, function() use ($locale, $group) {
            return Translation::byLocale($locale)
                ->byGroup($group)
                ->get()
                ->pluck('text', 'key');
        });
        
        return response()->json($translations);
    }
}