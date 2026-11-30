<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class PointSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        return Cache::remember("point_setting_{$key}", 60, function () use ($key, $default) {
            $setting = static::query()->where('key', $key)->first();

            return $setting?->value ?? $default;
        });
    }

    public static function setValue(string $key, string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("point_setting_{$key}");
    }

    public static function pointsPerCurrency(): float
    {
        return (float) static::getValue('points_per_currency', '1');
    }

    public static function calculatePoints(float $billAmount): int
    {
        return (int) floor($billAmount * static::pointsPerCurrency());
    }
}
