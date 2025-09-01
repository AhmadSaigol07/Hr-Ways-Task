<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Translation extends Model
{
    use HasFactory;

    protected $fillable = [
        'group',
        'key',
        'text',
        'locale',
    ];

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(TranslationTag::class);
    }
    
    public function scopeByLocale($query, $locale)
    {
        return $query->where('locale', $locale);
    }
    
    public function scopeByGroup($query, $group)
    {
        return $query->where('group', $group);
    }
    
    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('key', 'like', "%{$search}%")
              ->orWhere('text', 'like', "%{$search}%");
        });
    }
    
    public function scopeWithTags($query, array $tags)
    {
        return $query->whereHas('tags', function($q) use ($tags) {
            $q->whereIn('name', $tags);
        });
    }
}