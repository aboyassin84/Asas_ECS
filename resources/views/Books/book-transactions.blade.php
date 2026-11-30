@extends('layouts.app')

@section('title', 'إدارة دفاتر السريالات')

@section('content')
<div class="container">
    <div class="col-lg-12 col-md-10 mx-auto">
        <div class="page-surface">
            <div class="page-hero d-flex flex-wrap justify-content-between align-items-center gap-2">
                <a href="{{ route('book-transactions.reports') }}" class="btn btn-sm" style="background:#f0d39a;color:#1a1407;font-weight:700;">
                    تقارير الدفاتر
                </a>
                <h4 class="mb-0">إدارة الدفاتر</h4>
                <span></span>
            </div>
            <div class="page-body" id="container">
                @include('partials.alerts')

                {{-- ========== تنبيهات المخزون المنخفض ========== --}}
                @php
                    $lowStockBooks = [];
                    foreach($stocks as $stock) {
                        // استخدام الحد الأدنى للطلب من bookType بدلاً من الرقم الثابت 20
                        if($stock->total_books < $stock->bookType->minimum_order && $stock->total_books > 0) {
                            $lowStockBooks[] = $stock;
                        }
                    }
                @endphp

                @if(count($lowStockBooks) > 0)
                <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-triangle fa-2x me-3"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="alert-heading mb-2">🚨 تنبيه - مخزون منخفض</h5>
                            <p class="mb-2">الدفاتر التالية على وشك النفاد (أقل من الحد الأدنى للطلب):</p>
                            <div class="row">
                                @foreach($lowStockBooks as $stock)
                                @php
                                    $perBook = $stock->bookType->serials_per_book;
                                    $firstAvailable = $stock->total_books > 0 ? $stock->next_serial - ($stock->total_books * $perBook) : null;
                                @endphp
                                <div class="col-md-6 mb-2">
                                    <div class="border p-2 rounded bg-light">
                                        <div class="fw-bold text-danger">
                                            {{ $stock->bookType->name }}: {{ $stock->total_books }} دفتر
                                        </div>
                                        <small class="text-muted">
                                            الحد الأدنى: {{ $stock->bookType->minimum_order }} دفتر | 

                                        </small>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <small class="text-muted mt-2 d-block">يوصى بإضافة مخزون جديد قريباً</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <div class="d-flex gap-2 mb-4">
                    <button class="btn btn-success flex-fill" data-bs-toggle="modal" data-bs-target="#receiptModal">
                        ➕ استلام دفاتر جديدة
                    </button>
                    <button class="btn btn-warning flex-fill" data-bs-toggle="modal" data-bs-target="#deliveryModal">
                        📤 صرف / تسليم دفاتر
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped text-center DataTable">
                        <thead class="table-primary">
                            <tr>
                                <th class="text-center">#</th>
                                <th class="text-center">نوع الدفتر</th>
                                <th class="text-center">عدد الدفاتر المتبقية</th>
                                <th class="text-center">الحد الأدنى للطلب</th>
                                <th class="text-center">أول سريال متاح</th>
                                <th class="text-center">آخر سريال متاح</th>
                                <th class="text-center">ملاحظات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stocks as $stock)
                                @php
                                    $perBook = $stock->bookType->serials_per_book;
                                    $first = $stock->total_books > 0 ? $stock->next_serial - ($stock->total_books * $perBook) : null;
                                    $last = $stock->total_books > 0 ? $stock->next_serial - 1 : null;
                                    $minimumOrder = $stock->bookType->minimum_order;
                                    
                                    // تحديد لون البادج حسب كمية المخزون مقارنة بالحد الأدنى
                                    $badgeClass = 'bg-info';
                                    $note = '';
                                    if($stock->total_books == 0) {
                                        $badgeClass = 'bg-danger';
                                        $note = '⛔ نفد المخزون';
                                    } elseif($stock->total_books < $minimumOrder) {
                                        $badgeClass = 'bg-danger';
                                        $note = '🚨 أقل من الحد الأدنى';
                                    } elseif($stock->total_books < ($minimumOrder * 2)) {
                                        $badgeClass = 'bg-warning';
                                        $note = '⚠️ اقترب من الحد الأدنى';
                                    } elseif($stock->total_books < ($minimumOrder * 3)) {
                                        $badgeClass = 'bg-success';
                                        $note = '✅ مخزون جيد';
                                    } else {
                                        $badgeClass = 'bg-primary';
                                        $note = '💪 مخزون ممتاز';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $stock->bookType->name }} ({{ $perBook }} سريال/دفتر)</td>
                                    <td>
                                        <span class="badge {{ $badgeClass }} fs-6">
                                            {{ $stock->total_books }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-dark fs-6">
                                            {{ $minimumOrder }}
                                        </span>
                                    </td>
                                    <td class="fw-bold">{{ $first ? number_format($first) : '—' }}</td>
                                    <td class="fw-bold">{{ $last ? number_format($last) : '—' }}</td>
                                    <td>
                                        <small class="text-muted">{{ $note }}</small>
                                        @if($stock->total_books < $minimumOrder && $stock->total_books > 0 && $first)
                                            <br>
                                            <small class="text-danger">
                                                💡 اطلب دفاتر من أول سريال: {{ number_format($last + 1) }}
                                            </small>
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

{{-- ========== مودال استلام ========== --}}
<div class="modal fade" id="receiptModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">➕ استلام دفاتر جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="receiptForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">نوع الدفتر</label>
                        <select name="book_type_id" class="form-control" id="receiptBookType" required>
                            <option value="">اختر النوع</option>
                            @foreach($stocks as $stock)
                                <option value="{{ $stock->book_type_id }}" 
                                        data-per-book="{{ $stock->bookType->serials_per_book }}"
                                        data-minimum-order="{{ $stock->bookType->minimum_order }}">
                                    {{ $stock->bookType->name }} ({{ $stock->bookType->serials_per_book }} سريال/دفتر)
                                    @if($stock->total_books < $stock->bookType->minimum_order)
                                        - ⚠️ منخفض
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">عدد الدفاتر</label>
                        <input type="number" name="books_count" id="receiptBooksCount" class="form-control" min="1" required>
                        <div class="form-text text-muted">
                            الحد الأدنى الموصى به: 
                            <span id="recommendedMinOrder">-</span> دفتر
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">أول سريال في الدفعة</label>
                        <div id="startSerialField">
                            <input type="number" name="start_serial" id="startSerialInput" class="form-control" min="1" value="1" required>
                            <div class="form-text text-muted">أدخل أول سريال للدفعة الجديدة</div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">آخر سريال في الدفعة</label>
                        <input type="text" id="endSerialPreview" class="form-control bg-light" readonly>
                        <div class="form-text text-muted">سيتم حساب آخر سريال تلقائياً</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات (اختياري)</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">✅ تسجيل الاستلام</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ إغلاق</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ========== مودال تسليم ========== --}}
<div class="modal fade" id="deliveryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">📤 صرف / تسليم دفاتر</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="deliveryForm">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">نوع الدفتر</label>
                        <select name="book_type_id" class="form-control" id="deliveryBookType" required>
                            <option value="">اختر النوع</option>
                            @foreach($stocks as $stock)
                                @if($stock->total_books > 0)
                                    <option value="{{ $stock->book_type_id }}" 
                                            data-per-book="{{ $stock->bookType->serials_per_book }}"
                                            data-minimum-order="{{ $stock->bookType->minimum_order }}"
                                            data-current-stock="{{ $stock->total_books }}">
                                        {{ $stock->bookType->name }} (متاح: {{ $stock->total_books }} دفتر)
                                        @if($stock->total_books < $stock->bookType->minimum_order)
                                            - ⚠️ منخفض
                                        @endif
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">عدد الدفاتر</label>
                        <input type="number" name="books_count" id="deliveryBooksCount" class="form-control" min="1" required>
                        <div class="form-text text-muted">
                            المخزون الحالي: <span id="currentStock">0</span> دفتر | 
                            الحد الأدنى: <span id="deliveryMinOrder">0</span> دفتر
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">السريالات المطلوبة</label>
                        <input type="text" id="deliverySerialsPreview" class="form-control bg-light" readonly>
                        <div class="form-text text-muted">سيتم حساب السريالات تلقائياً من الأقدم</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">المشروع / الفرع المستلم</label>
                        <select name="location" class="form-control" required>
                            <option value="">اختر...</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc }}">{{ $loc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">اسم المستلم</label>
                        <input type="text" name="recipient" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">التاريخ</label>
                        <input type="date" name="date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">ملاحظات (اختياري)</label>
                        <textarea name="notes" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-warning">📤 تسجيل التسليم</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ إغلاق</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// بيانات المخزون من الـ PHP
