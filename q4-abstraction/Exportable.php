<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}
