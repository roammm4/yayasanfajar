<?php

namespace App\Services;

use App\Models\ArticleModel;
use App\Models\ProgramModel;
use App\Models\SettingModel;
use App\Models\TestimonialModel;
use CodeIgniter\HTTP\IncomingRequest;
use Config\InlineEdit;
use Config\Services;

class InlineEditService
{
    public function definition(string $target): ?array
    {
        /** @var InlineEdit $config */
        $config = config(InlineEdit::class);
        if (! is_object($config) || ! isset($config->targets)) {
            $config = config('InlineEdit');
        }

        return is_object($config) ? ($config->targets[$target] ?? null) : null;
    }

    public function load(string $target, ?int $entityId = null): array
    {
        $def = $this->definition($target);
        if ($def === null) {
            throw new \InvalidArgumentException('Target tidak dikenal.');
        }

        $entity = $this->entityKey($def);

        if ($entity !== null && $entity !== 'article' && ($entityId === null || $entityId <= 0)) {
            throw new \InvalidArgumentException('ID konten wajib.');
        }

        if ($entity === 'article' && ($entityId === null || $entityId <= 0)) {
            return [
                'title' => 'Artikel Baru',
                'deletable' => false,
                'fields' => $this->emptyArticleFields($def),
            ];
        }

        $values = $this->readValues($target, $def, $entityId);
        $fields = [];

        foreach ($def['fields'] as $field) {
            $name = $field['name'];
            $value = $values[$name] ?? '';
            $preview = $value;

            if ($field['type'] === 'image' && $value !== '' && ! str_starts_with((string) $value, 'http')) {
                $preview = base_url((string) $value);
            }

            $fields[] = [
                'name' => $name,
                'label' => $field['label'],
                'type' => $field['type'],
                'value' => (string) $value,
                'preview' => (string) $preview,
                'options' => $field['options'] ?? null,
            ];
        }

        return [
            'title' => $def['title'],
            'deletable' => (bool) ($def['deletable'] ?? false),
            'fields' => $fields,
        ];
    }

    public function save(IncomingRequest $request, string $target, ?int $entityId = null): void
    {
        $def = $this->definition($target);
        if ($def === null) {
            throw new \InvalidArgumentException('Target tidak dikenal.');
        }

        $entity = $this->entityKey($def);

        if ($entity !== null && $entity !== 'article' && ($entityId === null || $entityId <= 0)) {
            throw new \InvalidArgumentException('ID konten wajib.');
        }

        $payload = [];

        foreach ($def['fields'] as $field) {
            $name = $field['name'];
            $type = $field['type'];

            if ($type === 'image') {
                $uploaded = (new UploadService())->upload(
                    $request->getFile($name),
                    $this->uploadFolder($target),
                    ['image/jpeg', 'image/png', 'image/webp'],
                    4096
                );
                if ($uploaded !== null) {
                    $payload[$name] = $uploaded;
                } elseif ($request->getPost($name . '_url') !== null) {
                    $url = trim((string) $request->getPost($name . '_url'));
                    if ($url !== '') {
                        $payload[$name] = $url;
                    }
                }
                continue;
            }

            if ($type === 'checkbox') {
                $payload[$name] = $request->getPost($name) ? 1 : 0;
                continue;
            }

            if ($request->getPost($name) !== null) {
                $payload[$name] = $request->getPost($name);
            }
        }

        if ($payload === []) {
            return;
        }

        if ($entity === 'article' && ($entityId === null || $entityId <= 0)) {
            $this->createArticle($payload);
            $this->clearCaches();

            return;
        }

        if ($entity !== null) {
            $this->saveEntity($entity, (int) $entityId, $payload, $target);
        } else {
            $this->saveSettings($payload);
        }

        $this->clearCaches();
    }

    public function delete(string $target, ?int $entityId = null): void
    {
        $def = $this->definition($target);
        $entity = $def !== null ? $this->entityKey($def) : null;
        if ($def === null || empty($def['deletable']) || $entity === null) {
            throw new \InvalidArgumentException('Konten ini tidak dapat dihapus.');
        }

        if ($entityId === null || $entityId <= 0) {
            throw new \InvalidArgumentException('ID konten wajib.');
        }

        match ($entity) {
            'program' => (new ProgramModel())->delete($entityId),
            'testimonial' => (new TestimonialModel())->delete($entityId),
            'article' => (new ArticleModel())->delete($entityId),
            default => throw new \InvalidArgumentException('Entitas tidak dikenal.'),
        };

        $this->clearCaches();
    }

