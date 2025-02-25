<?php

namespace App\Traits;

use ReflectionMethod;
use Jenssegers\Mongodb\Relations\BelongsTo;
use Jenssegers\Mongodb\Relations\HasOne;
use Jenssegers\Mongodb\Relations\HasMany;
use Jenssegers\Mongodb\Relations\BelongsToMany;

trait HasRelationships
{
    private static $relationshipDepth = 0; // Tambah depth counter

    public function getRelationships()
    {
        if (self::$relationshipDepth > 2) {
            return []; // Stop recursion kalau lebih dari 2 depth
        }

        self::$relationshipDepth++; // Tambah depth sebelum masuk loop

        $relationships = [];
        $methods = get_class_methods($this);

        foreach ($methods as $method) {
            try {
                $reflection = new \ReflectionMethod($this, $method);

                if ($reflection->class !== get_class($this) || !$reflection->isPublic()) {
                    continue;
                }

                // Gunakan getRelationValue() untuk elak masalah invoke()
                $returnType = $this->getRelationValue($method);

                if (
                    $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsTo ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\HasOne ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\HasMany ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsToMany
                ) {

                    $relationships[] = [
                        'relation_name' => $method,
                        'related_model' => get_class($returnType->getRelated()),
                        'foreign_key' => $returnType->getForeignKeyName()
                    ];
                }
            } catch (\Throwable $e) {
                \Log::error("Error processing method: " . $method . " - " . $e->getMessage());
            }
        }

        self::$relationshipDepth--; // Kurangkan depth selepas keluar loop

        return $relationships;
    }

}
