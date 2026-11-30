<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DocumentTypeController extends Controller
{
    public function index()
    {
        $documentTypes = DocumentType::orderBy('name')->get();
        return view('document_types', compact('documentTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:document_types,name',
            'description' => 'nullable|string',
            'department' => 'nullable|string|max:100',
        ], [
            'name.required' => 'اسم النوع مطلوب.',
            'name.unique' => 'هذا النوع موجود مسبقًا.',
            'name.max' => 'أقصى طول للاسم هو 255 حرفًا.',
            'description.string' => 'يجب أن يكون الوصف نصًا.',
            'department.string' => 'يجب أن يكون القسم نصًا.',
        ]);

        try {
            DB::beginTransaction();

            $existing = DocumentType::withTrashed()->where('name', $request->name)->first();

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                    DB::commit();
                    return redirect()->route('document_types.index')->with('success', 'تم استرجاع النوع بنجاح!');
                }
                return redirect()->route('document_types.index')->with('error', 'النوع مضافة مسبقًا!');
            }

            DocumentType::create([
                'name' => $request->name,
                'description' => $request->description,
                'department' => $request->department,
                'is_active' => true,
            ]);

            DB::commit();
            return redirect()->route('document_types.index')->with('success', 'تمت إضافة النوع بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('document_types.index')->with('error', 'حدث خطأ أثناء الإضافة!');
        }
    }

    public function update(Request $request, DocumentType $documentType)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('document_types', 'name')->ignore($documentType->id),
            ],
            'description' => 'nullable|string',
            'department' => 'nullable|string|max:100',
        ], [
            'name.required' => 'اسم النوع مطلوب.',
            'name.unique' => 'هذا النوع مستخدم بالفعل.',
            'name.max' => 'أقصى طول للاسم هو 255 حرفًا.',
            'description.string' => 'يجب أن يكون الوصف نصًا.',
            'department.string' => 'يجب أن يكون القسم نصًا.',
        ]);

        try {
            DB::beginTransaction();

            $duplicate = DocumentType::where('name', $request->name)
                ->where('id', '!=', $documentType->id)
                ->withTrashed()
                ->first();

            if ($duplicate && $duplicate->trashed()) {
                $duplicate->restore();
                DB::commit();
                return redirect()->route('document_types.index')->with('success', 'تم استرجاع النوع المحذوف بنجاح!');
            }

            $documentType->update([
                'name' => $request->name,
                'description' => $request->description,
                'department' => $request->department,
            ]);

            DB::commit();
            return redirect()->route('document_types.index')->with('success', 'تم تعديل النوع بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('document_types.index')->with('error', 'حدث خطأ أثناء التعديل!');
        }
    }

    public function destroy(DocumentType $documentType)
    {
        try {
            DB::beginTransaction();
            $documentType->delete();
            DB::commit();
            return redirect()->route('document_types.index')->with('success', 'تم حذف النوع بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('document_types.index')->with('error', 'حدث خطأ أثناء الحذف!');
        }
    }
}