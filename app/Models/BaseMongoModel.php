<?php

namespace App\Models;

use Jenssegers\Mongodb\Eloquent\Model;
use ReflectionMethod;

class BaseMongoModel extends Model
{
    /**
     * Automatik detect semua relationships dalam model.
     */
    public function getRelationships()
    {
        $relationships = [];
        $methods = get_class_methods($this);

        foreach ($methods as $method) {
            $reflection = new ReflectionMethod($this, $method);

            // Pastikan method ini milik model dan bukan dari parent class
            if ($reflection->class == get_class($this) && $reflection->isPublic()) {
                try {
                    $returnType = $reflection->invoke($this);

                    // Check jika return adalah salah satu jenis relationship MongoDB
                    if (
                        $returnType instanceof \Jenssegers\Mongodb\Relations\BelongsTo ||
                        $returnType instanceof \Jenssegers\Mongodb\Relations\HasOne ||
                        $returnType instanceof \Jenssegers\Mongodb\Relations\HasMany
                    ) {

                        $relationships[] = [
                            'relation_name' => $method,
                            'related_model' => get_class($returnType->getRelated()),
                            'foreign_key' => $returnType->getForeignKeyName()
                        ];
                    }
                } catch (\Throwable $e) {
                    // Abaikan errors jika invoke() gagal
                }
            }
        }

        return $relationships;
    }
}
