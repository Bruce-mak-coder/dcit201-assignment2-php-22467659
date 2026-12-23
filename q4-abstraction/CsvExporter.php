<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 4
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
            $values[] = $this->escape((string) $value);
        }

        return implode(',', $values);
    }

    // A value holding a comma, quote or line break must be wrapped in quotes,
    // and any quote inside it is doubled
    private function escape(string $value): string
    {
        if (preg_match('/[",\r\n]/', $value)) {
            return '"' . str_replace('"', '""', $value) . '"';
        }

        return $value;
    }
}
