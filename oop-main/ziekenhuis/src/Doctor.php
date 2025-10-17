<?php
declare(strict_types=1);

namespace Hospital;

final class Doctor extends Staff
{
    private float $hourlyRate;

    public function __construct(string $firstName, string $lastName, float $hourlyRate)
    {
        parent::__construct($firstName, $lastName);
        $this->setHourlyRate($hourlyRate);
    }

    public function getRole(): string
    {
        return 'Doctor';
    }

    public function getHourlyRate(): float
    {
        return $this->hourlyRate;
    }

    public function setHourlyRate(float $rate): void
    {
        $this->hourlyRate = max(0.0, $rate);
    }

    public function setSalary(): void
    {
        $appointments = Appointment::getAppointmentsForDoctor($this);
        $hours = 0.0;

        foreach ($appointments as $appointment) {
            $hours += $appointment->getDurationHours();
        }

        $this->setInternalSalary($hours * $this->hourlyRate);
    }
}
