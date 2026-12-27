<?php

// Name: David Osei Effah | Student ID: 22450107 | Question 3

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
