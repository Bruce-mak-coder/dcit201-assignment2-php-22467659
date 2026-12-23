<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 4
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
        // One "---" cell for each column separates the header from the data
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        $cells = [];

        foreach ($row as $value) {
            // A bare | would start a new column
            $cells[] = str_replace('|', '\|', (string) $value);
        }

        return '| ' . implode(' | ', $cells) . ' |';
    }

    // The blank line ends the table before the footer
    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}
