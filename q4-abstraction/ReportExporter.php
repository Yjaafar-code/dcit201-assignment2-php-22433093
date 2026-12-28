<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 4: Abstraction


require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    abstract public function getFileExtension(): string;

    protected function formatFooter(int $count): string
    {
        return "Records: {$count}\n" . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        $firstKey = array_key_first($rows);
        $firstRow = $firstKey === null ? [] : $rows[$firstKey];
        $columns = array_keys($firstRow);

        $lines = [];
        $header = $this->formatHeader($columns);

        if ($header !== '') {
            $lines[] = $header;
        }

        foreach ($rows as $row) {
            $orderedRow = [];

            foreach ($columns as $column) {
                $orderedRow[$column] = array_key_exists($column, $row)
                    ? $row[$column]
                    : '';
            }

            $lines[] = $this->formatRow($orderedRow);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines);
    }
}
