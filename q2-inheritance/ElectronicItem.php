<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 2: Inheritance

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        $unit = $this->warrantyMonths === 1 ? 'month' : 'months';

        return parent::getSummary()
            . " - Warranty: {$this->warrantyMonths} {$unit}";
    }
}