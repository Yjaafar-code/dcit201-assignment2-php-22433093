<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 4: Abstraction


require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->csvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->csvLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return $this->csvLine(['Records', $count])
            . "\n"
            . $this->csvLine([$this->stamp($this->date)]);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    private function csvLine(array $values): string
    {
        $escaped = array_map(
            fn ($value): string => '"' . str_replace(
                '"',
                '""',
                $this->stringify($value)
            ) . '"',
            $values
        );

        return implode(',', $escaped);
    }

    private function stringify(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        if (is_scalar($value)) {
            return (string) $value;
        }

        return json_encode($value, JSON_UNESCAPED_UNICODE) ?: '';
    }
}
