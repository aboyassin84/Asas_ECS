<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TemplateController extends Controller
{
    public function index()
    {
        $templates = Template::with('documentType')->orderBy('name')->get();
        return view('templates.index', compact('templates'));
    }

    public function create()
    {
        $documentTypes = DocumentType::where('is_active', true)->orderBy('name')->get();
        return view('templates.create', compact('documentTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:templates,name',
            'document_type_id' => 'required|exists:document_types,id',
            'fields' => 'required|string', // سيتم تحويله إلى JSON
            'blade_view' => 'required|string|max:255|unique:templates,blade_view',
        ], [
            'name.required' => 'اسم القالب مطلوب.',
            'name.unique' => 'اسم القالب مستخدم بالفعل.',
            'document_type_id.required' => 'يجب اختيار نوع وثيقة.',
            'fields.required' => 'يجب تحديد الحقول المطلوبة.',
            'blade_view.required' => 'مسار العرض (Blade View) مطلوب.',
            'blade_view.unique' => 'مسار العرض مستخدم بالفعل لقالب آخر.',
        ]);

        try {
            DB::beginTransaction();

            // تحويل الحقول من نص (مفصولة بفواصل) إلى JSON
            $fields = array_filter(array_map('trim', explode(',', $request->fields)));

            Template::create([
                'name' => $request->name,
                'document_type_id' => $request->document_type_id,
                'fields' => $fields,
                'blade_view' => $request->blade_view,
                'is_active' => true,
            ]);

            DB::commit();
            return redirect()->route('templates.index')->with('success', 'تم إنشاء القالب بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('templates.index')->with('error', 'حدث خطأ أثناء إنشاء القالب!');
        }
    }

    public function edit(Template $template)
    {
        $documentTypes = DocumentType::where('is_active', true)->orderBy('name')->get();
        $template->load('documentType');
        return view('templates.edit', compact('template', 'documentTypes'));
    }

    public function update(Request $request, Template $template)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('templates', 'name')->ignore($template->id),
            ],
            'document_type_id' => 'required|exists:document_types,id',
            'fields' => 'required|string',
            'blade_view' => [
                'required',
                'string',
                'max:255',
                Rule::unique('templates', 'blade_view')->ignore($template->id),
            ],
        ], [
            'name.required' => 'اسم القالب مطلوب.',
            'name.unique' => 'اسم القالب مستخدم بالفعل.',
            'document_type_id.required' => 'يجب اختيار نوع وثيقة.',
            'fields.required' => 'يجب تحديد الحقول المطلوبة.',
            'blade_view.required' => 'مسار العرض مطلوب.',
            'blade_view.unique' => 'مسار العرض مستخدم بالفعل.',
        ]);

        try {
            DB::beginTransaction();

            $fields = array_filter(array_map('trim', explode(',', $request->fields)));

            $template->update([
                'name' => $request->name,
                'document_type_id' => $request->document_type_id,
                'fields' => $fields,
                'blade_view' => $request->blade_view,
            ]);

            DB::commit();
            return redirect()->route('templates.index')->with('success', 'تم تحديث القالب بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('templates.index')->with('error', 'حدث خطأ أثناء التحديث!');
        }
    }

    public function destroy(Template $template)
    {
        try {
            DB::beginTransaction();
            $template->delete();
            DB::commit();
            return redirect()->route('templates.index')->with('success', 'تم حذف القالب بنجاح!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('templates.index')->with('error', 'حدث خطأ أثناء الحذف!');
        }
    }
}