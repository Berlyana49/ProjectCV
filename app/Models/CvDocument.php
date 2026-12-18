<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CvDocument extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'template_key',
        'custom_headline',
        'custom_summary',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sections(): HasMany
    {
        return $this->hasMany(CvSection::class)->orderBy('sort_order');
    }

    public function exports(): HasMany
    {
        return $this->hasMany(CvExport::class);
    }
}
