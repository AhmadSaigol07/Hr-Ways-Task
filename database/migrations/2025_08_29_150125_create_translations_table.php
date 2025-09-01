<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('translations', function (Blueprint $table) {
            $table->id();
            $table->string('group')->index();
            $table->string('key')->index();
            $table->text('text');
            $table->char('locale', 5)->index();
            $table->timestamps();

            $table->unique(['group', 'key', 'locale'], 'translations_group_key_locale_unique'); // 👈 custom name
        });

        Schema::create('translation_tags', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('translation_translation_tag', function (Blueprint $table) {
            $table->id();
            $table->foreignId('translation_id')->constrained('translations')->onDelete('cascade');
            $table->foreignId('translation_tag_id')->constrained('translation_tags')->onDelete('cascade');
            $table->timestamps();

            $table->unique(
                ['translation_id', 'translation_tag_id'],
                'ttt_translation_tag_unique' // 👈 short custom name
            );
        });
    }

    public function down()
    {
        Schema::dropIfExists('translation_translation_tag');
        Schema::dropIfExists('translation_tags');
        Schema::dropIfExists('translations');
    }
};