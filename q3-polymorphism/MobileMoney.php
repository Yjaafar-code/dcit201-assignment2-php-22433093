<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 3: Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0[0-9]{9}$/D', $phone)) {
            throw new InvalidArgumentException(
                'Phone number must be 10 digits and start with 0.'
            );
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value}, {$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}
