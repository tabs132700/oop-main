<?php
declare(strict_types=1);

namespace Hospital;

abstract class Staff extends Person
{
    private float $salary = 0.0;

    public function __construct(string $firstName, string $lastName)
    {
        parent::__construct($firstName, $lastName);
    }

    public function getSalary(): float
    {
        return $this->salary;
    }

    protected function setInternalSalary(float $amount): void
    {
        $this->salary = max(0.0, $amount);
    }

    abstract public function setSalary(): void;
}
