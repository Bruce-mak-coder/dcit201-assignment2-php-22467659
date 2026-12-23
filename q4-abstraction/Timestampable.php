<?php
// Name: JULIUS ASAMOAH DARKO | Student ID: 22467659 | Question 4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
