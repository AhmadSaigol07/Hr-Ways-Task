<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Translation;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TranslationTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_list_translations()
    {
        Translation::factory()->count(10)->create();
        
        $response = $this->getJson('/api/translations');
        
        $response->assertStatus(200)
                 ->assertJsonCount(10, 'data');
    }

    public function test_can_create_translation()
    {
        $data = [
            'group' => 'web',
            'key' => 'welcome.message',
            'text' => 'Welcome to our application',
            'locale' => 'en',
            'tags' => ['web', 'ui']
        ];
        
        $response = $this->postJson('/api/translations', $data);
        
        $response->assertStatus(201)
                 ->assertJson($data);
    }

    public function test_can_search_translations()
    {
        Translation::factory()->create(['key' => 'welcome.message', 'text' => 'Welcome']);
        Translation::factory()->create(['key' => 'login.title', 'text' => 'Please login']);
        
        $response = $this->getJson('/api/translations/search/welcome');
        
        $response->assertStatus(200)
                 ->assertJsonCount(1);
    }

    public function test_export_endpoint_returns_json()
    {
        Translation::factory()->create([
            'group' => 'web',
            'key' => 'welcome.message',
            'text' => 'Welcome',
            'locale' => 'en'
        ]);
        
        $response = $this->getJson('/api/export/en');
        
        $response->assertStatus(200)
                 ->assertJson([
                     'web' => [
                         'welcome.message' => 'Welcome'
                     ]
                 ]);
    }
    
    public function test_performance_export_endpoint()
    {
        Translation::factory()->count(1000)->create(['locale' => 'en']);
        
        $start = microtime(true);
        $response = $this->getJson('/api/export/en');
        $end = microtime(true);
        
        $response->assertStatus(200);
        $this->assertLessThan(0.5, $end - $start); // Less than 500ms
    }
}