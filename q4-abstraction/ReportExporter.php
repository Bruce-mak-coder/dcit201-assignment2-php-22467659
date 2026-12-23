<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

// getFileExtension() is left for the child classes, which is allowed
// because this class is abstract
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
        return "Records: $count | {$this->stamp($this->date)}";
    }

    // The fixed steps: header, rows, footer
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export.');
        }

        // reset() returns the first row; its keys are the column names
        $lines = [$this->formatHeader(array_keys(reset($rows)))];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}
