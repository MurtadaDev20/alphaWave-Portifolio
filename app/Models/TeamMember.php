<?php

namespace App\Models;

use App\Models\Concerns\HasPublishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TeamMember extends Model
{
    use HasPublishable;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'job_title',
        'photo',
        'bio',
        'skills',
        'social_links',
        'email',
        'sort_order',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'social_links' => 'array',
            'sort_order' => 'integer',
            'is_published' => 'boolean',
        ];
    }
}
