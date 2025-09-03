<?php

declare(strict_types=1);

namespace App\Support\Traits;

use Illuminate\Support\Str;
use ReflectionClass;

trait HasParentModel
{
    public function getTable(): string
    {
        if ($this->table === null) {
            return str_replace('\\', '', Str::snake(Str::plural(class_basename($this->getParentClass()))));
        }

        return $this->table;
    }

    public function getForeignKey(): string
    {
        return Str::snake(class_basename($this->getParentClass())).'_'.$this->primaryKey;
    }

    protected function getParentClass(): string
    {
        /** @phpstan-ignore-next-line */
        return (string) (new ReflectionClass($this))->getParentClass()->getName();
    }

    public function getMorphClass(): string
    {
        return $this->getParentClass();
    }
}
