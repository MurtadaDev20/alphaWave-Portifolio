<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactMessage extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'phone',
        'email',
        'subject',
        'inquiry_type',
        'message',
        'attachment_path',
        'is_read',
        'is_archived',
        'replied_at',
        'privacy_accepted',
        'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'is_archived' => 'boolean',
            'replied_at' => 'datetime',
            'privacy_accepted' => 'boolean',
        ];
    }
}
