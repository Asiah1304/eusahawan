<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use ReflectionMethod;

abstract class BaseMongoModel extends Model
{
    public function getRelationships()
    {
        $relationships = [];
        $methods = get_class_methods($this);

        foreach ($methods as $method) {
            try {
                $reflection = new ReflectionMethod($this, $method);

                // Pastikan method milik model ini, bukan dari parent
                if ($reflection->class !== get_class($this) || !$reflection->isPublic()) {
                    continue;
                }

                // Invoke method untuk check return type
                $returnType = $reflection->invoke($this);

                if (
                    $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsTo ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\HasOne ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\HasMany ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsToMany
                ) {

                    $relationships[] = [
                        'relation_name' => $method,
                        'related_model' => get_class($returnType->getRelated()), // Ambil model berkaitan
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
