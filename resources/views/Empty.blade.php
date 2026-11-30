<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\EmployeePenalty;
use App\Models\EmployeeBonus;
use App\Models\LeaveRequest;
use App\Models\Holiday;
use App\Models\Penalty;
use App\Models\Setting;
use App\Models\FingerprintLog;
use App\Models\Shift;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Validator;

class FingerPrintLogController extends Controller
{
    protected $attendanceController;

    public function __construct(AttendanceController $attendanceController)
    {
            $this->attendanceController = app(AttendanceController::class);

    }


/**
 * استقبال بيانات البصمة من جهاز البصمة ومعالجتها فورًا في Attendance
 */

    public function receiveFingerprintData(Request $request)
    {
        $attendances = $request->input('attendances', []);

        // Check if attendances is empty
        if (empty($attendances)) {
            Log::warning('Received empty fingerprint request', [
                'time' => now()->toDateTimeString(),
                'project_id' => $request->input('project_id'),
                'client_ip' => $request->ip()
            ]);
            return response()->json([
                'fingerprint_status' => 'No attendance data to process',
                'total_processed' => 0
            ], 200);
        }

        Log::info('Raw Request Data:', $request->all());
        Log::info('Token from input:', ['token' => $request->input('token')]);

        // استرجاع التوكين من الطلب مع تنظيفه
        $receivedToken = trim($request->header('Authorization') ?? trim($request->input('token')));
        
        // تنظيف الـ token من كلمة Bearer إن وجدت
        $cleanedReceivedToken = preg_replace('/^Bearer\s+/i', '', $receivedToken);
        
        $validToken = trim(env('FINGERPRINT_DEVICE_TOKEN'));

        // تسجيل تفاصيل التحقق
        Log::info('Token Verification Details:', [
            'received_raw' => $receivedToken,
            'cleaned_received' => $cleanedReceivedToken,
            'expected_token' => $validToken,
            'authorization_header_exists' => $request->hasHeader('Authorization') ? 'yes' : 'no',
            'token_in_body_exists' => $request->has('token') ? 'yes' : 'no'
        ]);

        // تحقق مطابقة التوكن
        if (empty($cleanedReceivedToken) || $cleanedReceivedToken !== $validToken) {
            Log::error('Token Mismatch:', [
                'received' => $cleanedReceivedToken,
                'expected' => $validToken,
                'match' => 'no'
            ]);
            return response()->json([
                'error' => 'توكين غير صالح أو مفقود',
                'details' => 'الرمز المميز المقدم لا يتطابق مع الرمز المتوقع'
            ], 401);
        }

        // أضف هذا السطر للتحقق من جميع متغيرات البيئة
        Log::info('Environment Variables:', [
            'FINGERPRINT_DEVICE_TOKEN' => env('FINGERPRINT_DEVICE_TOKEN'),
            'APP_ENV' => env('APP_ENV')
        ]);
        
        // تسجيل البيانات الواردة
        Log::info('Fingerprint Raw Data Received:', ['raw' => $request->all()]);

        try {
            $projectId = $request->input('project_id');
            if (!$projectId) {
                return response()->json([
                    'error' => 'يجب تحديد رقم المشروع (project_id)'
                ], 422);
            }
            Log::info('level 1');

            $transformedData = $this->transformAndValidateData($request);
            $responses = $this->processFingerprintEntries($transformedData);
            Log::info('level 2');
            $hasUpdates = Employee::where('project_id', $projectId)
                ->where('is_active', true)
                ->where('updated_at', '>=', Carbon::now()->subHours(24))
                ->exists();
            Log::info('level 3');
            $finalResponse = [
                'fingerprint_status' => 'تم معالجة ' . count($responses) . ' بصمة بنجاح',
                'total_processed' => count($responses)
            ];
            Log::info('level 4');
            if ($hasUpdates) {
                Log::info('level 5');
                $employees = Employee::with([
                    'project' => function ($query) {
                        $query->select('id', 'name');
                    }
                ])
                ->where('project_id', $projectId)
                ->where('is_active', true)
                ->orderByDesc('updated_at')
                ->get(['id', 'name', 'project_id']);

                $finalResponse['employees_update'] = true;
                $finalResponse['employees'] = $employees->map(function ($emp) {
                    return [
                        'id' => $emp->id,
                        'name' => $emp->name,
                        'project' => $emp->project ? $emp->project->name : null
                    ];
                });
            } else {
                $finalResponse['employees_update'] = false;
            }

            return response()->json($finalResponse);

        } catch (\Exception $e) {
            Log::error('Error in receiveFingerprintData', ['error' => $e->getMessage()]);
            return response()->json([
                'error' => 'خطأ داخلي في الخادم',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * تحويل البيانات الخام والتحقق من صحتها
     */
    protected function transformAndValidateData(Request $request)
    {
        $rawData = $request->input('attendances', []);
        $transformedData = [];

        foreach ($rawData as $entry) {
            try {
                $transformedData[] = [
                    'UserID' => $entry['zk_user_id'],
                    'Timestamp' => Carbon::parse($entry['timestamp'])->format('Y-m-d H:i:s'),
                    'State' => $entry['status'] === 'check_in' ? 1 : 0,
                    'Type' => $entry['status'] === 'check_in' ? 0 : 1,
                    'DeviceIP' => null,
                ];
            } catch (\Exception $e) {
                Log::error('Error transforming data for entry', [
                    'entry' => $entry,
                    'error' => $e->getMessage()
                ]);
                continue;
            }
        }

        Log::info('Transformed Data:', ['transformed' => $transformedData]);

        $validator = Validator::make($transformedData, [
            '*.UserID' => 'required|exists:employees,id',
            '*.Timestamp' => 'required|date_format:Y-m-d H:i:s',
            '*.State' => 'required|integer',
            '*.Type' => 'required|integer',
            '*.DeviceIP' => 'nullable|ip',
        ]);

        if ($validator->fails()) {
            Log::error('Validation failed for transformed data', [
                'errors' => $validator->errors()->all()
            ]);
            throw new \Exception('Validation failed: ' . implode(', ', $validator->errors()->all()));
        }

        return $transformedData;
    }

/**
 * معالجة مدخلات البصمة وإنشاء سجلات الحضور
 */
protected function processFingerprintEntries(array $entries)
{
    $responses = [];

    foreach ($entries as $entry) {
        try {
            $rawTimestamp = trim($entry['Timestamp']);
            $timestamp = $this->parseTimestamp($rawTimestamp);
            $date = $timestamp->toDateString();
            $time = $timestamp->format('H:i');

            $employee = $this->validateEmployee($entry['UserID'], $timestamp);
            $shift = $this->validateEmployeeShift($employee);

            // تعريف shiftStart و shiftEnd هنا لاستخدامها في التصحيح
            $shiftStart = Carbon::createFromFormat('H:i', substr($shift->start_time, 0, 5));
            $shiftEnd = $shift->end_time ? Carbon::createFromFormat('H:i', substr($shift->end_time, 0, 5)) : null;
            $currentTime = Carbon::createFromFormat('H:i', $time);

            // التعامل مع الشيفتات الليلية (فعل الكود المعلق)
            if ($shiftEnd && $shiftEnd->lessThanOrEqualTo($shiftStart)) {
                if ($currentTime->lessThan($shiftStart)) {
                    $date = $timestamp->copy()->subDay()->toDateString();
                }
            }

            // تصحيح التاريخ للشيفتات النهارية إذا كانت البصمة check_out قبل shiftStart
            if ($shiftEnd && $shiftEnd->greaterThan($shiftStart) && $currentTime->lessThan($shiftStart) && $entry['State'] === 0) {
                $previousDate = $timestamp->copy()->subDay()->toDateString();
                $shiftEndPreviousDay = Carbon::parse($previousDate . ' ' . substr($shift->end_time, 0, 5));
                $maxOvertimeHours = 12; // حد أقصى للـ overtime (يمكن تخصيصه لاحقًا عبر Settings)

                // تحقق من وجود attendance مفتوح لليوم السابق
                $openAttendance = Attendance::where('employee_id', $employee->id)
                    ->whereDate('date', $previousDate)
                    ->whereNotNull('check_in')
                    ->whereNull('check_out')
                    ->exists();

                if ($openAttendance && $timestamp->diffInHours($shiftEndPreviousDay) <= $maxOvertimeHours) {
                    $date = $previousDate; // غير التاريخ إلى اليوم السابق
                    Log::info('Adjusted date for overnight check-out', [
                        'employee_id' => $employee->id,
                        'original_date' => $timestamp->toDateString(),
                        'adjusted_date' => $date,
                        'timestamp' => $rawTimestamp
                    ]);
                }
            }

            $hasLeave = LeaveRequest::where('employee_id', $entry['UserID'])
                ->where('start_date', '<=', $date)
                ->where('end_date', '>=', $date)
                ->where('status', 'approved')
                ->exists();

            if ($hasLeave) {
                throw new \Exception('لا يمكن تسجيل حضور لهذا الموظف في هذا التاريخ لأنه في إجازة مُعتمدة');
            }

            $lastFingerprint = FingerprintLog::where('employee_id', $entry['UserID'])
                ->whereDate('timestamp', $date)
                ->orderBy('timestamp', 'desc')
                ->first();

            if ($lastFingerprint) {
                $lastTimestamp = Carbon::parse($lastFingerprint->timestamp);
                if ($timestamp->diffInMinutes($lastTimestamp) < 60) {
                    Log::warning('Duplicate fingerprint within one hour ignored', [
                        'employee_id' => $entry['UserID'],
                        'timestamp' => $timestamp,
                        'last_timestamp' => $lastTimestamp
                    ]);
                    throw new \Exception('بصمة مكررة خلال ساعة، تم تجاهلها');
                }
            }

            // إعادة استخدام shiftStart و shiftEnd (تم تعريفها سابقًا)
            $shiftDurationMinutes = $shiftEnd ? $shiftStart->diffInMinutes($shiftEnd) : 480;
            $halfShiftDuration = $shiftDurationMinutes / 2;

            $existingAttendance = Attendance::where('employee_id', $employee->id)
                ->whereDate('date', $date)
                ->whereNotNull('check_in')
                ->whereNull('check_out')
                ->first();

            $action = null;
            if ($existingAttendance) {
                $action = 'check_out';
            } else {
                if ($currentTime->diffInMinutes($shiftStart) <= $halfShiftDuration || !$shiftEnd) {
                    $action = 'check_in';
                } else {
                    $action = 'check_out';
                }
            }

            // if ($action === 'check_in') {
            //     $this->checkForDuplicateCheckIn($entry['UserID'], $timestamp, $date);
            // }

            $fingerprintLog = FingerprintLog::create([
                'employee_id' => $entry['UserID'],
                'timestamp' => $rawTimestamp,
                'action' => $action,
                'device_ip' => $entry['DeviceIP'],
                'processed' => true,
            ]);

            if ($action === 'check_in') {
                $this->processCheckIn($employee, $shift, $date, $time);
            } else {
                $attendance = Attendance::where('employee_id', $employee->id)
                    ->whereDate('date', $date)
                    ->whereNull('check_out')
                    ->first();

                if ($attendance) {
                    $this->processCheckOut($employee, $shift, $date, $time);
                } else {
                    // معالجة تسجيل خروج بدون دخول
                    $metrics = $this->attendanceController->calculateAttendanceMetrics(
                        null,
                        $time,
                        substr($shift->start_time, 0, 5),
                        substr($shift->end_time, 0, 5),
                        Carbon::parse($date)
                    );

                    // تحديد الحالة بناءً على وقت الخروج
                    $status = 'early_departure'; // افتراضيًا انصراف مبكر
                    $absenceMinutes = $shiftDurationMinutes; // افتراض غياب كامل الوردية
                    if ($shiftEnd) {
                        $checkOutTime = Carbon::createFromFormat('H:i', $time);
                        $absenceMinutes = $shiftStart->diffInMinutes($checkOutTime); // دقائق العمل الفعلية
                        // إذا كان الخروج في نهاية الوردية أو بعدها (بحد أقصى 30 دقيقة)
                        if ($checkOutTime->diffInMinutes($shiftEnd) <= 30 || $checkOutTime >= $shiftEnd) {
                            $status = 'present'; // حضور عادي
                            $absenceMinutes = 0; // لا غياب
                        }
                    }

                    $attendance = Attendance::updateOrCreate(
                        [
                            'employee_id' => $employee->id,
                            'date' => $date
                        ],
                        [
                            'check_in' => null,
                            'check_out' => $time,
                            'status' => $metrics['status'] ?? $status,
                            'late_minutes' => $metrics['late_minutes'] ?? 0,
                            'absence_minutes' => $metrics['absence_minutes'] ?? $absenceMinutes,
                            'overtime_minutes' => $metrics['overtime_minutes'] ?? 0,
                            'notes' => 'انصراف عبر البصمة بدون حضور'
                        ]
                    );

                    $this->attendanceController->applyBonusesAndPenalties(
                        $attendance,
                        $employee,
                        $shift,
                        Carbon::parse($date)
                    );
                }
            }

            $responses[] = [
                'employee_id' => $entry['UserID'],
                'timestamp' => $rawTimestamp,
                'action' => $action,
                'message' => 'تم استقبال ومعالجة سجل البصمة بنجاح'
            ];
            

        } catch (\Exception $e) {
            Log::error('Error processing entry', [
                'entry' => $entry,
                'error' => $e->getMessage()
            ]);
            $responses[] = [
                'employee_id' => $entry['UserID'],
                'timestamp' => $rawTimestamp,
                'error' => 'خطأ أثناء معالجة السجل: ' . $e->getMessage()
            ];
        }
    }

    return $responses;
}
    /**
     * دالة مساعدة لتحليل الطابع الزمني
     */
    protected function parseTimestamp($rawTimestamp)
    {
        try {
            $timestamp = Carbon::createFromFormat('Y-m-d H:i:s', $rawTimestamp);
            if (!$timestamp) {
                throw new \Exception('Invalid timestamp format');
            }
            return $timestamp;
        } catch (\Exception $e) {
            return Carbon::parse($rawTimestamp);
        }
    }

    /**
     * دالة مساعدة للتحقق من الموظف وتاريخ التعيين
     */
    protected function validateEmployee($employeeId, $timestamp)
    {
        $employee = Employee::with('shift')->findOrFail($employeeId);
        $hireDate = Carbon::parse($employee->hire_date);
        
        if ($timestamp->lt($hireDate)) {
            Log::error('Attempt to register attendance before hire date', [
                'employee_id' => $employeeId,
                'hire_date' => $employee->hire_date,
                'attendance_date' => $timestamp->toDateString()
            ]);
            throw new \Exception('لا يمكن تسجيل حضور لهذا الموظف في هذا التاريخ لأنه قبل تاريخ تعيينه');
        }
        
        return $employee;
    }

    /**
     * دالة مساعدة للتحقق من وجود شيفت للموظف
     */
    protected function validateEmployeeShift($employee)
    {
        $shift = $employee->shift;
        if (!$shift) {
            Log::error('No shift assigned for employee', [
                'employee_id' => $employee->id
            ]);
            throw new \Exception('لم يتم تعيين شيفت لهذا الموظف');
        }
        
        return $shift;
    }

    /**
     * دالة مساعدة للتحقق من تكرار تسجيلات الدخول
     */
protected function checkForDuplicateCheckIn($employeeId, $timestamp, $date)
{
    // نشوف إذا كان في سجل حضور له check_in فعلي
    $hasValidCheckIn = Attendance::where('employee_id', $employeeId)
        ->whereDate('date', $date)
        ->whereNotNull('check_in')
        ->exists();

    if ($hasValidCheckIn) {
        Log::warning('Valid check_in already exists for this date', [
            'employee_id' => $employeeId,
            'date' => $date
        ]);
        throw new \Exception('يوجد سجل حضور لهذا الموظف في هذا التاريخ.');
    }
}
    /**
     * دالة مساعدة لمعالجة تسجيلات الدخول
     */
protected function processCheckIn($employee, $shift, $date, $time)
{
    $exists = Attendance::where('employee_id', $employee->id)
        ->whereDate('date', $date)
        ->whereNotNull('check_in')
        ->exists();

    if (!$exists) {
        $startTime = substr($shift->start_time, 0, 5);
        $endTime = $shift->end_time ? substr($shift->end_time, 0, 5) : null;

        $metrics = $this->attendanceController->calculateAttendanceMetrics(
            $time,
            null,
            $startTime,
            $endTime,
            Carbon::parse($date)
        );

        // اقرأ check_out القديم لو موجود
        $oldCheckOut = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->value('check_out');

        // تحديث أو إنشاء السجل
        $attendance = Attendance::updateOrCreate(
            [
                'employee_id' => $employee->id,
                'date' => $date
            ],
            [
                'check_in' => $time,
                'check_out' => $oldCheckOut, // ← لا تمسح check_out
                'status' => $metrics['status'],
                'late_minutes' => $metrics['late_minutes'],
                'absence_minutes' => $metrics['absence_minutes'],
                'overtime_minutes' => $metrics['overtime_minutes'],
                'notes' => 'حضور عبر البصمة'
            ]
        );

        // تطبيق المكافآت والجزاءات
        $this->attendanceController->applyBonusesAndPenalties(
            $attendance,
            $employee,
            $shift,
            Carbon::parse($date)
        );

        Log::info('Created or updated attendance record', [
            'employee_id' => $employee->id,
            'date' => $date,
            'check_in' => $time,
            'check_out' => $oldCheckOut,
            'status' => $metrics['status']
        ]);
    } else {
        Log::warning('Valid check_in already exists for this date', [
            'employee_id' => $employee->id,
            'date' => $date
        ]);
    }
}

    /**
     * دالة مساعدة لمعالجة تسجيلات الخروج
     */
    protected function processCheckOut($employee, $shift, $date, $time)
    {
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', $date)
            ->whereNotNull('check_in')
            ->whereNull('check_out')
            ->first();

        if ($attendance) {
            $attendance->check_out = $time;
            $metrics = $this->attendanceController->calculateAttendanceMetrics(
                $attendance->check_in,
                $attendance->check_out,
                substr($shift->start_time, 0, 5),
                substr($shift->end_time, 0, 5),
                Carbon::parse($date)
            );

            $attendance->status = $metrics['status'];
            $attendance->late_minutes = $metrics['late_minutes'];
            $attendance->absence_minutes = $metrics['absence_minutes'];
            $attendance->overtime_minutes = $metrics['overtime_minutes'];
            $attendance->notes = 'انصراف عبر البصمة';
            $attendance->save();

            // تطبيق المكافآت والجزاءات
            $this->attendanceController->applyBonusesAndPenalties(
                $attendance,
                $employee,
                $shift,
                Carbon::parse($date)
            );

            Log::info('Updated attendance record with check_out', [
                'employee_id' => $employee->id,
                'date' => $date,
                'check_out' => $attendance->check_out,
                'status' => $attendance->status
            ]);
        } else {
            Log::warning('No matching attendance record found for check_out', [
                'employee_id' => $employee->id,
                'date' => $date
            ]);
        }
    }

}