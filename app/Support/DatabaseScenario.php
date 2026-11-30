<?php

namespace App\Support;

use Illuminate\Database\Connection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DatabaseScenario
{
    public static function unhappy(Request $request): bool
    {
        return app()->environment('local') && $request->query('demo') === 'unhappy';
    }

    public static function read(Request $request, callable $query): mixed
    {
        if (! self::unhappy($request)) {
            return $query(DB::connection());
        }

        $connection = 'homepage_demo';

        try {
            return $query(DB::connectUsing($connection, [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
            ]));
        } finally {
            DB::purge($connection);
        }
    }

    public static function check(Request $request, string $table): void
    {
        if (self::unhappy($request)) {
            self::read($request, fn (Connection $connection) => $connection->table($table)->exists());
        }
    }
}
