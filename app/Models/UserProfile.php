<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    use HasFactory;

    protected $table = 'user_profiles';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'full_name',
        'title_prefix',
        'title_suffix',
        'photo_path',
        'profession',
        'email',
        'phone',
        'address',
        'biography',
        'linkedin_url',
        'website_url',
    ];

    /**
     * Get the owner of this personal profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Format full display name with optional academic/professional prefix and suffix
     * (e.g. "Ir. Asep Surahmat, M.Kom.").
     */
    protected function formattedName(): Attribute
    {
        return Attribute::get(function (): string {
            $base = trim(implode(' ', array_filter([
                $this->title_prefix,
                $this->full_name,
            ], fn (?string $part): bool => filled($part))));

            if (filled($this->title_suffix)) {
                return $base !== '' ? "{$base}, {$this->title_suffix}" : $this->title_suffix;
            }

            return $base;
        });
    }

    /**
     * Return initials from the user's full name for avatar fallback display.
     */
    protected function initials(): Attribute
    {
        return Attribute::get(function (): string {
            $words = preg_split('/\s+/u', trim((string) $this->full_name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

            if ($words === []) {
                return 'CV';
            }

            $initials = mb_strtoupper(mb_substr($words[0], 0, 1));

            if (count($words) > 1) {
                $initials .= mb_strtoupper(mb_substr($words[count($words) - 1], 0, 1));
            }

            return $initials;
        });
    }
}
