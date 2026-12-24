<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Роль, блокировка и реферер не заполняются массово: их меняют только сидер, админка и консольные команды.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'city_id',
        'phone',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_blocked' => 'boolean',
        ];
    }

    public function isCustomer(): bool
    {
        return $this->role === UserRole::Customer;
    }

    public function isDesigner(): bool
    {
        return $this->role === UserRole::Designer;
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function referrer(): BelongsTo
    {
        return $this->belongsTo(self::class, 'referred_by');
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(self::class, 'referred_by');
    }

    public function designerProfile(): HasOne
    {
        return $this->hasOne(DesignerProfile::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class, 'designer_id');
    }

    public function likedProjects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'likes')->withTimestamps();
    }

    public function favoriteProjects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'favorites')->withTimestamps();
    }

    public function collections(): HasMany
    {
        return $this->hasMany(Collection::class);
    }

    public function customerDeals(): HasMany
    {
        return $this->hasMany(Deal::class, 'customer_id');
    }

    public function designerDeals(): HasMany
    {
        return $this->hasMany(Deal::class, 'designer_id');
    }

    /**
     * Отзывы, полученные дизайнером.
     */
    public function receivedReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'designer_id');
    }

    /**
     * Отзывы, оставленные заказчиком.
     */
    public function writtenReviews(): HasMany
    {
        return $this->hasMany(Review::class, 'customer_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class, 'customer_id');
    }

    public function taskResponses(): HasMany
    {
        return $this->hasMany(TaskResponse::class, 'designer_id');
    }

    public function notificationSettings(): HasMany
    {
        return $this->hasMany(NotificationSetting::class);
    }

    public function posts(): HasMany
    {
        return $this->hasMany(Post::class, 'author_id');
    }
}
