<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SouvenirCatalog extends Model
{
    use HasFactory;

    protected $fillable = [
        'souvenir_category_id',
        'title',
        'main_photo_url',
        'moq',
        'description',
        'specification',
    ];

    public function souvenirCategory(): BelongsTo
    {
        return $this->belongsTo(SouvenirCategory::class);
    }
}