const stocks = @json($stocks->keyBy('book_type_id'));

// ========== وظائف حساب السريالات ==========
function calculateEndSerial(bookTypeId, booksCount, startSerial) {
    if (!bookTypeId || !booksCount) return '';
    
    const stock = stocks[bookTypeId];
    if (!stock) return '';
    
    const perBook = parseInt(stock.book_type.serials_per_book);
    const endSerial = parseInt(startSerial) + (parseInt(booksCount) * perBook) - 1;
    
    return endSerial.toLocaleString();
}

function calculateDeliverySerials(bookTypeId, booksCount) {
    if (!bookTypeId || !booksCount) return '';
    
    const stock = stocks[bookTypeId];
    if (!stock) return 'غير متاح';
    
    const requestedCount = parseInt(booksCount);
    
    if (stock.total_books < requestedCount) {
        return 'غير متاح - المتاح: ' + stock.total_books;
    }
    
    const perBook = parseInt(stock.book_type.serials_per_book);
    
    const totalAvailableSerials = stock.total_books * perBook;
    const firstAvailableSerial = stock.next_serial - totalAvailableSerials;
    const endSerial = firstAvailableSerial + (requestedCount * perBook) - 1;
    
    return `${firstAvailableSerial.toLocaleString()} - ${endSerial.toLocaleString()}`;
}

