<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

final class CnjSchema
{
    public const NAME = 'base_api_cnj';

    public static function usesPostgres(): bool
    {
        return Schema::getConnection()->getDriverName() === 'pgsql';
    }

    public static function table(string $name): string
    {
        return self::usesPostgres() ? self::NAME.'.'.$name : $name;
    }

    public static function ensure(): void
    {
        if (self::usesPostgres()) {
            DB::statement('CREATE SCHEMA IF NOT EXISTS '.self::NAME);
        }
    }

    public static function hasTable(string $name): bool
    {
        return Schema::hasTable(self::table($name));
    }

    public static function hasColumn(string $table, string $column): bool
    {
        return Schema::hasColumn(self::table($table), $column);
    }

    public static function json(Blueprint $table, string $column): void
    {
        if (self::usesPostgres()) {
            $table->jsonb($column)->nullable();

            return;
        }

        $table->json($column)->nullable();
    }

    public static function formatNumero(string $numero): string
    {
        $digits = self::digits($numero);

        if (strlen($digits) !== 20) {
            return $numero;
        }

        return sprintf(
            '%s-%s.%s.%s.%s.%s',
            substr($digits, 0, 7),
            substr($digits, 7, 2),
            substr($digits, 9, 4),
            substr($digits, 13, 1),
            substr($digits, 14, 2),
            substr($digits, 16, 4),
        );
    }

    public static function digits(string $numero): string
    {
        return preg_replace('/\D+/', '', $numero) ?? '';
    }
}
