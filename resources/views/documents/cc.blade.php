@extends('layouts.app')
@section('title', 'نسخ للإطلاع (CC)')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-10 mx-auto">
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">نسخ للإطلاع (CC)</h4>
                    <small>للاطلاع فقط — بدون رد</small>
                </div>
                <div class="page-body" id="container">
                    <form method="GET" class="filter-bar row g-3">
                        <div class="col-md-3">
                            <label for="date_from" class="form-label">من تاريخ</label>
                            <input type="date" name="date_from" id="date_from" class="form-control"
                                value="{{ request('date_from', \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label for="date_to" class="form-label">إلى تاريخ</label>
                            <input type="date" name="date_to" id="date_to" class="form-control"
                                value="{{ request('date_to', \Carbon\Carbon::now()->format('Y-m-d')) }}">
                        </div>
                        <div class="col-md-3">
                            <label for="sender" class="form-label">المرسل</label>
                            <select name="sender" id="sender" class="form-select">
                                <option value="">الكل</option>
                                @foreach ($senders as $user)
                                    <option value="{{ $user->id }}" {{ request('sender') == $user->id ? 'selected' : '' }}>
                                        {{ $user->profile?->official_name ?? $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">تصفية</button>
                        </div>
                    </form>

                    <!-- إحصائية -->
                    @if($unreadCCDocuments > 0)
                        <div class="alert alert-warning mb-3">
                            <i class="fas fa-bell"></i> لديك <strong>{{ $unreadCCDocuments }}</strong> وثيقة غير مقروءة في نسخ الإطلاع
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-hover asas-table DataTable">
                            <thead class="table-info">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">الرقم</th>
                                    <th class="text-center">العنوان</th>
                                    <th class="text-center">المرسل</th>
                                    <th class="text-center">نوع المستلم</th>
                                    <th class="text-center">التاريخ</th>
                                    <th class="text-center">الحالة</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documents as $doc)
                                    @php
                                        $receipt = $doc->receipts->where('user_id', auth()->id())->first();
                                        $isUnread = !$receipt?->read_at;
                                        $isCC = $doc->isCCRecipient(auth()->id());
                                        
                                        $attachmentsCount = $doc->attachments->count();
                                    @endphp
                                    <tr class="{{ $isUnread ? 'table-warning fw-bold' : '' }} text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $doc->document_number }}</strong>
                                            @if($isUnread)
                                                <span class="badge bg-danger">جديد</span>
                                            @endif
                                            @if($attachmentsCount > 0)
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-paperclip"></i> {{ $attachmentsCount }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ Str::limit($doc->title, 50) }}</td>
                                        <td>{{ $doc->sender->profile?->official_name ?? $doc->sender->name }}</td>
                                        <td>
                                            <span class="badge bg-info">
                                                <i class="fas fa-eye"></i> للإطلاع فقط
                                            </span>
                                        </td>
                                        <td>{{ $doc->issued_at?->format('Y-m-d') }}</td>
                                        <td>
                                            @if($receipt?->read_at)
                                                <span class="badge bg-success">مقروءة</span>
                                            @elseif($receipt?->received_at)
                                                <span class="badge bg-info">مستلمة</span>
                                            @else
                                                <span class="badge bg-secondary">مُرسَلة</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('documents.show', $doc->id) }}"
                                               class="btn btn-sm {{ $isUnread ? 'btn-primary' : 'btn-info' }}">
                                                {{ $isUnread ? '📬 افتح' : '👁 عرض' }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($documents->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">لا توجد وثائق في نسخ الإطلاع</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection