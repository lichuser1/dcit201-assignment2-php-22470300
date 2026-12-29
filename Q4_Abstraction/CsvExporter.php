<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 4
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

    public function getFileExtension(): string
    {
        return 'csv';
    }

    /** @param array<int, mixed> $values */
    private function csvLine(array $values): string
    {
        $escaped = array_map(
            static fn ($value): string => '"' . str_replace('"', '""', (string) $value) . '"',
            $values
        );

        return implode(',', $escaped);
    }
}