    private function entityKey(array $def): ?string
    {
        $entity = $def['entity'] ?? null;

        return is_string($entity) && $entity !== '' ? $entity : null;
    }

    private function readValues(string $target, array $def, ?int $entityId): array
    {
        $entity = $this->entityKey($def);
        if ($entity !== null) {
            $row = match ($entity) {
                'program' => (new ProgramModel())->find($entityId),
                'testimonial' => (new TestimonialModel())->find($entityId),
                'article' => (new ArticleModel())->find($entityId),
                default => null,
            };

            if (! $row) {
                throw new \InvalidArgumentException('Data tidak ditemukan.');
            }

            return $row;
        }

        $settings = (new SettingModel())->first() ?? [];

        $values = [];
        foreach ($def['fields'] as $field) {
            $key = $field['setting'] ?? $field['name'];
            $values[$field['name']] = $settings[$key] ?? '';
        }

        return $values;
    }

    private function saveSettings(array $payload): void
    {
        $model = new SettingModel();
        $row = $model->first();
        $payload['updated_at'] = date('Y-m-d H:i:s');

        if ($row) {
            $model->update($row['id'], $payload);
        } else {
            $payload['created_at'] = date('Y-m-d H:i:s');
            $model->insert($payload);
        }
    }

    private function saveEntity(string $entity, int $entityId, array $payload, string $target): void
    {
        $payload['updated_at'] = date('Y-m-d H:i:s');

        if ($entity === 'article' && isset($payload['is_featured']) && (int) $payload['is_featured'] === 1) {
            (new ArticleModel())->set(['is_featured' => 0])->update();
        }

        if ($entity === 'article' && isset($payload['title'])) {
            $model = new ArticleModel();
            $item = $model->find($entityId);
            if ($item) {
                $payload['slug'] = (new SlugService())->uniqueSlug($model, (string) $payload['title'], 'slug', $entityId);
            }
            if (isset($payload['is_published']) && (int) $payload['is_published'] === 1) {
                $published = $item['published_at'] ?? null;
                $payload['published_at'] = $published ?: date('Y-m-d H:i:s');
            } elseif (isset($payload['is_published']) && (int) $payload['is_published'] === 0) {
                $payload['published_at'] = null;
            }
        }

        match ($entity) {
            'program' => (new ProgramModel())->update($entityId, $payload),
            'testimonial' => (new TestimonialModel())->update($entityId, $payload),
            'article' => (new ArticleModel())->update($entityId, $payload),
            default => throw new \InvalidArgumentException('Entitas tidak dikenal.'),
        };
    }

    private function uploadFolder(string $target): string
    {
        return match ($target) {
            'article' => 'articles',
            'program' => 'programs',
            'testimonial' => 'testimonials',
            default => 'settings',
        };
    }

    private function clearCaches(): void
    {
        Services::cache()->delete('home_payload_v3');
    }

    private function emptyArticleFields(array $def): array
    {
        $fields = [];
        foreach ($def['fields'] as $field) {
            $fields[] = [
                'name' => $field['name'],
                'label' => $field['label'],
                'type' => $field['type'],
                'value' => $field['name'] === 'is_published' ? '1' : ($field['name'] === 'author' ? 'Tim Redaksi Fajar' : ''),
                'preview' => '',
                'options' => $field['options'] ?? null,
            ];
        }

        return $fields;
    }

    private function createArticle(array $payload): void
    {
        if (empty($payload['title']) || empty($payload['content'])) {
            throw new \InvalidArgumentException('Judul dan konten artikel wajib diisi.');
        }

        $model = new ArticleModel();
        $slug = (new SlugService())->uniqueSlug($model, (string) $payload['title']);
        $isFeatured = ! empty($payload['is_featured']) ? 1 : 0;
        if ($isFeatured) {
            $model->set(['is_featured' => 0])->update();
        }
        $isPublished = (int) ($payload['is_published'] ?? 1);

        $model->insert([
            'title' => $payload['title'],
            'slug' => $slug,
            'excerpt' => $payload['excerpt'] ?? '',
            'content' => $payload['content'],
            'thumbnail' => $payload['thumbnail'] ?? null,
            'category' => $payload['category'] ?? '',
            'author' => $payload['author'] ?? 'Tim Redaksi Fajar',
            'is_featured' => $isFeatured,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? date('Y-m-d H:i:s') : null,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
