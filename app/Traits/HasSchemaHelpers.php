<?php
// app/Traits/HasSchemaHelpers.php

namespace App\Traits;

use Illuminate\Support\Facades\Schema;

trait HasSchemaHelpers
{
    /**
     * Check if an index exists on a table
     */
    protected function hasIndex(string $table, string $index): bool
    {
        $connection = Schema::getConnection();
        $schemaManager = $connection->getDoctrineSchemaManager();
        $indexes = $schemaManager->listTableIndexes($table);

        return array_key_exists($index, $indexes);
    }

    /**
     * Check if a column exists in a table
     */
    protected function hasColumn(string $table, string $column): bool
    {
        return Schema::hasColumn($table, $column);
    }

    /**
     * Safely create an index if it doesn't exist
     */
    protected function createIndexIfNotExists(string $table, string $index, array $columns): void
    {
        if (!$this->hasIndex($table, $index)) {
            Schema::table($table, function ($table) use ($index, $columns) {
                $table->index($columns, $index);
            });
        }
    }

    /**
     * Safely drop an index if it exists
     */
    protected function dropIndexIfExists(string $table, string $index): void
    {
        if ($this->hasIndex($table, $index)) {
            Schema::table($table, function ($table) use ($index) {
                $table->dropIndex($index);
            });
        }
    }
}
