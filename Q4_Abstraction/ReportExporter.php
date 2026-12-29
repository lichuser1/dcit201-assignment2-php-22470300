<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 4
abstract class ReportExporter implements Exportable
{
    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: {$count} | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatHeader([]) . "\n" . $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }

    use Timestampable;
}
