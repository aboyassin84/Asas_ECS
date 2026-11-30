@extends('layouts.app')

@section('title', 'لوحة التقارير الإدارية والموارد البشرية')

@section('content')
    <div class="container mt-4">
        <div class="card-body" id="container">
            <div class="row mb-4">
                <div class="col-12">
                    <h3 class="text-center text-primary fw-bold">
                        <i class="fas fa-chart-line me-2"></i> لوحة التقارير الإدارية والموارد البشرية
                    </h3>
                    <p class="text-muted text-center">
                        تقارير شاملة لدعم اتخاذ القرار — محدثة حتى {{ now()->format('Y-m-d H:i') }}
                    </p>
                </div>
            </div>

            <!-- Nav Tabs -->
            <ul class="nav nav-tabs mb-4" id="reportTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="manager-tab" data-bs-toggle="tab" data-bs-target="#manager"
                        type="button" role="tab">
                        تقارير المديرين
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="hr-tab" data-bs-toggle="tab" data-bs-target="#hr" type="button"
                        role="tab">
                        تقارير الموارد البشرية
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="executive-tab" data-bs-toggle="tab" data-bs-target="#executive"
                        type="button" role="tab">
                        لوحة المدير العام
                    </button>
                </li>
            </ul>

            <div class="tab-content" id="reportTabsContent">

                <!-- 👔 قسم تقارير المديرين -->
                <div class="tab-pane fade show active" id="manager" role="tabpanel">
                    <div class="row">
                        <!-- معدل استجابة الفريق -->
                        <div class="col-12 mb-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="fas fa-clock me-2"></i> معدل استجابة الفريق</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>اسم الموظف</th>
                                                    <th>ردود &lt;24 ساعة</th>
                                                    <th>ردود &lt;48 ساعة</th>
                                                    <th>ردود &gt;48 ساعة</th>
                                                    <th>المجموع</th>
                                                    <th>المعدل (%)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($responseRates as $user => $rates)
                                                    <tr>
                                                        <td>{{ $user }}</td>
                                                        <td class="text-success fw-bold">{{ $rates['within_24'] }}</td>
                                                        <td class="text-warning fw-bold">{{ $rates['within_48'] }}</td>
                                                        <td class="text-danger fw-bold">{{ $rates['over_48'] }}</td>
                                                        <td>{{ $rates['total'] }}</td>
                                                        <td>
                                                            @php
                                                                $rate =
                                                                    $rates['total'] > 0
                                                                        ? round(
                                                                            (($rates['within_24'] +
                                                                                $rates['within_48']) /
                                                                                $rates['total']) *
                                                                                100,
                                                                            1,
                                                                        )
                                                                        : 0;
                                                            @endphp
                                                            <span
                                                                class="badge bg-{{ $rate >= 80 ? 'success' : ($rate >= 50 ? 'warning' : 'danger') }}">
                                                                {{ $rate }}%
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                    <small class="text-muted">* يحسب فقط الردود على الوثائق المرسلة خلال آخر 30
                                        يومًا.</small>
                                </div>
                            </div>
                        </div>

                           
                    </div>
                </div>

                <!-- 👩‍💼 قسم تقارير الموارد البشرية -->
                <div class="tab-pane fade" id="hr" role="tabpanel">
                    <div class="row">
                        <!-- تقارير التعيينات الشهرية -->
                        <div class="col-lg-4 mb-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0"><i class="fas fa-user-plus me-2"></i> التعيينات الشهرية</h5>
                                </div>
                                <div class="card-body">
                                    <h3 class="text-center display-4 text-info">{{ $monthlyHirings }}</h3>
                                    <p class="text-center">موظف جديد هذا الشهر</p>
                                    <hr>
                                    <h6>حسب القسم:</h6>
                                    <ul class="list-unstyled">
                                        @foreach ($hiringsByDepartment as $dept => $count)
                                            <li>{{ $dept }}: <strong>{{ $count }}</strong></li>
                                        @endforeach
                                    </ul>
                                    <hr>
                                    <h6>حسب المسمى:</h6>
                                    <ul class="list-unstyled">
                                        @foreach ($hiringsByTitle as $title => $count)
                                            <li>{{ $title }}: <strong>{{ $count }}</strong></li>
                                        @endforeach
                                    </ul>
                                    <small class="text-muted">
                                        * مقارنة بالشهر الماضي:
                                        @if ($lastMonthHirings > 0)
                                            {{ $monthlyHirings > $lastMonthHirings ? '↑' : '↓' }}
                                            {{ abs($monthlyHirings - $lastMonthHirings) }}
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- تقارير إنهاء الخدمة -->
                        <div class="col-lg-4 mb-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0"><i class="fas fa-user-minus me-2"></i> إنهاء الخدمة</h5>
                                </div>
                                <div class="card-body">
                                    <h3 class="text-center display-4 text-danger">{{ $monthlyEndings }}</h3>
                                    <p class="text-center">إنهاء خدمة هذا الشهر</p>
                                    <hr>
                                    <h6>حسب السبب:</h6>
                                    <ul class="list-unstyled">
                                        @foreach ($endingsByReason as $reason => $count)
                                            <li>{{ $reason }}: <strong>{{ $count }}</strong></li>
                                        @endforeach
                                    </ul>
                                    <hr>
                                    <h6>متوسط المدة:</h6>
                                    <p class="text-center">{{ $avgServiceDuration }} شهر</p>
                                    <small class="text-muted">
                                        * تحليل الاتجاه:
                                        @if ($monthlyEndings > $lastMonthEndings)
                                            زيادة
                                        @else
                                            استقرار
                                        @endif
                                    </small>
                                </div>
                            </div>
                        </div>

                        <!-- تقارير الأذونات -->
                        <div class="col-lg-4 mb-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fas fa-business-time me-2"></i> أذونات الانصراف</h5>
                                </div>
                                <div class="card-body">
                                    <h3 class="text-center display-4 text-primary">{{ $monthlyPermissions }}</h3>
                                    <p class="text-center">إذن انصراف هذا الشهر</p>
                                    <hr>
                                    <h6>أكثر الموظفين طلبًا:</h6>
                                    <ol class="list-unstyled">
                                        @foreach ($topPermissionUsers as $user => $count)
                                            <li>{{ $user }}: <strong>{{ $count }}</strong></li>
                                        @endforeach
                                    </ol>
                                    <hr>
                                    <h6>أكثر الأسباب:</h6>
                                    <ol class="list-unstyled">
                                        @foreach ($topPermissionReasons as $reason => $count)
                                            <li>{{ $reason }}: <strong>{{ $count }}</strong></li>
                                        @endforeach
                                    </ol>
                                    <hr>
                                    <h6>متوسط المدة:</h6>
                                    <p class="text-center">{{ $avgPermissionDuration }} ساعة</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 📈 قسم لوحة المدير العام -->
                <div class="tab-pane fade" id="executive" role="tabpanel">
                    <div class="row">
                        <!-- مؤشرات الأداء الرئيسية -->
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card text-white bg-primary text-center">
                                <div class="card-body">
                                    <h5 class="card-title">الوثائق اليوم</h5>
                                    <h2 class="display-4">{{ $dailyDocuments }}</h2>
                                    <small>منذ بداية اليوم</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card text-white bg-success text-center">
                                <div class="card-body">
                                    <h5 class="card-title">نسبة الإنجاز</h5>
                                    <h2 class="display-4">{{ $completionRate }}%</h2>
                                    <small>وثائق + ردود</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card text-white bg-warning text-center">
                                <div class="card-body">
                                    <h5 class="card-title">وثائق غير مقروءة</h5>
                                    <h2 class="display-4">{{ $totalPending }}</h2>
                                    <small>تحتاج متابعة</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="card text-white bg-danger text-center">
                                <div class="card-body">
                                    <h5 class="card-title">ردود متأخرة</h5>
                                    <h2 class="display-4">{{ $delayedReplies }}</h2>
                                    <small>&gt;48 ساعة</small>
                                </div>
                            </div>
                        </div>

                        <!-- نشاط الأقسام -->
                        <div class="col-12 mb-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-secondary text-white">
                                    <h5 class="mb-0"><i class="fas fa-sitemap me-2"></i> نشاط الأقسام</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped">
                                            <thead>
                                                <tr>
                                                    <th>القسم</th>
                                                    <th>وثائق مرسلة</th>
                                                    <th>ردود مستلمة</th>
                                                    <th>متوسط وقت الرد</th>
                                                    <th>الأداء</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($departmentsActivity as $dept => $activity)
                                                    <tr>
                                                        <td>{{ $dept }}</td>
                                                        <td>{{ $activity['sent'] }}</td>
                                                        <td>{{ $activity['replies'] }}</td>
                                                        <td>{{ $activity['avg_response_hours'] }} ساعة</td>
                                                        <td>
                                                            @php
                                                                $perf =
                                                                    $activity['avg_response_hours'] <= 24
                                                                        ? 'ممتاز'
                                                                        : ($activity['avg_response_hours'] <= 48
                                                                            ? 'جيد'
                                                                            : 'يحتاج تحسين');
                                                                $color =
                                                                    $activity['avg_response_hours'] <= 24
                                                                        ? 'success'
                                                                        : ($activity['avg_response_hours'] <= 48
                                                                            ? 'warning'
                                                                            : 'danger');
                                                            @endphp
                                                            <span
                                                                class="badge bg-{{ $color }}">{{ $perf }}</span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- تنبيهات فورية -->
                        <div class="col-12">
                            <div class="card shadow-sm border-0">
                                <div class="card-header bg-danger text-white">
                                    <h5 class="mb-0"><i class="fas fa-bell me-2"></i> تنبيهات فورية</h5>
                                </div>
                                <div class="card-body">
                                    @if ($criticalAlerts->count() > 0)
                                        <div class="alert alert-danger">
                                            <h6><i class="fas fa-exclamation-circle"></i> تنبيهات حرجة:</h6>
                                            <ul>
                                                @foreach ($criticalAlerts as $alert)
                                                    <li>{{ $alert }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    @if ($warningAlerts->count() > 0)
                                        <div class="alert alert-warning">
                                            <h6><i class="fas fa-exclamation-triangle"></i> تنبيهات:</h6>
                                            <ul>
                                                @foreach ($warningAlerts as $alert)
                                                    <li>{{ $alert }}</li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif

                                    @if ($criticalAlerts->count() == 0 && $warningAlerts->count() == 0)
                                        <div class="alert alert-success text-center">
                                            <i class="fas fa-check-circle me-2"></i> لا توجد تنبيهات — النظام يعمل بشكل
                                            ممتاز!
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // تفعيل التبويبات حسب الطلب
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab') || 'manager';

            const targetTab = document.querySelector(`#reportTabs button[data-bs-target="#${activeTab}"]`);
            if (targetTab) {
                const tab = new bootstrap.Tab(targetTab);
                tab.show();
            }

            // تحديث عنوان URL عند تغيير التبويبات
            const tabEls = document.querySelectorAll('button[data-bs-toggle="tab"]');
            tabEls.forEach(tab => {
                tab.addEventListener('shown.bs.tab', function(event) {
                    const target = event.target.getAttribute('data-bs-target').replace('#', '');
                    const newUrl = new URL(window.location);
                    newUrl.searchParams.set('tab', target);
                    window.history.replaceState({}, '', newUrl);
                });
            });
        });
    </script>
@endsection
