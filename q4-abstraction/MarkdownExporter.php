<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 4: Abstraction 


require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}";

        if ($columns === []) {
            return $heading;
        }

        $headers = array_map(
            fn ($column): string => $this->formatCell($column),
            $columns
        );
        $divider = array_fill(0, count($headers), '---');

        return $heading
            . "\n\n| " . implode(' | ', $headers) . ' |'
            . "\n| " . implode(' | ', $divider) . ' |';
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            fn ($value): string => $this->formatCell($value),
            array_values($row)
        );

        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "**Records:** {$count}\n\n" . $this->stamp($this->date);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }

    private function formatCell(mixed $value): string
    {
        if ($value === null) {
            $text = '';
        } elseif (is_bool($value)) {
            $text = $value ? 'true' : 'false';
        } elseif (is_scalar($value)) {
            $text = (string) $value;
        } else {
            $text = json_encode($value, JSON_UNESCAPED_UNICODE) ?: '';
        }

        return str_replace(
            ["\r\n", "\r", "\n", '|'],
            ['<br>', '<br>', '<br>', '\|'],
            $text
        );
    }
}
