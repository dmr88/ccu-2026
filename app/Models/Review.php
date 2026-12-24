<?php

namespace App\Models;

use App\Enums\ModerationStatus;
use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    protected $fillable = ['deal_id', 'customer_id', 'designer_id', 'rating', 'text', 'designer_reply'];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'status' => ModerationStatus::class,
        ];
    }

    public function scopeApproved(Builder $query): void
    {
        $query->where('status', ModerationStatus::Approved);
    }

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function designer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'designer_id');
    }

    public function complaints(): MorphMany
    {
        return $this->morphMany(Complaint::class, 'target');
    }
}
