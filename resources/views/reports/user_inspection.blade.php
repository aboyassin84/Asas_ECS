@extends('layouts.app')

@section('title', 'فحص تفصيلي للموظف')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-search me-2"></i>فحص تفصيلي للموظف
                    </h4>
                </div>
            </div>
        </div>
    </div>

    <!-- معلومات الموظف -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">معلومات الموظف</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-12 mb-3">
                            <strong>الاسم:</strong> {{ $user->profile->official_name ?? $user->name }}
                        </div>
                        <div class="col-12 mb-3">
                            <strong>القسم:</strong> {{ $user->profile->department ?? 'غير محدد' }}
                        </div>
                        <div class="col-12 mb-3">
                            <strong>البريد الإلكتروني:</strong> {{ $user->email }}
                        </div>
                        <div class="col-12">
                            <strong>تاريخ الإنشاء:</strong> {{ $user->created_at->format('Y-m-d') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-light">
                    <h5 class="mb-0">إحصائيات الأداء</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="border rounded p-2 bg-primary text-white">
                                <small>المراسلات المرسلة</small>
                                <h4 class="mb-0">{{ $userStats['sent_count'] }}</h4>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-2 bg-dark text-white">
                                <small>المراسلات المستلمة</small>
                                <h4 class="mb-0">{{ $userStats['total_received'] }}</h4>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-2 bg-success text-white">
                                <small>المراسلات المقروءة</small>
                                <h4 class="mb-0">{{ $userStats['read_count'] }}</h4>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="border rounded p-2 bg-warning text-dark">
                                <small>الردود المرسلة</small>
                                <h4 class="mb-0">{{ $userStats['replies_sent'] }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- تفاصيل المراسلات -->
    <div class="row">
        <!-- الوثائق المرسلة -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-paper-plane me-2"></i>الوثائق المرسلة
                        <span class="badge bg-light text-dark">{{ $sentDocuments->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($sentDocuments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>رقم الوثيقة</th>
                                        <th>العنوان</th>
                                        <th>التاريخ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sentDocuments as $document)
                                    <tr>
                                        <td>{{ $document->document_number }}</td>
                                        <td>{{ Str::limit($document->title, 30) }}</td>
                                        <td>{{ $document->created_at->format('Y-m-d') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">لا توجد وثائق مرسلة</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- الوثائق المستلمة -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-inbox me-2"></i>الوثائق المستلمة
                        <span class="badge bg-light text-dark">{{ $receivedDocuments->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($receivedDocuments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>رقم الوثيقة</th>
                                        <th>العنوان</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($receivedDocuments as $document)
                                    @php
                                        $isRead = $userReceipts->where('document_id', $document->id)->whereNotNull('read_at')->count() > 0;
                                    @endphp
                                    <tr>
                                        <td>{{ $document->document_number }}</td>
                                        <td>{{ Str::limit($document->title, 30) }}</td>
                                        <td>
                                            @if($isRead)
                                                <span class="badge bg-success">مقروءة</span>
                                            @else
                                                <span class="badge bg-danger">غير مقروءة</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-envelope fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">لا توجد وثائق مستلمة</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- إيصالات الاستلام -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-receipt me-2"></i>إيصالات الاستلام
                        <span class="badge bg-light text-dark">{{ $userReceipts->count() }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    @if($userReceipts->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead>
                                    <tr>
                                        <th>رقم الوثيقة</th>
                                        <th>عنوان الوثيقة</th>
                                        <th>تاريخ الاستلام</th>
                                        <th>تاريخ القراءة</th>
                                        <th>الحالة</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($userReceipts as $receipt)
                                    <tr>
                                        <td>{{ $receipt->document->document_number ?? 'N/A' }}</td>
                                        <td>{{ Str::limit($receipt->document->title ?? 'غير معروف', 25) }}</td>
                                        <td>{{ $receipt->received_at ? $receipt->received_at->format('Y-m-d H:i') : 'لم يستلم' }}</td>
                                        <td>{{ $receipt->read_at ? $receipt->read_at->format('Y-m-d H:i') : 'لم يقرأ' }}</td>
                                        <td>
                                            @if($receipt->read_at)
                                                <span class="badge bg-success">مقروءة</span>
                                            @elseif($receipt->received_at)
                                                <span class="badge bg-warning text-dark">مستلمة</span>
                                            @else
                                                <span class="badge bg-secondary">معلقة</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-3">
                            <i class="fas fa-receipt fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">لا توجد إيصالات استلام</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- تحليل الأداء -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar me-2"></i>تحليل الأداء
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <div class="border rounded p-3">
                                <h6>نسبة القراءة</h6>
                                @php
                                    $readRate = $userStats['total_received'] > 0 ? 
                                        round(($userStats['read_count'] / $userStats['total_received']) * 100, 1) : 0;
                                @endphp
                                <div class="progress mb-2" style="height: 25px;">
                                    <div class="progress-bar 
                                        @if($readRate >= 90) bg-success
                                        @elseif($readRate >= 70) bg-info
                                        @elseif($readRate >= 50) bg-warning
                                        @else bg-danger @endif" 
                                        style="width: {{ $readRate }}%">
                                        <strong>{{ $readRate }}%</strong>
                                    </div>
                                </div>
                                <small class="text-muted">
                                    {{ $userStats['read_count'] }} من {{ $userStats['total_received'] }}
                                </small>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="border rounded p-3">
                                <h6>نسبة الردود</h6>
                                @php
                                    $responseRate = $userStats['total_received'] > 0 ? 
                                        round(($userStats['replies_sent'] / $userStats['total_received']) * 100, 1) : 0;
                                @endphp
                                <h3 class="text-{{ $responseRate >= 50 ? 'success' : 'danger' }}">
                                    {{ $responseRate }}%
                                </h3>
                                <small class="text-muted">
                                    {{ $userStats['replies_sent'] }} رد من {{ $userStats['total_received'] }} وثيقة
                                </small>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="border rounded p-3">
                                <h6>نشاط الإرسال</h6>
                                <h3 class="text-{{ $userStats['sent_count'] > 0 ? 'primary' : 'secondary' }}">
                                    {{ $userStats['sent_count'] }}
                                </h3>
                                <small class="text-muted">وثيقة مرسلة</small>
                            </div>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="border rounded p-3">
                                <h6>التقييم العام</h6>
                                @php
                                    $performanceScore = $userStats['sent_count'] * 2 + 
                                                      $userStats['read_count'] * 3 + 
                                                      $userStats['replies_sent'] * 4 -
                                                      $userStats['unread_count'] * 5;
                                    $performanceLevel = $performanceScore >= 150 ? ['ممتاز', 'success'] : 
                                                       ($performanceScore >= 100 ? ['جيد جدًا', 'info'] : 
                                                       ($performanceScore >= 70 ? ['جيد', 'primary'] : 
                                                       ($performanceScore >= 40 ? ['مقبول', 'warning'] : ['يحتاج تحسين', 'danger'])));
                                @endphp
                                <span class="badge bg-{{ $performanceLevel[1] }} fs-6">
                                    {{ $performanceLevel[0] }}
                                </span>
                                <div class="mt-2">
                                    <small class="text-muted">{{ $performanceScore }} نقطة</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- روابط العودة -->
    <div class="row mt-4">
        <div class="col-12 text-center">
            <a href="{{ route('reports.employees-performance-debug') }}" class="btn btn-primary me-2">
                <i class="fas fa-arrow-right me-1"></i>العودة لتقرير الموظفين
            </a>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-home me-1"></i>الرئيسية
            </a>
        </div>
    </div>
</div>
@endsection