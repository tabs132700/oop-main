<?php
declare(strict_types=1);

namespace Hospital;

final class Nurse extends Staff
{
    private float $baseWeeklySalary;
    private float $bonusHourlyRate;

    public function __construct(string $firstName, string $lastName, float $baseWeeklySalary, float $bonusHourlyRate)
    {
        parent::__construct($firstName, $lastName);
        $this->setBaseWeeklySalary($baseWeeklySalary);
        $this->setBonusHourlyRate($bonusHourlyRate);
    }

    public function getRole(): string
    {
        return 'Nurse';
    }

    public function getBaseWeeklySalary(): float
    {
        return $this->baseWeeklySalary;
    }

    public function setBaseWeeklySalary(float $salary): void
    {
        $this->baseWeeklySalary = max(0.0, $salary);
    }

    public function getBonusHourlyRate(): float
    {
        return $this->bonusHourlyRate;
    }

    public function setBonusHourlyRate(float $rate): void
    {
        $this->bonusHourlyRate = max(0.0, $rate);
    }

    public function setSalary(): void
    {
        $appointments = Appointment::getAppointmentsForNurse($this);
        $hoursWithAppointments = 0.0;

        foreach ($appointments as $appointment) {
            $hoursWithAppointments += $appointment->getDurationHours();
        }

        $total = $this->baseWeeklySalary + ($hoursWithAppointments * $this->bonusHourlyRate);
        $this->setInternalSalary($total);
    }
}
