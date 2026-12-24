<?php

namespace App\Models;

use App\Enums\DealStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DealStatusHistory extends Model
{
    protected $table = 'deal_status_history';

    protected $fillable = ['user_id', 'from_status', 'to_status', 'comment'];

    protected function casts(): array
    {
        return [
            'from_status' => DealStatus::class,
            'to_status' => DealStatus::class,
        ];
    }

    public function deal(): BelongsTo
    {
        return $this->belongsTo(Deal::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
