@extends('layouts.app')

@section('title', 'إدارة المستخدمين')

@section('content')

    <div class="container">
        <div class="col-lg-12 col-md-10 mx-auto">
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">إدارة المستخدمين</h4>
                    <small>تفعيل الحسابات وإيقافها</small>
                </div>
                <div class="page-body" id="container">

                    {{-- رسائل النجاح والخطأ --}}

                    @include('partials.alerts')

                    <!-- جدول المستخدمين -->
                    <div class="table-responsive">
                        <table class="table table-hover asas-table text-center DataTable">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الحالة</th>
                                    <th>إجراء</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $user)
                                    @if ($user->id != 1)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $user->name }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>
                                                <form action="{{ route('users.updateStatus', $user->id) }}" method="POST">
                                                    @csrf
                                                    <select name="status" class="form-select">
                                                        <option value="active"
                                                            {{ $user->status == 'active' ? 'selected' : '' }}>نشط</option>
                                                        <option value="inactive"
                                                            {{ $user->status == 'inactive' ? 'selected' : '' }}>غير نشط
                                                        </option>
                                                    </select>
                                            </td>
                                            <td>
                                                <button type="submit" class="btn btn-sm btn-primary">تحديث</button>
                                                </form>
                                                @if(empty($impersonating) && \App\Support\Impersonation::allowed(auth()->user()) && \App\Support\Impersonation::canViewTarget(auth()->user(), $user))
                                                    <form action="{{ route('impersonation.start', $user) }}" method="POST" class="mt-2">
                                                        @csrf
                                                        <button type="submit" class="btn btn-sm btn-outline-warning">عرض حسابه</button>
                                                    </form>
                                                @endif
                                            </td>
                                        </tr>
                                    @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
