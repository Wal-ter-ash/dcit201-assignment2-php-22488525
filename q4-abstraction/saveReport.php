<?php
// Name: Walter Oliver Quarshie
// Student ID: 22488525
// Question 4: Abstraction

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputFolder = __DIR__ . '/output';

    if (!is_dir($outputFolder)) {
        if (!mkdir($outputFolder, 0777, true)) {
            throw new RuntimeException('Could not create output folder.');
        }
    }

    $path = $outputFolder . '/' . $basename . '.' . $e->getFileExtension();

    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException('Could not save the report.');
    }

    return $path;
}