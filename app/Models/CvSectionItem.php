<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CvSectionItem extends Model
{
    protected $fillable = [
        'cv_section_id',
        'portofolio_item_id',
        'sort_order',
    ];

    public function section(): BelongsTo
    {
        return $this->belongsTo(CvSection::class, 'cv_section_id');
    }

    public function portofolioItem(): BelongsTo
    {
        return $this->belongsTo(PortofolioItem::class, 'portofolio_item_id');
    }

    public function override(): HasOne
    {
        return $this->hasOne(CvItemOverride::class, 'cv_section_item_id');
    }
}
