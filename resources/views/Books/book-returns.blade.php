@extends('layouts.app')

@section('title', 'إدارة إرجاع الدفاتر')

@section('content')
<div class="container">
    <div class="col-lg-12 col-md-10 mx-auto">
        <div class="card shadow-sm">
            {{-- الهيدر --}}
            <div class="d-flex justify-content-between align-items-center bg-dark text-white p-3 rounded mb-4">
                <a href="{{ route('book-transactions.index') }}" class="btn btn-light btn-sm">
                    <i class="fas fa-arrow-right"></i> إدارة الدفاتر
                </a>
                <h4 class="mb-0 fw-bold">📦 إدارة إرجاع الدفاتر</h4>
                <div></div>
            </div>

            <div class="card-body" id="container">
                @include('partials.alerts')

                {{-- الإحصائيات --}}
                <div class="row mb-4" id="statsContainer">
                    <div class="col-md-4">
                        <div class="card bg-warning text-white shadow">
                            <div class="card-body text-center py-3">
                                <div class="fs-4 mb-2">⏳</div>
                                <h6>دفاتر معلقة</h6>
                                <h4 class="mb-0" id="pendingCount">0</h4>
                                <small>سجل / <span id="pendingBooksCount">0</span> دفتر</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-success text-white shadow">
                            <div class="card-body text-center py-3">
                                <div class="fs-4 mb-2">✅</div>
                                <h6>دفاتر مسلمة</h6>
                                <h4 class="mb-0" id="returnedCount">0</h4>
                                <small>تم إرجاعها</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card bg-info text-white shadow">
                            <div class="card-body text-center py-3">
                                <div class="fs-4 mb-2">👥</div>
                                <h6>موظفين</h6>
                                <h4 class="mb-0" id="employeesCount">0</h4>
                                <small>لديهم دفاتر معلقة</small>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- الدفاتر المعلقة --}}
                <div class="card mb-4 border-warning shadow">
                    <div class="card-header bg-warning text-dark py-3">
                        <h5 class="mb-0">
                            ⏳ السجلات المعلقة - في انتظار الإرجاع
                            <span class="badge bg-dark fs-6" id="pendingBadge">0</span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if($pendingReturns->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0 DataTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">الموظف</th>
                                            <th class="text-center">نوع الدفتر</th>
                                            <th class="text-center">الموقع</th>
                                            <th class="text-center">عدد الدفاتر</th>
                                            <th class="text-center">السريالات</th>
                                            <th class="text-center">تاريخ الاستلام</th>
                                            <th class="text-center">المدة</th>
                                            <th class="text-center">الإجراءات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pendingReturns as $return)
                                        <tr>
                                            <td class="fw-bold">{{ $loop->iteration }}</td>
                                            <td class="fw-bold text-primary">{{ $return->employee_name }}</td>
                                            <td class="fw-bold">{{ $return->bookType->name }}</td>
                                            <td>{{ $return->location }}</td>
                                            <td>
                                                <span class="badge bg-info fs-6">{{ $return->books_count }}</span>
                                                @if($return->returned_books_count > 0)
                                                    <br>
                                                    <small class="text-success">تم: {{ $return->returned_books_count }}</small>
                                                    <br>
                                                    <small class="text-warning">متبقي: {{ $return->books_count - $return->returned_books_count }}</small>
                                                @endif
                                            </td>
                                            <td class="fw-bold">
                                                {{ number_format($return->start_serial) }} - {{ number_format($return->end_serial) }}
                                                @if($return->returned_books_count > 0)
                                                    <br>
                                                    <small class="text-success">
                                                        مُرجع: {{ number_format($return->returned_start_serial) }} - {{ number_format($return->returned_end_serial) }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td class="fw-bold">{{ $return->received_date->format('Y-m-d') }}</td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    منذ {{ $return->received_date->diffInDays(now()) }} يوم
                                                </span>
                                            </td>
                                            <td>
                                                <button class="btn btn-success btn-sm return-btn" 
                                                        data-id="{{ $return->id }}"
                                                        data-employee="{{ $return->employee_name }}"
                                                        data-book="{{ $return->bookType->name }}"
                                                        data-total-count="{{ $return->books_count }}"
                                                        data-returned-count="{{ $return->returned_books_count }}"
                                                        data-start-serial="{{ $return->start_serial }}"
                                                        data-end-serial="{{ $return->end_serial }}"
                                                        data-per-book="{{ $return->bookType->serials_per_book }}"
                                                        data-serials="{{ number_format($return->start_serial) }} - {{ number_format($return->end_serial) }}">
                                                    @if($return->returned_books_count > 0)
                                                        ➕ إرجاع إضافي
                                                    @else
                                                        ✅ تسليم
                                                    @endif
                                                </button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-5">
                                <div class="fs-1">🎉</div>
                                <h4>لا توجد دفاتر معلقة</h4>
                                <p class="mb-0">جميع الدفاتر تم إرجاعها</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- الدفاتر المسلمة --}}
                <div class="card border-success shadow">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="mb-0">
                            ✅ الدفاتر المسلمة - تم إرجاعها
                            <span class="badge bg-light text-dark fs-6" id="returnedBadge">0</span>
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        @if($returnedBooks->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered table-hover mb-0 DataTable">
                                    <thead class="table-dark">
                                        <tr>
                                            <th class="text-center">#</th>
                                            <th class="text-center">الموظف</th>
                                            <th class="text-center">نوع الدفتر</th>
                                            <th class="text-center">الموقع</th>
                                            <th class="text-center">عدد الدفاتر</th>
                                            <th class="text-center">السريالات</th>
                                            <th class="text-center">تاريخ الاستلام</th>
                                            <th class="text-center">تاريخ الإرجاع</th>
                                            <th class="text-center">ملاحظات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($returnedBooks as $return)
                                        <tr>
                                            <td class="fw-bold">{{ $loop->iteration }}</td>
                                            <td class="fw-bold">{{ $return->employee_name }}</td>
                                            <td class="fw-bold">{{ $return->bookType->name }}</td>
                                            <td>{{ $return->location }}</td>
                                            <td>
                                                <span class="badge bg-success fs-6">{{ $return->books_count }}</span>
                                                @if($return->returned_books_count < $return->books_count)
                                                    <br>
                                                    <small class="text-info">تم إرجاع: {{ $return->returned_books_count }}</small>
                                                @endif
                                            </td>
                                            <td class="fw-bold">
                                                {{ number_format($return->start_serial) }} - {{ number_format($return->end_serial) }}
                                                @if($return->returned_books_count > 0)
                                                    <br>
                                                    <small class="text-success">
                                                        مُرجع: {{ number_format($return->returned_start_serial) }} - {{ number_format($return->returned_end_serial) }}
                                                    </small>
                                                @endif
                                            </td>
                                            <td>{{ $return->received_date->format('Y-m-d') }}</td>
                                            <td class="fw-bold text-success">{{ $return->return_date->format('Y-m-d') }}</td>
                                            <td>{{ $return->notes ?? '—' }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="text-center text-muted py-5">
                                <div class="fs-1">📭</div>
                                <h4>لا توجد دفاتر مسلمة بعد</h4>
                                <p class="mb-0">لم يتم إرجاع أي دفاتر حتى الآن</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- مودال تسليم الدفاتر --}}
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="returnModalTitle">✅ تسليم الدفاتر المستخدمة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="returnForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-info">
                        <h6>تفاصيل التسليم:</h6>
                        <div id="returnDetails" class="fw-bold"></div>
                    </div>
                    
                    <input type="hidden" name="book_return_id" id="book_return_id">
                    
                    <div class="mb-3">
                        <label class="form-label">عدد الدفاتر المراد إرجاعها</label>
                        <input type="number" name="returned_books_count" id="returnedBooksCount" 
                               class="form-control" min="1" required>
                        <div class="form-text">
                            المتبقي للإرجاع: <span id="remainingBooks">0</span> دفتر
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">السريالات التي سيتم إرجاعها</label>
                        <input type="text" id="returnSerialsPreview" class="form-control bg-light" readonly>
                        <div class="form-text">سيتم حساب السريالات تلقائياً من البداية</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">تاريخ التسليم</label>
                        <input type="date" name="return_date" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">ملاحظات (اختياري)</label>
                        <textarea name="notes" class="form-control" rows="3" placeholder="أي ملاحظات حول حالة الدفاتر..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">✅ تأكيد التسليم</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">❌ إلغاء</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // تحميل الإحصائيات
    loadStats();
    
    // متغير لحفظ البيانات الحالية
    let currentReturnData = null;
    
    // أحداث أزرار التسليم
    document.querySelectorAll('.return-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const employee = this.getAttribute('data-employee');
            const book = this.getAttribute('data-book');
            
            // 🔥 التحويل إلى أرقام
            const totalCount = parseInt(this.getAttribute('data-total-count')) || 0;
            const returnedCount = parseInt(this.getAttribute('data-returned-count')) || 0;
            const startSerial = parseInt(this.getAttribute('data-start-serial')) || 0;
            const perBook = parseInt(this.getAttribute('data-per-book')) || 0;
            
            const serials = this.getAttribute('data-serials');
            const remainingBooks = totalCount - returnedCount;
            
            console.log('🔄 Button clicked with data:');
            console.log('totalCount:', totalCount);
            console.log('returnedCount:', returnedCount);
            console.log('startSerial:', startSerial);
            console.log('perBook:', perBook);
            console.log('remainingBooks:', remainingBooks);
            
            // 🔥 حفظ البيانات في متغير
            currentReturnData = {
                startSerial: startSerial,
                returnedCountSoFar: returnedCount,
                perBook: perBook
            };
            
            // تعبئة البيانات في المودال
            document.getElementById('book_return_id').value = id;
            document.getElementById('returnedBooksCount').value = remainingBooks;
            document.getElementById('returnedBooksCount').max = remainingBooks;
            document.getElementById('remainingBooks').textContent = remainingBooks;
            
            document.getElementById('returnDetails').innerHTML = `
                الموظف: <span class="text-primary">${employee}</span><br>
                نوع الدفتر: <span class="text-success">${book}</span><br>
                الإجمالي: <span class="text-warning">${totalCount}</span> دفتر<br>
                تم إرجاع: <span class="text-info">${returnedCount}</span> دفتر<br>
                المتبقي: <span class="text-danger">${remainingBooks}</span> دفتر<br>
                السريالات: <span class="text-info">${serials}</span>
            `;
            
            // تحديث عنوان المودال
            document.getElementById('returnModalTitle').textContent = 
                returnedCount > 0 ? '➕ إرجاع إضافي للدفاتر' : '✅ تسليم الدفاتر المستخدمة';
            
            // 🔥 حساب السريالات فور فتح المودال
            updateReturnSerialsPreview();
            
            new bootstrap.Modal(document.getElementById('returnModal')).show();
        });
    });
    
    // تحديث معاينة السريالات عند تغيير العدد
    document.getElementById('returnedBooksCount').addEventListener('input', function() {
        updateReturnSerialsPreview();
    });
    
    function updateReturnSerialsPreview() {
        const returnedCountInput = document.getElementById('returnedBooksCount');
        
        if (!returnedCountInput.value || !currentReturnData) {
            document.getElementById('returnSerialsPreview').value = 'أدخل عدد الدفاتر';
            return;
        }
        
        const returnedCount = parseInt(returnedCountInput.value) || 0;
        const maxReturn = parseInt(returnedCountInput.max) || 0;
        
        if (returnedCount > maxReturn) {
            document.getElementById('returnSerialsPreview').value = '❌ العدد يتجاوز المتبقي';
            return;
        }
        
        // استخدام البيانات المحفوظة
        const startSerial = currentReturnData.startSerial || 0;
        const returnedCountSoFar = currentReturnData.returnedCountSoFar || 0;
        const perBook = currentReturnData.perBook || 0;
        
        console.log('🧮 Calculation:', {
            startSerial,
            returnedCountSoFar, 
            returnedCount,
            perBook
        });
        
        // حساب السريالات المرتجعة
        const returnedStartSerial = startSerial + (returnedCountSoFar * perBook);
        const returnedEndSerial = returnedStartSerial + (returnedCount * perBook) - 1;
        
        console.log('✅ Calculated serials:', returnedStartSerial, '-', returnedEndSerial);
        
        if (isNaN(returnedStartSerial) || isNaN(returnedEndSerial)) {
            document.getElementById('returnSerialsPreview').value = 'خطأ في الحساب';
            return;
        }
        
        document.getElementById('returnSerialsPreview').value = 
            `${returnedStartSerial.toLocaleString()} - ${returnedEndSerial.toLocaleString()}`;
    }
    
    // إرسال نموذج التسليم
    document.getElementById('returnForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '⏳ جاري التسليم...';
        
        fetch("{{ route('book-returns.store') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(r => r.json())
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
            submitBtn.innerHTML = '✅ تأكيد التسليم';
        });
    });
    
    // تحميل الإحصائيات
    function loadStats() {
        fetch("{{ route('book-returns.stats') }}")
            .then(r => r.json())
            .then(data => {
                document.getElementById('pendingCount').textContent = data.total_pending;
                document.getElementById('pendingBooksCount').textContent = data.total_pending_books;
                document.getElementById('returnedCount').textContent = data.total_returned;
                document.getElementById('employeesCount').textContent = data.pending_employees;
                document.getElementById('pendingBadge').textContent = data.total_pending;
                document.getElementById('returnedBadge').textContent = data.total_returned;
            });
    }
});
</script>

<style>
.card-header {
    border-radius: 10px 10px 0 0 !important;
}
.table th {
    text-align: center;
    font-weight: bold;
}
.badge {
    font-size: 0.8em;
}
</style>
@endsection