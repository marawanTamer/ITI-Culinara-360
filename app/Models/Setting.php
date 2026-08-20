<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, mixed $default = null): mixed
    {
        return Cache::remember("setting.{$key}", 3600, function () use ($key, $default) {
            $setting = static::where('key', $key)->first();

            return $setting?->value ?? $default;
        });
    }

    public static function set(string $key, mixed $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
        Cache::forget("setting.{$key}");
    }

    public static function getCurrencySymbol(): string
    {
        $currency = self::get('currency', 'USD');
        return match ($currency) {
            'EGP' => 'EGP',
            'EUR' => '€',
            'GBP' => '£',
            default => '$',
        };
    }

    public static function getExchangeRate(): float
    {
        $currency = self::get('currency', 'USD');
        if ($currency === 'USD') {
            return 1.0;
        }

        return Cache::remember("exchange_rate_{$currency}", 86400, function () use ($currency) {
            try {
                $response = file_get_contents('https://open.er-api.com/v6/latest/USD');
                if ($response) {
                    $data = json_decode($response, true);
                    return (float) ($data['rates'][$currency] ?? 1.0);
                }
            } catch (\Exception $e) {
                // Log exception if needed
            }
            return 1.0; // Fallback
        });
    }

    public static function formatPrice($amount, $withSymbol = true): string
    {
        if (!is_numeric($amount)) $amount = 0;
        $rate = self::getExchangeRate();
        $converted = (float) $amount * $rate;
        $formatted = number_format($converted, 2);
        
        if ($withSymbol) {
            $symbol = self::getCurrencySymbol();
            // Optional: format differently based on currency if needed
            return $symbol . ' ' . $formatted;
        }
        
        return $formatted;
    }
}
