<?php
// Name: Walter Oliver Quarshie
// Student ID: 22488525
// Question 3: Polymorphism

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}