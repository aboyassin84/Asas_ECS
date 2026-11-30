@extends('layouts.app')

@section('title', 'تقارير الدفاتر')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                {{-- ========== الهيدر الرئيسي ========== --}}
                <div class="d-flex justify-content-between align-items-center bg-dark text-white p-3 rounded mb-4">
    <a href="{{ route('book-transactions.index') }}" class="btn btn-light btn-sm">
        <i class="fas fa-arrow-right"></i> العودة
    </a>
    <h4 class="mb-0 fw-bold">📊 تقارير الدفاتر</h4>
    <div></div> {{-- عنصر فارغ لموازنة الزر على اليسار --}}
</div>
                <div class="card-body" id="container">
                    {{-- ========== فلتر البحث الرئيسي ========== --}}
                    <div class="card mb-4 border-primary shadow">
                        <div class="card-header bg-primary text-white py-3">
                            <h5 class="mb-0">🎯 بحث متقدم</h5>
                        </div>
                        <div class="card-body p-4">
                            <form method="GET" action="{{ route('book-transactions.reports') }}">
                                
                                {{-- === خانة البحث الرئيسية === --}}
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <div class="search-main-container text-center">
                                            <label class="form-label fw-bold text-white mb-3 fs-5">
                                                🔍 البحث الفوري بالسريال
                                            </label>
                                            <div class="input-group input-group-lg mx-auto" style="max-width: 600px;">
                                                <input type="number" name="serial_search" 
                                                       class="form-control form-control-lg search-main-input" 
                                                       value="{{ request('serial_search') }}" 
                                                       placeholder="أدخل رقم السريال للبحث عن مكانه الحالي..." 
                                                       style="border-radius: 0 15px 15px 0; border: none;">
                                                <button type="submit" class="btn btn-success btn-lg px-4" 
                                                        style="border-radius: 15px 0 0 15px; border: none;">
                                                    🔎 بحث فوري
                                                </button>
                                            </div>
                                            <div class="form-text text-white mt-3 fs-6">
                                                💡 أدخل أي رقم سريال لمعرفة مكانه الحالي وآخر معاملة تمت عليه
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- === الفلاتر المتقدمة === --}}
                                <div class="advanced-filters mt-4 pt-4">
                                    <h6 class="text-primary mb-3 text-center fs-5">🔧 فلاتر البحث المتقدم</h6>
                                    <div class="row g-3 justify-content-center">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">🏢 المشروع / الفرع</label>
                                            <select name="location" class="form-control form-select">
                                                <option value="">جميع الفروع</option>
                                                @foreach($locations as $loc)
                                                    <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>
                                                        {{ $loc }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">📚 نوع الدفتر</label>
                                            <select name="book_type_id" class="form-control form-select">
                                                <option value="">جميع الأنواع</option>
                                                @foreach($bookTypes as $type)
                                                    <option value="{{ $type->id }}" {{ request('book_type_id') == $type->id ? 'selected' : '' }}>
                                                        {{ $type->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label fw-bold">📅 من تاريخ</label>
                                            <input type="date" name="from_date" class="form-control" 
                                                   value="{{ $fromDate ?? request('from_date') }}">
                                        </div>
                                        <div class="col-md-2">
                                            <label class="form-label fw-bold">📅 إلى تاريخ</label>
                                            <input type="date" name="to_date" class="form-control" 
                                                   value="{{ $toDate ?? request('to_date') }}">
                                        </div>
                                        <div class="col-md-12 text-center mt-3">
                                            <button type="submit" class="btn btn-primary btn-lg px-5">
                                                🔍 تطبيق البحث
                                            </button>
                                            <a href="{{ route('book-transactions.reports') }}" class="btn btn-outline-secondary btn-lg px-5">
                                                🔄 إعادة تعيين
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    {{-- ========== نتائج البحث بالسريال ========== --}}
                    @if(isset($serialResults) && request('serial_search'))
                        <div class="card mb-4 border-{{ $serialResults['serial_not_found'] ? 'danger' : 'success' }} shadow">
                            <div class="card-header bg-{{ $serialResults['serial_not_found'] ? 'danger' : 'success' }} text-white py-3">
                                <h4 class="mb-0 text-center">
                                    📍 الموقع الحالي للسريال: <strong class="fs-2">{{ number_format(request('serial_search')) }}</strong>
                                </h4>
                            </div>
                            <div class="card-body p-4">
                                @if($serialResults['serial_not_found'])
                                    <div class="alert alert-danger text-center py-5">
                                        <div class="fs-1 mb-3">❌</div>
                                        <h3>السريال غير موجود</h3>
                                        <p class="mb-0 fs-5">لم يتم العثور على السريال <strong class="fs-3">{{ number_format(request('serial_search')) }}</strong> في النظام</p>
                                        <a href="{{ route('book-transactions.reports') }}" class="btn btn-primary btn-lg mt-4 px-4">
                                            العودة لجميع المعاملات
                                        </a>
                                    </div>
                                @else
                                    {{-- الموقع الحالي --}}
                                    <div class="current-location-card mb-4">
                                        <div class="card border-{{ $serialResults['current_location']['type'] == 'stock' ? 'success' : 'warning' }} shadow">
                                            <div class="card-header bg-{{ $serialResults['current_location']['type'] == 'stock' ? 'success' : 'warning' }} text-white py-3">
                                                <h5 class="mb-0 text-center">
                                                    @if($serialResults['current_location']['type'] == 'stock')
                                                        🏪 متاح في المخزون الرئيسي
                                                    @elseif($serialResults['current_location']['type'] == 'delivered')
                                                        📤 مسلم إلى المشروع
                                                    @else
                                                        📥 موجود في المركز الرئيسي
                                                    @endif
                                                </h5>
                                            </div>
                                            <div class="card-body">
                                                <div class="row text-center">
                                                    <div class="col-md-4 mb-3">
                                                        <div class="border rounded p-3 bg-light">
                                                            <strong class="d-block text-primary mb-2">🏢 الموقع</strong>
                                                            <span class="fs-5 fw-bold">
                                                                {{ $serialResults['current_location']['location'] }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    @if(isset($serialResults['current_location']['recipient']))
                                                    <div class="col-md-4 mb-3">
                                                        <div class="border rounded p-3 bg-light">
                                                            <strong class="d-block text-success mb-2">👤 المستلم</strong>
                                                            <span class="fs-5 fw-bold">
                                                                {{ $serialResults['current_location']['recipient'] }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    @if(isset($serialResults['current_location']['date']))
                                                    <div class="col-md-4 mb-3">
                                                        <div class="border rounded p-3 bg-light">
                                                            <strong class="d-block text-info mb-2">📅 التاريخ</strong>
                                                            <span class="fs-5 fw-bold">
                                                                {{ $serialResults['current_location']['date']->format('Y-m-d') }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    <div class="col-12 mt-3">
                                                        <div class="border rounded p-3 bg-light">
                                                            <strong class="d-block text-dark mb-2">🔄 الحالة</strong>
                                                            <span class="badge bg-{{ $serialResults['current_location']['type'] == 'stock' ? 'success' : 'info' }} fs-6 p-3">
                                                                {{ $serialResults['current_location']['status'] }}
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- آخر معاملة --}}
                                    @if($serialResults['last_transaction'])
                                        <div class="card border-info shadow">
                                            <div class="card-header bg-info text-white py-3">
                                                <h5 class="mb-0 text-center">📋 آخر معاملة للسريال</h5>
                                            </div>
                                            <div class="card-body p-0">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered table-hover mb-0 DataTable">
                                                        <thead class="table-dark">
                                                            <tr>
                                                                <th class="text-center">التاريخ</th>
                                                                <th class="text-center">نوع العملية</th>
                                                                <th class="text-center">نوع الدفتر</th>
                                                                <th class="text-center">نطاق السريال</th>
                                                                <th class="text-center">الموقع</th>
                                                                <th class="text-center">المستلم</th>
                                                                <th class="text-center">الإجراء</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @php $transaction = $serialResults['last_transaction'] @endphp
                                                            <tr class="{{ $transaction->transaction_type == 'receipt' ? 'table-success' : 'table-warning' }}">
                                                                <td class="fw-bold">{{ $transaction->date->format('Y-m-d') }}</td>
                                                                <td>
                                                                    @if($transaction->transaction_type == 'receipt')
                                                                        <span class="badge bg-success fs-6">استلام</span>
                                                                    @else
                                                                        <span class="badge bg-warning text-dark fs-6">تسليم</span>
                                                                    @endif
                                                                </td>
                                                                <td class="fw-bold">{{ $transaction->bookType->name }}</td>
                                                                <td class="fw-bold text-primary fs-6">
                                                                    {{ number_format($transaction->start_serial) }} - {{ number_format($transaction->end_serial) }}
                                                                </td>
                                                                <td class="fw-bold">{{ $transaction->location }}</td>
                                                                <td class="fw-bold">{{ $transaction->recipient ?? '—' }}</td>
                                                                <td>
                                                                    <a href="{{ route('book-transactions.print', $transaction->id) }}" 
                                                                       target="_blank" class="btn btn-outline-primary btn-sm">
                                                                        🖨️ طباعة
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- ========== النتائج العامة ========== --}}
                    @if($showGeneralResults)
{{-- سجل المعاملات --}}
<div class="card mt-4 shadow">
    <div class="card-header bg-secondary text-white py-3">
        <h4 class="mb-0 text-center">📜 سجل المعاملات</h4>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>التاريخ</th>
                        <th>نوع العملية</th>
                        <th>نوع الدفتر</th>
                        <th>عدد الدفاتر</th>
                        <th>السريال</th>
                        <th>الموقع</th>
                        <th>المستلم</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $transaction)
                    <tr class="{{ $transaction->transaction_type == 'receipt' ? 'table-success' : 'table-warning' }}">
                        <td class="fw-bold">{{ $loop->iteration + ($transactions->currentPage() - 1) * $transactions->perPage() }}</td>
                        <td class="fw-bold">{{ $transaction->date->format('Y-m-d') }}</td>
                        <td>
                            @if($transaction->transaction_type == 'receipt')
                                <span class="badge bg-success fs-6">استلام</span>
                            @else
                                <span class="badge bg-warning text-dark fs-6">تسليم</span>
                            @endif
                        </td>
                        <td class="fw-bold">{{ $transaction->bookType->name }}</td>
                        <td>
                            <span class="badge bg-info fs-6">{{ $transaction->books_count }}</span>
                        </td>
                        <td class="fw-bold text-primary">
                            {{ number_format($transaction->start_serial) }} - {{ number_format($transaction->end_serial) }}
                        </td>
                        <td class="fw-bold">{{ $transaction->location }}</td>
                        <td class="fw-bold">{{ $transaction->recipient ?? '—' }}</td>
                        <td>
                            @php
                                $showPrintButton = true;
                                $showBulkButton = false;
                                
                                if($transaction->transaction_type == 'delivery' && $transaction->recipient) {
                                    $groupKey = $transaction->date->format('Y-m-d') . '|' . $transaction->recipient . '|' . $transaction->location;
                                    $groupData = $printableGroups[$groupKey] ?? null;
                                    
                                    if($groupData && isset($groupData['last_transaction'])) {
                                        $groupCount = $groupData['count'];
                                        $isLastInGroup = $groupData['last_transaction']->id === $transaction->id;
                                        
                                        if($groupCount > 1) {
                                            if($isLastInGroup) {
                                                $showBulkButton = true;
                                                $showPrintButton = false;
                                            } else {
                                                $showPrintButton = false;
                                            }
                                        }
                                    }
                                }
                            @endphp
                            
                            @if($showBulkButton)
                                <a href="{{ route('book-transactions.print-bulk', [
                                    'date' => $transaction->date->format('Y-m-d'),
                                    'recipient' => $transaction->recipient,
                                    'location' => $transaction->location
                                ]) }}" 
                                   target="_blank" class="btn btn-success btn-sm">
                                    🖨️ طباعة جماعية
                                </a>
                            @elseif($showPrintButton)
                                <a href="{{ route('book-transactions.print', $transaction->id) }}" 
                                   target="_blank" class="btn btn-outline-primary btn-sm">
                                    🖨️ طباعة
                                </a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <div class="fs-1">📭</div>
                            <h4>لا توجد معاملات</h4>
                            <p class="mb-0">لم يتم العثور على أي معاملات تطابق معايير البحث</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- الترقيم --}}
        @if($transactions->hasPages())
        <div class="card-footer bg-light">
            <div class="d-flex justify-content-center">
                {{ $transactions->appends(request()->query())->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
                        {{-- الإحصائيات --}}
                        {{-- الإحصائيات --}}
                            @if($transactions->count() > 0)
                            <div class="row mt-4">
                                <div class="col-md-3">
                                    <div class="card bg-primary text-white shadow">
                                        <div class="card-body text-center py-4">
                                            <div class="fs-2 mb-2">📥</div>
                                            <h5>عمليات الاستلام</h5>
                                            <h3 class="mb-1">{{ $stats['total_receipt'] }}</h3>
                                            <small>{{ $stats['total_receipt_books'] }} دفتر</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-success text-white shadow">
                                        <div class="card-body text-center py-4">
                                            <div class="fs-2 mb-2">📤</div>
                                            <h5>عمليات التسليم</h5>
                                            <h3 class="mb-1">{{ $stats['total_delivery'] }}</h3>
                                            <small>{{ $stats['total_delivery_books'] }} دفتر</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-info text-white shadow">
                                        <div class="card-body text-center py-4">
                                            <div class="fs-2 mb-2">📊</div>
                                            <h5>صافي الفترة</h5>
                                            <h3 class="mb-1 {{ $stats['net_books_in_period'] < 0 ? 'text-warning' : '' }}">
                                                {{ $stats['net_books_in_period'] }}
                                            </h3>
                                            <small>في نطاق البحث</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="card bg-warning text-white shadow">
                                        <div class="card-body text-center py-4">
                                            <div class="fs-2 mb-2">🏪</div>
                                            <h5>المخزون الحالي</h5>
                                            <h3 class="mb-1">{{ $stats['current_stock_books'] }}</h3>
                                            <small>إجمالي المتبقي</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- توضيح للإحصائيات --}}
                            <div class="alert alert-light border mt-3">
                                <div class="row text-center">
                                    <div class="col-md-6">
                                        <strong>📈 صافي الفترة:</strong> 
                                        <span class="{{ $stats['net_books_in_period'] < 0 ? 'text-danger' : 'text-success' }}">
                                            (استلام {{ $stats['total_receipt_books'] }} - تسليم {{ $stats['total_delivery_books'] }})
                                        </span>
                                        <br>
                                        <small class="text-muted">يمثل صافي الدفاتر في نطاق البحث المحدد فقط</small>
                                    </div>
                                    <div class="col-md-6">
                                        <strong>📦 المخزون الحالي:</strong> 
                                        <span class="text-primary">{{ $stats['current_stock_books'] }} دفتر</span>
                                        <br>
                                        <small class="text-muted">يمثل إجمالي الدفاتر المتبقية في المخزون الرئيسي</small>
                                    </div>
                                </div>
                            </div>
                            @endif
                    @else
                        {{-- رسالة عندما لا توجد نتائج عامة --}}
                        @if(!isset($serialResults) || !$serialResults['serial_not_found'])
                        <div class="alert alert-info text-center mt-4 py-4">
                            <div class="fs-1 mb-3">🔍</div>
                            <h4>تم البحث عن سريال محدد</h4>
                            <p class="mb-3 fs-5">لرؤية سجل المعاملات الكامل، اترك خانة البحث عن السريال فارغة.</p>
                            <a href="{{ route('book-transactions.reports') }}" class="btn btn-primary btn-lg">
                                عرض جميع المعاملات
                            </a>
                        </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.search-main-container {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 40px 30px;
    border-radius: 20px;
    color: white;
    margin-bottom: 20px;
}

.search-main-input {
    border: none;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    font-size: 18px;
    padding: 20px;
    height: 60px;
}

.search-main-input:focus {
    box-shadow: 0 4px 25px rgba(0,0,0,0.2);
    border: none;
    outline: none;
}

.advanced-filters {
    background: #f8f9fa;
    padding: 30px;
    border-radius: 15px;
    border: 2px dashed #dee2e6;
}

.current-location-card .card {
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    border-radius: 15px;
}

.table th {
    font-weight: bold;
    text-align: center;
    padding: 15px;
}

.table td {
    text-align: center;
    padding: 12px;
    vertical-align: middle;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}

.btn {
    border-radius: 10px;
    font-weight: bold;
}
</style>
@endsection