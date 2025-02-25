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

        // Debug: Print semua methods yang dikesan dalam model
        \Log::info("Detected methods in " . get_class($this), $methods);

        foreach ($methods as $method) {
            try {
                $reflection = new \ReflectionMethod($this, $method);

                // Pastikan method adalah milik model ini sahaja
                if ($reflection->class !== get_class($this) || !$reflection->isPublic()) {
                    continue;
                }

                // Debug: Tengok method mana yang cuba diproses
                \Log::info("Checking method: " . $method);

                $returnType = $reflection->invoke($this);

                if (
                    $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsTo ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\HasOne ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\HasMany ||
                    $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsToMany
                ) {

                    \Log::info("Detected relationship: " . $method);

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

}
