<?php

namespace App\Services;

/**
 * Calculates weight/price for metal per unit length or area.
 * Hook this wherever needed in controllers or Blade.
 */
class MetalCalculatorService
{
    /**
     * Example: weight = kg_per_m * length_m
     */
    public function weightByLength(float $kgPerM, float $lengthM): float
    {
        return round($kgPerM * $lengthM, 3);
    }

    public function subtotal(float $price, float $qty): float
    {
        return round($price * $qty, 2);
    }
}
