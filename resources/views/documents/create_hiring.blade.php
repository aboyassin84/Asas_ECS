@extends('layouts.app')
@section('title', 'إنشاء قرار تعيين')

@section('content')
    <div class="container">
        <div class="col-lg-10 mx-auto">
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">قرار تعيين</h4>
                </div>
                <div class="page-body" id="container">
                    <form action="{{ route('hr.hiring') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <h5 class="mb-3 text-primary fw-bold">بيانات الموظف</h5>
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
                                <label class="form-label fw-bold">المسمى الوظيفي <span class="text-danger">*</span></label>
                                <input type="text" name="job_title" class="form-control" value="{{ old('job_title') }}"
                                    required>
                                @error('job_title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">القسم  <span class="text-danger">*</span></label>
                                <input type="text" name="department" class="form-control"
                                    value="{{ old('department') }}" required>
                                @error('department')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">الحالة الاجتماعية</label>
                                <select name="marital_status" class="form-control">
                                    <option value="">اختر...</option>
                                    <option value="أعزب" {{ old('marital_status') == 'أعزب' ? 'selected' : '' }}>أعزب
                                    </option>
                                    <option value="متزوج" {{ old('marital_status') == 'متزوج' ? 'selected' : '' }}>متزوج
                                    </option>
                                    <option value="مطلق" {{ old('marital_status') == 'مطلق' ? 'selected' : '' }}>مطلق
                                    </option>
                                    <option value="أرمل" {{ old('marital_status') == 'أرمل' ? 'selected' : '' }}>أرمل
                                    </option>
                                </select>
                                @error('marital_status')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">الجنسية <span class="text-danger">*</span></label>
                                <input type="text" name="nationality" class="form-control"
                                    value="{{ old('nationality') }}"required>
                                @error('nationality')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">الرقم الوطني/رقم الجواز</label>
                                <input type="text" name="passport_number" class="form-control"
                                    value="{{ old('passport_number') }}">
                                @error('passport_number')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">رقم الهاتف</label>
                                <input type="text" name="phone_number" class="form-control"
                                    value="{{ old('phone_number') }}">
                                @error('phone_number')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">تاريخ الميلاد</label>
                                <input type="date" name="birth_date" class="form-control"
                                    value="{{ old('birth_date') }}">
                                @error('birth_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">المؤهل الدراسي</label>
                                <input type="text" name="qualification" class="form-control"
                                    value="{{ old('qualification') }}">
                                @error('qualification')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">عنوان السكن</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                                @error('address')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">الراتب الشهري (دينار) <span class="text-danger">*</span></label>
                                <input type="number" name="salary" class="form-control" value="{{ old('salary') }}" required>
                                @error('salary')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">تاريخ البدء <span class="text-danger">*</span></label>
                                <input type="date" name="start_date" class="form-control"
                                    value="{{ old('start_date') }}" required>
                                @error('start_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">الوردية</label>
                                <div class="row g-2">
                                    <div class="col">
                                        <input type="time" name="shift_start" class="form-control"
                                            value="{{ old('shift_start') }}" placeholder="من">
                                    </div>
                                    <div class="col">
                                        <input type="time" name="shift_end" class="form-control"
                                            value="{{ old('shift_end') }}" placeholder="إلى">
                                    </div>
                                </div>
                                @error('shift_start')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                                @error('shift_end')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <!-- فترة التجربة -->
                            <div class="col-md-6">
                                <label class="form-label fw-bold">فترة التجربة</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="on_probation" id="on_probation" {{ old('on_probation') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="on_probation">
                                        الموظف تحت فترة التجربة
                                    </label>
                                </div>
                                @error('on_probation')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            
                            <!-- ملاحظات -->
                            <div class="col-md-12">
                                <label class="form-label fw-bold">ملاحظات</label>
                                <textarea name="notes" class="form-control" rows="3" placeholder="أدخل أي ملاحظات إضافية...">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <h5 class="mb-3 text-primary fw-bold">المستلمون</h5>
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
                                <button type="button" id="selectAllBtn" class="btn btn-primary">
                                    اختيار الكل
                                </button>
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
                        <h5 class="mb-3 text-primary fw-bold">المرفقات</h5>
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
                                <i class="fas fa-paper-plane me-2"></i>إرسال القرار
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
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.2.3/dist/js/tom-select.complete.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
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

            document.getElementById("selectAllBtn").addEventListener("click", function() {
                let select = document.getElementById("recipients").tomselect;
                select.setValue(Object.keys(select.options));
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
