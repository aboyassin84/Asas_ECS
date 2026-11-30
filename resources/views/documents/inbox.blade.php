@extends('layouts.app')
@section('title', 'صندوق الوارد')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-10 mx-auto">
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">صندوق الوارد</h4>
                    <small>جميع الوثائق المرسلة إليك</small>
                </div>
                <div class="page-body" id="container">
                    <form method="GET" class="filter-bar row g-3">
                        <div class="col-md-3">
                            <label for="date_from" class="form-label">من تاريخ</label>
                            <input type="date" name="date_from" id="date_from" class="form-control"
                                value="{{ request('date_from', \Carbon\Carbon::now()->subMonth()->startOfMonth()->format('Y-m-d')) }}">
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
                                        {{ $user->profile?->official_name ?? $user->name; }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">تصفية</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-hover asas-table DataTable">
                            <thead>
                                <tr>
                                    <th class="text-center">#</th>
                                    <th class="text-center">الرقم</th>
                                    <th class="text-center">العنوان</th>
                                    <th class="text-center">المرسل</th>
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

                                        $newReply = \App\Models\Reply::where('document_id', $doc->id)
                                            ->where(function ($query) use ($doc) {
                                                if ($doc->sender_id == auth()->id()) {
                                                    $query->whereIn('user_id', array_map('intval', $doc->recipient_ids ?? []));
                                                }
                                                $query->orWhereJsonContains('recipient_ids', (string) auth()->id())
                                                      ->orWhereJsonContains('recipient_ids', (int) auth()->id());
                                            })
                                            ->with('user')
                                            ->orderBy('created_at', 'desc')
                                            ->first();

                                        // ✅ حساب عدد المرفقات
                                        $attachmentsCount = $doc->attachments->count();

                                        // ✅ التحقق إذا كانت الوثيقة تحتوي على CC
                                        $hasCC = $doc->cc_recipients && count($doc->cc_recipients) > 0;
                                    @endphp
                                    <tr class="{{ $isUnread ? 'table-warning fw-bold' : ($newReply ? 'table-info' : '') }} text-center">
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $doc->document_number }}</strong>
                                            @if($isUnread)
                                                <span class="badge bg-danger">جديد</span>
                                            @elseif($newReply)
                                                <span class="badge bg-warning">رد من {{ $newReply->user->name }}</span>
                                            @endif
                                            
                                            {{-- علامة CC --}}
                                            @if($hasCC)
                                                <span class="badge bg-secondary" title="تحتوي على نسخ للإطلاع (CC)">
                                                    <i class="fas fa-copy me-1"></i> CC
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ Str::limit($doc->title, 50) }}</td>
                                        <td>
                                            {{ $doc->sender->profile?->official_name ?? $doc->sender->name }}<br>
                                           
                                            @if($attachmentsCount > 0)
                                                <span class="badge bg-info">
                                                    <i class="fas fa-paperclip me-1"></i> {{ $attachmentsCount }}
                                                </span>
                                                <br>
                                            @endif
                                            
                                             <span style="color:red;">
                                                {{ $doc->sender->profile?->branch ?? '' }}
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
                </div>
            </div>
        </div>
    </div>
@endsection