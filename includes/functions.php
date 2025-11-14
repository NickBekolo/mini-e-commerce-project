<?php
function e($string)
{
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

function formatPrice(float $price): string
{
    $fmt = new NumberFormatter('fr_FR', NumberFormatter::CURRENCY);
    return $fmt->formatCurrency($price, 'EUR');
}
