<?php

namespace App\Traits;

use ReflectionMethod;
use Jenssegers\Mongodb\Relations\BelongsTo;
use Jenssegers\Mongodb\Relations\HasOne;
use Jenssegers\Mongodb\Relations\HasMany;
use Jenssegers\Mongodb\Relations\BelongsToMany;

trait HasRelationships
{
    public function getRelationships()
    {
        $relationships = [];
        $methods = get_class_methods($this);

        foreach ($methods as $method) {
            try {
                $reflection = new ReflectionMethod($this, $method);

                if ($reflection->class !== get_class($this) || !$reflection->isPublic()) {
                    continue;
                }

                $returnType = $reflection->invoke($this);

                if (
                    $returnType instanceof BelongsTo ||
                    $returnType instanceof HasOne ||
                    $returnType instanceof HasMany ||
                    $returnType instanceof BelongsToMany
                ) {

                    $relationships[] = [
                        'relation_name' => $method,
                        'related_model' => get_class($returnType->getRelated()),
                        'foreign_key' => $returnType->getForeignKeyName()
                    ];
                }
            } catch (\Throwable $e) {
                // Abaikan method yang bukan relationship
            }
        }

        return $relationships;
    }
}
