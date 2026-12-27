<?php

// Name: David Osei Effah | Student ID: 22450107 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $values = [];

        foreach ($row as $value) {
            $value = (string) $value;

            // A value containing a comma, quote or new line must be quoted,
            // and any quote inside it is doubled.
            if (strpbrk($value, ",\"\r\n") !== false) {
                $value = '"' . str_replace('"', '""', $value) . '"';
            }

            $values[] = $value;
        }

        return implode(',', $values) . "\n";
    }
}
