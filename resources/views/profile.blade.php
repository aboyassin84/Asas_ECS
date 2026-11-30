@extends('layouts.app')
@section('title', 'الملفات الرسمية للموظفين')

@section('content')
   @if(auth()->user()->isAdmin() || auth()->user()->can('المدير'))
    <div class="container">
        <div class="col-lg-12 col-md-10 mx-auto">
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">الملفات الرسمية للموظفين</h4>
                    <small>تعديل البيانات الرسمية من زر التعديل</small>
                </div>
                <div class="page-body" id="container">

                    @include('partials.alerts')

                    <p class="text-muted text-center mb-4">
                        قم بتعديل البيانات الرسمية للموظفين من خلال النقر على زر "✏ تعديل"
                    </p>

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-success">
                                <tr>
                                    <th>#</th>
                                    <th>الاسم في النظام</th>
                                    <th>الاسم الرسمي</th>
                                    <th>الوظيفة</th>
                                    <th>القسم</th>
                                    <th>الفرع</th>
                                    <th>التوقيع</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="text-start">
                                            <strong>{{ $user->name }}</strong><br>
                                            <small class="text-muted">{{ $user->email }}</small>
                                        </td>
                                        <td>{{ $user->profile?->official_name ?? '---' }}</td>
                                        <td>{{ $user->profile?->job_title ?? '---' }}</td>
                                        <td>{{ $user->profile?->department ?? '---' }}</td>
                                        <td>{{ $user->profile?->branch ?? '---' }}</td>
                                        <td>
                                            @if($user->profile?->signature_path)
                                                <img src="{{ asset('public/storage/' . $user->profile->signature_path) }}"
                                                     alt="التوقيع" height="30">
                                            @else
                                                <span class="text-muted">لا يوجد</span>
                                            @endif
                                        </td>
                                        <td>
                                            <!-- زر فتح المودال -->
                                            <button type="button"
                                                    class="btn btn-warning btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $user->id }}">
                                                ✏ تعديل
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- مودال التعديل -->
                                    <div class="modal fade" id="editModal{{ $user->id }}" tabindex="-1"
                                         aria-labelledby="editModalLabel{{ $user->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="editModalLabel{{ $user->id }}">
                                                        ✏ تعديل الملف الرسمي - {{ $user->name }}
                                                    </h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('profiles.update', $user->id) }}"
                                                          method="POST" enctype="multipart/form-data">
                                                        @csrf
                                                        @method('PUT')

                                                        <div class="mb-3">
                                                            <label class="form-label">الاسم الرسمي</label>
                                                            <input type="text" name="official_name"
                                                                   class="form-control"
                                                                   value="{{ $user->profile?->official_name ?? '' }}"
                                                                   placeholder="الأستاذ أحمد حسن">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">الوظيفة</label>
                                                            <input type="text" name="job_title"
                                                                   class="form-control"
                                                                   value="{{ $user->profile?->job_title ?? '' }}"
                                                                   placeholder="مدير موارد بشرية">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">القسم</label>
                                                            <input type="text" name="department"
                                                                   class="form-control"
                                                                   value="{{ $user->profile?->department ?? '' }}"
                                                                   placeholder="الموارد البشرية">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">الفرع</label>
                                                            <input type="text" name="branch"
                                                                   class="form-control"
                                                                   value="{{ $user->profile?->branch ?? '' }}"
                                                                   placeholder="الفرع الرئيسي">
                                                        </div>

                                                        <div class="mb-3">
                                                            <label class="form-label">رفع توقيع (اختياري)</label>
                                                            <input type="file" name="signature"
                                                                   class="form-control"
                                                                   accept=".png,.jpg,.jpeg">
                                                            @if($user->profile?->signature_path)
                                                                <div class="mt-2">
                                                                    <img src="{{ asset('public/storage/' . $user->profile->signature_path) }}"
                                                                         height="50" alt="التوقيع">
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <div class="d-flex justify-content-between mt-4">
                                                            <button type="submit" class="btn btn-success w-50">
                                                                💾 حفظ التغييرات
                                                            </button>
                                                            <button type="button" class="btn btn-secondary w-50"
                                                                    data-bs-dismiss="modal">
                                                                ❌ إغلاق
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection