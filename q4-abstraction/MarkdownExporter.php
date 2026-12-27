<?php

// Name: David Osei Effah | Student ID: 22450107 | Question 4

declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        // Markdown needs a line of dashes under the column names.
        $dashes = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n" . $this->formatRow($columns) . $this->formatRow($dashes);
    }

    protected function formatRow(array $row): string
    {
        // A | inside a value would start a new column, so escape it.
        $values = str_replace('|', '\|', $row);

        return '| ' . implode(' | ', $values) . " |\n";
    }

    protected function formatFooter(int $count): string
    {
        // A blank line ends the table before the footer.
        return "\n" . parent::formatFooter($count);
    }
}
