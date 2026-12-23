<?php
declare(strict_types=1);

// Name: Emmanuel Frimpong | Student ID: 22474129 | Question 4

require_once 'Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $folder = "output";
    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $content = $e->export($rows);
    $extension = $e->getFileExtension();
    $filePath = $folder . "/" . $basename . "." . $extension;

    file_put_contents($filePath, $content);

    return $filePath;
}
