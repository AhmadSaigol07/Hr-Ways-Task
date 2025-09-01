<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Translation;
use App\Models\TranslationTag;

class TranslationSeeder extends Seeder
{
    public function run()
    {
        $tags = ['web', 'mobile', 'desktop', 'ui', 'auth', 'notification'];
        
        foreach ($tags as $tag) {
            TranslationTag::create(['name' => $tag]);
        }
        
        Translation::factory()->count(100000)->create()->each(function($translation) use ($tags) {
            $randomTags = array_rand($tags, rand(1, 3));
            if (!is_array($randomTags)) {
                $randomTags = [$randomTags];
            }
            
            $tagIds = [];
            foreach ($randomTags as $index) {
                $tagIds[] = $index + 1; // +1 because array_rand returns indexes starting from 0
            }
            
            $translation->tags()->attach($tagIds);
        });
    }
}