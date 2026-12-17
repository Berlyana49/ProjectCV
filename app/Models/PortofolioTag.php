<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Portfolio classification tag model.
 *
 * @note The `2026_12_16_062054_create_portofolio_tags_table` migration was removed
 *       in commit 6cd26e6, and `portofolio_item_tags` is not present in the current
 *       migrations. Restore those migrations before querying this model.
 */
class PortofolioTag extends Model
{
    use HasFactory;

    protected $table = 'portofolio_tags';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
    ];

    /**
     * Get portfolio items associated with this tag.
     */
    public function items(): BelongsToMany
    {
        return $this->belongsToMany(
            PortofolioItem::class,
            'portofolio_item_tags',
            'portofolio_tag_id',
            'portofolio_item_id',
        )->withTimestamps();
    }
}
