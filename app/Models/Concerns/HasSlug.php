<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model): void {
            $slugField = $model->getSlugField();
            $sourceField = $model->getSlugSourceField();

            if (! empty($model->{$slugField})) {
                $model->{$slugField} = $model->normalizeSlug($model->{$slugField});

                return;
            }

            $source = (string) ($model->{$sourceField} ?? class_basename($model));
            $model->{$slugField} = $model->generateSlug($source);
        });
    }

    public function getRouteKeyName(): string
    {
        return $this->getSlugField();
    }

    protected function getSlugField(): string
    {
        return property_exists($this, 'slugField') ? $this->slugField : 'slug';
    }

    protected function getSlugSourceField(): string
    {
        return property_exists($this, 'slugSourceField') ? $this->slugSourceField : 'name';
    }

    protected function generateSlug(string $source): string
    {
        $slug = Str::slug($source);

        return $slug !== '' ? $slug : 'item-'.time();
    }

    protected function normalizeSlug(string $slug): string
    {
        $normalized = Str::slug($slug);

        return $normalized !== '' ? $normalized : $slug;
    }
}
