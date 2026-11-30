@extends('layouts.app')
@section('title', 'أنواع الوثائق')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-10 mx-auto">
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">أنواع الوثائق</h4>
                </div>
                <div class="page-body" id="container">

                    @include('partials.alerts')

                    @can('إضافة')
                        <button class="btn btn-primary mb-3 w-100" data-bs-toggle="modal" data-bs-target="#addModal">
                            ➕ إضافة نوع جديد
                        </button>
                    @endcan

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped text-center DataTable">
                            <thead class="table-success">
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>القسم</th>
                                    <th>الوصف</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documentTypes as $type)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $type->name }}</td>
                                        <td><span class="badge bg-info">{{ $type->department ?? 'عام' }}</span></td>
                                        <td>{{ Str::limit($type->description, 50) }}</td>
                                        <td>
                                            @can('تعديل')
                                                <button class="btn btn-warning btn-sm"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editModal{{ $type->id }}">
                                                    ✏ تعديل
                                                </button>
                                            @endcan
                                            @can('حذف')
                                                <form action="{{ route('document_types.destroy', $type->id) }}"
                                                    method="POST" class="d-inline delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف النوع: {{ $type->name }}؟')">
                                                        🗑 حذف
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>

                                    <!-- مودال التعديل -->
                                    <div class="modal fade" id="editModal{{ $type->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">✏ تعديل النوع</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('document_types.update', $type->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="mb-3">
                                                            <label class="form-label">الاسم</label>
                                                            <input type="text" class="form-control" name="name"
                                                                value="{{ $type->name }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">القسم</label>
                                                            <input type="text" class="form-control" name="department"
                                                                value="{{ $type->department }}">
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">الوصف</label>
                                                            <textarea class="form-control" name="description">{{ $type->description }}</textarea>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-success w-50">💾 حفظ</button>
                                                            <button type="button" class="btn btn-secondary w-50"
                                                                data-bs-dismiss="modal">❌ إغلاق</button>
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

        <!-- مودال الإضافة -->
        <div class="modal fade" id="addModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">➕ إضافة نوع وثيقة جديد</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <form action="{{ route('document_types.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">الاسم</label>
                                <input type="text" class="form-control" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">القسم</label>
                                <input type="text" class="form-control" name="department">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">الوصف</label>
                                <textarea class="form-control" name="description"></textarea>
                            </div>
                            <div class="d-flex justify-content-between">
                                @can('إضافة')
                                    <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                                @endcan
                                <button type="button" class="btn btn-secondary w-50"
                                    data-bs-dismiss="modal">❌ إغلاق</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection