<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 2: Inheritance

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku
    ) {}

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    // Must not be final, because subclasses extend this summary.
    public function getSummary(): string
    {
        return sprintf(
            '%s (%s) - GHS %s',
            $this->name,
            $this->sku,
            number_format($this->price, 2)
        );
    }

    public function applyDiscount(float $percent): void
    {
        if (!is_finite($percent) || $percent < 0 || $percent > 100) {
            throw new InvalidArgumentException(
                'Discount must be between 0 and 100 percent.'
            );
        }

        $this->price -= $this->price * ($percent / 100);
    }
}