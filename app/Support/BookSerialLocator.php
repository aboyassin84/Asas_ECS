<?php

namespace App\Support;

use App\Models\BookReturn;
use App\Models\BookStock;
use App\Models\BookTransaction;

class BookSerialLocator
{
    public function locate(int $serial, int $bookTypeId): array
    {
        $stock = BookStock::with('bookType')->where('book_type_id', $bookTypeId)->first();

        $receipt = BookTransaction::with(['bookType', 'user'])
            ->where('book_type_id', $bookTypeId)
            ->where('transaction_type', 'receipt')
            ->where('start_serial', '<=', $serial)
            ->where('end_serial', '>=', $serial)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->first();

        $delivery = BookTransaction::with(['bookType', 'user'])
            ->where('book_type_id', $bookTypeId)
            ->where('transaction_type', 'delivery')
            ->where('start_serial', '<=', $serial)
            ->where('end_serial', '>=', $serial)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->first();

        $returnRecord = $this->returnCovering($serial, $bookTypeId);
        $inHqWindow = $stock ? $this->inNeverDeliveredWindow($serial, $stock) : false;

        if ($inHqWindow || $returnRecord) {
            $current = [
                'location' => 'المركز الرئيسي',
                'status' => $returnRecord ? 'أُرجع إلى المخزون' : 'متاح في المخزون',
                'type' => 'stock',
                'date' => optional($returnRecord?->return_date)->format('Y-m-d'),
            ];
        } elseif ($delivery && ! $returnRecord) {
            $current = [
                'location' => $delivery->location,
                'recipient' => $delivery->recipient,
                'status' => 'مسلّم ولم يُرجع',
                'type' => 'delivered',
                'date' => optional($delivery->date)->format('Y-m-d'),
            ];
        } elseif ($receipt) {
            $current = [
                'location' => 'المركز الرئيسي',
                'status' => 'مستلم في المركز',
                'type' => 'received',
                'date' => optional($receipt->date)->format('Y-m-d'),
            ];
        } else {
            $current = null;
        }

        $lastTransaction = $delivery ?: $receipt;
        $inStock = $inHqWindow || (bool) $returnRecord;

        return [
            'last_transaction' => $lastTransaction,
            'current_stock' => $inStock && $stock ? [[
                'stock' => $stock,
                'location' => 'المركز الرئيسي',
                'status' => $current['status'] ?? 'متاح في المخزون',
            ]] : [],
            'current_location' => $current,
            'serial_not_found' => $current === null,
            'book_type' => $stock?->bookType,
        ];
    }

    public function returnCovering(int $serial, int $bookTypeId): ?BookReturn
    {
        return BookReturn::query()
            ->where('book_type_id', $bookTypeId)
            ->where('returned_books_count', '>', 0)
            ->whereNotNull('returned_start_serial')
            ->whereNotNull('returned_end_serial')
            ->where('returned_start_serial', '<=', $serial)
            ->where('returned_end_serial', '>=', $serial)
            ->orderByDesc('return_date')
            ->orderByDesc('id')
            ->first();
    }

    public function inNeverDeliveredWindow(int $serial, BookStock $stock): bool
    {
        $perBook = (int) ($stock->bookType->serials_per_book ?? 0);
        if ($perBook < 1 || $stock->total_books < 1) {
            return false;
        }

        $received = (int) BookTransaction::where('book_type_id', $stock->book_type_id)
            ->where('transaction_type', 'receipt')
            ->sum('books_count');
        $delivered = (int) BookTransaction::where('book_type_id', $stock->book_type_id)
            ->where('transaction_type', 'delivery')
            ->sum('books_count');

        $neverLeft = max(0, $received - $delivered);
        if ($neverLeft < 1) {
            return false;
        }

        $last = (int) $stock->next_serial - 1;
        $first = $last - ($neverLeft * $perBook) + 1;

        return $serial >= $first && $serial <= $last;
    }
}
