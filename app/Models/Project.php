<?php

namespace App\Models;

use App\Models\Concerns\HasPublishable;
use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Project extends Model implements HasMedia
{
    use HasPublishable;
    use HasSlug;
    use InteractsWithMedia;
    use SoftDeletes;

    public const STATUSES = [
        'planning' => 'تخطيط',
        'in_progress' => 'قيد التنفيذ',
        'completed' => 'مكتمل',
        'on_hold' => 'متوقف مؤقتاً',
        'archived' => 'مؤرشف',
    ];

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'short_description',
        'description',
        'problem',
        'solution',
        'goals',
        'results',
        'client_name',
        'show_client_name',
        'start_date',
        'end_date',
        'duration',
        'status',
        'live_url',
        'demo_url',
        'github_url',
        'demo_username',
        'demo_password',
        'video_url',
        'is_featured',
        'is_published',
        'sort_order',
        'views_count',
        'seo_title',
        'seo_description',
        'seo_keywords',
        'og_image',
    ];

    protected $hidden = ['demo_username', 'demo_password'];

    protected function casts(): array
    {
        return [
            'goals' => 'array',
            'show_client_name' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
            'views_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProjectImage::class)->where('is_primary', true);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? (string) $this->status;
    }

    /** Best available public picture: primary image, first image, then media-library cover. */
    public function getCoverUrlAttribute(): ?string
    {
        $path = ($this->images->firstWhere('is_primary', true) ?? $this->images->first())?->path;

        return $path ? asset('storage/'.$path) : ($this->getFirstMediaUrl('cover') ?: null);
    }

    public function features(): HasMany
    {
        return $this->hasMany(ProjectFeature::class)->orderBy('sort_order');
    }

    public function links(): HasMany
    {
        return $this->hasMany(ProjectLink::class)->orderBy('sort_order');
    }

    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class)->withTimestamps();
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('gallery');
        $this->addMediaCollection('attachments');
        $this->addMediaCollection('og_image')->singleFile();
    }
}
