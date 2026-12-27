<?php

// Name: David Osei Effah | Student ID: 22450107 | Question 4

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
