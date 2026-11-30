@extends('layouts.app')
@section('title', 'إنشاء إذن انصراف')

@section('content')
    <div class="container" >
        <div class="col-lg-10 mx-auto">
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">إذن انصراف</h4>
                </div>
                <div class="page-body" id="container">
                    <form action="{{ route('hr.permission.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <h5 class="mb-3 text-info fw-bold">بيانات الموظف</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">اسم الموظف <span class="text-danger">*</span></label>
                                <input type="text" name="employee_name" class="form-control"
                                    value="{{ old('employee_name') }}" required>
                                @error('employee_name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">الرقم الوظيفي</label>
                                <input type="text" name="employee_id" class="form-control"
                                    value="{{ old('employee_id') }}">
                                @error('employee_id')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">القسم</label>
                                <input type="text" name="department" class="form-control"
                                    value="{{ old('department') }}">
                                @error('department')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">المسمى الوظيفي</label>
                                <input type="text" name="job_title" class="form-control" value="{{ old('job_title') }}">
                                @error('job_title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <h5 class="mb-3 text-info fw-bold">تفاصيل الإذن</h5>
                        <div class="row g-3 mb-4">
                            
                            <div class="col-md-12">
                                <label class="form-label fw-bold">نوع الإذن <span class="text-danger">*</span></label>
                                <select name="permission_type" class="form-control" required>
                                    <option value="">اختر نوع الإذن...</option>
                                    <option value="مهمة عمل" {{ old('permission_type') == 'مهمة عمل' ? 'selected' : '' }}>مهمة عمل</option>
                                    <option value="ظرف شخصي" {{ old('permission_type') == 'ظرف شخصي' ? 'selected' : '' }}>ظرف شخصي</option>
                                    <option value="مرضى" {{ old('permission_type') == 'مرضى' ? 'selected' : '' }}>مرضى</option>
                                    <option value="رسمي" {{ old('permission_type') == 'رسمي' ? 'selected' : '' }}>رسمي</option>
                                    <option value="آخر" {{ old('permission_type') == 'آخر' ? 'selected' : '' }}>آخر</option>
                                </select>
                                @error('permission_type')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-bold">وقت البدء <span class="text-danger">*</span></label>
                                <input type="time" name="start_time" class="form-control"
                                    value="{{ old('start_time') }}" required>
                                @error('start_time')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">وقت الانتهاء <span class="text-danger">*</span></label>
                                <input type="time" name="end_time" class="form-control"
                                    value="{{ old('end_time') }}" required>
                                @error('end_time')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">تاريخ الإذن <span class="text-danger">*</span></label>
                                <input type="date" name="permission_date" class="form-control"
                                    value="{{ old('permission_date', date('Y-m-d')) }}" required>
                                @error('permission_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">مدة الانصراف <span class="text-danger">*</span></label>
                                <input type="text" name="permission_duration" class="form-control"
                                    value="{{ old('permission_duration') }}" required
                                    placeholder="مثال: 1 ساعة، ساعتين، نصف ساعة" readonly>
                                @error('permission_duration')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">سبب الإذن <span class="text-danger">*</span></label>
                                <textarea name="permission_reason" class="form-control" rows="3" required
                                    placeholder="أدخل سبب الانصراف...">{{ old('permission_reason') }}</textarea>
                                @error('permission_reason')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold">تمت الموافقة عن طريق <span class="text-danger">*</span></label>
                                <input type="text" name="approved_by" class="form-control"
                                     required
                                    placeholder="مثال: الرئيس المباشر، مدير القسم...">
                                @error('approved_by')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <h5 class="mb-3 text-info fw-bold">المستلمون</h5>
                        <div class="mb-4">
                            <label class="form-label fw-bold">اختر المستلمين</label>
                            <div class="input-group">
                                <select name="recipients[]" id="recipients" class="form-control" multiple required>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">
                                            {{ $user->profile?->official_name ?? $user->name }}
                                            @if ($user->profile?->department)
                                                - {{ $user->profile?->department }}
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                
                            </div>
                            <small class="text-muted">اختر أكثر من مستخدم أو استخدم زر اختيار الكل</small>
                            @error('recipients')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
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
                        <h5 class="mb-3 text-info fw-bold">المرفقات</h5>
                        <div class="mb-4">
                            <label class="form-label fw-bold">مرفقات (اختياري)</label>
                            <input type="file" name="attachments[]" class="form-control" multiple
                                accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                            <small class="text-muted">يمكنك رفع أكثر من ملف (PDF, صور، مستندات وورد)</small>
                            @error('attachments.*')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>إرسال الإذن
                            </button>
                            <a href="{{ route('documents.create') }}" class="btn btn-secondary btn-lg">
                                <i class="fas fa-arrow-left me-2"></i>العودة
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Tom Select CSS & JS -->
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/css/tom-select.bootstrap5.min.css " rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/js/tom-select.complete.min.js "></script>
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        // تهيئة TomSelect
        new TomSelect("#recipients", {
            plugins: ['remove_button'],
            persist: false,
            create: false,
            selectOnTab: true,
            placeholder: "اختر المستلمين...",
            render: {
                option: function(data, escape) {
                    return `<div>${escape(data.text)}</div>`;
                },
                item: function(data, escape) {
                    return `<div>${escape(data.text)}</div>`;
                }
            }
        });

       

        // حساب فرق الساعات + تعبئة حقل المدة
        const startTimeInput = document.querySelector('input[name="start_time"]');
        const endTimeInput = document.querySelector('input[name="end_time"]');
        const durationInput = document.querySelector('input[name="permission_duration"]');

        function calculateDuration() {
            if (!startTimeInput.value || !endTimeInput.value) return;

            const [startHour, startMin] = startTimeInput.value.split(':').map(Number);
            const [endHour, endMin] = endTimeInput.value.split(':').map(Number);

            let startDate = new Date();
            startDate.setHours(startHour, startMin, 0);

            let endDate = new Date();
            endDate.setHours(endHour, endMin, 0);

            // إذا كان وقت الانتهاء قبل البدء (يعني مر على منتصف الليل)
            if (endDate < startDate) {
                endDate.setDate(endDate.getDate() + 1);
            }

            const diffMs = endDate - startDate;
            const diffHours = Math.floor(diffMs / (1000 * 60 * 60));
            const diffMinutes = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));

            let durationText = '';
            if (diffHours > 0) {
                durationText += diffHours + (diffHours === 1 ? ' ساعة' : ' ساعات');
            }
            if (diffMinutes > 0) {
                durationText += (durationText ? ' و' : '') + diffMinutes + ' دقيقة';
            }
            if (!durationText) {
                durationText = 'دقيقة واحدة';
            }

            durationInput.value = durationText;
        }

        startTimeInput.addEventListener('change', calculateDuration);
        endTimeInput.addEventListener('change', calculateDuration);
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