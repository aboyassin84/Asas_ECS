@extends('layouts.app')
@section('title', 'الصفحة الرئيسية')

@section('content')
    <div class="dashboard-container">
        <div class="card-body" id="container">
            
            <div class="dashboard-header fade-in">
                <div class="header-content">
                    <div class="company-brand">
                        <div class="logo-container">
                            <img src="{{ asset('img/asas-logo.jpg') }}" class="company-logo" alt="{{ config('app.company_name') }}">
                        </div>
                        <div class="company-info">
                            <span class="dash-kicker">ECS · منظومة المراسلات</span>
                            <h1 class="company-name-ar">{{ config('app.company_name') }}</h1>
                            <h2 class="company-name-en">{{ config('app.company_name_en') }}</h2>
                        </div>
                    </div>
                    <div class="user-welcome">
                        @if (auth()->check())
                            <div class="welcome-card">
                                <div class="welcome-icon">👋</div>
                                <div class="welcome-text">
                                    <span class="greeting">مرحبًا بعودتك،</span>
                                    <span class="user-name">
        {{ optional(auth()->user()->profile)->official_name ?? auth()->user()->name }}
    </span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="dash-quick">
                    <a href="{{ route('documents.inbox') }}"><i class="fas fa-inbox"></i> الوارد</a>
                    <a href="{{ route('documents.sent') }}"><i class="fas fa-paper-plane"></i> الصادر</a>
                    <a href="{{ route('documents.memo.create') }}"><i class="fas fa-file-signature"></i> مذكرة</a>
                    <a href="{{ route('chat.rooms.index') }}"><i class="fas fa-comments"></i> المحادثة</a>
                </div>
            </div>

            <!-- زر الإرسال العائم المبتكر -->
            <div class="floating-action-container">
                <div class="fab-wrapper">
                    <input type="checkbox" id="fabToggle" class="fab-checkbox">
                    <label for="fabToggle" class="fab-main-btn">
                        <div class="fab-icon">
                            <i class="fas fa-plus"></i>
                        </div>
                        <div class="fab-pulse"></div>
                    </label>
                    
<!-- القائمة العائمة -->
<div class="fab-menu">

    <!-- زر المذكرة الداخلية -->
    <a href="{{ route('documents.memo.create') }}" class="fab-item memo-item">
        <div class="fab-item-icon">
            <i class="fas fa-file-signature"></i>
        </div>
        <span class="fab-item-text">مذكرة داخلية</span>
    </a>

    <a href="{{ route('chat.rooms.create') }}" class="fab-item memo-item">
        <div class="fab-item-icon">
            <i class="fas fa-comments"></i>
        </div>
        <span class="fab-item-text">غرفة محادثة</span>
    </a>


@if(auth()->user()->canAccess('الموارد'))


   <!-- 👥 الموارد البشرية -->


    <!-- قرار تعيين -->
    <a href="{{ route('hr.hiring') }}" class="fab-item hiring-item">
        <div class="fab-item-icon">
            <i class="fas fa-user-plus"></i>
        </div>
        <span class="fab-item-text">قرار تعيين</span>
    </a>

    <!-- إنهاء خدمة -->
    <a href="{{ route('hr.end_of_service') }}" class="fab-item end-item">
        <div class="fab-item-icon">
            <i class="fas fa-user-times"></i>
        </div>
        <span class="fab-item-text">إنهاء خدمة</span>
    </a>

    <!-- إذن انصراف -->
    <a href="{{ route('hr.permission') }}" class="fab-item permission-item">
        <div class="fab-item-icon">
            <i class="fas fa-clock"></i>
        </div>
        <span class="fab-item-text">إذن انصراف</span>
    </a>
<!-- طلب رجوع للعمل -->
<a href="{{ route('hr.return_to_work') }}" class="fab-item return-item">
    <div class="fab-item-icon">
        <i class="fas fa-user-check"></i>
    </div>
    <span class="fab-item-text">طلب رجوع للعمل</span>
</a>

