@extends('layouts.app')

@section('title', 'إدارة دفاتر ')

@section('content')
<div class="container">
    <div class="col-lg-12 col-md-10 mx-auto">
        <div class="card shadow-sm">
            <div class="d-flex justify-content-between align-items-center bg-dark text-white p-3 rounded mb-4">
    <a href="{{ route('book-transactions.reports') }}" class="btn btn-light btn-sm">
        <i class="fas fa-arrow-right"></i> تقارير الدفاتر
    </a>
    <h4 class="mb-0 fw-bold">📚 إدارة الدفاتر</h4>
    <div></div> {{-- عنصر فارغ لموازنة التصميم --}}
</div>
            <div class="card-body" id="container">

                @include('partials.alerts')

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
                                <th class="text-center">أول سريال متاح</th>
                                <th class="text-center">آخر سريال متاح</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($stocks as $stock)
                                @php
                                    $perBook = $stock->bookType->serials_per_book;
                                    $first = $stock->total_books > 0 ? $stock->next_serial - ($stock->total_books * $perBook) : null;
                                    $last = $stock->total_books > 0 ? $stock->next_serial - 1 : null;
                                @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $stock->bookType->name }} ({{ $perBook }} سريال/دفتر)</td>
                                    <td><span class="badge bg-info fs-6">{{ $stock->total_books }}</span></td>
                                    <td class="fw-bold">{{ $first ? number_format($first) : '—' }}</td>
                                    <td class="fw-bold">{{ $last ? number_format($last) : '—' }}</td>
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
                                <option value="{{ $stock->book_type_id }}" data-per-book="{{ $stock->bookType->serials_per_book }}">
                                    {{ $stock->bookType->name }} ({{ $stock->bookType->serials_per_book }} سريال/دفتر)
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">عدد الدفاتر</label>
                        <input type="number" name="books_count" id="receiptBooksCount" class="form-control" min="1" required>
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
                                    <option value="{{ $stock->book_type_id }}" data-per-book="{{ $stock->bookType->serials_per_book }}">
                                        {{ $stock->bookType->name }} (متاح: {{ $stock->total_books }} دفتر)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">عدد الدفاتر</label>
                        <input type="number" name="books_count" id="deliveryBooksCount" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">السريالات المطلوبة</label>
                        <input type="text" id="deliverySerialsPreview" class="form-control bg-light" readonly>
                        <div class="form-text text-muted">سيتم حساب السريال تلقائياً من الأقدم</div>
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

// ========== وظائف حساب السريال ==========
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
    if (!stock || stock.total_books < booksCount) return 'غير متاح';
    
    const perBook = parseInt(stock.book_type.serials_per_book);
    const startSerial = stock.next_serial - (stock.total_books * perBook);
    const endSerial = startSerial + (booksCount * perBook) - 1;
    
    return `${startSerial.toLocaleString()} - ${endSerial.toLocaleString()}`;
}

// ========== أحداث مودال الاستلام ==========
document.addEventListener('DOMContentLoaded', function() {
    const receiptBookType = document.getElementById('receiptBookType');
    const receiptBooksCount = document.getElementById('receiptBooksCount');
    const startSerialInput = document.getElementById('startSerialInput');
    const endSerialPreview = document.getElementById('endSerialPreview');

    // تحديث أول سريال عند تغيير نوع الدفتر
    receiptBookType.addEventListener('change', function() {
        const bookTypeId = this.value;
        if (!bookTypeId) {
            startSerialInput.value = 1;
            startSerialInput.readOnly = false;
            endSerialPreview.value = '';
            return;
        }

        const stock = stocks[bookTypeId];
        if (stock && stock.total_books > 0) {
            // يوجد دفاتر سابقة → أول سريال ثابت
            startSerialInput.value = stock.next_serial;
            startSerialInput.readOnly = true;
        } else {
            // لا يوجد دفاتر سابقة → أول سريال قابل للتعديل
            startSerialInput.value = 1;
            startSerialInput.readOnly = false;
        }
        
        // تحديث آخر سريال
        updateReceiptEndSerial();
    });

    // تحديث آخر سريال عند تغيير عدد الدفاتر أو أول سريال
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

    deliveryBookType.addEventListener('change', updateDeliverySerials);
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
@endsection