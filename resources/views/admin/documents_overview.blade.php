@extends('layouts.app')
@section('title', 'لوحة تحكم المراسلات - الإدارة العليا')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <!-- العنوان -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body text-center py-4 bg-dark text-white">
                        <h4 class="mb-0">🏢 لوحة تحكم المراسلات - الإدارة العليا</h4>
                        <p class="mb-0">عرض جميع المراسلات الصادرة والواردة في النظام</p>
                    </div>
                </div>

                <!-- فلترات متقدمة -->
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">🔍 فلاتر البحث المتقدم</h5>
                    </div>
                    <div class="card-body" id="container">
                        <form method="GET" class="row g-3">
                            <div class="col-md-2">
                                <label class="form-label">من تاريخ</label>
                                <input type="date" name="date_from" class="form-control" 
                                       value="{{ request('date_from', now()->startOfMonth()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">إلى تاريخ</label>
                                <input type="date" name="date_to" class="form-control" 
                                       value="{{ request('date_to', now()->format('Y-m-d')) }}">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">نوع الوثيقة</label>
                                <select name="type" class="form-select">
                                    <option value="">الكل</option>
                                    <option value="صادر" {{ request('type') == 'صادر' ? 'selected' : '' }}>صادر</option>
                                    <option value="واردة" {{ request('type') == 'واردة' ? 'selected' : '' }}>واردة</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">القسم</label>
                                <select name="department" class="form-select">
                                    <option value="">الكل</option>
                                    @foreach($departments as $dept)
                                        <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                                            {{ $dept }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">المرسل</label>
                                <select name="sender" class="form-select">
                                    <option value="">الكل</option>
                                    @foreach($senders as $user)
                                        <option value="{{ $user->id }}" {{ request('sender') == $user->id ? 'selected' : '' }}>
                                            {{ $user->profile?->official_name ?? $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">المستلم</label>
                                <select name="recipient" class="form-select">
                                    <option value="">الكل</option>
                                    @foreach($allUsers as $user)
                                        <option value="{{ $user->id }}" {{ request('recipient') == $user->id ? 'selected' : '' }}>
                                            {{ $user->profile?->official_name ?? $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">حالة القراءة</label>
                                <select name="read_status" class="form-select">
                                    <option value="">الكل</option>
                                    <option value="read" {{ request('read_status') == 'read' ? 'selected' : '' }}>مقروء</option>
                                    <option value="unread" {{ request('read_status') == 'unread' ? 'selected' : '' }}>غير مقروء</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">بحث</button>
                                <a href="{{ route('admin.documents.overview') }}" class="btn btn-secondary">إعادة تعيين</a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- جدول الوثائق -->
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            📋 جميع المراسلات 
                            <span class="badge bg-light text-dark">{{ $documents->total() }}</span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>#</th>
                                        <th>الرقم</th>
                                        <th>العنوان</th>
                                        <th>النوع</th>
                                        <th>المرسل</th>
                                        <th>المستلمون</th>
                                        <th>القسم</th>
                                        <th>التاريخ</th>
                                        <th>المرفقات</th>
                                        <th>الردود</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($documents as $document)
                                        @php
                                            $recipientNames = [];
                                            foreach ($document->recipient_ids ?? [] as $recipientId) {
                                                $user = \App\Models\User::with('profile')->find($recipientId);
                                                if ($user) {
                                                    $recipientNames[] = $user->profile?->official_name ?? $user->name;
                                                }
                                            }
                                            $recipients = implode('، ', $recipientNames);
                                        @endphp
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <strong>{{ $document->document_number }}</strong>
                                                @if($document->cc_recipients && count($document->cc_recipients) > 0)
                                                    <span class="badge bg-info" title="تحتوي على CC">CC</span>
                                                @endif
                                            </td>
                                            <td>{{ Str::limit($document->title, 40) }}</td>
                                            <td>
                                                <span class="badge {{ $document->type == 'صادر' ? 'bg-primary' : 'bg-success' }}">
                                                    {{ $document->type }}
                                                </span>
                                            </td>
                                            <td>{{ $document->sender->profile?->official_name ?? $document->sender->name }}</td>
                                            <td>{{ Str::limit($recipients, 30) }}</td>
                                            <td>{{ $document->department }}</td>
                                            <td>{{ $document->issued_at?->format('Y-m-d') }}</td>
                                            <td class="text-center">
                                                @if($document->attachments_count > 0)
                                                    <span class="badge bg-secondary">
                                                        <i class="fas fa-paperclip"></i> {{ $document->attachments_count }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if($document->replies_count > 0)
                                                    <span class="badge bg-warning text-dark">
                                                        <i class="fas fa-reply"></i> {{ $document->replies_count }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('admin.documents.overview.show', $document->id) }}" 
                                                   class="btn btn-sm btn-info" title="عرض الوثيقة">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- الترقيم -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $documents->links() }}
                        </div>

                        @if($documents->isEmpty())
                            <div class="text-center py-5">
                                <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                <p class="text-muted">لا توجد وثائق لعرضها</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection