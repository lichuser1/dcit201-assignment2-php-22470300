<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 4
function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir(__DIR__ . '/output')) {
        if (!mkdir(__DIR__ . '/output', 0775, true) && !is_dir(__DIR__ . '/output')) {
            throw new RuntimeException('Could not create the output directory.');
        }
    }

    // Keep the basename to a safe filename rather than allowing directory traversal.
    $safeBasename = preg_replace('/[^A-Za-z0-9_-]/', '_', $basename);
    if ($safeBasename === '') {
        throw new InvalidArgumentException('The report basename cannot be empty.');
    }

    $path = __DIR__ . '/output/' . $safeBasename . '.' . $e->getFileExtension();
    $contents = $e->export($rows);

    if (file_put_contents($path, $contents . PHP_EOL) === false) {
        throw new RuntimeException("Could not save report to {$path}.");
    }

    return $path;
}
