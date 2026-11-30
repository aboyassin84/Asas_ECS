@extends('layouts.app')

@section('title', 'تقرير أداء الموظفين')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-chart-line me-2"></i>تقرير أداء الموظفين
                    </h4>
                    <p class="mb-0">متابعة استخدام المنظومة وقراءة المراسلات</p>
                </div>
            </div>
        </div>
    </div>

    <!-- فلتر التاريخ -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-body" id="container">
                    <form action="{{ route('reports.employees-performance') }}" method="GET" class="row g-3">
                        <div class="col-md-4">
                            <label for="date_from" class="form-label">من تاريخ</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ $dateFrom->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="date_to" class="form-label">إلى تاريخ</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" 
                                   value="{{ $dateTo->format('Y-m-d') }}">
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary me-2">
                                <i class="fas fa-filter me-1"></i>تصفية
                            </button>
                            <a href="{{ route('reports.employees-performance') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-redo me-1"></i>إعادة تعيين
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- إحصائيات سريعة -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center py-3">
                    <i class="fas fa-users fa-2x mb-2 opacity-50"></i>
                    <h4 class="mb-1">{{ count($performanceData) }}</h4>
                    <small>إجمالي الموظفين</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center py-3">
                    <i class="fas fa-eye fa-2x mb-2 opacity-50"></i>
                    <h4 class="mb-1">{{ round(collect($performanceData)->avg('read_rate'), 1) }}%</h4>
                    <small>متوسط القراءة</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body text-center py-3">
                    <i class="fas fa-envelope fa-2x mb-2 opacity-50"></i>
                    <h4 class="mb-1">{{ collect($performanceData)->sum('received_count') }}</h4>
                    <small>إجمالي الوارد + CC</small>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-3">
            <div class="card bg-warning text-white">
                <div class="card-body text-center py-3">
                    <i class="fas fa-reply fa-2x mb-2 opacity-50"></i>
                    <h4 class="mb-1">{{ collect($performanceData)->sum('replies_sent') }}</h4>
                    <small>الردود المرسلة</small>
                </div>
            </div>
        </div>
    </div>

    <!-- جدول الموظفين -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="fas fa-list me-2"></i>قائمة الموظفين
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0" id="employeesTable">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="25%" class="text-center">الموظف</th>
                                    <th width="12%" class="text-center">مرسلة</th>
                                    <th width="12%" class="text-center">مستلمة</th>
                                    <th width="12%" class="text-center">CC</th>
                                    <th width="12%" class="text-center">غير مقروء</th>
                                    <th width="12%" class="text-center">نسبة القراءة</th>
                                    <th width="10%" class="text-center">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($performanceData as $data)
                                @php
                                    $lastReadDate = $data['last_read_date'];
                                    $performanceLevel = $data['performance_level'];
                                @endphp
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    
                                    <!-- اسم الموظف - قابل للنقر -->
                                    <td>
                                        <a href="javascript:void(0)" 
                                           class="text-decoration-none employee-details"
                                           data-user-id="{{ $data['user']->id }}"
                                           data-user-name="{{ $data['user']->profile->official_name ?? $data['user']->name }}"
                                           data-user-department="{{ $data['user']->profile->department ?? 'غير محدد' }}"
                                           data-user-email="{{ $data['user']->email }}"
                                           data-sent-count="{{ $data['debug_info']['sent_count'] }}"
                                           data-received-to="{{ $data['debug_info']['received_as_to'] }}"
                                           data-received-cc="{{ $data['debug_info']['received_as_cc'] }}"
                                           data-total-received="{{ $data['debug_info']['total_received'] }}"
                                           data-read-count="{{ $data['debug_info']['read_count'] }}"
                                           data-unread-count="{{ $data['debug_info']['unread_count'] }}"
                                           data-replies-sent="{{ $data['debug_info']['replies_sent'] }}"
                                           data-read-rate="{{ $data['read_rate'] }}"
                                           data-last-read-date="{{ $lastReadDate }}"
                                           data-performance-status="{{ $performanceLevel[0] }}"
                                           data-performance-color="{{ $performanceLevel[1] }}"
                                           data-performance-icon="{{ $performanceLevel[2] }}">
                                            <div class="d-flex align-items-center">
                                                <div class="flex-grow-1 ms-3">
                                                    <strong class="d-block text-dark">{{ $data['user']->profile->official_name ?? $data['user']->name }}</strong>
                                                    <small class="text-muted d-block">
                                                        <i class="fas fa-building me-1"></i>
                                                        {{ $data['user']->profile->department ?? 'غير محدد' }}
                                                    </small>
                                                </div>
                                            </div>
                                        </a>
                                    </td>
                                    
                                    <!-- المراسلات المرسلة -->
                                    <td class="text-center">
                                        @if($data['debug_info']['sent_count'] > 0)
                                            <span class="badge bg-primary fs-6">
                                                {{ $data['debug_info']['sent_count'] }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary fs-6">0</span>
                                        @endif
                                    </td>
                                    
                                    <!-- المستلمة (TO) -->
                                    <td class="text-center">
                                        @if($data['debug_info']['received_as_to'] > 0)
                                            <span class="badge bg-info fs-6">
                                                {{ $data['debug_info']['received_as_to'] }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary fs-6">0</span>
                                        @endif
                                    </td>
                                    
                                    <!-- CC -->
                                    <td class="text-center">
                                        @if($data['debug_info']['received_as_cc'] > 0)
                                            <span class="badge bg-secondary fs-6">
                                                {{ $data['debug_info']['received_as_cc'] }}
                                            </span>
                                        @else
                                            <span class="badge bg-secondary fs-6">0</span>
                                        @endif
                                    </td>
                                    
                                    <!-- غير مقروء -->
                                    <td class="text-center">
                                        @if($data['debug_info']['unread_count'] > 0)
                                            <span class="badge bg-danger fs-6">
                                                {{ $data['debug_info']['unread_count'] }}
                                            </span>
                                        @else
                                            <span class="badge bg-success fs-6">
                                                0
                                            </span>
                                        @endif
                                    </td>
                                    
                                    <!-- نسبة القراءة -->
                                    <td class="text-center">
                                        @if($data['debug_info']['total_received'] > 0)
                                            <div class="progress" style="height: 25px;">
                                                <div class="progress-bar 
                                                    @if($data['read_rate'] >= 90) bg-success
                                                    @elseif($data['read_rate'] >= 70) bg-info
                                                    @elseif($data['read_rate'] >= 50) bg-warning
                                                    @else bg-danger @endif" 
                                                    style="width: {{ $data['read_rate'] }}%">
                                                    <strong>{{ $data['read_rate'] }}%</strong>
                                                </div>
                                            </div>
                                        @else
                                            <span class="badge bg-secondary">لا توجد مراسلات</span>
                                        @endif
                                    </td>
                                    
                                    <!-- الحالة -->
                                    <td class="text-center">
                                        <span class="badge bg-{{ $performanceLevel[1] }} fs-6">
                                            <i class="{{ $performanceLevel[2] }} me-1"></i>
                                            {{ $performanceLevel[0] }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if(count($performanceData) == 0)
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted">لا توجد بيانات في الفترة المحددة</h4>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- مودال تفاصيل الموظف -->
<div class="modal fade" id="employeeModal" tabindex="-1" aria-labelledby="employeeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="employeeModalLabel">
                    <i class="fas fa-user-circle me-2"></i>
                    <span id="modalEmployeeName">تفاصيل الموظف</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- المحتوى سيتم تحميله هنا -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>إغلاق
                </button>
                <button type="button" class="btn btn-success" onclick="printModalContent()">
                    <i class="fas fa-print me-1"></i>طباعة التقرير
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.employee-details:hover {
    background: transparent !important;
}
.employee-details .text-dark:hover {
    color: #0d6efd !important;
}


.progress {
    border-radius: 10px;
    background-color: gray;
    
.badge {
    font-size: 0.85rem;
    padding: 0.5em 0.8em;
}
.table th {
    border-top: none;
    font-weight: 600;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    if ($.fn.DataTable) {
        if (!$.fn.dataTable.isDataTable('#employeesTable')) {
            $('#employeesTable').DataTable({
                "pageLength": 25,
                "order": [[ 6, "desc" ]],
                "language": {
                    "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
                },
                "responsive": true,
                "columnDefs": [
                    { 
                        "targets": 6,
                        "type": "num",
                        "render": function (data, type, row) {
                            if (type === 'sort') {
                                // استخراج الرقم من النسبة
                                var match = data.match(/>(\d+(\.\d+)?)%</);
                                return match ? parseFloat(match[1]) : 0;
                            }
                            return data;
                        }
                    }
                ],
                "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>'
            });
        }
    }


    // تفعيل المودال عند النقر على اسم الموظف
    $('.employee-details').on('click', function() {
        const userId = $(this).data('user-id');
        const userName = $(this).data('user-name');
        const userDepartment = $(this).data('user-department');
        const userEmail = $(this).data('user-email');
        const sentCount = $(this).data('sent-count');
        const receivedTo = $(this).data('received-to');
        const receivedCc = $(this).data('received-cc');
        const totalReceived = $(this).data('total-received');
        const readCount = $(this).data('read-count');
        const unreadCount = $(this).data('unread-count');
        const repliesSent = $(this).data('replies-sent');
        const readRate = $(this).data('read-rate');
        const lastReadDate = $(this).data('last-read-date');
        const performanceStatus = $(this).data('performance-status');
        const performanceColor = $(this).data('performance-color');
        const performanceIcon = $(this).data('performance-icon');

        // تحديث عنوان المودال
        $('#modalEmployeeName').text(userName);

        // بناء محتوى المودال المحسن للطباعة
        const modalContent = `
            <div class="row" id="printableContent">
                <!-- ترويسة التقرير للطباعة -->
                <div class="col-12 text-center mb-4 print-header">
                    <h3 class="text-primary mb-2">تقرير أداء الموظف</h3>
                    <h4 class="mb-2">${userName}</h4>
                    <p class="text-muted mb-1">${userDepartment} - ${userEmail}</p>
                    <p class="text-muted mb-3">الفترة من ${$('input[name="date_from"]').val()} إلى ${$('input[name="date_to"]').val()}</p>
                    <div class="mb-3">
                        <span class="badge bg-${performanceColor} fs-5 p-2">
                            <i class="${performanceIcon} me-1"></i>${performanceStatus}
                        </span>
                    </div>
                    <hr class="my-3">
                </div>

                <!-- ملخص سريع -->
                <div class="col-12 mb-4">
                    <div class="row text-center">
                        <div class="col-md-2 col-6 mb-3">
                            <div class="border rounded p-2 bg-primary text-white">
                                <div class="fw-bold fs-5">${sentCount}</div>
                                <small>مرسلة</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="border rounded p-2 bg-info text-white">
                                <div class="fw-bold fs-5">${totalReceived}</div>
                                <small>مستلمة</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="border rounded p-2 bg-success text-white">
                                <div class="fw-bold fs-5">${readCount}</div>
                                <small>مقروءة</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="border rounded p-2 bg-danger text-white">
                                <div class="fw-bold fs-5">${unreadCount}</div>
                                <small>غير مقروء</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="border rounded p-2 bg-warning text-dark">
                                <div class="fw-bold fs-5">${repliesSent}</div>
                                <small>ردود</small>
                            </div>
                        </div>
                        <div class="col-md-2 col-6 mb-3">
                            <div class="border rounded p-2 bg-secondary text-white">
                                <div class="fw-bold fs-5">${readRate}%</div>
                                <small>نسبة القراءة</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- التفاصيل -->
                <div class="col-12">
                    <div class="row">
                        <!-- توزيع المراسلات -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-envelope me-2"></i>توزيع المراسلات</h6>
                                </div>
                                <div class="card-body">
                                    ${totalReceived > 0 ? `
                                        <div class="list-group list-group-flush">
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <span>مرسلة إليه مباشرة</span>
                                                <span class="badge bg-info">${receivedTo}</span>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <span>نسخة (CC)</span>
                                                <span class="badge bg-secondary">${receivedCc}</span>
                                            </div>
                                            <div class="list-group-item d-flex justify-content-between align-items-center">
                                                <span>إجمالي المستلمة</span>
                                                <span class="badge bg-dark">${totalReceived}</span>
                                            </div>
                                        </div>
                                    ` : `
                                        <div class="text-center py-3 text-muted">
                                            <i class="fas fa-envelope-open fa-2x mb-2"></i>
                                            <p class="mb-0">لا توجد مراسلات مستلمة</p>
                                        </div>
                                    `}
                                </div>
                            </div>
                        </div>

                        <!-- نسبة القراءة -->
                        <div class="col-md-6 mb-4">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0"><i class="fas fa-chart-line me-2"></i>معدل القراءة</h6>
                                </div>
                                <div class="card-body">
                                    ${totalReceived > 0 ? `
                                        <div class="text-center mb-3">
                                            <div class="display-4 fw-bold text-${readRate >= 50 ? 'success' : 'danger'}">
                                                ${readRate}%
                                            </div>
                                            <div class="progress mb-3" style="height: 20px;">
                                                <div class="progress-bar bg-${readRate >= 80 ? 'success' : readRate >= 50 ? 'warning' : 'danger'}" 
                                                     style="width: ${readRate}%"></div>
                                            </div>
                                        </div>
                                        <div class="row text-center">
                                            <div class="col-6">
                                                <div class="text-success fw-bold fs-5">${readCount}</div>
                                                <small class="text-muted">مقروءة</small>
                                            </div>
                                            <div class="col-6">
                                                <div class="text-danger fw-bold fs-5">${unreadCount}</div>
                                                <small class="text-muted">غير مقروءة</small>
                                            </div>
                                        </div>
                                    ` : `
                                        <div class="text-center py-3 text-muted">
                                            <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                            <p class="mb-0">لا توجد بيانات للقراءة</p>
                                        </div>
                                    `}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- معلومات إضافية -->
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-light">
                            <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>معلومات إضافية</h6>
                        </div>
                        <div class="card-body">
                            ${lastReadDate ? `
                                <div class="alert alert-success">
                                    <i class="fas fa-check-circle me-2"></i>
                                    <strong>آخر نشاط:</strong> تمت قراءة آخر رسالة في 
                                    <span class="fw-bold">${lastReadDate}</span>
                                </div>
                            ` : totalReceived > 0 ? `
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>ملاحظة:</strong> لم يقم بقراءة أي رسالة خلال الفترة المحددة
                                </div>
                            ` : `
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    <strong>ملاحظة:</strong> لم يتم إرسال أي مراسلات خلال الفترة المحددة
                                </div>
                            `}
                            
                            <!-- ملاحظات -->
                            <div class="mt-3 p-3 bg-light rounded">
                                <h6 class="mb-2">تقييم الأداء:</h6>
                                <p class="mb-1"><strong>الحالة:</strong> <span class="badge bg-${performanceColor}">${performanceStatus}</span></p>
                                <p class="mb-1"><strong>نسبة القراءة:</strong> ${readRate}%</p>
                                <p class="mb-0"><strong>التقييم:</strong> 
                                    ${readRate >= 80 ? 'أداء ممتاز في متابعة المراسلات' :
                                      readRate >= 60 ? 'أداء جيد في متابعة المراسلات' :
                                      readRate >= 40 ? 'أداء متوسط يحتاج تحسين' :
                                      readRate > 0 ? 'أداء ضيف في متابعة المراسلات' :
                                      'لم يقم بمتابعة المراسلات'}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- تذييل التقرير -->
                <div class="col-12 mt-4 text-center print-footer">
                    <hr>
                    <small class="text-muted">
                        تم إنشاء التقرير في ${new Date().toLocaleString('ar-EG')} 
                        | نظام إدارة المراسلات
                    </small>
                </div>
            </div>
        `;

        $('#modalContent').html(modalContent);
        $('#employeeModal').modal('show');
    });
});

// دالة الطباعة المحسنة
function printModalContent() {
    const printableContent = document.getElementById('printableContent').innerHTML;
    const employeeName = document.getElementById('modalEmployeeName').textContent;
    
    const printWindow = window.open('', '_blank', 'width=1000,height=800');
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl" lang="ar">
        <head>
            <title>تقرير أداء الموظف - ${employeeName}</title>
            <meta charset="utf-8">
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
            <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
            <style>
                @media print {
                    body { 
                        font-family: 'Arial', sans-serif; 
                        padding: 20px; 
                        background: white;
                        font-size: 14px;
                    }
                    .print-header { 
                        border-bottom: 2px solid #0d6efd; 
                        padding-bottom: 15px;
                        margin-bottom: 20px;
                    }
                    .print-footer { 
                        border-top: 1px solid #dee2e6; 
                        padding-top: 15px;
                        margin-top: 20px;
                    }
                    .card { 
                        border: 1px solid #dee2e6 !important;
                        margin-bottom: 15px;
                    }
                    .badge { font-size: 0.8rem; }
                    .progress { height: 20px; }
                    .no-print { display: none !important; }
                    .btn { display: none !important; }
                }
                @media screen {
                    .no-print { display: block; }
                }
                body { font-family: Arial, sans-serif; }
                .card { box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
            </style>
        </head>
        <body>
            <div class="container-fluid">
                <div class="no-print text-center mb-4">
                    <button class="btn btn-secondary me-2" onclick="window.close()">
                        <i class="fas fa-times me-1"></i>إغلاق النافذة
                    </button>
                    <button class="btn btn-primary" onclick="window.print()">
                        <i class="fas fa-print me-1"></i>طباعة التقرير
                    </button>
                </div>
                ${printableContent}
            </div>
            <script>
                window.onload = function() {
                    // طباعة تلقائية عند فتح النافذة
                    setTimeout(() => {
                        window.print();
                    }, 500);
                };
            <\/script>
        </body>
        </html>
    `);
    
    printWindow.document.close();
}
</script>
@endsection