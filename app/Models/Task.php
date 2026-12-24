<?php

namespace App\Models;

use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Задание на бирже (DEAL-08).
 */
class Task extends Model
{
    protected $fillable = ['title', 'description', 'budget', 'city_id'];

    protected function casts(): array
    {
        return [
            'status' => TaskStatus::class,
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(TaskResponse::class);
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
    }
}
