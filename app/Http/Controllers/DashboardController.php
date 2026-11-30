<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentReceipt;
use App\Models\Reply;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $currentMonth = Carbon::now()->startOfMonth();

        // إجمالي الوثائق المرسلة هذا الشهر
        $sentDocumentsCount = Document::where('sender_id', $user->id)
            ->where('created_at', '>=', $currentMonth)
            ->count();

        // إجمالي الوثائق المستقبلة هذا الشهر (Inbox) - تم التصحيح
        $receivedDocumentsCount = Document::whereHas('receipts', function ($query) use ($user, $currentMonth) {
            $query->where('user_id', $user->id)
                  ->where('recipient_type', 'to')
                  ->where('received_at', '>=', $currentMonth);
        })->count();

        // إجمالي الردود هذا الشهر
        $repliesCount = Reply::where('user_id', $user->id)
            ->where('created_at', '>=', $currentMonth)
            ->count();

        // إجمالي وثائق CC هذا الشهر - تم التصحيح
        $ccDocumentsCount = Document::whereJsonUser('cc_recipients', $user->id)
            ->where('created_at', '>=', $currentMonth)
            ->count();

        // إحصائيات حسب الفئات
        $categoriesCount = Document::where('created_at', '>=', $currentMonth)
            ->groupBy('category')
            ->selectRaw('category, COUNT(*) as count')
            ->pluck('count', 'category')
            ->toArray();

        // أحدث الوثائق المرسلة (آخر 5)
        $latestSentDocuments = Document::where('sender_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['id', 'title', 'document_number', 'created_at']);

        // أحدث الوثائق المستقبلة (آخر 5) - Inbox فقط
        $latestReceivedDocuments = Document::whereHas('receipts', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->where('recipient_type', 'to');
        })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['id', 'title', 'document_number', 'created_at']);

        // أحدث وثائق CC (آخر 5)
        $latestCCDocuments = Document::whereJsonUser('cc_recipients', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['id', 'title', 'document_number', 'created_at']);

        // بيانات للرسم البياني
        $dailyData = $this->getDailyStatistics($user->id);

        // حساب الوثائق غير المقروءة - جميع الوثائق غير المقروءة بغض النظر عن الشهر
        $unreadInboxCount = Document::whereHas('receipts', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->where('recipient_type', 'to')
                  ->whereNull('read_at');
        })->count();

        $unreadCCCount = Document::whereJsonUser('cc_recipients', $user->id)
        ->whereDoesntHave('receipts', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->whereNotNull('read_at');
        })
        ->count();

        // إضافة حالة القراءة للوثائق المعروضة
        $this->addReadStatusToDocuments($latestReceivedDocuments, $user->id);
        $this->addReadStatusToDocuments($latestCCDocuments, $user->id);

        return view('dashboard', compact(
            'sentDocumentsCount',
            'receivedDocumentsCount',
            'repliesCount',
            'ccDocumentsCount',
            'categoriesCount',
            'latestSentDocuments',
            'latestReceivedDocuments',
            'latestCCDocuments',
            'dailyData',
            'unreadInboxCount',
            'unreadCCCount'
        ));
    }

    private function getDailyStatistics($userId)
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();
        $daysInMonth = $start->daysInMonth;

        $dayExpression = function (string $column) {
            return DB::getDriverName() === 'sqlite'
                ? "CAST(strftime('%d', {$column}) AS INTEGER)"
                : "DAY({$column})";
        };

        $createdDay = $dayExpression('created_at');
        $receivedDay = $dayExpression('received_at');

        $sentByDay = Document::query()
            ->where('sender_id', $userId)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw("{$createdDay} as day, COUNT(*) as aggregate")
            ->groupBy(DB::raw($createdDay))
            ->pluck('aggregate', 'day');

        $receivedByDay = DocumentReceipt::query()
            ->where('user_id', $userId)
            ->where('recipient_type', 'to')
            ->whereBetween('received_at', [$start, $end])
            ->selectRaw("{$receivedDay} as day, COUNT(DISTINCT document_id) as aggregate")
            ->groupBy(DB::raw($receivedDay))
            ->pluck('aggregate', 'day');

        $ccByDay = Document::query()
            ->whereJsonUser('cc_recipients', $userId)
            ->whereBetween('created_at', [$start, $end])
            ->selectRaw("{$createdDay} as day, COUNT(*) as aggregate")
            ->groupBy(DB::raw($createdDay))
            ->pluck('aggregate', 'day');

        $dailyData = [
            'labels' => [],
            'sent' => [],
            'received' => [],
            'cc' => [],
        ];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dailyData['labels'][] = $day;
            $dailyData['sent'][] = (int) ($sentByDay[$day] ?? 0);
            $dailyData['received'][] = (int) ($receivedByDay[$day] ?? 0);
            $dailyData['cc'][] = (int) ($ccByDay[$day] ?? 0);
        }

        return $dailyData;
    }

    private function addReadStatusToDocuments($documents, $userId)
    {
        // جلب جميع الـ receipts لهذه الوثائق دفعة واحدة لتحسين الأداء
        $documentIds = $documents->pluck('id');
        
        $receipts = DocumentReceipt::whereIn('document_id', $documentIds)
            ->where('user_id', $userId)
            ->get()
            ->keyBy('document_id');

        foreach ($documents as $document) {
            $receipt = $receipts->get($document->id);
            
            if ($receipt) {
                $document->is_unread = is_null($receipt->read_at);
            } else {
                // إذا لم يكن هناك receipt، تعتبر غير مقروءة
                $document->is_unread = true;
            }
        }
    }
}