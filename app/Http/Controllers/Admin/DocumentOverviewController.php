<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DocumentOverviewController extends Controller
{
    public function __construct()
    {
        // تأكد أن المستخدم لديه صلاحية الإدارة العليا
        $this->middleware(function ($request, $next) {
            if (!in_array(Auth::user()->role, ['admin', 'super_admin', 'manager'])) {
                abort(403, 'غير مصرح لك بالوصول إلى هذه الصفحة');
            }
            return $next($request);
        });
    }

    /**
     * عرض جميع الوثائق (مرسلة ومستلمة)
     */
    public function index(Request $request)
    {
        // بناء الاستعلام الأساسي
        $query = Document::with(['sender', 'sender.profile', 'receipts', 'attachments'])
                    ->withCount(['attachments', 'replies']);

        // فلتر التاريخ
        $dateFrom = Carbon::parse($request->input('date_from', now()->startOfMonth()))->startOfDay();
        $dateTo = Carbon::parse($request->input('date_to', now()))->endOfDay();
        $query->whereBetween('issued_at', [$dateFrom, $dateTo]);

        // فلتر النوع (صادر/وارد)
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // فلتر القسم
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }

        // فلتر المرسل
        if ($request->filled('sender')) {
            $query->where('sender_id', $request->sender);
        }

        // فلتر المستلم (إذا كان واردة)
        if ($request->filled('recipient')) {
            $query->whereJsonUser('recipient_ids', $request->recipient);
        }

        // فلتر حالة القراءة
        if ($request->filled('read_status')) {
            if ($request->read_status === 'read') {
                $query->whereHas('receipts', function ($q) {
                    $q->whereNotNull('read_at');
                });
            } elseif ($request->read_status === 'unread') {
                $query->whereHas('receipts', function ($q) {
                    $q->whereNull('read_at');
                });
            }
        }

        $documents = $query->orderBy('issued_at', 'desc')->paginate(50);

        // بيانات الفلاتر
        $senders = User::whereHas('sentDocuments')->get();
        $departments = Document::distinct()->pluck('department')->filter();
        $allUsers = User::all();

        return view('admin.documents_overview', compact(
            'documents', 
            'senders', 
            'departments', 
            'allUsers'
        ));
    }

    /**
     * عرض وثيقة محددة (للإطلاع فقط)
     */
    public function show(Document $document)
    {
        // تحميل جميع العلاقات المطلوبة
        $document->load([
            'sender.profile',
            'attachments',
            'replies.user.profile',
            'replies.attachments',
            'receipts.user.profile'
        ]);

        return view('admin.document_view', compact('document'));
    }

    /**
     * إحصائيات سريعة
     */
    public function stats()
    {
        $stats = [
            'total_documents' => Document::count(),
            'sent_documents' => Document::where('type', 'صادر')->count(),
            'received_documents' => Document::where('type', 'واردة')->count(),
            'documents_today' => Document::whereDate('created_at', today())->count(),
            'documents_this_month' => Document::whereMonth('created_at', now()->month)->count(),
            'unread_documents' => \App\Models\DocumentReceipt::whereNull('read_at')->count(),
        ];

        return response()->json($stats);
    }
}