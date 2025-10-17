<?php
declare(strict_types=1);

namespace Hospital;

use DateTimeImmutable;

final class Appointment
{
    private static array $appointments = [];

    private Doctor $doctor;
    private Patient $patient;
    private ?Nurse $nurse;
    private DateTimeImmutable $startTime;
    private DateTimeImmutable $endTime;

    private function __construct(
        Doctor $doctor,
        Patient $patient,
        DateTimeImmutable $startTime,
        DateTimeImmutable $endTime,
        ?Nurse $nurse = null
    ) {
        $this->doctor = $doctor;
        $this->patient = $patient;
        $this->nurse = $nurse;
        $this->setStartTime($startTime);
        $this->setEndTime($endTime);
    }

    public static function create(
        Doctor $doctor,
        Patient $patient,
        DateTimeImmutable $startTime,
        DateTimeImmutable $endTime,
        ?Nurse $nurse = null
    ): self {
        $appointment = new self($doctor, $patient, $startTime, $endTime, $nurse);
        self::$appointments[] = $appointment;
        return $appointment;
    }

    public static function all(): array
    {
        return self::$appointments;
    }

    public static function getAppointmentsForDoctor(Doctor $doctor): array
    {
        return array_values(array_filter(self::$appointments, fn(self $a) => $a->doctor === $doctor));
    }

    public static function getAppointmentsForPatient(Patient $patient): array
    {
        return array_values(array_filter(self::$appointments, fn(self $a) => $a->patient === $patient));
    }

    public static function getAppointmentsForNurse(Nurse $nurse): array
    {
        return array_values(array_filter(self::$appointments, fn(self $a) => $a->nurse === $nurse));
    }

    public function getDoctor(): Doctor
    {
        return $this->doctor;
    }

    public function getPatient(): Patient
    {
        return $this->patient;
    }

    public function getNurse(): ?Nurse
    {
        return $this->nurse;
    }

    public function setNurse(?Nurse $nurse): void
    {
        $this->nurse = $nurse;
    }

    public function getStartTime(): DateTimeImmutable
    {
        return $this->startTime;
    }

    public function setStartTime(DateTimeImmutable $start): void
    {
        $this->startTime = $start;
    }

    public function getEndTime(): DateTimeImmutable
    {
        return $this->endTime;
    }

    public function setEndTime(DateTimeImmutable $end): void
    {
        if ($end <= $this->startTime) {
            throw new \InvalidArgumentException('End time must be after start time.');
        }
        $this->endTime = $end;
    }

    public function getDurationHours(): float
    {
        $seconds = $this->endTime->getTimestamp() - $this->startTime->getTimestamp();
        return $seconds / 3600.0;
    }

    public function getDoctorCost(): float
    {
        return $this->getDurationHours() * $this->doctor->getHourlyRate();
    }

    public function getNurseBonus(): float
    {
        if ($this->nurse === null) {
            return 0.0;
        }
        return $this->getDurationHours() * $this->nurse->getBonusHourlyRate();
    }

    public function getPatientCost(): float
    {
        return $this->getDurationHours() * $this->patient->getTreatmentHourlyRate();
    }
}
