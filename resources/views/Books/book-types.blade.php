@extends('layouts.app')

@section('title', 'أنواع الدفاتر')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-10 mx-auto">
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">أنواع الدفاتر</h4>
                    <small>تعريف أنواع الدفاتر وحدود الطلب</small>
                </div>
                <div class="page-body" id="container">

                    {{-- رسائل النجاح والخطأ --}}
                    @include('partials.alerts')

                    <!-- زر إضافة نوع دفتر جديد -->
                    <button class="btn btn-primary mb-3 w-100" data-bs-toggle="modal" data-bs-target="#addBookTypeModal">
                        ➕ إضافة نوع دفتر جديد
                    </button>

                    <!-- جدول أنواع الدفاتر -->
                    <div class="table-responsive">
                        <table class="table table-hover asas-table text-center DataTable">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">اسم نوع الدفتر</th>
                                    <th class="text-center">عدد السريالات في الدفتر</th>
                                    <th class="text-center">الحد الأدنى للطلب</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookTypes as $type)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $type->name }}</td>
                                        <td>{{ $type->serials_per_book }}</td>
                                        <td>{{ $type->minimum_order }}</td>
                                        <td>
                                            <!-- زر تعديل -->
                                            <button class="btn btn-warning btn-sm"
                                                style="font-size: 0.75rem; padding: 0.35rem 0.6rem;"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editBookTypeModal{{ $type->id }}">
                                                ✏ تعديل
                                            </button>

                                            <!-- زر حذف -->
                                            <form action="{{ route('book-types.destroy', $type->id) }}" method="POST"
                                                class="d-inline delete-form">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    style="font-size: 0.75rem; padding: 0.35rem 0.6rem;"
                                                    onclick="return confirm('هل أنت متأكد من حذف نوع الدفتر: {{ $type->name }}؟')">
                                                    🗑 حذف
                                                </button>
                                            </form>
                                        </td>
                                    </tr>

                                    <!-- Modal تعديل -->
                                    <div class="modal fade" id="editBookTypeModal{{ $type->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">✏ تعديل نوع الدفتر</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <form action="{{ route('book-types.update', $type->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="mb-3">
                                                            <label class="form-label">اسم نوع الدفتر</label>
                                                            <input type="text" class="form-control" name="name"
                                                                value="{{ old('name', $type->name) }}" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">عدد السريالات في الدفتر</label>
                                                            <input type="number" class="form-control" name="serials_per_book"
                                                                value="{{ old('serials_per_book', $type->serials_per_book) }}" min="1" required>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">الحد الأدنى للطلب</label>
                                                            <input type="number" class="form-control" name="minimum_order"
                                                                value="{{ old('minimum_order', $type->minimum_order) }}" min="1" required>
                                                            <div class="form-text">الحد الأدنى لعدد الدفاتر التي يمكن طلبها من هذا النوع</div>
                                                        </div>
                                                        <div class="d-flex justify-content-between">
                                                            <button type="submit" class="btn btn-success w-50">💾 حفظ</button>
                                                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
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

    <!-- Modal إضافة جديد -->
    <div class="modal fade" id="addBookTypeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">➕ إضافة نوع دفتر جديد</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form action="{{ route('book-types.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">اسم نوع الدفتر</label>
                            <input type="text" class="form-control" name="name"
                                value="{{ old('name') }}" placeholder="مثال: إيصالات دفع" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">عدد السريالات في الدفتر</label>
                            <input type="number" class="form-control" name="serials_per_book"
                                value="{{ old('serials_per_book') }}" placeholder="مثال: 100" min="1" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">الحد الأدنى للطلب</label>
                            <input type="number" class="form-control" name="minimum_order"
                                value="{{ old('minimum_order', 1) }}" placeholder="مثال: 5" min="1" required>
                            <div class="form-text">الحد الأدنى لعدد الدفاتر التي يمكن طلبها من هذا النوع</div>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary w-50">✅ إضافة</button>
                            <button type="button" class="btn btn-secondary w-50" data-bs-dismiss="modal">❌ إغلاق</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection