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
                            <form method="GET" action="{{ route('book-transactions.reports') }}" id="bookReportsForm">
                                
                                {{-- === خانة البحث الرئيسية === --}}
                                <div class="serial-search-panel mb-4">
                                    <div class="serial-search-title">
                                        <i class="fas fa-barcode"></i>
                                        البحث الفوري بالسريال
                                    </div>
                                    <div class="row g-3 align-items-end">
                                        <div class="col-md-5">
                                            <label class="form-label fw-bold mb-2" for="serial_book_type_id">نوع الدفتر</label>
                                            <select name="book_type_id" id="serial_book_type_id" class="form-select form-select-lg">
                                                <option value="">جميع الأنواع</option>
                                                @foreach($bookTypes as $type)
                                                    <option value="{{ $type->id }}" {{ (string) request('book_type_id') === (string) $type->id ? 'selected' : '' }}>
                                                        {{ $type->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold mb-2" for="serial_search_input">رقم السريال</label>
                                            <input type="number" name="serial_search" id="serial_search_input"
                                                   class="form-control form-control-lg"
                                                   value="{{ request('serial_search') }}"
                                                   placeholder="مثال: 12045"
                                                   min="1">
                                        </div>
                                        <div class="col-md-3">
                                            <button type="submit" class="btn serial-search-btn w-100">
                                                <i class="fas fa-search me-1"></i>
                                                بحث
                                            </button>
                                        </div>
                                    </div>
                                    <p class="serial-search-hint mb-0">
                                        للبحث بالسريال اختر نوع الدفتر أولاً. السريالات المُرجعة تظهر في المخزون الرئيسي.
                                    </p>
                                </div>

                                {{-- === الفلاتر المتقدمة === --}}
                                <div class="advanced-filters mt-4 pt-4">
                                    <h6 class="text-primary mb-3 text-center fs-5">🔧 فلاتر البحث المتقدم</h6>
                                    <div class="row g-3 justify-content-center">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">المشروع / الفرع</label>
                                            <select name="location" class="form-control form-select">
                                                <option value="">جميع الفروع</option>
                                                @foreach($locations as $loc)
                                                    <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>
                                                        {{ $loc }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold">من تاريخ</label>
                                            <input type="date" name="from_date" class="form-control" 
                                                   value="{{ $fromDate ?? request('from_date') }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label fw-bold">إلى تاريخ</label>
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
                                    @if(!empty($serialResults['book_type']))
                                        <div class="fs-6 mt-1">{{ $serialResults['book_type']->name }}</div>
                                    @endif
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
                                                    @if(!empty($serialResults['current_location']['date']))
                                                    <div class="col-md-4 mb-3">
                                                        <div class="border rounded p-3 bg-light">
                                                            <strong class="d-block text-info mb-2">📅 التاريخ</strong>
                                                            <span class="fs-5 fw-bold">
                                                                {{ $serialResults['current_location']['date'] }}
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
                                                                <td class="fw-bold text-primary fs-6 serial-range-link" 
                                                                    data-book-type="{{ $transaction->bookType->name }}"
                                                                    data-start-serial="{{ $transaction->start_serial }}"
                                                                    data-end-serial="{{ $transaction->end_serial }}"
                                                                    data-books-count="{{ $transaction->books_count }}"
                                                                    data-per-book="{{ $transaction->bookType->serials_per_book }}">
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
                        <td class="fw-bold text-primary serial-range-link" 
                            data-book-type="{{ $transaction->bookType->name }}"
                            data-start-serial="{{ $transaction->start_serial }}"
                            data-end-serial="{{ $transaction->end_serial }}"
                            data-books-count="{{ $transaction->books_count }}"
                            data-per-book="{{ $transaction->bookType->serials_per_book }}">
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

{{-- ========== مودال تفاصيل الدفاتر ========== --}}
<div class="modal fade" id="booksDetailsModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">📋 تفاصيل الدفاتر</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>نوع الدفتر:</strong> <span id="modalBookType"></span>
                    </div>
                    <div class="col-md-6">
                        <strong>عدد الدفاتر:</strong> <span id="modalBooksCount"></span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>نطاق السريالات:</strong> <span id="modalSerialRange"></span>
                    </div>
                    <div class="col-md-6">
                        <strong>السريالات لكل دفتر:</strong> <span id="modalPerBook"></span>
                    </div>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center" id="booksDetailsTable">
                        <thead class="table-info">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">رقم الدفتر</th>
                                <th class="text-center">من سريال</th>
                                <th class="text-center">إلى سريال</th>
                                <th class="text-center">عدد السريالات</th>
                            </tr>
                        </thead>
                        <tbody id="booksDetailsBody">
                            <!-- سيتم ملؤها بالجافاسكريبت -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="printBooksDetails()">
                    🖨️ طباعة التقرير
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ إغلاق</button>
            </div>
        </div>
    </div>
</div>

<script>
// ========== وظائف مودال تفاصيل الدفاتر ==========
function showBooksDetails(bookType, startSerial, endSerial, booksCount, perBook) {
    // تحديث المعلومات الأساسية في المودال
    document.getElementById('modalBookType').textContent = bookType;
    document.getElementById('modalBooksCount').textContent = booksCount;
    document.getElementById('modalSerialRange').textContent = `${startSerial.toLocaleString()} - ${endSerial.toLocaleString()}`;
    document.getElementById('modalPerBook').textContent = perBook;
    
    // حساب وتعبئة تفاصيل كل دفتر
    const booksDetailsBody = document.getElementById('booksDetailsBody');
    booksDetailsBody.innerHTML = '';
    
    let currentStart = parseInt(startSerial);
    
    for (let i = 1; i <= booksCount; i++) {
        const bookEnd = currentStart + parseInt(perBook) - 1;
        
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${i}</td>
            <td>الدفتر ${i}</td>
            <td class="fw-bold">${currentStart.toLocaleString()}</td>
            <td class="fw-bold">${bookEnd.toLocaleString()}</td>
            <td><span class="badge bg-info">${perBook}</span></td>
        `;
        
        booksDetailsBody.appendChild(row);
        currentStart = bookEnd + 1;
    }
    
    // إظهار المودال
    const modal = new bootstrap.Modal(document.getElementById('booksDetailsModal'));
    modal.show();
}

// وظيفة الطباعة
function printBooksDetails() {
    const modalContent = document.querySelector('#booksDetailsModal .modal-content').cloneNode(true);
    const printWindow = window.open('', '_blank');
    
    // إزالة أزرار الإغلاق والطباعة من النسخة المطبوعة
    const buttons = modalContent.querySelector('.modal-footer');
    if (buttons) buttons.remove();
    
    printWindow.document.write(`
        <!DOCTYPE html>
        <html dir="rtl">
        <head>
            <title>تفاصيل الدفاتر - ${document.getElementById('modalBookType').textContent}</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { font-family: Arial, sans-serif; padding: 20px; }
                .table { font-size: 14px; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #333; padding-bottom: 10px; }
                .print-info { margin-bottom: 15px; }
                @media print {
                    .no-print { display: none; }
                    body { padding: 0; }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h3>📋 تفاصيل الدفاتر - ${document.getElementById('modalBookType').textContent}</h3>
                <div class="print-info">
                    <strong>تاريخ الطباعة:</strong> ${new Date().toLocaleDateString('ar-EG')}
                </div>
            </div>
            ${modalContent.querySelector('.modal-body').innerHTML}
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    
    // الانتظار قليلاً ثم الطباعة
    setTimeout(() => {
        printWindow.print();
        // printWindow.close(); // يمكن فتح التعليق إذا أردت إغلاق النافذة بعد الطباعة
    }, 500);
}

// ========== أحداث الصفحة ==========
document.addEventListener('DOMContentLoaded', function() {
    // ========== أحداث الروابط في الجدول ==========
    document.querySelectorAll('.serial-range-link').forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const bookType = this.getAttribute('data-book-type');
            const startSerial = parseInt(this.getAttribute('data-start-serial'));
            const endSerial = parseInt(this.getAttribute('data-end-serial'));
            const booksCount = parseInt(this.getAttribute('data-books-count'));
            const perBook = parseInt(this.getAttribute('data-per-book'));
            
            showBooksDetails(bookType, startSerial, endSerial, booksCount, perBook);
        });
    });
});
</script>

<style>
.serial-search-panel {
    background: #f7f4ec;
    border: 1px solid #e4d7b5;
    border-radius: 14px;
    padding: 1.5rem 1.4rem 1.2rem;
}
.serial-search-title {
    font-weight: 700;
    color: #1b2a4a;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.serial-search-title i { color: #b88a33; }
.serial-search-panel .form-select-lg,
.serial-search-panel .form-control-lg {
    min-height: 52px;
    border-radius: 10px;
    border-color: #d9c89a;
    background: #fff;
}
.serial-search-btn {
    min-height: 52px;
    border-radius: 10px;
    background: #1b2a4a;
    color: #fff;
    font-weight: 700;
    border: none;
}
.serial-search-btn:hover { background: #24365c; color: #fff; }
.serial-search-hint {
    margin-top: 0.85rem;
    color: #5c6570;
    font-size: 0.92rem;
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

.serial-range-link {
    color: #0d6efd !important;
    cursor: pointer;
    transition: color 0.2s;
    text-decoration: none !important;
}

.serial-range-link:hover {
    color: #0a58ca !important;
    text-decoration: underline !important;
}
</style>
<script>
document.getElementById('bookReportsForm')?.addEventListener('submit', function (e) {
    const serial = this.querySelector('[name="serial_search"]')?.value.trim();
    const type = this.querySelector('[name="book_type_id"]')?.value;
    if (serial && !type) {
        e.preventDefault();
        alert('اختر نوع الدفتر قبل البحث بالسريال.');
    }
});
</script>
@endsection