<?php
namespace App\Services;

class BookingCalculator
{
    public static function computeTotal(string $startTime, string $endTime, float $rate): float
    {
        $startTs = strtotime($startTime);
        $endTs   = strtotime($endTime);
        if ($startTs === false || $endTs === false || $endTs <= $startTs) {
            return 0.00;
        }
        $hours = ($endTs - $startTs) / 3600;
        return round($hours * $rate, 2);
    }
}