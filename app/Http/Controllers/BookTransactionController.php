<?php

namespace App\Http\Controllers;

use App\Models\BookType;
use App\Models\BookStock;
use App\Models\BookTransaction;
use App\Models\BookReturn;
use App\Support\BookSerialLocator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BookTransactionController extends Controller
{
    private function getLocations()
    {
        return [
            'المركز الرئيسي',
            'عمارات قنفودة',
            'الخلاطة',
            'الأليات و النقليات',
            'خط 1200 بوعطني',
            'المراسم',
            'المراسم',
            'معسكر 3.5 - بنينا',
            'مشروع الكلية العسكرية - توكرة',
            'عمارات الجبل 552 وحدة'
        ];
    }

    public function index()
    {
        $bookTypes = BookType::all();
        $existingTypeIds = BookStock::query()->pluck('book_type_id');
        foreach ($bookTypes as $type) {
            if (! $existingTypeIds->contains($type->id)) {
                BookStock::create([
                    'book_type_id' => $type->id,
                    'total_books' => 0,
                    'next_serial' => 1,
                ]);
            }
        }
        $stocks = BookStock::with('bookType')->get();
        $locations = $this->getLocations();

        return view('Books.book-transactions', compact('stocks', 'locations'));
    }

    public function reports(Request $request)
    {
        $query = BookTransaction::with(['bookType', 'user'])
            ->orderBy('date', 'desc')
            ->orderBy('created_at', 'desc');

        // البحث حسب الفرع/الموقع
        if ($request->filled('location')) {
            $query->where('location', $request->location);
        }

        // البحث حسب اسم المستلم
        if ($request->filled('recipient')) {
            $query->where('recipient', 'like', '%' . $request->recipient . '%');
        }

        // البحث حسب النوع
        if ($request->filled('book_type_id')) {
            $query->where('book_type_id', $request->book_type_id);
        }

        // البحث حسب التاريخ - Default من أول الشهر الحالي
        $fromDate = $request->filled('from_date') ? $request->from_date : Carbon::now()->startOfMonth()->format('Y-m-d');
        $toDate = $request->filled('to_date') ? $request->to_date : Carbon::now()->format('Y-m-d');
        
        $query->whereBetween('date', [$fromDate, $toDate]);

        // البحث حسب السريال
        $serialResults = [];
        $showGeneralResults = true;

        if ($request->filled('serial_search')) {
            $request->validate([
                'book_type_id' => 'required|exists:book_types,id',
                'serial_search' => 'required|integer|min:1',
            ], [
                'book_type_id.required' => 'اختر نوع الدفتر قبل البحث بالسريال.',
            ]);

            $serialResults = app(BookSerialLocator::class)
                ->locate((int) $request->serial_search, (int) $request->book_type_id);

            $showGeneralResults = false;
        }

        $transactions = $showGeneralResults ? $query->paginate(50) : collect();
        $bookTypes = BookType::all();
        $locations = $this->getLocations();

        // تجميع المعاملات للطباعة الذكية
        $printableGroups = [];
        if ($showGeneralResults) {
            // نستخدم نفس الـ query الأساسي بدون pagination
            $allTransactionsQuery = BookTransaction::with(['bookType', 'user'])
                ->whereBetween('date', [$fromDate, $toDate])
                ->when($request->filled('location'), function($q) use ($request) {
                    $q->where('location', $request->location);
                })
                ->when($request->filled('recipient'), function($q) use ($request) {
                    $q->where('recipient', 'like', '%' . $request->recipient . '%');
                })
                ->when($request->filled('book_type_id'), function($q) use ($request) {
                    $q->where('book_type_id', $request->book_type_id);
                })
                ->orderBy('date', 'desc')
                ->orderBy('created_at', 'desc');

            $allTransactions = $allTransactionsQuery->get();

            // نجمع فقط معاملات التسليم التي لها مستلم
            $deliveryTransactions = $allTransactions->where('transaction_type', 'delivery')
                                                ->whereNotNull('recipient')
                                                ->where('recipient', '!=', '');
            
            $groupedTransactions = $deliveryTransactions->groupBy(function($transaction) {
                return $transaction->date->format('Y-m-d') . '|' . $transaction->recipient . '|' . $transaction->location;
            });

            foreach ($groupedTransactions as $groupKey => $group) {
                if ($group->count() > 0) {
                    $printableGroups[$groupKey] = [
                        'count' => $group->count(),
                        'last_transaction' => $group->last(), // نستخدم last() بدل first()
                        'all_transactions' => $group
                    ];
                }
            }

            // Debug للتأكد من البيانات
            logger('Printable Groups Debug:', [
                'groups_count' => count($printableGroups),
                'groups' => collect($printableGroups)->map(function($group, $key) {
                    return [
                        'key' => $key,
                        'count' => $group['count'],
                        'last_transaction_id' => $group['last_transaction']->id ?? 'NULL',
                        'last_transaction_book' => $group['last_transaction']->bookType->name ?? 'NULL'
                    ];
                })->toArray()
            ]);
        }

        $stats = [
            'total_receipt' => $showGeneralResults ? $transactions->where('transaction_type', 'receipt')->count() : 0,
            'total_delivery' => $showGeneralResults ? $transactions->where('transaction_type', 'delivery')->count() : 0,
            'total_receipt_books' => $showGeneralResults ? $transactions->where('transaction_type', 'receipt')->sum('books_count') : 0,
            'total_delivery_books' => $showGeneralResults ? $transactions->where('transaction_type', 'delivery')->sum('books_count') : 0,
            'current_stock_books' => BookStock::sum('total_books'),
            'net_books_in_period' => $showGeneralResults ? 
                ($transactions->where('transaction_type', 'receipt')->sum('books_count') - 
                 $transactions->where('transaction_type', 'delivery')->sum('books_count')) : 0
        ];

        return view('Books.book-transactions-reports', compact(
            'transactions', 
            'bookTypes', 
            'locations', 
            'serialResults',
            'stats',
            'fromDate',
            'toDate',
            'showGeneralResults',
            'printableGroups'
        ));
    }

    // دالة جديدة للطباعة الجماعية
    public function printBulk(Request $request)
    {
        $date = $request->date;
        $recipient = $request->recipient;
        $location = $request->location;

        $transactions = BookTransaction::with(['bookType', 'user'])
            ->where('date', $date)
            ->where('recipient', $recipient)
            ->where('location', $location)
            ->where('transaction_type', 'delivery')
            ->get();

        if ($transactions->isEmpty()) {
            return redirect()->back()->with('error', 'لا توجد معاملات للطباعة');
        }

        return view('Books.book-transactions-bulk-print', compact('transactions', 'date', 'recipient', 'location'));
    }


    public function print($id)
    {
        $transaction = BookTransaction::with(['bookType', 'user'])->findOrFail($id);
        return view('Books.book-transactions-print', compact('transaction'));
    }

    public function storeReceipt(Request $request)
    {
        $request->validate([
            'book_type_id' => 'required|exists:book_types,id',
            'books_count' => 'required|integer|min:1',
            'start_serial' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        DB::beginTransaction();
        try {
            $bookType = BookType::findOrFail($request->book_type_id);
            $serialsPerBook = $bookType->serials_per_book;
            $booksCount = $request->books_count;
            $startSerial = $request->start_serial;
            $endSerial = $startSerial + ($booksCount * $serialsPerBook) - 1;

            $stock = BookStock::where('book_type_id', $request->book_type_id)->first();
            
            if (!$stock) {
                $stock = new BookStock();
                $stock->book_type_id = $request->book_type_id;
                $stock->total_books = 0;
                $stock->next_serial = 1;
            }

            if ($stock->total_books > 0 && $startSerial != $stock->next_serial) {
                return response()->json([
                    'error' => 'يجب أن يبدأ السريال من: ' . number_format($stock->next_serial)
                ], 422);
            }

            $stock->total_books += $booksCount;
            $stock->next_serial = $endSerial + 1;
            $stock->save();

            BookTransaction::create([
                'book_type_id' => $bookType->id,
                'transaction_type' => 'receipt',
                'books_count' => $booksCount,
                'start_serial' => $startSerial,
                'end_serial' => $endSerial,
                'location' => 'المركز الرئيسي',
                'recipient' => null,
                'notes' => $request->notes,
                'date' => $request->date,
                'created_by' => Auth::id(),
            ]);

            DB::commit();
            return response()->json(['success' => 'تم تسجيل استلام ' . $booksCount . ' دفتر بنجاح. السريالات من ' . number_format($startSerial) . ' إلى ' . number_format($endSerial)]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'حدث خطأ أثناء الحفظ: ' . $e->getMessage()], 500);
        }
    }
public function storeDelivery(Request $request)
{
    $request->validate([
        'book_type_id' => 'required|exists:book_types,id',
        'books_count' => 'required|integer|min:1',
        'location' => 'required|string',
        'recipient' => 'required|string', // غيرت إلى required
        'date' => 'required|date',
    ]);

    DB::beginTransaction();
    try {
        $stock = BookStock::where('book_type_id', $request->book_type_id)->first();
        if (!$stock || $stock->total_books < $request->books_count) {
            return response()->json([
                'error' => 'لا يوجد دفاتر كافية من هذا النوع. المتاح: ' . ($stock->total_books ?? 0)
            ], 422);
        }

        $bookType = BookType::findOrFail($request->book_type_id);
        $serialsPerBook = $bookType->serials_per_book;
        $booksCount = $request->books_count;

        $startSerial = $stock->next_serial - ($stock->total_books * $serialsPerBook);
        $endSerial = $startSerial + ($booksCount * $serialsPerBook) - 1;

        $stock->total_books -= $booksCount;
        $stock->save();

        // إنشاء معاملة التسليم (مرة واحدة فقط)
        $transaction = BookTransaction::create([
            'book_type_id' => $bookType->id,
            'transaction_type' => 'delivery',
            'books_count' => $booksCount,
            'start_serial' => $startSerial,
            'end_serial' => $endSerial,
            'location' => $request->location,
            'recipient' => $request->recipient,
            'notes' => $request->notes,
            'date' => $request->date,
            'created_by' => Auth::id(),
        ]);

        // ✅ الإنشاء التلقائي لسجل الإرجاع
        BookReturn::create([
            'book_transaction_id' => $transaction->id,
            'book_type_id' => $bookType->id,
            'employee_name' => $request->recipient, // اسم المستلم
            'location' => $request->location,
            'books_count' => $booksCount,
            'start_serial' => $startSerial,
            'end_serial' => $endSerial,
            'received_date' => $request->date,
            'is_returned' => false,
            'notes' => $request->notes
        ]);

        DB::commit();
        return response()->json(['success' => 'تم تسليم ' . $booksCount . ' دفتر بنجاح. السريالات من ' . number_format($startSerial) . ' إلى ' . number_format($endSerial)]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json(['error' => 'حدث خطأ أثناء الحفظ: ' . $e->getMessage()], 500);
    }
}
}