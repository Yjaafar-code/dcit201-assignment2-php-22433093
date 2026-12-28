<?php
declare(strict_types=1);

// Name: Yasmin Jaafar
// StudentID: 22433093
// Question 4: Abstraction


require_once __DIR__ . '/Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $safeBasename = basename($basename);

    if ($safeBasename === '' || $safeBasename === '.' || $safeBasename === '..') {
        throw new InvalidArgumentException('A valid filename is required.');
    }

    $outputDirectory = __DIR__ . '/output';

    if (
        !is_dir($outputDirectory)
        && !mkdir($outputDirectory, 0775, true)
        && !is_dir($outputDirectory)
    ) {
        throw new RuntimeException('Could not create the output folder.');
    }

    $relativePath = 'output/'
        . $safeBasename
        . '.'
        . $e->getFileExtension();

    $absolutePath = __DIR__ . '/' . $relativePath;

    if (file_put_contents($absolutePath, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save the report.');
    }

    return $relativePath;
}
