<?php

namespace App\Models;

use App\Models\Concerns\HasPublishable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Faq extends Model
{
    use HasPublishable;
    use SoftDeletes;

    protected $fillable = [
        'question',
        'answer',
        'category',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
