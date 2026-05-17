<?php

namespace App\Services;

use CodeIgniter\Model;

class SlugService
{
    public function uniqueSlug(Model $model, string $source, string $slugField = 'slug', ?int $ignoreId = null): string
    {
        $slug = url_title($source, '-', true);
        $slug = $slug !== '' ? $slug : 'item';
        $base = $slug;
        $i = 1;

        while ($this->exists($model, $slug, $slugField, $ignoreId)) {
            $slug = $base . '-' . $i;
            $i++;
        }

        return $slug;
    }

    private function exists(Model $model, string $slug, string $slugField, ?int $ignoreId): bool
    {
        $builder = $model->where($slugField, $slug);
        if ($ignoreId !== null) {
            $builder->where('id !=', $ignoreId);
        }
        return $builder->first() !== null;
    }
}
