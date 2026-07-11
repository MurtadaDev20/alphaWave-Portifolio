<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'reference_number',
        'full_name',
        'company_name',
        'phone',
        'whatsapp',
        'email',
        'project_type',
        'project_status_type',
        'idea_description',
        'required_features',
        'user_types',
        'expected_users',
        'has_design',
        'has_domain',
        'has_hosting',
        'server_type',
        'budget',
        'timeline',
        'preferred_contact',
        'attachment_path',
        'status',
        'is_important',
        'assigned_to',
        'privacy_accepted',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'has_design' => 'boolean',
            'has_domain' => 'boolean',
            'has_hosting' => 'boolean',
            'is_important' => 'boolean',
            'privacy_accepted' => 'boolean',
        ];
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(ProjectRequestNote::class);
    }
}
