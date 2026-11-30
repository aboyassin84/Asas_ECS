<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReminderController extends Controller
{
    public function index(Request $request)
    {
        // فلتر التاريخ - افتراضيًا من بداية الشهر الحالي لنهايته
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // التنبيهات النشطة (غير المكتملة) مع pagination وفلتر التاريخ
        $activeReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->whereBetween('remind_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('remind_at')
            ->paginate(10)
            ->withQueryString();
        
        // التنبيهات المكتملة مع فلتر التاريخ
        $completedReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', true)
            ->whereBetween('remind_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('updated_at', 'desc')
            ->get();
        
        // إحصائيات الشهر الحالي فقط
        $currentMonthStart = Carbon::now()->startOfMonth();
        $currentMonthEnd = Carbon::now()->endOfMonth();
        
        $monthlyReminders = Reminder::where('user_id', Auth::id())
            ->whereBetween('remind_at', [$currentMonthStart, $currentMonthEnd])
            ->get();
            
        $monthlyTotal = $monthlyReminders->count();
        $monthlyCompleted = $monthlyReminders->where('is_completed', true)->count();
            
        return view('reminders.index', compact(
            'activeReminders', 
            'completedReminders',
            'monthlyTotal', 
            'monthlyCompleted',
            'startDate',
            'endDate'
        ));
    }

    public function notifications()
    {
        // التنبيهات المتأخرة (المستحقة الآن)
        $overdueReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->where('remind_at', '<', now())
            ->orderBy('remind_at')
            ->get();

        // التنبيهات القادمة خلال الـ 24 ساعة القادمة
        $upcomingReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->whereBetween('remind_at', [now(), now()->addHours(24)])
            ->orderBy('remind_at')
            ->get();

        return view('reminders.notifications', compact('upcomingReminders', 'overdueReminders'));
    }

    public function getUpcomingReminders()
{
    $reminders = Reminder::where('user_id', Auth::id())
        ->where('is_completed', false)
        ->whereBetween('remind_at', [now(), now()->addHours(24)])
        ->orderBy('remind_at')
        ->get()
        ->map(function ($reminder) {
            $minutes = (int) round(($reminder->remind_at->getTimestamp() - now()->getTimestamp()) / 60);

            if ($minutes < 60) {
                $timeText = 'بعد ' . max(0, $minutes) . ' دقيقة';
                $type = 'soon';
            } elseif ($minutes < 24 * 60) {
                $timeText = 'بعد ' . intdiv($minutes, 60) . ' ساعة';
                $type = 'upcoming';
            } else {
                $timeText = 'غداً ' . $reminder->remind_at->format('H:i');
                $type = 'tomorrow';
            }

            return [
                'id' => $reminder->id,
                'title' => $reminder->title,
                'description' => $reminder->description,
                'time' => $reminder->remind_at->format('H:i'),
                'date' => $reminder->remind_at->format('Y-m-d'),
                'time_text' => $timeText,
                'type' => $type,
                'is_urgent' => $minutes <= 60,
            ];
        });

    return response()->json($reminders);
}

      public function getUrgentReminders()
    {
        $now = Carbon::now();

        $urgentReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->where('remind_at', '<=', $now->copy()->addMinutes(30))
            ->orderBy('remind_at')
            ->limit(20)
            ->get()
            ->map(function ($reminder) use ($now) {
                $remindTime = $reminder->remind_at instanceof Carbon
                    ? $reminder->remind_at
                    : Carbon::parse($reminder->remind_at);
                $minutes = (int) round(($remindTime->getTimestamp() - $now->getTimestamp()) / 60);

                if ($minutes < 0) {
                    $late = abs($minutes);
                    $timeText = $late < 60
                        ? 'مستحق الآن — تأخر ' . $late . ' دقيقة'
                        : 'مستحق الآن — تأخر ' . intdiv($late, 60) . ' ساعة';
                    $type = 'urgent';
                } elseif ($minutes <= 5) {
                    $timeText = 'خلال ' . $minutes . ' دقائق';
                    $type = 'urgent';
                } else {
                    $timeText = 'خلال ' . $minutes . ' دقيقة';
                    $type = 'soon';
                }

                return [
                    'id' => $reminder->id,
                    'title' => $reminder->title,
                    'description' => $reminder->description,
                    'time_text' => $timeText,
                    'type' => $type,
                    'is_urgent' => true,
                    'remind_at' => $remindTime->toIso8601String(),
                    'is_past' => $minutes < 0,
                ];
            })
            ->values();

        return response()->json($urgentReminders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'remind_date' => 'required|date',
            'remind_time' => 'required',
        ]);

        $remind_at = $request->remind_date . ' ' . $request->remind_time;

        Reminder::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'remind_at' => $remind_at,
            'is_recurring' => $request->has('is_recurring'),
            'recurrence_type' => $request->recurrence_type,
            'recurrence_interval' => max(1, (int) $request->input('recurrence_interval', 1)),
        ]);

        return redirect()->route('reminders.index')->with('success', 'تم إضافة التنبيه بنجاح');
    }

    public function update(Request $request, $id)
    {
        $reminder = Reminder::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'remind_date' => 'required|date',
            'remind_time' => 'required',
        ]);

        $remind_at = $request->remind_date . ' ' . $request->remind_time;

        $reminder->update([
            'title' => $request->title,
            'description' => $request->description,
            'remind_at' => $remind_at,
            'is_recurring' => $request->has('is_recurring'),
            'recurrence_type' => $request->recurrence_type,
            'recurrence_interval' => max(1, (int) $request->input('recurrence_interval', $reminder->recurrence_interval ?: 1)),
        ]);

        return redirect()->route('reminders.index')->with('success', 'تم تحديث التنبيه بنجاح');
    }

    public function destroy($id)
    {
        $reminder = Reminder::where('user_id', Auth::id())->findOrFail($id);
        $reminder->delete();

        return redirect()->route('reminders.index')->with('success', 'تم حذف التنبيه بنجاح');
    }

   public function markAsDone(Request $request, $id)
{
    $reminder = Reminder::where('user_id', Auth::id())->findOrFail($id);

    $reminder->update(['is_completed' => true]);

    if ($reminder->is_recurring) {
        $nextReminder = $reminder->duplicateForNextOccurrence();
        $nextReminder->save();
    }

    if ($request->expectsJson() || $request->ajax()) {
        return response()->json(['success' => true]);
    }

    return redirect()->route('reminders.index')->with('success', 'تم تحديد التنبيه كمكتمل');
}
}