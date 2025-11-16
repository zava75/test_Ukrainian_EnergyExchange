<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use RuntimeException;

trait HasVersioning
{
    public function createVersion(array $data): Model
    {
        if (! method_exists($this, 'versions')) {
            throw new RuntimeException(
                static::class.' must define versions() relation to use HasVersioning trait.'
            );
        }

        $lastVersion = (int) $this->versions()->max('version');
        $nextVersion = $lastVersion + 1;

        $payload = [];

        foreach ($this->versionableAttributes() as $field) {
            if (array_key_exists($field, $data)) {
                $payload[$field] = $data[$field];
            }
        }

        $payload['version'] = $nextVersion;

        return $this->versions()->create($payload);
    }

    protected function versionableAttributes(): array
    {
        return ['name', 'edrpou', 'address'];
    }
}
