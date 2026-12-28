<?php
// Name: Nelson Amoako Yeboah | Student ID: 22442004 | Question: Q3
declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}