<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentReceipt;
use App\Models\Reply;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function hrDashboard()
    {
        // 👔 تقارير المديرين
        $responseRates = $this->getResponseRates();
        $unreadDocuments = $this->getUnreadDocuments();

        // 👩‍💼 تقارير الموارد البشرية
        $monthlyHirings = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%تعيين%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        $lastMonthHirings = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%تعيين%')
            ->whereMonth('issued_at', now()->subMonth()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        $hiringsByDepartment = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%تعيين%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->with('sender.profile')
            ->get()
            ->groupBy(function ($doc) {
                return $doc->sender->profile?->department ?? 'غير محدد';
            })
            ->map->count();

        // ✅ إصلاح: استخدام array access بدلاً من object access
        $hiringsByTitle = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%تعيين%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->pluck('data')
            ->filter(function ($data) {
                return is_array($data) && isset($data['job_title']);
            })
            ->pluck('job_title')
            ->filter()
            ->countBy();

        $monthlyEndings = Document::where('category', 'موارد بشرية')
            ->where(function ($q) {
                $q->where('title', 'like', '%إنهاء%')->orWhere('title', 'like', '%إخلاء%');
            })
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        $lastMonthEndings = Document::where('category', 'موارد بشرية')
            ->where(function ($q) {
                $q->where('title', 'like', '%إنهاء%')->orWhere('title', 'like', '%إخلاء%');
            })
            ->whereMonth('issued_at', now()->subMonth()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        // ✅ إصلاح: استخدام array access
        $endingsByReason = Document::where('category', 'موارد بشرية')
            ->where(function ($q) {
                $q->where('title', 'like', '%إنهاء%')->orWhere('title', 'like', '%إخلاء%');
            })
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->pluck('data')
            ->filter(function ($data) {
                return is_array($data) && isset($data['reason']);
            })
            ->pluck('reason')
            ->filter()
            ->countBy();

        $monthlyPermissions = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%انصراف%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        $topPermissionUsers = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%انصراف%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->with('sender.profile')
            ->get()
            ->groupBy('sender.id')
            ->map(function ($documents, $userId) {
                $user = $documents->first()->sender;
                return $user->profile?->official_name ?? $user->name;
            })
            ->countBy()
            ->sortDesc()
            ->take(5);

        // ✅ إصلاح: استخدام array access
        $topPermissionReasons = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%انصراف%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->pluck('data')
            ->filter(function ($data) {
                return is_array($data) && isset($data['permission_reason']);
            })
            ->pluck('permission_reason')
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take(5);

        // ✅ إصلاح: استخدام array access مع فحص وجود المفاتيح
        $avgPermissionDuration = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%انصراف%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->filter(function ($doc) {
                return is_array($doc->data) &&
                    isset($doc->data['start_time']) &&
                    isset($doc->data['end_time']);
            })
            ->avg(function ($doc) {
                $start = Carbon::parse($doc->data['start_time'] ?? '00:00');
                $end = Carbon::parse($doc->data['end_time'] ?? '00:00');
                return $start->diffInHours($end);
            }) ?? 0;

        // ✅ إصلاح: استخدام array access مع فحص وجود المفاتيح
        $avgServiceDuration = Document::where('category', 'موارد بشرية')
            ->where(function ($q) {
                $q->where('title', 'like', '%إنهاء%')->orWhere('title', 'like', '%إخلاء%');
            })
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->filter(function ($doc) {
                return is_array($doc->data) &&
                    isset($doc->data['start_date']) &&
                    isset($doc->data['end_date']);
            })
            ->avg(function ($doc) {
                $start = Carbon::parse($doc->data['start_date']);
                $end = Carbon::parse($doc->data['end_date']);
                return $start->diffInMonths($end);
            }) ?? 0;

        // 📈 تقارير المدير العام
        $dailyDocuments = Document::whereDate('issued_at', today())->count();
        $totalDocuments = Document::count();
        $totalReplies = Reply::count();
        $completionRate = $totalDocuments > 0 ? round(($totalReplies / $totalDocuments) * 100, 1) : 0;
        $totalPending = $unreadDocuments->count(); 
        $delayedReplies = Reply::where('created_at', '<', now()->subHours(48))->count();

        $departmentsActivity = User::with(['profile', 'replies.document:id,issued_at'])
            ->withCount(['sentDocuments', 'replies'])
            ->whereHas('profile')
            ->get()
            ->groupBy(function ($user) {
                return $user->profile->department ?? 'غير محدد';
            })
            ->map(function ($users) {
                $avgResponse = $users->flatMap(function ($user) {
                    return $user->replies->map(function ($reply) {
                        $doc = $reply->document;
                        if (! $doc || ! $doc->issued_at) {
                            return null;
                        }

                        return $reply->created_at->diffInHours($doc->issued_at);
                    })->filter();
                })->avg() ?? 0;

                return [
                    'sent' => $users->sum('sent_documents_count'),
                    'replies' => $users->sum('replies_count'),
                    'avg_response_hours' => round($avgResponse, 1)
                ];
            });

        $criticalAlerts = collect();
        $warningAlerts = collect();

        if ($totalPending > 10) {
            $criticalAlerts->push("هناك {$totalPending} وثيقة معلقة — تحتاج متابعة عاجلة!");
        }
        if ($delayedReplies > 5) {
            $warningAlerts->push("هناك {$delayedReplies} ردود متأخرة (>48 ساعة) — تحتاج متابعة.");
        }
        if ($monthlyEndings > $lastMonthEndings) {
            $warningAlerts->push("زيادة في إنهاء الخدمة هذا الشهر — تحتاج مراجعة أسباب الدوران.");
        }

        return view('reports.hr_dashboard', compact(
            'responseRates',
            'unreadDocuments',
            'monthlyHirings',
            'lastMonthHirings',
            'hiringsByDepartment',
            'hiringsByTitle',
            'monthlyEndings',
            'lastMonthEndings',
            'endingsByReason',
            'avgServiceDuration',
            'monthlyPermissions',
            'topPermissionUsers',
            'topPermissionReasons',
            'avgPermissionDuration',
            'dailyDocuments',
            'completionRate',
            'totalPending',
            'delayedReplies',
            'departmentsActivity',
            'criticalAlerts',
            'warningAlerts'
        ));
    }
    private function getResponseRates()
    {
        $replies = Reply::with('user.profile', 'document')
            ->whereHas('document', function ($q) {
                $q->where('issued_at', '>=', now()->subDays(30));
            })
            ->get()
            ->groupBy('user_id');

        $rates = [];
        foreach ($replies as $userId => $userReplies) {
            $user = $userReplies->first()->user;
            $userName = $user->profile?->official_name ?? $user->name;

            $within_24 = $userReplies->filter(function ($reply) {
                return $reply->created_at->diffInHours($reply->document->issued_at) <= 24;
            })->count();

            $within_48 = $userReplies->filter(function ($reply) {
                $hours = $reply->created_at->diffInHours($reply->document->issued_at);
                return $hours > 24 && $hours <= 48;
            })->count();

            $over_48 = $userReplies->filter(function ($reply) {
                return $reply->created_at->diffInHours($reply->document->issued_at) > 48;
            })->count();

            $rates[$userName] = [
                'within_24' => $within_24,
                'within_48' => $within_48,
                'over_48' => $over_48,
                'total' => $userReplies->count()
            ];
        }

        // ترتيب حسب المعدل
        uasort($rates, function ($a, $b) {
            $rateA = $a['total'] > 0 ? ($a['within_24'] + $a['within_48']) / $a['total'] : 0;
            $rateB = $b['total'] > 0 ? ($b['within_24'] + $b['within_48']) / $b['total'] : 0;
            return $rateB <=> $rateA;
        });

        return $rates;
    }
    private function getPendingDocuments()
    {
        return Document::where('issued_at', '<=', now()->subHours(48))
            ->whereDoesntHave('replies')
            ->with('sender')
            ->latest('issued_at')
            ->take(10)
            ->get();
    }
    private function getUnreadDocuments()
    {
        return Document::whereHas('receipts', function ($query) {
                $query->whereNull('read_at')
                      ->where('recipient_type', 'to');
            })
            ->with(['sender', 'receipts' => function ($query) {
                $query->whereNull('read_at')->with('user.profile');
            }, 'attachments'])
            ->withCount(['attachments', 'replies'])
            ->latest('issued_at')
            ->get()
            ->map(function ($document) {
                // إضافة المستلمين الذين لم يقرأوا
                $document->unread_recipients = $document->receipts
                    ->whereNull('read_at')
                    ->map(function ($receipt) {
                        return [
                            'name' => $receipt->user->profile?->official_name ?? $receipt->user->name,
                            'user_id' => $receipt->user_id
                        ];
                    })
                    ->values();
                
                return $document;
            });
    }
    
    
    
    /**
     * تقرير أداء الموظفين - النسخة المبسطة المصححة
     */
    public function employeesPerformance(Request $request)
    {
        // فلتر التاريخ
        $dateFrom = Carbon::parse($request->input('date_from', now()->subDays(30)))->startOfDay();
        $dateTo = Carbon::parse($request->input('date_to', now()))->endOfDay();

        $users = User::with('profile')
            ->whereNot('role', 'admin')
            ->get();

        $statsByUser = $this->getUsersPerformanceStats($users->pluck('id')->all(), $dateFrom, $dateTo);
        $lastReadDates = $this->getLastReadDates($users->pluck('id')->all());

        $performanceData = [];

        foreach ($users as $user) {
            $userStats = $statsByUser[$user->id] ?? [
                'sent_count' => 0,
                'received_as_to' => 0,
                'received_as_cc' => 0,
                'total_received' => 0,
                'read_count' => 0,
                'unread_count' => 0,
                'replies_sent' => 0,
            ];

            $readRate = 0;
            if ($userStats['total_received'] > 0) {
                $actuallyRead = $userStats['total_received'] - $userStats['unread_count'];
                $readRate = round(($actuallyRead / $userStats['total_received']) * 100, 1);
                $readRate = min(100, max(0, $readRate));
            }

            $performanceData[] = [
                'user' => $user,
                'sent_count' => $userStats['sent_count'],
                'received_count' => $userStats['total_received'],
                'read_count' => $userStats['read_count'],
                'unread_count' => $userStats['unread_count'],
                'replies_sent' => $userStats['replies_sent'],
                'read_rate' => $readRate,
                'last_read_date' => $lastReadDates[$user->id] ?? null,
                'debug_info' => $userStats,
                'performance_level' => $this->getSimplePerformanceLevel($readRate, $userStats['total_received']),
            ];
        }

        // الترتيب حسب نسبة القراءة
        usort($performanceData, function($a, $b) {
            return $b['read_rate'] <=> $a['read_rate'];
        });

        return view('reports.employees_performance_debug', compact(
            'performanceData', 'dateFrom', 'dateTo'
        ));
    }
    public function inspectUser(Request $request, $userId)
    {
        $user = User::with('profile')->findOrFail($userId);
        $dateFrom = Carbon::parse($request->input('date_from', now()->subDays(30)))->startOfDay();
        $dateTo = Carbon::parse($request->input('date_to', now()))->endOfDay();

        $userStats = $this->getUserPerformanceStats($user->id, $dateFrom, $dateTo);

        $sentDocuments = Document::query()
            ->where('sender_id', $user->id)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->latest()
            ->get(['id', 'document_number', 'title', 'created_at']);

        $receivedDocuments = Document::query()
            ->where(function ($query) use ($user) {
                $query->whereJsonUser('recipient_ids', $user->id)
                    ->orWhere(function ($inner) use ($user) {
                        $inner->whereJsonUser('cc_recipients', $user->id);
                    });
            })
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->latest()
            ->get(['id', 'document_number', 'title', 'created_at']);

        $userReceipts = DocumentReceipt::with('document:id,document_number,title')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('reports.user_inspection', compact(
            'user',
            'userStats',
            'sentDocuments',
            'receivedDocuments',
            'userReceipts'
        ));
    }

    /**
     * تحديد مستوى الأداء المبسط (بدون نقاط)
     */
    private function getSimplePerformanceLevel($readRate, $receivedCount)
    {
        if ($receivedCount == 0) {
            return ['لا توجد مراسلات', 'secondary', 'fas fa-envelope'];
        } elseif ($readRate >= 80) {
            return ['ممتاز', 'success', 'fas fa-star'];
        } elseif ($readRate >= 60) {
            return ['جيد', 'info', 'fas fa-thumbs-up'];
        } elseif ($readRate >= 40) {
            return ['متوسط', 'warning', 'fas fa-chart-line'];
        } elseif ($readRate > 0) {
            return ['ضعيف', 'danger', 'fas fa-exclamation-triangle'];
        } else {
            return ['لم يقرأ', 'dark', 'fas fa-envelope'];
        }
    }
    /**
     * إحصائيات أداء المستخدم المحسنة
     */
    public function getUserPerformanceStats($userId, $dateFrom, $dateTo)
    {
        return $this->getUsersPerformanceStats([$userId], $dateFrom, $dateTo)[$userId];
    }

    private function getUsersPerformanceStats(array $userIds, $dateFrom, $dateTo): array
    {
        $empty = [
            'sent_count' => 0,
            'received_as_to' => 0,
            'received_as_cc' => 0,
            'total_received' => 0,
            'read_count' => 0,
            'unread_count' => 0,
            'replies_sent' => 0,
        ];

        $stats = [];
        foreach ($userIds as $userId) {
            $stats[$userId] = $empty;
        }

        if ($userIds === []) {
            return $stats;
        }

        $sent = Document::query()
            ->whereIn('sender_id', $userIds)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('sender_id, COUNT(*) as aggregate')
            ->groupBy('sender_id')
            ->pluck('aggregate', 'sender_id');

        $read = DocumentReceipt::query()
            ->whereIn('user_id', $userIds)
            ->whereNotNull('read_at')
            ->whereBetween('read_at', [$dateFrom, $dateTo])
            ->selectRaw('user_id, COUNT(*) as aggregate')
            ->groupBy('user_id')
            ->pluck('aggregate', 'user_id');

        $replies = Reply::query()
            ->whereIn('user_id', $userIds)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->selectRaw('user_id, COUNT(*) as aggregate')
            ->groupBy('user_id')
            ->pluck('aggregate', 'user_id');

        $unread = DocumentReceipt::query()
            ->whereIn('user_id', $userIds)
            ->whereNull('read_at')
            ->selectRaw('user_id, COUNT(*) as aggregate')
            ->groupBy('user_id')
            ->pluck('aggregate', 'user_id');

        $documents = Document::query()
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->get(['id', 'recipient_ids', 'cc_recipients']);

        foreach ($documents as $document) {
            $toIds = array_map('intval', $document->recipient_ids ?? []);
            $ccIds = array_map('intval', $document->cc_recipients ?? []);

            foreach ($userIds as $userId) {
                if (in_array((int) $userId, $toIds, true)) {
                    $stats[$userId]['received_as_to']++;
                }
                if (in_array((int) $userId, $ccIds, true)) {
                    $stats[$userId]['received_as_cc']++;
                }
            }
        }

        foreach ($userIds as $userId) {
            $stats[$userId]['sent_count'] = (int) ($sent[$userId] ?? 0);
            $stats[$userId]['read_count'] = (int) ($read[$userId] ?? 0);
            $stats[$userId]['replies_sent'] = (int) ($replies[$userId] ?? 0);
            $stats[$userId]['unread_count'] = (int) ($unread[$userId] ?? 0);
            $stats[$userId]['total_received'] = $stats[$userId]['received_as_to'] + $stats[$userId]['received_as_cc'];
        }

        return $stats;
    }

    private function getLastReadDate($userId)
    {
        return $this->getLastReadDates([$userId])[$userId] ?? null;
    }

    private function getLastReadDates(array $userIds): array
    {
        if ($userIds === []) {
            return [];
        }

        return DocumentReceipt::query()
            ->whereIn('user_id', $userIds)
            ->whereNotNull('read_at')
            ->selectRaw('user_id, MAX(read_at) as last_read_at')
            ->groupBy('user_id')
            ->pluck('last_read_at', 'user_id')
            ->map(fn ($date) => $date ? Carbon::parse($date)->format('Y-m-d H:i') : null)
            ->all();
    }
}