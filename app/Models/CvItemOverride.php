<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CvItemOverride extends Model
{
    protected $fillable = [
        'cv_section_item_id',
        'custom_title',
        'custom_description',
    ];

    public function sectionItem(): BelongsTo
    {
        return $this->belongsTo(CvSectionItem::class, 'cv_section_item_id');
    }
}
