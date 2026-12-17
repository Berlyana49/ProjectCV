<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PortofolioCategory extends Model
{
    use HasFactory;

    protected $table = 'portofolio_categories';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'sort_order',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'sort_order' => 0,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    /**
     * Get all portfolio items belonging to this category.
     */
    public function items(): HasMany
    {
        return $this->hasMany(PortofolioItem::class, 'portofolio_category_id');
    }

    /**
     * Get CV sections linked to this portfolio category.
     */
    public function cvSections(): HasMany
    {
        return $this->hasMany(CvSection::class, 'portofolio_category_id');
    }

    /**
     * Order categories by configured display order then name.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}
