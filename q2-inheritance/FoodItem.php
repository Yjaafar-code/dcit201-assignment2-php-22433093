<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 2: Inheritance


require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
        self::assertValidDate($expiryDate);
    }

    public function isExpired(string $today): bool
    {
        self::assertValidDate($today);

        return $this->expiryDate < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " - Expires: {$this->expiryDate}";
    }

    private static function assertValidDate(string $date): void
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            $parsed === false
            || ($errors !== false
                && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $parsed->format('Y-m-d') !== $date
        ) {
            throw new InvalidArgumentException(
                'Date must be a valid date in Y-m-d format.'
            );
        }
    }
}

