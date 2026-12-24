<?php

namespace App\Models;

use Database\Factories\DesignerProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DesignerProfile extends Model
{
    /** @use HasFactory<DesignerProfileFactory> */
    use HasFactory;

    /**
     * Верификация, PRO, рейтинг и медиана ответа меняются только админкой и сервисами.
     *
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'bio',
        'experience_years',
        'services',
        'instagram',
        'pinned_project_id',
    ];

    protected function casts(): array
    {
        return [
            'services' => 'array',
            'is_verified' => 'boolean',
            'pro_until' => 'datetime',
            'rating' => 'decimal:2',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function isPro(): bool
    {
        return $this->pro_until !== null && $this->pro_until->isFuture();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pinnedProject(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'pinned_project_id');
    }
}
