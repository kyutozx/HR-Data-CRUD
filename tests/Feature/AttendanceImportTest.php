<?php

namespace Tests\Feature;

use App\Http\Controllers\AttendanceController;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class AttendanceImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_attendance_file_can_be_previewed_and_imported()
    {
        $employee = $this->createEmployee();
        $file = $this->makeAttendanceFile([
            [$employee->id, '2026-05-01 08:00:00', '2026-05-01 17:00:00'],
        ]);

        $previewResponse = $this->post(route('attendances.preview'), [
            'attendance_file' => $file,
        ]);

        $previewResponse->assertOk();
        $previewResponse->assertViewIs('attendances.preview');
        $previewResponse->assertViewHas('summary', function ($summary) {
            return $summary['total'] === 1
                && $summary['valid'] === 1
                && $summary['invalid'] === 0;
        });
        $this->assertCount(1, session(AttendanceController::PREVIEW_SESSION_KEY));

        $confirmResponse = $this->post(route('attendances.confirm'));

        $confirmResponse->assertRedirect(route('attendances.index'));
        $confirmResponse->assertSessionHas('success');
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'time_in' => '2026-05-01 08:00:00',
            'time_out' => '2026-05-01 17:00:00',
        ]);
    }

    public function test_duplicate_attendance_row_is_skipped_during_confirm_import()
    {
        $employee = $this->createEmployee();

        Attendance::create([
            'employee_id' => $employee->id,
            'time_in' => '2026-05-01 08:00:00',
            'time_out' => '2026-05-01 17:00:00',
        ]);

        $file = $this->makeAttendanceFile([
            [$employee->id, '2026-05-01 08:00:00', '2026-05-01 17:00:00'],
        ]);

        $this->post(route('attendances.preview'), [
            'attendance_file' => $file,
        ])->assertOk();

        $confirmResponse = $this->post(route('attendances.confirm'));

        $confirmResponse->assertRedirect(route('attendances.index'));
        $confirmResponse->assertSessionHas('success', function ($message) {
            return str_contains($message, 'duplikat dilewati: 1 baris');
        });
        $this->assertEquals(1, Attendance::count());
    }

    private function createEmployee()
    {
        $department = Department::create([
            'dept_name' => 'Engineering',
        ]);

        return Employee::create([
            'nik' => '3174011403920',
            'full_name' => 'Andi Pratama',
            'dept_id' => $department->id,
            'designation' => 'Backend Engineer',
            'gender' => 'Male',
            'birth_place' => 'Jakarta',
            'birth_date' => '1992-03-14',
            'phone_no' => '0812345678901',
            'join_date' => '2021-01-10',
            'join_end' => null,
        ]);
    }

    private function makeAttendanceFile(array $rows)
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray(['employee_id', 'time_in', 'time_out'], null, 'A1');

        foreach ($rows as $index => $row) {
            $sheet->fromArray($row, null, 'A' . ($index + 2));
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'attendance-test-');
        $writer = new Xlsx($spreadsheet);
        $writer->save($tempFile);
        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return new UploadedFile(
            $tempFile,
            'attendance-import.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );
    }
}
