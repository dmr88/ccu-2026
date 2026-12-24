<?php

namespace App\Providers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Project;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Короткие имена в полиморфных связях (жалобы, комментарии, уведомления)
        // вместо имён классов: БД не зависит от переименования моделей.
        Relation::enforceMorphMap([
            'user' => User::class,
            'project' => Project::class,
            'review' => Review::class,
            'post' => Post::class,
            'comment' => Comment::class,
        ]);
    }
}