@endif
</div>



                </div>
            </div>

            <!-- بطاقات الإحصائيات الرئيسية -->
            <div class="stats-grid mb-4">
                <a href="{{ route('documents.sent') }}" class="stat-card sent-documents clickable-card">
                    <div class="card-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">الوثائق المرسلة</h3>
                        <div class="card-value">{{ $sentDocumentsCount }}</div>
                        <div class="card-subtitle">هذا الشهر</div>
                    </div>
                    <div class="card-badge">
                        <i class="fas fa-arrow-left"></i>
                    </div>
                    <!-- مؤشر النقر -->
                    <div class="click-indicator">
                        <i class="fas fa-external-link-alt"></i>
                        <span>أضغط للفتح</span>
                    </div>
                </a>

                <a href="{{ route('documents.inbox') }}" class="stat-card received-documents clickable-card">
                    <div class="card-icon">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">الوارد</h3>
                        <div class="card-value">{{ $receivedDocumentsCount }}</div>
                        <div class="card-subtitle">هذا الشهر</div>
                    </div>
                    <div class="card-badge">
                        <i class="fas fa-inbox"></i>
                    </div>
                    <!-- علامة الرسائل غير المقروءة -->
                    @if($unreadInboxCount > 0)
                    <div class="unread-badge inbox-badge">
                        {{ $unreadInboxCount }}
                    </div>
                    @endif
                    <!-- مؤشر النقر -->
                    <div class="click-indicator">
                        <i class="fas fa-external-link-alt"></i>
                        <span>أضغط للفتح</span>
                    </div>
                </a>

                <a href="{{ route('documents.cc') }}" class="stat-card cc-documents clickable-card">
                    <div class="card-icon">
                        <i class="fas fa-copy"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">نسخ CC</h3>
                        <div class="card-value">{{ $ccDocumentsCount }}</div>
                        <div class="card-subtitle">هذا الشهر</div>
                    </div>
                    <div class="card-badge">
                        <i class="fas fa-share-alt"></i>
                    </div>
                    <!-- علامة الرسائل غير المقروءة -->
                    @if($unreadCCCount > 0)
                    <div class="unread-badge cc-badge">
                        {{ $unreadCCCount }}
                    </div>
                    @endif
                    <!-- مؤشر النقر -->
                    <div class="click-indicator">
                        <i class="fas fa-external-link-alt"></i>
                        <span>أضغط للفتح</span>
                    </div>
                </a>

                <div class="stat-card replies-card">
                    <div class="card-icon">
                        <i class="fas fa-comments"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">الردود</h3>
                        <div class="card-value">{{ $repliesCount }}</div>
                        <div class="card-subtitle">هذا الشهر</div>
                    </div>
                    <div class="card-badge">
                        <i class="fas fa-comment"></i>
                    </div>
                </div>
            </div>

            <!-- قسم أحدث الوثائق -->
            <div class="documents-section">
                <div class="documents-grid">
                    <!-- الوثائق المرسلة -->
                    <div class="documents-card sent clickable-section">
                        <div class="card-header">
                            <div class="header-icon">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <h4 class="card-title">أحدث الوثائق المرسلة</h4>
                            <!-- مؤشر النقر للقسم -->
                            <div class="section-click-indicator">
                                <i class="fas fa-arrow-left"></i>
                                <span>عرض الكل</span>
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($latestSentDocuments->isEmpty())
                                <div class="empty-documents">
                                    <i class="fas fa-envelope-open"></i>
                                    <p>لا توجد وثائق مرسلة</p>
                                </div>
                            @else
                                <div class="documents-list">
                                    @foreach ($latestSentDocuments as $document)
                                        <a href="{{ route('documents.show', $document->id) }}" class="document-item clickable-item">
                                            <div class="document-icon">
                                                <i class="fas fa-file-alt"></i>
                                            </div>
                                            <div class="document-info">
                                                <h6 class="document-title">{{ $document->title }}</h6>
                                                <div class="document-meta">
                                                    <span class="document-number">#{{ $document->document_number }}</span>
                                                    <span class="document-date">{{ $document->created_at->format('d/m/Y H:i') }}</span>
                                                </div>
                                            </div>
                                            <div class="document-arrow">
                                                <i class="fas fa-chevron-left"></i>
                                            </div>
                                            <!-- مؤشر النقر للوثيقة -->
                                            <div class="item-click-indicator">
                                                <i class="fas fa-eye"></i>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('documents.sent') }}" class="view-all-btn">
                                <span>عرض الكل</span>
                                <i class="fas fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>

                    <!-- الوثائق الواردة -->
                    <div class="documents-card received clickable-section">
                        <div class="card-header">
                            <div class="header-icon">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <h4 class="card-title">أحدث الوثائق الواردة</h4>
                            @if($unreadInboxCount > 0)
                            <div class="section-unread-badge">
                                {{ $unreadInboxCount }} غير مقروء
                            </div>
                            @endif
                            <!-- مؤشر النقر للقسم -->
                            <div class="section-click-indicator">
                                <i class="fas fa-arrow-left"></i>
                                <span>عرض الكل</span>
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($latestReceivedDocuments->isEmpty())
                                <div class="empty-documents">
                                    <i class="fas fa-inbox"></i>
                                    <p>لا توجد وثائق واردة</p>
                                </div>
                            @else
                                <div class="documents-list">
                                    @foreach ($latestReceivedDocuments as $document)
                                        <a href="{{ route('documents.show', $document->id) }}" class="document-item clickable-item {{ $document->isUnreadByUser(auth()->id()) ? 'unread' : '' }}">
                                            <div class="document-icon">
                                                <i class="fas fa-file-invoice"></i>
                                                @if($document->is_unread)
                                                <div class="document-unread-dot"></div>
                                                @endif
                                            </div>
                                            <div class="document-info">
                                                <h6 class="document-title">{{ $document->title }}</h6>
                                                <div class="document-meta">
                                                    <span class="document-number">#{{ $document->document_number }}</span>
                                                    <span class="document-date">{{ $document->created_at->format('d/m/Y H:i') }}</span>
                                                </div>
                                            </div>
                                            <div class="document-status">
                                                @if($document->is_unread)
                                                <span class="unread-indicator">جديد</span>
                                                @endif
                                            </div>
                                            <div class="document-arrow">
                                                <i class="fas fa-chevron-left"></i>
                                            </div>
                                            <!-- مؤشر النقر للوثيقة -->
                                            <div class="item-click-indicator">
                                                <i class="fas fa-eye"></i>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('documents.inbox') }}" class="view-all-btn">
                                <span>عرض الكل</span>
                                <i class="fas fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>

                    <!-- نسخ CC -->
                    <div class="documents-card cc clickable-section">
                        <div class="card-header">
                            <div class="header-icon">
                                <i class="fas fa-copy"></i>
                            </div>
                            <h4 class="card-title">أحدث نسخ CC</h4>
                            @if($unreadCCCount > 0)
                            <div class="section-unread-badge">
                                {{ $unreadCCCount }} غير مقروء
                            </div>
                            @endif
                            <!-- مؤشر النقر للقسم -->
                            <div class="section-click-indicator">
                                <i class="fas fa-arrow-left"></i>
                                <span>عرض الكل</span>
                            </div>
                        </div>
                        <div class="card-body">
                            @if ($latestCCDocuments->isEmpty())
                                <div class="empty-documents">
                                    <i class="fas fa-copy"></i>
                                    <p>لا توجد وثائق CC</p>
                                </div>
                            @else
                                <div class="documents-list">
                                    @foreach ($latestCCDocuments as $document)
                                        <a href="{{ route('documents.show', $document->id) }}" class="document-item clickable-item {{ $document->isUnreadByUser(auth()->id()) ? 'unread' : '' }}">
                                            <div class="document-icon">
                                                <i class="fas fa-file-medical"></i>
                                                @if($document->is_unread)
                                                <div class="document-unread-dot"></div>
                                                @endif
                                            </div>
                                            <div class="document-info">
                                                <h6 class="document-title">{{ $document->title }}</h6>
                                                <div class="document-meta">
                                                    <span class="document-number">#{{ $document->document_number }}</span>
                                                    <span class="document-date">{{ $document->created_at->format('d/m/Y H:i') }}</span>
                                                </div>
                                            </div>
                                            <div class="document-status">
                                                @if($document->is_unread)
                                                <span class="unread-indicator">جديد</span>
                                                @endif
                                            </div>
                                            <div class="document-arrow">
                                                <i class="fas fa-chevron-left"></i>
                                            </div>
                                            <!-- مؤشر النقر للوثيقة -->
                                            <div class="item-click-indicator">
                                                <i class="fas fa-eye"></i>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="card-footer">
                            <a href="{{ route('documents.cc') }}" class="view-all-btn">
                                <span>عرض الكل</span>
                                <i class="fas fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <section class="dash-insights" aria-label="تحليلات الشهر">
                <div class="dash-insights__head">
                    <span>تحليلات مستقلة</span>
                    <h2>نظرة على حركة الوثائق هذا الشهر</h2>
                </div>
                <div class="analytics-section">
                    <div class="chart-container">
                        <div class="chart-header">
                            <h3 class="chart-title">
                                <i class="fas fa-chart-line me-2"></i>
                                تحليلات الوثائق الشهرية
                            </h3>
                            <div class="chart-legend">
                                <div class="legend-item">
                                    <span class="legend-color sent"></span>
                                    <span class="legend-text">المرسلة</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-color received"></span>
                                    <span class="legend-text">الواردة</span>
                                </div>
                                <div class="legend-item">
                                    <span class="legend-color cc"></span>
                                    <span class="legend-text">نسخ CC</span>
                                </div>
                            </div>
                        </div>
                        <div class="chart-wrapper">
                            <canvas id="documentsChart"></canvas>
                        </div>
                    </div>

                    <div class="categories-sidebar">
                        <div class="sidebar-header">
                            <h4 class="sidebar-title">
                                <i class="fas fa-tags me-2"></i>
                                التوزيع حسب الفئة
                            </h4>
                        </div>
                        <div class="categories-list">
                            @forelse ($categoriesCount as $category => $count)
                                <div class="category-item">
                                    <div class="category-info">
                                        <span class="category-name">{{ $category ?: 'بدون فئة' }}</span>
                                        <span class="category-count">{{ $count }}</span>
                                    </div>
                                    <div class="category-bar">
                                        <div class="category-progress"
                                             style="width: {{ ($count / max($categoriesCount)) * 80 + 20 }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="empty-state">
                                    <i class="fas fa-folder-open"></i>
                                    <p>لا توجد وثائق هذا الشهر</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof Chart !== 'undefined') {
                const ctx = document.getElementById('documentsChart').getContext('2d');
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: @json($dailyData['labels']),
                        datasets: [{
                                label: 'المرسلة',
                                data: @json($dailyData['sent']),
                                borderColor: '#3B82F6',
                                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#3B82F6',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 5
                            },
                            {
                                label: 'الواردة',
                                data: @json($dailyData['received']),
                                borderColor: '#10B981',
                                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#10B981',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 5
                            },
                            {
                                label: 'نسخ CC',
                                data: @json($dailyData['cc']),
                                borderColor: '#8B5CF6',
                                backgroundColor: 'rgba(139, 92, 246, 0.1)',
                                borderWidth: 3,
                                fill: true,
                                tension: 0.4,
                                pointBackgroundColor: '#8B5CF6',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 5
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                backgroundColor: 'rgba(0, 0, 0, 0.8)',
                                titleFont: {
                                    family: 'Tajawal',
                                    size: 14
                                },
                                bodyFont: {
                                    family: 'Tajawal',
                                    size: 13
                                },
                                rtl: true
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.1)'
                                },
                                ticks: {
                                    font: {
                                        family: 'Tajawal',
                                        size: 12
                                    }
                                }
                            },
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(0, 0, 0, 0.1)'
                                },
                                ticks: {
                                    font: {
                                        family: 'Tajawal',
                                        size: 12
                                    }
                                }
                            }
                        }
                    }
                });
            }
            
            // إضافة تأثيرات تفاعلية للعناصر القابلة للنقر
            const clickableCards = document.querySelectorAll('.clickable-card');
            clickableCards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                    this.style.boxShadow = '0 15px 35px rgba(0, 0, 0, 0.2)';
                });
                
                card.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.boxShadow = '0 5px 20px rgba(0, 0, 0, 0.08)';
                });
                
                // إضافة تأثير النقر
                card.addEventListener('mousedown', function() {
                    this.style.transform = 'translateY(-4px) scale(0.98)';
                });
                
                card.addEventListener('mouseup', function() {
                    this.style.transform = 'translateY(-8px) scale(1.02)';
                });
            });
            
            // تأثيرات للعناصر الأخرى القابلة للنقر
            const clickableItems = document.querySelectorAll('.clickable-item');
            clickableItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    this.style.transform = 'translateX(-8px)';
                });
                
                item.addEventListener('mouseleave', function() {
                    this.style.transform = 'translateX(0)';
                });
            });
        });
        
        // إغلاق القائمة عند النقر خارجها
        document.addEventListener('click', function(event) {
            const fabWrapper = document.querySelector('.fab-wrapper');
            const fabCheckbox = document.getElementById('fabToggle');
            
            if (!fabWrapper.contains(event.target) && fabCheckbox.checked) {
                fabCheckbox.checked = false;
            }
        });

        // إضافة تأثيرات تفاعلية
        const fabItems = document.querySelectorAll('.fab-item');
        fabItems.forEach(item => {
            item.addEventListener('click', function() {
                // يمكن إضافة صوت نقر هنا إذا أردت
                console.log('تم النقر على: ' + this.querySelector('.fab-item-text').textContent);
            });
        });
    </script>

    <style>
        :root {
            --primary: #3B82F6;
            --success: #10B981;
            --info: #8B5CF6;
            --warning: #F59E0B;
            --danger: #EF4444;
            --dark: #1F2937;
            --light: #F9FAFB;
            --border: #E5E7EB;
            --memo-color: #8B5CF6;
            --hiring-color: #10B981;
            --permission-color: #F59E0B;
        }
        
        /* === مؤشرات النقر المحسنة === */
        
        /* مؤشر النقر للبطاقات الإحصائية */
        .clickable-card {
            position: relative;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .click-indicator {
            position: absolute;
            bottom: 15px;
            left: 15px;
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.9);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            color: var(--dark);
            opacity: 0;
            transform: translateY(10px);
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
        }
        
        .clickable-card:hover .click-indicator {
            opacity: 1;
            transform: translateY(0);
        }
        
        .click-indicator i {
            font-size: 0.7rem;
            color: var(--primary);
        }
        
        /* مؤشر النقر للأقسام */
        .clickable-section {
            position: relative;
            cursor: pointer;
        }
        
        .section-click-indicator {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-right: auto;
            margin-left: 15px;
            padding: 8px 16px;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 12px;
            color: var(--primary);
            font-size: 0.85rem;
            font-weight: 600;
            opacity: 0;
            transform: translateX(-10px);
            transition: all 0.3s ease;
        }
        
        .clickable-section:hover .section-click-indicator {
            opacity: 1;
            transform: translateX(0);
        }
        
        /* مؤشر النقر للعناصر الفردية */
        .clickable-item {
            position: relative;
            cursor: pointer;
        }
        
        .item-click-indicator {
            position: absolute;
            top: 50%;
            left: 15px;
            transform: translateY(-50%) scale(0.8);
            width: 24px;
            height: 24px;
            background: rgba(59, 130, 246, 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 0.7rem;
            opacity: 0;
            transition: all 0.3s ease;
        }
        
        .clickable-item:hover .item-click-indicator {
            opacity: 1;
            transform: translateY(-50%) scale(1);
        }
        
        /* تحسينات إضافية للإشارة إلى العناصر القابلة للنقر */
        .clickable-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 20px;
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), transparent);
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        
        .clickable-card:hover::after {
            opacity: 1;
        }
        
        /* تأثيرات النقر */
        .clickable-card:active {
            transform: scale(0.98) !important;
            transition: transform 0.1s ease;
        }
        
        .clickable-item:active {
            transform: translateX(-4px) !important;
            transition: transform 0.1s ease;
        }
        
        /* تحسين المؤشرات للشاشات الصغيرة */
        @media (max-width: 768px) {
            .click-indicator,
            .section-click-indicator {
                display: none;
            }
            
            .clickable-card:hover {
                transform: translateY(-5px) !important;
            }
        }

        /* بقية الأنماط بدون تغيير */
        .floating-action-container {
            position: fixed;
            bottom: 30px;
            left: 30px;
            z-index: 1000;
        }

        .fab-wrapper {
            position: relative;
        }

        .fab-checkbox {
            display: none;
        }

        .fab-main-btn {
            position: relative;
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
            transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            z-index: 1001;
        }

        .fab-main-btn:hover {
            transform: scale(1.1);
            box-shadow: 0 12px 35px rgba(102, 126, 234, 0.6);
        }

        .fab-checkbox:checked + .fab-main-btn {
            transform: rotate(135deg);
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        }

        .fab-pulse {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            background: inherit;
            animation: fabPulse 2s infinite;
            z-index: -1;
        }

        @keyframes fabPulse {
            0% {
                transform: scale(1);
                opacity: 1;
            }
            70% {
                transform: scale(1.4);
                opacity: 0;
            }
            100% {
                transform: scale(1.4);
                opacity: 0;
            }
        }

        .fab-menu {
            position: absolute;
            bottom: 85px;
            left: 0;
            display: flex;
            flex-direction: column;
            gap: 15px;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .fab-checkbox:checked ~ .fab-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .fab-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            background: white;
            border-radius: 25px;
            text-decoration: none;
            color: var(--dark);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            transform: translateX(-10px);
            opacity: 0;
            position: relative;
        }

        .fab-checkbox:checked ~ .fab-menu .fab-item {
            transform: translateX(0);
            opacity: 1;
        }

        .fab-item:nth-child(1) { transition-delay: 0.1s; }

        .fab-item:hover {
            transform: translateX(5px) !important;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .fab-item-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
        .memo-item    font-size: 1rem;
            transition: all 0.3s ease;
        }

         .fab-item-icon {
            background: linear-gradient(135deg, var(--memo-color), #7C3AED);
        }

        .fab-item-text {
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
            transition: all 0.3s ease;
        }

        .fab-item:hover .fab-item-text {
            color: var(--primary);
        }

        /* تأثيرات الأدوات التلميحية */
        .fab-item[data-tooltip]::before {
            content: attr(data-tooltip);
            position: absolute;
            right: 100%;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.8rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            margin-right: 10px;
        }

        .fab-item[data-tooltip]::after {
            content: '';
            position: absolute;
            right: 100%;
            top: 50%;
            transform: translateY(-50%);
            border-left: 5px solid rgba(0, 0, 0, 0.8);
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            margin-right: 5px;
        }

        .fab-item:hover[data-tooltip]::before,
        .fab-item:hover[data-tooltip]::after {
            opacity: 1;
            visibility: visible;
        }

        /* تصميم متجاوب */
        @media (max-width: 768px) {
            .floating-action-container {
                bottom: 20px;
                left: 20px;
            }

            .fab-main-btn {
                width: 60px;
                height: 60px;
                font-size: 1.3rem;
            }

            .fab-item {
                padding: 10px 16px;
            }

            .fab-item-text {
                font-size: 0.8rem;
            }

            .fab-item[data-tooltip]::before {
                display: none;
            }
        }

        /* تأثيرات دخول */
        .fab-wrapper {
            animation: fabEntrance 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        @keyframes fabEntrance {
            0% {
                opacity: 0;
                transform: scale(0.5) translateY(20px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 ;
            padding: 20px;
            font-family: 'Tajawal', sans-serif;
        }

        /* الهيدر الرئيسي */
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 20px;
            padding: 30px;
            margin-bottom: 30px;
            color: white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .company-brand {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .company-logo {
            width: auto;
            max-width: 220px;
            height: 72px;
            object-fit: contain;
            border-radius: 12px;
            background: white;
            padding: 6px 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .dash-kicker {
            display: none;
            font-size: 11px;
            letter-spacing: .12em;
            color: #f0d39a;
            font-weight: 700;
        }
        .dash-quick {
            display: none;
        }
        .company-name-ar {
            font-size: 2rem;
            font-weight: 800;
            margin: 0;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
        }

        .company-name-en {
            font-size: 1.2rem;
            font-weight: 600;
            margin: 0;
            opacity: 0.9;
        }

        .welcome-card {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255, 255, 255, 0.2);
            padding: 15px 25px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
        }

        .welcome-icon {
            font-size: 2rem;
        }

        .welcome-text {
            display: flex;
            flex-direction: column;
        }

        .greeting {
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .user-name {
            font-size: 1.3rem;
            font-weight: 700;
        }

        /* بطاقات الإحصائيات */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            color: inherit;
        }

        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        .stat-card.sent-documents {
            border-right: 4px solid var(--primary);
        }

        .stat-card.received-documents {
            border-right: 4px solid var(--success);
        }

        .stat-card.cc-documents {
            border-right: 4px solid var(--info);
        }

        .stat-card.replies-card {
            border-right: 4px solid var(--warning);
        }

        .card-icon {
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }

        .sent-documents .card-icon {
            background: linear-gradient(135deg, #3B82F6, #1D4ED8);
            color: white;
        }

        .received-documents .card-icon {
            background: linear-gradient(135deg, #10B981, #047857);
            color: white;
        }

        .cc-documents .card-icon {
            background: linear-gradient(135deg, #8B5CF6, #7C3AED);
            color: white;
        }

        .replies-card .card-icon {
            background: linear-gradient(135deg, #F59E0B, #D97706);
            color: white;
        }

        .card-content {
            flex: 1;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: #6B7280;
            margin-bottom: 8px;
        }

        .card-value {
            font-size: 2.1rem;
            font-weight: 800;
            color: var(--dark);
            line-height: 1;
            margin-bottom: 5px;
        }

        .card-subtitle {
            font-size: 0.9rem;
            color: #9CA3AF;
        }

        .card-badge {
            position: absolute;
            top: 5px;
            left: 10px;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px;
            border-radius: 10px;
            color: var(--dark);
        }

        /* علامات الرسائل غير المقروءة */
        .unread-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: var(--danger);
            color: white;
            border-radius: 50%;
            width: 25px;
            height: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.8rem;
            font-weight: 700;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
            animation: pulse 2s infinite;
        }

        .section-unread-badge {
            background: var(--danger);
            color: white;
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-right: auto;
            margin-left: 15px;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7);
            }
            70% {
                box-shadow: 0 0 0 6px rgba(239, 68, 68, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(239, 68, 68, 0);
            }
        }

        .dash-insights {
            margin-top: 36px;
            padding: 22px 18px 8px;
            border-radius: 22px;
            background:
                radial-gradient(circle at 0 0, rgba(212,168,86,.12), transparent 42%),
                #f7f4ee;
            border: 1px solid rgba(18, 22, 27, .08);
        }
        .dash-insights__head {
            margin-bottom: 16px;
            padding: 0 6px;
        }
        .dash-insights__head span {
            display: block;
            font-size: 11px;
            letter-spacing: .14em;
            color: #b88a33;
            font-weight: 800;
            margin-bottom: 4px;
        }
        .dash-insights__head h2 {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 800;
            color: #12161b;
        }

        /* قسم التحليلات */
        .analytics-section {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 22px;
            margin-bottom: 12px;
        }

        .chart-container {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .chart-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
        }

        .chart-legend {
            display: flex;
            gap: 20px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 50%;
        }

        .legend-color.sent { background: #3B82F6; }
        .legend-color.received { background: #10B981; }
        .legend-color.cc { background: #8B5CF6; }

        .legend-text {
            font-size: 0.9rem;
            color: #6B7280;
        }

        .chart-wrapper {
            height: 300px;
            position: relative;
        }

        /* شريط الفئات */
        .categories-sidebar {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .sidebar-header {
            margin-bottom: 25px;
        }

        .sidebar-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--dark);
            margin: 0;
        }

        .categories-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .category-item {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .category-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .category-name {
            font-size: 0.9rem;
            color: #4B5563;
        }

        .category-count {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--dark);
        }

        .category-bar {
            height: 6px;
            background: #F3F4F6;
            border-radius: 3px;
            overflow: hidden;
        }

        .category-progress {
            height: 100%;
            background: linear-gradient(90deg, #3B82F6, #8B5CF6);
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #9CA3AF;
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* قسم الوثائق */
        .documents-section {
            margin-bottom: 40px;
        }

        .documents-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 25px;
        }

        .documents-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .documents-card.sent {
            border-top: 4px solid var(--primary);
        }

        .documents-card.received {
            border-top: 4px solid var(--success);
        }

        .documents-card.cc {
            border-top: 4px solid var(--info);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 25px 25px 0;
            margin-bottom: 20px;
        }

        .header-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            color: white;
        }

        .sent .header-icon { background: var(--primary); }
        .received .header-icon { background: var(--success); }
        .cc .header-icon { background: var(--info); }

        .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0;
        }

        .card-body {
            padding: 0 25px;
        }

        .documents-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .document-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-radius: 12px;
            background: #F9FAFB;
            text-decoration: none;
            color: inherit;
            transition: all 0.3s ease;
            position: relative;
        }

        .document-item:hover {
            background: #F3F4F6;
            transform: translateX(-5px);
        }

        .document-item.unread {
            background: linear-gradient(135deg, #FEF3F2, #FFFFFF);
            border-right: 3px solid var(--danger);
        }

        .document-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6B7280;
            font-size: 1rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .document-unread-dot {
            position: absolute;
            top: -3px;
            right: -3px;
            width: 10px;
            height: 10px;
            background: var(--danger);
            border-radius: 50%;
            border: 2px solid white;
        }

        .document-info {
            flex: 1;
        }

        .document-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--dark);
            margin: 0 0 5px 0;
            line-height: 1.3;
        }

        .document-item.unread .document-title {
            font-weight: 700;
            color: #1F2937;
        }

        .document-meta {
            display: flex;
            gap: 15px;
            font-size: 0.8rem;
            color: #9CA3AF;
        }

        .document-number {
            font-weight: 600;
        }

        .document-status {
            margin-left: 10px;
        }

        .unread-indicator {
            background: var(--danger);
            color: white;
            padding: 2px 8px;
            border-radius: 8px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .document-arrow {
            color: #D1D5DB;
            transition: all 0.3s ease;
        }

        .document-item:hover .document-arrow {
            color: var(--dark);
            transform: translateX(-3px);
        }

        .empty-documents {
            text-align: center;
            padding: 40px 20px;
            color: #9CA3AF;
        }

        .empty-documents i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .card-footer {
            padding: 20px 25px;
            border-top: 1px solid var(--border);
        }

        .view-all-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #6B7280;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .view-all-btn:hover {
            color: var(--primary);
            gap: 12px;
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .analytics-section {
                grid-template-columns: 1fr;
            }
            
            .documents-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                padding: 8px 10px 110px;
            }

            .dashboard-header {
                padding: 14px 14px 12px;
                margin-bottom: 12px;
                border-radius: 18px;
                background: linear-gradient(160deg, #12161b 0%, #1b2129 72%);
                border: 1px solid rgba(212,168,86,.28);
                box-shadow: none;
            }

            .header-content {
                flex-direction: row;
                gap: 10px;
                text-align: right;
                align-items: center;
            }

            .company-brand {
                flex-direction: row;
                align-items: center;
                gap: 10px;
                min-width: 0;
            }
            .company-info { min-width: 0; }

            .company-logo {
                height: 44px;
                width: 44px;
                max-width: 44px;
                object-fit: cover;
                padding: 0;
                border-radius: 12px;
            }

            .dash-kicker { display: block; margin-bottom: 2px; }
            .company-name-ar {
                font-size: 1rem;
                line-height: 1.3;
            }
            .company-name-en { display: none; }

            .welcome-card {
                display: none;
            }

            .dash-quick {
                display: grid;
                grid-template-columns: repeat(4, 1fr);
                gap: 6px;
                margin-top: 12px;
            }
            .dash-quick a {
                display: grid;
                gap: 4px;
                place-items: center;
                text-decoration: none;
                color: #f7e7c1;
                background: rgba(255,255,255,.06);
                border: 1px solid rgba(212,168,86,.22);
                border-radius: 12px;
                padding: 8px 4px;
                font-size: 11px;
                font-weight: 700;
            }
            .dash-quick i { color: #d4a856; font-size: 14px; }

            .stats-grid {
                grid-template-columns: 1fr 1fr !important;
                gap: 8px;
                margin-bottom: 12px;
            }

            .stat-card {
                padding: 12px 10px;
                flex-direction: row;
                text-align: right;
                gap: 8px;
                border-radius: 14px;
                min-height: 78px;
            }
            .stat-card .card-icon {
                width: 36px;
                height: 36px;
                font-size: 14px;
                border-radius: 10px;
            }
            .stat-card .card-title { font-size: 12px; margin-bottom: 4px; }
            .stat-card .card-value { font-size: 1.35rem; }
            .stat-card .card-subtitle { font-size: 11px; }
            .stat-card .card-badge,
            .click-indicator,
            .section-click-indicator,
            .item-click-indicator { display: none !important; }

            .chart-container,
            .categories-sidebar,
            .documents-card {
                padding: 14px;
                border-radius: 16px;
            }
            .chart-header,
            .documents-card .card-header {
                flex-wrap: wrap;
                padding: 0;
                margin-bottom: 12px;
                gap: 8px;
            }
            .chart-title,
            .documents-card .card-title,
            .sidebar-title { font-size: 1rem; }
            .chart-wrapper { height: 180px; }
            .chart-legend {
                flex-wrap: wrap;
                justify-content: flex-start;
                gap: 8px;
            }

            .dash-insights {
                margin-top: 22px;
                padding: 14px 10px 6px;
                border-radius: 18px;
            }
            .dash-insights__head h2 { font-size: 1rem; }
            .analytics-section,
            .documents-grid {
                grid-template-columns: 1fr !important;
                gap: 12px;
            }

            .document-item {
                padding: 10px 8px;
            }
            .document-title { font-size: 13px; }
            .document-meta { font-size: 11px; }

            .floating-action-container {
                bottom: 18px;
                left: 14px;
            }

            .fab-main-btn {
                width: 52px;
                height: 52px;
                font-size: 1.1rem;
                background: linear-gradient(135deg, #d4a856, #b88a33);
            }

            body.pwa-dock-on .floating-action-container {
                bottom: 78px;
            }
        }
    </style>
@endsection