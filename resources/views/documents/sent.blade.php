@extends('layouts.app')
@section('title', 'الوثائق الصادرة')

@section('content')
    <div class="container">
        <div class="col-lg-12 col-md-10 mx-auto">
            <div class="page-surface">
                <div class="page-hero">
                    <h4 class="mb-0">الوثائق الصادرة</h4>
                    <small>ما أرسلته ومتابعة القراءة</small>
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
                            <label for="recipient" class="form-label">المرسل إليه</label>
                            <select name="recipient" id="recipient" class="form-select">
                                <option value="">الكل</option>
                                @foreach ($recipients as $user)
                                    <option value="{{ $user->id }}"
                                        {{ request('recipient') == $user->id ? 'selected' : '' }}>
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
                                    <th class="text-center">المرسل إليه</th>
                                    <th class="text-center">التاريخ</th>
                                    <th class="text-center">القراءة</th>
                                    <th class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($documents as $doc)
                                    @php
                                        // جلب أسماء المستلمين وحالتهم
                                        $recipientsWithStatus = [];
                                        $unreadCount = 0;

                                        foreach ($doc->recipient_ids ?? [] as $recipientId) {
                                            $user = \App\Models\User::find($recipientId);
                                            if (!$user) {
                                                continue;
                                            }

                                            $receipt = $doc->receipts->where('user_id', $recipientId)->first();
                                            $isRead = $receipt && $receipt->read_at;

                                            $recipientsWithStatus[] = [
                                                'name' => $user->profile?->official_name ?? $user->name,
                                                'is_read' => $isRead,
                                            ];

                                            if (!$isRead) {
                                                $unreadCount++;
                                            }
                                        }

                                        // ✅ حساب عدد المرفقات
                                        $attachmentsCount = $doc->attachments->count();

                                        // ✅ التحقق إذا كانت الوثيقة تحتوي على CC
                                        $hasCC = $doc->cc_recipients && count($doc->cc_recipients) > 0;
                                        $ccRecipientsCount = $hasCC ? count($doc->cc_recipients) : 0;

                                        // حساب الردود الجديدة (كما كان)
                                        $unreadReplies = 0;
                                        foreach ($doc->replies as $reply) {
                                            $receipt = $doc->receipts->where('user_id', $doc->sender_id)->first();
                                            if (
                                                !$receipt ||
                                                $reply->created_at > ($receipt->read_at ?? now()->subDays(1))
                                            ) {
                                                $unreadReplies++;
                                            }
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>
                                            <strong>{{ $doc->document_number }}</strong>
                                            @if ($attachmentsCount > 0)
                                                <span class="badge bg-info">
                                                    <i class="fas fa-paperclip"></i> {{ $attachmentsCount }}
                                                </span>
                                            @endif
                                            
                                            {{-- علامة CC --}}
                                            @if($hasCC)
                                                <span class="badge bg-secondary" title="تحتوي على {{ $ccRecipientsCount }} نسخة للإطلاع (CC)">
                                                    <i class="fas fa-copy me-1"></i> CC ({{ $ccRecipientsCount }})
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ Str::limit($doc->title, 50) }}</td>
                                        <td>
                                            @if (count($recipientsWithStatus) > 0)
                                                @foreach ($recipientsWithStatus as $rs)
                                                    <span class="d-block">
                                                        {{ $rs['name'] }}
                                                        @if ($rs['is_read'])
                                                            <i class="fas fa-eye text-success" title="تمت القراءة"></i>
                                                        @else
                                                            <i class="fas fa-envelope text-warning" title="لم يقرأ بعد"></i>
                                                        @endif
                                                    </span>
                                                @endforeach
                                            @else
                                                <span class="text-muted">لا يوجد مستلمين</span>
                                            @endif
                                            
                                            {{-- عرض مستلمي CC إن وجدوا --}}
                                            @if($hasCC)
                                                <div class="mt-2 pt-2 border-top">
                                                    <small class="text-muted">
                                                        <i class="fas fa-copy me-1"></i> للإطلاع:
                                                        @php
                                                            $ccUsers = \App\Models\User::whereIn('id', $doc->cc_recipients)->get();
                                                            $ccNames = $ccUsers->map(function($user) {
                                                                return $user->profile?->official_name ?? $user->name;
                                                            })->implode('، ');
                                                        @endphp
                                                        {{ Str::limit($ccNames, 40) }}
                                                    </small>
                                                </div>
                                            @endif
                                        </td>
                                        <td style="white-space: nowrap;">{{ $doc->issued_at?->format('Y-m-d') }}</td>

                                        <td>
                                            @if ($unreadCount > 0)
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-exclamation-circle"></i> {{ $unreadCount }} لم يقرأوا
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check"></i> الكل قرأ
                                                </span>
                                            @endif
                                        </td>
                                        
                                        <td>
                                            <a href="{{ route('documents.show', $doc->id) }}"
                                                class="btn btn-sm btn-info">👁 عرض</a>
                                            @if ($unreadReplies > 0)
                                                <span class="badge bg-warning ms-1">
                                                    <i class="fas fa-reply"></i> {{ $unreadReplies }} ردود جديدة
                                                </span>
                                            @endif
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