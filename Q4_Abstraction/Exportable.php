<?php
declare(strict_types=1);
//STUDENT NAME: GASU DZIEDZOREM TETTEH
//STUDENT ID: 22470300
//Question 4
interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}