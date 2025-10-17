<?php
declare(strict_types=1);

namespace Hospital;

final class Patient extends Person
{
    private float $treatmentHourlyRate;

    public function __construct(string $firstName, string $lastName, float $treatmentHourlyRate)
    {
        parent::__construct($firstName, $lastName);
        $this->setTreatmentHourlyRate($treatmentHourlyRate);
    }

    public function getRole(): string
    {
        return 'Patient';
    }

    public function getTreatmentHourlyRate(): float
    {
        return $this->treatmentHourlyRate;
    }

    public function setTreatmentHourlyRate(float $rate): void
    {
        $this->treatmentHourlyRate = max(0.0, $rate);
    }

    public function getTotalBill(): float
    {
        $appointments = Appointment::getAppointmentsForPatient($this);
        $totalHours = 0.0;

        foreach ($appointments as $appointment) {
            $totalHours += $appointment->getDurationHours();
        }

        return $totalHours * $this->treatmentHourlyRate;
    }
}
