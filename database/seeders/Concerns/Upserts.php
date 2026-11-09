<?php

declare(strict_types=1);

namespace Database\Seeders\Concerns;

use Illuminate\Support\Facades\DB;

trait Upserts
{
    private function upsert(string $table, array $key, array $values): int
    {
        DB::table($table)->updateOrInsert($key, $values);

        return (int) DB::table($table)->where($key)->value('id');
    }
}
