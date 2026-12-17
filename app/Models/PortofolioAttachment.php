<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortofolioAttachment extends Model
{
    use HasFactory;

    protected $table = 'portofolio_attachments';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'portofolio_item_id',
        'title',
        'file_name',
        'file_path',
        'mime_type',
        'file_size',
        'is_public',
    ];

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'is_public' => false,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'is_public' => 'boolean',
        ];
    }

    /**
     * Get the owner of this attachment.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the parent portfolio item for this attachment.
     */
    public function portofolioItem(): BelongsTo
    {
        return $this->belongsTo(PortofolioItem::class, 'portofolio_item_id');
    }

    /**
     * Human-readable file size (e.g. "2.4 MB" or "320 KB").
     *
     * @return Attribute<string, never>
     */
    protected function formattedSize(): Attribute
    {
        return Attribute::get(function (): string {
            $bytes = (int) $this->file_size;

            if ($bytes >= 1048576) {
                return number_format($bytes / 1048576, 1).' MB';
            }

            if ($bytes >= 1024) {
                return (int) ceil($bytes / 1024).' KB';
            }

            return $bytes.' B';
        });
    }
}
