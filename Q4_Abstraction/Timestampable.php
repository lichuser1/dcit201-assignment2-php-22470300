<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 4
trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}