<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 4
declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
