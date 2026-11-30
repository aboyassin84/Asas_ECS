            @extends('layouts.app')
            @section('title', 'إنشاء قرار إنهاء خدمة')
            
            @section('content')
                <div class="container">
                    <div class="col-lg-10 mx-auto">
                        <!-- العنوان الرئيسي -->
                        <div class="page-surface">
                            <div class="page-hero">
                                <h4 class="mb-0">قرار إنهاء خدمة</h4>
                                <small>بيانات القرار الرسمي</small>
                            </div>
                            <div class="page-body" id="container">
                                <form action="{{ route('hr.end_of_service') }}" method="POST" enctype="multipart/form-data">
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
                                                <label class="form-label fw-bold">المسمى الوظيفي <span class="text-danger">*</span></label>
                                                <input type="text" name="job_title" class="form-control form-control" value="{{ old('job_title') }}" required>
                                                @error('job_title')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">الجنسية</label>
                                                <input type="text" name="nationality" class="form-control form-control" value="{{ old('nationality') }}">
                                                @error('nationality')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">إثبات شخصي</label>
                                                <input type="text" name="identity_proof" class="form-control form-control" value="{{ old('identity_proof') }}">
                                                @error('identity_proof')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">تاريخ بداية العمل</label>
                                                <input type="date" name="start_date" class="form-control form-control" value="{{ old('start_date') }}">
                                                @error('start_date')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">تاريخ نهاية العمل</label>
                                                <input type="date" name="end_date" class="form-control form-control" value="{{ old('end_date') }}">
                                                @error('end_date')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-bold">الراتب الشهري (دينار)</label>
                                                <input type="number" step="0.01" name="salary" class="form-control form-control" value="{{ old('salary') }}">
                                                @error('salary')
                                                    <small class="text-danger">{{ $message }}</small>
                                                @enderror
                                            </div>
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
                                            <small class="text-muted d-block mt-1">يمكنك اختيار أكثر من مستخدم — حتى لو لم يكن مرتبطًا بالموظف</small>
                                            @error('recipients')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    
                                    {{-- قسم CC - إضافة جديدة --}}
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
                                                مسموح: PDF, صور (JPG/PNG)، مستندات وورد — الحد الأقصى: 10MB لكل ملف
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
                                            <i class="fas fa-paper-plane me-2"></i>إرسال القرار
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
            
                       
                    });
               
        document.addEventListener("DOMContentLoaded", function() {
            const enableCC = document.getElementById('enableCC');
            const ccSection = document.getElementById('ccSection');
        
            // التحكم في إظهار/إخفاء قسم CC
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