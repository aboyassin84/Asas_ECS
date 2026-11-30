<?php

namespace App\Http\Controllers;

use App\Models\BookReturn;
use App\Models\BookStock;
use App\Models\BookType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookReturnController extends Controller
{
    /**
     * عرض صفحة إدارة إرجاع الدفاتر
     */
    public function index()
    {
        $pendingReturns = BookReturn::with(['bookType', 'bookTransaction'])
            ->pending()
            ->orderBy('employee_name')
            ->orderBy('received_date')
            ->get();

        $returnedBooks = BookReturn::with(['bookType', 'bookTransaction'])
            ->returned()
            ->orderBy('return_date', 'desc')
            ->orderBy('employee_name')
            ->get();

        return view('Books.book-returns', compact('pendingReturns', 'returnedBooks'));
    }

    /**
     * تسجيل إرجاع الدفاتر
     */
    public function store(Request $request)
{
    $request->validate([
        'book_return_id' => 'required|exists:book_returns,id',
        'returned_books_count' => 'required|integer|min:1',
        'return_date' => 'required|date',
        'notes' => 'nullable|string'
    ]);

    DB::beginTransaction();
    try {
        $bookReturn = BookReturn::lockForUpdate()->findOrFail($request->book_return_id);
        $bookType = $bookReturn->bookType;
        
        // التحقق من العدد المتبقي
        $remainingBooks = $bookReturn->books_count - $bookReturn->returned_books_count;
        if ($request->returned_books_count > $remainingBooks) {
            DB::rollBack();
            return response()->json([
                'error' => 'العدد المطلوب (' . $request->returned_books_count . ') يتجاوز المتبقي: ' . $remainingBooks
            ], 422);
        }

        // حساب السريالات المرتجعة
        $perBook = $bookType->serials_per_book;
        
        // أول سريال للإرجاع = بداية السريالات + (ما تم إرجاعه سابقاً × السريالات لكل دفتر)
        $returnedStartSerial = $bookReturn->start_serial + ($bookReturn->returned_books_count * $perBook);
        $returnedEndSerial = $returnedStartSerial + ($request->returned_books_count * $perBook) - 1;

        // تحديث سجل الإرجاع
        $newReturnedCount = $bookReturn->returned_books_count + $request->returned_books_count;
        
        $bookReturn->update([
            'returned_books_count' => $newReturnedCount,
            'returned_start_serial' => $bookReturn->returned_start_serial ? 
                min($bookReturn->returned_start_serial, $returnedStartSerial) : $returnedStartSerial,
            'returned_end_serial' => $returnedEndSerial,
            'return_date' => $request->return_date,
            'is_returned' => $newReturnedCount >= $bookReturn->books_count,
            'notes' => $request->notes
        ]);

        $stock = BookStock::lockForUpdate()->firstOrCreate(
            ['book_type_id' => $bookReturn->book_type_id],
            ['total_books' => 0, 'next_serial' => 1]
        );
        $stock->total_books += (int) $request->returned_books_count;
        $stock->save();

        DB::commit();
        return response()->json([
            'success' => 'تم إرجاع ' . $request->returned_books_count . ' دفتر بنجاح. السريالات: ' . 
                        number_format($returnedStartSerial) . ' - ' . number_format($returnedEndSerial)
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => 'حدث خطأ: ' . $e->getMessage()], 500);
    }
}
    /**
     * إحصائيات سريعة
     */
   public function getStats()
{
    $totalPending = BookReturn::pending()->count(); // عدد السجلات المعلقة
    $totalReturned = BookReturn::returned()->count(); // عدد السجلات المسلمة
    
    // 🔥 حساب إجمالي الدفاتر المعلقة (ليس السجلات)
    $totalPendingBooks = BookReturn::pending()
        ->get()
        ->sum(function($return) {
            return $return->books_count - $return->returned_books_count;
        });
    
    $pendingEmployees = BookReturn::pending()->distinct('employee_name')->count('employee_name');

    return response()->json([
        'total_pending' => $totalPending, // عدد السجلات
        'total_pending_books' => $totalPendingBooks, // 🔥 عدد الدفاتر الفعلية
        'total_returned' => $totalReturned,
        'pending_employees' => $pendingEmployees
    ]);
}
}