@extends('layouts.app')
@section('title', 'إنشاء طلب رجوع للعمل')

@section('content')
    <div class="container">
        <div class="col-lg-10 mx-auto">
            <!-- العنوان الرئيسي -->
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">طلب رجوع للعمل</h4>
                    <small>بيانات الطلب الرسمي</small>
                </div>
                <div class="page-body" id="container">
                    <form action="{{ route('hr.return_to_work') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- قسم بيانات الموظف -->
                        <div class="section mb-4">
                            <h5 class="mb-3 text-primary fw-bold border-bottom pb-2">
                                <i class="fas fa-user me-2"></i>بيانات الموظف
                            </h5>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">اسم الموظف <span class="text-danger">*</span></label>
                                    <input type="text" name="employee_name" class="form-control form-control" value="{{ old('employee_name') }}" required>
                                    @error('employee_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">الرقم الوظيفي <span class="text-danger">*</span></label>
                                    <input type="text" name="employee_id" class="form-control form-control" value="{{ old('employee_id') }}" required>
                                    @error('employee_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">المسمى الوظيفي السابق <span class="text-danger">*</span></label>
                                    <input type="text" name="previous_job_title" class="form-control form-control" value="{{ old('previous_job_title') }}" required>
                                    @error('previous_job_title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">المسمى الوظيفي الجديد <span class="text-danger">*</span></label>
                                    <input type="text" name="new_job_title" class="form-control form-control" value="{{ old('new_job_title') }}" required>
                                    @error('new_job_title')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">تاريخ ترك العمل السابق <span class="text-danger">*</span></label>
                                    <input type="date" name="previous_end_date" class="form-control form-control" value="{{ old('previous_end_date') }}" required>
                                    @error('previous_end_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">تاريخ الرجوع للعمل <span class="text-danger">*</span></label>
                                    <input type="date" name="return_date" class="form-control form-control" value="{{ old('return_date') }}" required>
                                    @error('return_date')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">القسم</label>
                                    <input type="text" name="department" class="form-control form-control" value="{{ old('department') }}">
                                    @error('department')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">المشروع</label>
                                    <input type="text" name="project" class="form-control form-control" value="{{ old('project') }}">
                                    @error('project')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold">الراتب (دينار)</label>
                                    <input type="number" step="0.01" name="salary" class="form-control form-control" value="{{ old('salary') }}">
                                    @error('salary')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- قسم سبب الرجوع -->
                        <div class="section mb-4">
                            <h5 class="mb-3 text-primary fw-bold border-bottom pb-2">
                                <i class="fas fa-comment-alt me-2"></i>سبب الرجوع
                            </h5>
                            <div class="mb-3">
                                <label class="form-label fw-bold">سبب الرجوع للعمل <span class="text-danger">*</span></label>
                                <textarea name="return_reason" class="form-control form-control" rows="4" required>{{ old('return_reason') }}</textarea>
                                @error('return_reason')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold">ملاحظات إضافية</label>
                                <textarea name="notes" class="form-control form-control" rows="3">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- قسم المستلمون -->
                        <div class="section mb-4">
                            <h5 class="mb-3 text-primary fw-bold border-bottom pb-2">
                                <i class="fas fa-envelope me-2"></i>المستلمون
                            </h5>
                            <div class="mb-3">
                                <label class="form-label fw-bold">اختر المستلمين <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <select name="recipients[]" id="recipients" class="form-control form-control" multiple required>
                                        @foreach ($users as $user)
                                            <option value="{{ $user->id }}">
                                                {{ $user->profile?->official_name ?? $user->name }}
                                                @if ($user->profile?->department)
                                                    — {{ $user->profile?->department }}
                                                @endif
                                            </option>
                                        @endforeach
                                    </select>
                                    
                                </div>
                                <small class="text-muted d-block mt-1">يمكنك اختيار أكثر من مستخدم</small>
                                @error('recipients')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- قسم CC -->
                        <div class="mb-4">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" id="enableCC" name="enable_cc">
                                <label class="form-check-label fw-bold text-primary" for="enableCC">
                                    <i class="fas fa-copy me-1"></i> إرسال نسخة للإطلاع (CC)
                                </label>
                            </div>
                            
                            <div id="ccSection" class="mt-3 border rounded p-3 bg-light" style="display: none;">
                                <label class="form-label fw-bold">اختر مستلمي النسخة للإطلاع</label>
                                <select name="cc_recipients[]" id="ccRecipients" class="form-control" multiple>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">
                                            {{ $user->profile?->official_name ?? $user->name }}
                                            @if ($user->profile?->department)
                                                - {{ $user->profile?->department }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted d-block mt-1">
                                    <i class="fas fa-info-circle me-1"></i>
                                    هؤلاء المستخدمين يمكنهم رؤية الوثيقة فقط بدون إمكانية الرد
                                </small>
                            </div>
                        </div>

                        <!-- قسم المرفقات -->
                        <div class="section mb-4">
                            <h5 class="mb-3 text-primary fw-bold border-bottom pb-2">
                                <i class="fas fa-paperclip me-2"></i>المرفقات (اختياري)
                            </h5>
                            <div class="mb-3">
                                <label class="form-label fw-bold">إرفاق ملفات</label>
                                <input type="file" name="attachments[]" class="form-control form-control" multiple
                                    accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                                <small class="text-muted d-block mt-1">
                                    <i class="fas fa-info-circle me-1"></i>
                                    مسموح: PDF, صور (JPG/PNG)، مستندات وورد — الحد الأقصى: 5MB لكل ملف
                                </small>
                                @error('attachments.*')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <!-- أزرار التحكم -->
                        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
                            <a href="{{ route('documents.create') }}" class="btn btn-secondary px-4">
                                <i class="fas fa-arrow-right me-2"></i>العودة
                            </a>
                            <button type="submit" class="btn btn-success px-5">
                                <i class="fas fa-paper-plane me-2"></i>إرسال الطلب
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tom Select CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/js/tom-select.complete.min.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            // تهيئة TomSelect للمستلمين
            const tomSelect = new TomSelect("#recipients", {
                plugins: ['remove_button'],
                persist: false,
                create: false,
                selectOnTab: true,
                placeholder: "ابدأ بكتابة اسم المستخدم أو القسم...",
                render: {
                    option: function(data, escape) {
                        return `<div class="py-1">${escape(data.text)}</div>`;
                    },
                    item: function(data, escape) {
                        return `<div class="py-1">${escape(data.text)}</div>`;
                    }
                }
            });

            

            // التحكم في إظهار/إخفاء قسم CC
            const enableCC = document.getElementById('enableCC');
            const ccSection = document.getElementById('ccSection');

            enableCC.addEventListener('change', function() {
                if (this.checked) {
                    ccSection.style.display = 'block';
                } else {
                    ccSection.style.display = 'none';
                    // إفراغ selection الـ CC عند الإخفاء
                    const ccSelect = document.getElementById('ccRecipients');
                    if (ccSelect.tomselect) {
                        ccSelect.tomselect.clear();
                    }
                }
            });

            // تهيئة TomSelect للـ CC
            new TomSelect("#ccRecipients", {
                plugins: ['remove_button'],
                persist: false,
                create: false,
                selectOnTab: true,
                placeholder: "اختر مستلمي النسخة للإطلاع...",
                render: {
                    option: function(data, escape) {
                        return `<div class="py-1">${escape(data.text)}</div>`;
                    },
                    item: function(data, escape) {
                        return `<div class="py-1">${escape(data.text)}</div>`;
                    }
                }
            });
        });
    </script>
@endsection