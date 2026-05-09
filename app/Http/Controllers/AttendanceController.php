<?php

namespace App\Http\Controllers;

use App\Imports\AttendancePreviewImport;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class AttendanceController extends Controller
{
    const PREVIEW_SESSION_KEY = 'attendance_import_preview';

    public function index(Request $request)
    {
        $filters = $request->only(['employee_id', 'employee_name', 'date']);

        $attendances = Attendance::with('employee.department')
            ->when($filters['employee_id'] ?? null, function ($query, $employeeId) {
                $query->where('employee_id', 'like', '%' . trim($employeeId) . '%');
            })
            ->when($filters['employee_name'] ?? null, function ($query, $employeeName) {
                $keyword = Str::lower(trim($employeeName));

                $query->whereHas('employee', function ($employeeQuery) use ($keyword) {
                    $employeeQuery->whereRaw('LOWER(full_name) LIKE ?', ['%' . $keyword . '%']);
                });
            })
            ->when($filters['date'] ?? null, function ($query, $date) {
                $query->whereDate('time_in', $date);
            })
            ->latest('time_in')
            ->paginate(10)
            ->withQueryString();

        return view('attendances.index', compact('attendances', 'filters'));
    }

    public function importForm()
    {
        return view('attendances.import');
    }

    public function preview(Request $request)
    {
        Validator::make($request->all(), [
            'attendance_file' => ['required', 'file', 'mimes:xlsx'],
        ])->validate();

        $import = new AttendancePreviewImport();
        Excel::import($import, $request->file('attendance_file'));

        $rows = $import->rows ?: collect();
        $employeeIds = $rows->pluck('employee_id')
            ->filter()
            ->map(function ($employeeId) {
                return trim((string) $employeeId);
            })
            ->unique()
            ->values();

        $employeesById = Employee::with('department')
            ->whereIn('id', $employeeIds)
            ->get()
            ->keyBy('id');

        $previewRows = [];
        $validCount = 0;
        $invalidCount = 0;

        foreach ($rows->values() as $index => $row) {
            $mappedRow = $row->toArray();
            $employeeId = trim((string) ($mappedRow['employee_id'] ?? ''));
            $timeInValue = $mappedRow['time_in'] ?? null;
            $timeOutValue = $mappedRow['time_out'] ?? null;
            $errors = [];

            if ($employeeId === '') {
                $errors[] = 'employee_id wajib diisi.';
            } elseif (!Str::isUuid($employeeId)) {
                $errors[] = 'employee_id harus berupa UUID yang valid.';
            }

            $employee = Str::isUuid($employeeId) ? $employeesById->get($employeeId) : null;
            if ($employeeId !== '' && Str::isUuid($employeeId) && !$employee) {
                $errors[] = 'employee_id tidak ditemukan pada data employee.';
            }

            $timeIn = $this->parseDateTime($timeInValue);
            if (!$timeIn) {
                $errors[] = 'time_in wajib diisi dengan format tanggal yang valid.';
            }

            $timeOut = $this->parseDateTime($timeOutValue, true);
            if ($timeOutValue !== null && $timeOutValue !== '' && !$timeOut) {
                $errors[] = 'time_out harus berupa tanggal yang valid atau kosong.';
            }

            if ($timeIn && $timeOut && $timeOut->lt($timeIn)) {
                $errors[] = 'time_out tidak boleh lebih kecil dari time_in.';
            }

            $isValid = count($errors) === 0;

            if ($isValid) {
                $validCount++;
            } else {
                $invalidCount++;
            }

            $previewRows[] = [
                'row_number' => $index + 2,
                'employee_id' => $employeeId,
                'resolved_employee_id' => $employee ? $employee->id : null,
                'employee_name' => $employee ? $employee->full_name : null,
                'department_name' => $employee && $employee->department ? $employee->department->dept_name : null,
                'time_in' => $timeIn ? $timeIn->format('Y-m-d H:i:s') : null,
                'time_out' => $timeOut ? $timeOut->format('Y-m-d H:i:s') : null,
                'time_in_raw' => $timeInValue,
                'time_out_raw' => $timeOutValue,
                'is_valid' => $isValid,
                'errors' => $errors,
            ];
        }

        $request->session()->put(self::PREVIEW_SESSION_KEY, $previewRows);

        return view('attendances.preview', [
            'previewRows' => $previewRows,
            'summary' => [
                'total' => count($previewRows),
                'valid' => $validCount,
                'invalid' => $invalidCount,
            ],
        ]);
    }

    public function confirmImport(Request $request)
    {
        $previewRows = $request->session()->get(self::PREVIEW_SESSION_KEY, []);

        if (empty($previewRows)) {
            return redirect()
                ->route('attendances.import.form')
                ->with('error', 'Preview import tidak ditemukan. Silakan upload ulang file attendance.');
        }

        $successCount = 0;
        $failedCount = 0;
        $duplicateCount = 0;

        DB::beginTransaction();

        try {
            foreach ($previewRows as $row) {
                if (!$row['is_valid']) {
                    $failedCount++;
                    continue;
                }

                $attendance = Attendance::firstOrCreate([
                    'employee_id' => $row['resolved_employee_id'],
                    'time_in' => $row['time_in'],
                    'time_out' => $row['time_out'],
                ]);

                if ($attendance->wasRecentlyCreated) {
                    $successCount++;
                    continue;
                }

                $duplicateCount++;
            }

            DB::commit();
        } catch (\Throwable $throwable) {
            DB::rollBack();

            return redirect()
                ->route('attendances.import.form')
                ->with('error', 'Import attendance gagal disimpan. Silakan cek file dan coba lagi.');
        }

        $request->session()->forget(self::PREVIEW_SESSION_KEY);

        return redirect()
            ->route('attendances.index')
            ->with(
                'success',
                'Import selesai. Data baru: ' . $successCount . ' baris, duplikat dilewati: ' . $duplicateCount . ' baris, gagal validasi: ' . $failedCount . ' baris.'
            );
    }

    private function parseDateTime($value, $nullable = false)
    {
        if ($nullable && ($value === null || $value === '')) {
            return null;
        }

        if ($value === null || $value === '') {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject($value));
            }

            return Carbon::parse(trim((string) $value));
        } catch (\Throwable $throwable) {
            return null;
        }
    }
}
