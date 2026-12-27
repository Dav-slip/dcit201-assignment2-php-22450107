<?php

// Name: David Osei Effah | Student ID: 22450107 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: $count. " . $this->stamp($this->date) . "\n";
    }

    // The steps are fixed here. Subclasses only change the formatting.
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export.');
        }

        // array_key_first finds the first row, whatever its key is.
        $columns = array_keys($rows[array_key_first($rows)]);
        $report = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $report .= $this->formatRow($row);
        }

        return $report . $this->formatFooter(count($rows));
    }
}
