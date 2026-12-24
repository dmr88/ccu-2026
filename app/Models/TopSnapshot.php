<?php

namespace App\Models;

use App\Enums\TopPeriod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Позиция кейса в топе недели или месяца на момент пересчёта (RATING-02).
 */
class TopSnapshot extends Model
{
    protected $fillable = ['period', 'project_id', 'position', 'score', 'calculated_at'];

    protected function casts(): array
    {
        return [
            'period' => TopPeriod::class,
            'score' => 'decimal:2',
            'calculated_at' => 'datetime',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
