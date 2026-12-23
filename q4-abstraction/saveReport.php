<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = 'output';

    if (!is_dir($folder)) {
        mkdir($folder);
    }

    $path = "$folder/$basename.{$e->getFileExtension()}";
    file_put_contents($path, $e->export($rows));

    return $path;
}
