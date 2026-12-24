<?php

namespace App\Models;

use App\Enums\ProjectImageKind;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectImage extends Model
{
    protected $fillable = ['path', 'thumb_path', 'kind', 'is_cover', 'sort'];

    protected function casts(): array
    {
        return [
            'kind' => ProjectImageKind::class,
            'is_cover' => 'boolean',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
