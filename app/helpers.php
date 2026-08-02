<?php

if (!function_exists('usd')) {
    function usd(float $amount): string
    {
        return 'USD ' . number_format($amount, 2, '.', ',');
    }
}
