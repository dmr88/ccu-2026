<?php

namespace App\Models;

use App\Enums\DealStatus;
use Database\Factories\DealFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Deal extends Model
{
    /** @use HasFactory<DealFactory> */
    use HasFactory;

    /**
     * Статус меняется только через переходы из раздела 6 ТЗ, поэтому его нет в $fillable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'customer_id',
        'designer_id',
        'project_id',
        'task_id',
        'brief',
    ];

    protected function casts(): array
    {
        return [
            'status' => DealStatus::class,
            'brief' => 'array',
            'first_response_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function isParticipant(User $user): bool
    {
        return $user->id === $this->customer_id || $user->id === $this->designer_id;
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function designer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'designer_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class)->withTrashed();
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(DealStatusHistory::class)->oldest();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class)->oldest();
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }
}
