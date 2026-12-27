<?php
// Name: Walter Oliver Quarshie
// Student ID: 22488525
// Question 4: Abstraction

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}