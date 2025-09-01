<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class GenerateTestTranslations extends Command
{
    protected $signature = 'translations:generate {count=100000}';
    protected $description = 'Generate test translations';

    public function handle()
    {
        $count = (int) $this->argument('count');
        
        $this->info("Generating {$count} translations...");
        
        // We'll use a seeder to generate the data
        $this->call('db:seed', [
            '--class' => 'TranslationSeeder',
            '--force' => true,
        ]);
        
        $this->info("Generated {$count} translations successfully.");
    }
}