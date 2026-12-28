<?php
// Name: Nelson Amoako Yeboah | Student ID: 22442004 | Question: Q4
declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}