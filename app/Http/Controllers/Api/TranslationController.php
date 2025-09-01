<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Translation;
use App\Models\TranslationTag;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TranslationController extends Controller
{
    public function getToken(Request $request): JsonResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        // In a real application, you would validate credentials
        $token = Str::random(60);
        
        // Store token in database (simplified)
        DB::table('api_tokens')->insert([
            'token' => hash('sha256', $token),
            'created_at' => now(),
        ]);
        
        return response()->json(['token' => $token]);
    }

    public function index(Request $request): JsonResponse
    {
        $query = Translation::query();
        
        if ($request->has('locale')) {
            $query->byLocale($request->locale);
        }
        
        if ($request->has('group')) {
            $query->byGroup($request->group);
        }
        
        if ($request->has('tags')) {
            $query->withTags(explode(',', $request->tags));
        }
        
        $translations = $query->paginate(100);
        
        return response()->json($translations);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'group' => 'required|string|max:255',
            'key' => 'required|string|max:255',
            'text' => 'required|string',
            'locale' => 'required|string|size:2',
            'tags' => 'sometimes|array',
            'tags.*' => 'string|max:255',
        ]);
        
        // Check if translation already exists
        $translation = Translation::where('group', $validated['group'])
            ->where('key', $validated['key'])
            ->where('locale', $validated['locale'])
            ->first();
            
        if ($translation) {
            return response()->json([
                'message' => 'Translation already exists'
            ], 422);
        }
        
        $translation = Translation::create($validated);
        
        // Add tags if provided
        if (!empty($validated['tags'])) {
            $tagIds = [];
            foreach ($validated['tags'] as $tagName) {
                $tag = TranslationTag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
            $translation->tags()->sync($tagIds);
        }
        
        return response()->json($translation, 201);
    }

    public function show(Translation $translation): JsonResponse
    {
        return response()->json($translation->load('tags'));
    }

    public function update(Request $request, Translation $translation): JsonResponse
    {
        $validated = $request->validate([
            'text' => 'sometimes|string',
            'tags' => 'sometimes|array',
            'tags.*' => 'string|max:255',
        ]);
        
        if (isset($validated['text'])) {
            $translation->update(['text' => $validated['text']]);
        }
        
        if (isset($validated['tags'])) {
            $tagIds = [];
            foreach ($validated['tags'] as $tagName) {
                $tag = TranslationTag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
            $translation->tags()->sync($tagIds);
        }
        
        return response()->json($translation->load('tags'));
    }

    public function destroy(Translation $translation): JsonResponse
    {
        $translation->delete();
        
        return response()->json(null, 204);
    }

    public function search(string $search): JsonResponse
    {
        $translations = Translation::search($search)
            ->with('tags')
            ->limit(50)
            ->get();
            
        return response()->json($translations);
    }
}