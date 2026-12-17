<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CvSection extends Model
{
    protected $fillable = [
        'cv_document_id',
        'portofolio_category_id',
        'tittle',
        'soft_order',
        'is_visible',
    ];

    public function casts(): array
    {
        return ['is_visible' => 'boolean'];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(CvDocument::class, 'cv_document_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CvSectionItem::class)->orderBy('soft_order');
    }
}
