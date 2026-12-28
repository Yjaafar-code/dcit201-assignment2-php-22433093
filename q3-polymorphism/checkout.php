<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 3: Polymorphism

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return "{$method->getName()}: GHS " . number_format($amount, 2) . " + GHS " . number_format($fee, 2) . " = GHS " . number_format($total, 2);
}
