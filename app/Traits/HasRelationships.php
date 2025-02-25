<?php

namespace App\Traits;

use ReflectionMethod;
use Jenssegers\Mongodb\Relations\BelongsTo;
use Jenssegers\Mongodb\Relations\HasOne;
use Jenssegers\Mongodb\Relations\HasMany;
use Jenssegers\Mongodb\Relations\BelongsToMany;

trait HasRelationships
{
    private static $relationshipDepth = 0; // Global counter untuk hadkan depth

    public function getRelationships()
    {
        $relationships = [];
        $methods = get_class_methods($this);

        foreach ($methods as $method) {
            try {
                // Gunakan getRelationValue() terus
                $returnType = $this->getRelationValue($method);

                // Jika return type adalah null, skip method ni
                if ($returnType === null) {
                    continue;
                }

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

        return $relationships;
    }


    private function isRelationshipMethod($method)
    {
        try {
            $reflection = new \ReflectionMethod($this, $method);

            // Pastikan method berasal dari model dan bukan dari parent class
            if ($reflection->class !== get_class($this)) {
                return false;
            }

            // Invoke method untuk check return type
            $returnType = $reflection->invoke($this);

            return $returnType instanceof \Illuminate\Database\Eloquent\Relations\Relation ||
                $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsTo ||
                $returnType instanceof \Jenssegers\Mongodb\Relations\HasOne ||
                $returnType instanceof \Jenssegers\Mongodb\Relations\HasMany ||
                $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsToMany;
        } catch (\Throwable $e) {
            return false;
        }
    }


}
