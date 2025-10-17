<?php
declare(strict_types=1);

require_once __DIR__ . '/src/Person.php';
require_once __DIR__ . '/src/Staff.php';
require_once __DIR__ . '/src/Patient.php';
require_once __DIR__ . '/src/Doctor.php';
require_once __DIR__ . '/src/Nurse.php';
require_once __DIR__ . '/src/Appointment.php';

use Hospital\Patient;
use Hospital\Doctor;
use Hospital\Nurse;
use Hospital\Appointment;
use DateTimeImmutable;

// Demo data
$patientJohn = new Patient('John', 'Doe', 120.0);
$patientJane = new Patient('Jane', 'Smith', 95.0);

$doctorA = new Doctor('Alice', 'Bakker', 150.0);   // paid per appointment hour
$doctorB = new Doctor('Bram', 'Visser', 180.0);

$nurseEva = new Nurse('Eva', 'de Jong', 850.0, 25.0);   // base weekly salary + bonus per appointment hour
$nurseTom = new Nurse('Tom', 'Peters', 900.0, 20.0);

// Appointments (some with nurse, some without)
Appointment::create(
    $doctorA,
    $patientJohn,
    new DateTimeImmutable('2025-10-13 09:00'),
    new DateTimeImmutable('2025-10-13 10:30'),
    $nurseEva
);

Appointment::create(
    $doctorA,
    $patientJane,
    new DateTimeImmutable('2025-10-13 11:00'),
    new DateTimeImmutable('2025-10-13 12:00')
    // no nurse
);

Appointment::create(
    $doctorB,
    $patientJohn,
    new DateTimeImmutable('2025-10-14 14:00'),
    new DateTimeImmutable('2025-10-14 16:15'),
    $nurseTom
);

// Calculate staff salaries based on registered appointments
$doctorA->setSalary();
$doctorB->setSalary();
$nurseEva->setSalary();
$nurseTom->setSalary();

// Output using getters (as required)
function printLine(string $text): void {
    echo htmlspecialchars($text, ENT_QUOTES, 'UTF-8') . "<br>";
}

printLine('=== Persons & Roles ===');
printLine($patientJohn->getFullName() . ' - ' . $patientJohn->getRole());
printLine($patientJane->getFullName() . ' - ' . $patientJane->getRole());
printLine($doctorA->getFullName() . ' - ' . $doctorA->getRole());
printLine($doctorB->getFullName() . ' - ' . $doctorB->getRole());
printLine($nurseEva->getFullName() . ' - ' . $nurseEva->getRole());
printLine($nurseTom->getFullName() . ' - ' . $nurseTom->getRole());

printLine('');
printLine('=== Salaries ===');
printLine($doctorA->getFullName() . ' salary: €' . number_format($doctorA->getSalary(), 2));
printLine($doctorB->getFullName() . ' salary: €' . number_format($doctorB->getSalary(), 2));
printLine($nurseEva->getFullName() . ' salary: €' . number_format($nurseEva->getSalary(), 2));
printLine($nurseTom->getFullName() . ' salary: €' . number_format($nurseTom->getSalary(), 2));

printLine('');
printLine('=== Patient Bills ===');
printLine($patientJohn->getFullName() . ' total bill: €' . number_format($patientJohn->getTotalBill(), 2));
printLine($patientJane->getFullName() . ' total bill: €' . number_format($patientJane->getTotalBill(), 2));

printLine('');
printLine('=== All Appointments (static registry) ===');
foreach (Appointment::all() as $idx => $appointment) {
    $i = $idx + 1;
    $doctorName = $appointment->getDoctor()->getFullName();
    $patientName = $appointment->getPatient()->getFullName();
    $nurseName = $appointment->getNurse() ? $appointment->getNurse()->getFullName() : 'None';
    $start = $appointment->getStartTime()->format('Y-m-d H:i');
    $end = $appointment->getEndTime()->format('Y-m-d H:i');
    $hours = number_format($appointment->getDurationHours(), 2);

    printLine("Appointment #$i | Doctor: $doctorName | Patient: $patientName | Nurse: $nurseName | $start - $end | {$hours}h");
}
