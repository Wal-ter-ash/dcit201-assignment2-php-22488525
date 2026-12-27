<?php
// Name: Walter Oliver Quarshie
// Student ID: 22488525
// Question 4: Abstraction

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}