// ========== أحداث مودال الاستلام ==========
document.addEventListener('DOMContentLoaded', function() {
    const receiptBookType = document.getElementById('receiptBookType');
    const receiptBooksCount = document.getElementById('receiptBooksCount');
    const startSerialInput = document.getElementById('startSerialInput');
    const endSerialPreview = document.getElementById('endSerialPreview');
    const recommendedMinOrder = document.getElementById('recommendedMinOrder');

    receiptBookType.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const bookTypeId = this.value;
        
        if (!bookTypeId) {
            startSerialInput.value = 1;
            startSerialInput.readOnly = false;
            endSerialPreview.value = '';
            recommendedMinOrder.textContent = '-';
            return;
        }

        const stock = stocks[bookTypeId];
        if (stock && stock.total_books > 0) {
            startSerialInput.value = stock.next_serial;
            startSerialInput.readOnly = true;
        } else {
            startSerialInput.value = 1;
            startSerialInput.readOnly = false;
        }
        
        // عرض الحد الأدنى الموصى به
        const minimumOrder = selectedOption.getAttribute('data-minimum-order');
        recommendedMinOrder.textContent = minimumOrder;
        
        updateReceiptEndSerial();
    });

    receiptBooksCount.addEventListener('input', updateReceiptEndSerial);
    startSerialInput.addEventListener('input', updateReceiptEndSerial);

    function updateReceiptEndSerial() {
        const bookTypeId = receiptBookType.value;
        const booksCount = receiptBooksCount.value;
        const startSerial = startSerialInput.value;
        
        endSerialPreview.value = calculateEndSerial(bookTypeId, booksCount, startSerial);
    }

    // ========== أحداث مودال التسليم ==========
    const deliveryBookType = document.getElementById('deliveryBookType');
    const deliveryBooksCount = document.getElementById('deliveryBooksCount');
    const deliverySerialsPreview = document.getElementById('deliverySerialsPreview');
    const currentStockSpan = document.getElementById('currentStock');
    const deliveryMinOrderSpan = document.getElementById('deliveryMinOrder');

    deliveryBookType.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const currentStock = selectedOption.getAttribute('data-current-stock');
        const minimumOrder = selectedOption.getAttribute('data-minimum-order');
        
        currentStockSpan.textContent = currentStock;
        deliveryMinOrderSpan.textContent = minimumOrder;
        
        updateDeliverySerials();
    });

    deliveryBooksCount.addEventListener('input', updateDeliverySerials);

    function updateDeliverySerials() {
        const bookTypeId = deliveryBookType.value;
        const booksCount = deliveryBooksCount.value;
        
        deliverySerialsPreview.value = calculateDeliverySerials(bookTypeId, booksCount);
    }

    // ========== AJAX للاستلام ==========
    document.getElementById('receiptForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '⏳ جاري الحفظ...';

        fetch("{{ route('book-transactions.receipt') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(r => {
            if (!r.ok) throw new Error('Network error');
            return r.json();
        })
        .then(data => {
            if (data.success) {
                alert('✅ ' + data.success);
                location.reload();
            } else if (data.error) {
                alert('❌ ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ حدث خطأ في الاتصال بالخادم');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '✅ تسجيل الاستلام';
        });
    });

    // ========== AJAX للتسليم ==========
    document.getElementById('deliveryForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '⏳ جاري الحفظ...';

        fetch("{{ route('book-transactions.delivery') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(r => {
            if (!r.ok) throw new Error('Network error');
            return r.json();
        })
        .then(data => {
            if (data.success) {
                alert('✅ ' + data.success);
                location.reload();
            } else if (data.error) {
                alert('❌ ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('❌ حدث خطأ في الاتصال بالخادم');
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '📤 تسجيل التسليم';
        });
    });
});
</script>

<style>
.alert-warning {
    border-left: 5px solid #ffc107;
    border-radius: 10px;
}
.badge {
    font-size: 0.9em;
}
</style>
@endsection