<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class RosterImport implements ToCollection, WithHeadingRow
{
    /**
     * @var array<int, array{register_number: string, student_name: string}>
     */
    private array $students = [];

    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            $data = $row->toArray();

            $regNumber = $this->extractValue($data, [
                'reg_number',
                'register_number',
                'reg_no',
                'register_no',
                'regno',
                'register',
            ]);

            $studentName = $this->extractValue($data, [
                'student_name',
                'name',
                'student',
                'full_name',
            ]);

            $normalizedReg = strtoupper(trim($regNumber));
            if ($normalizedReg === '') {
                continue;
            }

            $this->students[] = [
                'register_number' => $normalizedReg,
                'student_name' => trim($studentName) !== '' ? trim($studentName) : 'Unknown',
            ];
        }
    }

    /**
     * @return array<int, array{register_number: string, student_name: string}>
     */
    public function getStudents(): array
    {
        return $this->students;
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  array<int, string>  $candidateKeys
     */
    private function extractValue(array $row, array $candidateKeys): string
    {
        foreach ($candidateKeys as $key) {
            if (array_key_exists($key, $row) && $row[$key] !== null) {
                return (string) $row[$key];
            }
        }

        return '';
    }
}
