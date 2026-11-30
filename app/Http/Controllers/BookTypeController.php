<?php

namespace App\Http\Controllers;

use App\Models\BookType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookTypeController extends Controller
{
    public function index()
    {
        $bookTypes = BookType::latest()->get();
        return view('Books.book-types', compact('bookTypes'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:book_types,name',
            'serials_per_book' => 'required|integer|min:1',
            'minimum_order' => 'required|integer|min:1',
        ], [
            'name.required' => 'اسم نوع الدفتر مطلوب.',
            'name.unique' => 'هذا النوع موجود بالفعل.',
            'serials_per_book.required' => 'عدد السريالات في الدفتر مطلوب.',
            'serials_per_book.integer' => 'يجب أن يكون عددًا صحيحًا.',
            'serials_per_book.min' => 'يجب أن يكون على الأقل 1.',
            'minimum_order.required' => 'الحد الأدنى للطلب مطلوب.',
            'minimum_order.integer' => 'يجب أن يكون عددًا صحيحًا.',
            'minimum_order.min' => 'يجب أن يكون على الأقل 1.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        BookType::create($request->only('name', 'serials_per_book', 'minimum_order'));

        return redirect()->route('book-types.index')->with('success', 'تم إضافة نوع الدفتر بنجاح.');
    }

    public function update(Request $request, BookType $bookType)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:book_types,name,' . $bookType->id,
            'serials_per_book' => 'required|integer|min:1',
            'minimum_order' => 'required|integer|min:1',
        ], [
            'name.required' => 'اسم نوع الدفتر مطلوب.',
            'name.unique' => 'هذا النوع موجود بالفعل.',
            'serials_per_book.required' => 'عدد السريالات في الدفتر مطلوب.',
            'serials_per_book.integer' => 'يجب أن يكون عددًا صحيحًا.',
            'serials_per_book.min' => 'يجب أن يكون على الأقل 1.',
            'minimum_order.required' => 'الحد الأدنى للطلب مطلوب.',
            'minimum_order.integer' => 'يجب أن يكون عددًا صحيحًا.',
            'minimum_order.min' => 'يجب أن يكون على الأقل 1.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }


        $bookType->update($request->only('name', 'serials_per_book', 'minimum_order'));

        return redirect()->route('book-types.index')->with('success', 'تم تعديل نوع الدفتر بنجاح.');
    }

    public function destroy(BookType $bookType)
    {
        // (اختياري) تحقق من عدم استخدام النوع في مخزون أو تسليمات
        $bookType->delete();
        return redirect()->route('book-types.index')->with('success', 'تم حذف نوع الدفتر بنجاح.');
    }
}