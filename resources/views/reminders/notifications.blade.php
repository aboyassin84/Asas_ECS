@extends('layouts.app')

@section('title', 'تنبيهات المهام')

<style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --success-color: #4cc9f0;
        --warning-color: #f72585;
        --danger-color: #ef4444;
    }

    body {
        direction: rtl;
        text-align: right;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }

    .page-header {
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 2rem 0;
        border-radius: 0 0 30px 30px;
        margin-bottom: 2rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    .notification-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .notification-section {
        background: white;
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }

    .section-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid #f1f5f9;
    }

    .section-header h3 {
        margin: 0;
        color: #2d3748;
        font-weight: 700;
    }

    .section-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .urgent-icon {
        background: linear-gradient(45deg, var(--danger-color), #dc2626);
        color: white;
    }

    .upcoming-icon {
        background: linear-gradient(45deg, var(--warning-color), #e11d48);
        color: white;
    }

    .notification-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1.5rem;
        margin-bottom: 1rem;
        border-radius: 15px;
        border: 2px solid transparent;
        transition: all 0.3s ease;
        background: #f8fafc;
    }

    .notification-item:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .notification-item.urgent {
        border-color: var(--danger-color);
        background: linear-gradient(135deg, #fef2f2, #fed7d7);
        animation: pulse-urgent 2s infinite;
    }

    .notification-item.soon {
        border-color: var(--warning-color);
        background: linear-gradient(135deg, #fff5f5, #fed7d7);
    }

    .notification-item.upcoming {
        border-color: var(--primary-color);
        background: linear-gradient(135deg, #f0f9ff, #e0f2fe);
    }

    @keyframes pulse-urgent {
        0%, 100% { border-color: var(--danger-color); }
        50% { border-color: #fca5a5; }
    }

    .notification-badge {
        padding: 0.5rem 1rem;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .badge-urgent {
        background: var(--danger-color);
        color: white;
    }

    .badge-soon {
        background: var(--warning-color);
        color: white;
    }

    .badge-upcoming {
        background: var(--primary-color);
        color: white;
    }

    .notification-content {
        flex-grow: 1;
    }

    .notification-title {
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.5rem;
        font-size: 1.1rem;
    }

    .notification-description {
        color: #718096;
        margin-bottom: 0.5rem;
        line-height: 1.5;
    }

    .notification-time {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #6b7280;
        font-size: 0.9rem;
    }

    .notification-actions {
        display: flex;
        gap: 0.5rem;
    }

    .action-btn {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-complete {
        background: linear-gradient(45deg, #10b981, #059669);
        color: white;
    }

    .btn-complete:hover {
        transform: scale(1.1);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #718096;
    }

    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }

    @media (max-width: 991.98px) {
        .task-alerts-page,
        .notification-container,
        .page-header,
        .notification-section {
            max-width: 100%;
            overflow-x: hidden;
        }
        .page-header {
            padding: 16px 12px 18px;
            margin: 0 0 12px;
            border-radius: 18px;
        }
        .page-header .container {
            width: 100%;
            max-width: 100%;
            padding: 0;
        }
        .task-alerts-head {
            flex-direction: column;
            align-items: center !important;
            text-align: center;
            gap: 12px;
        }
        .task-alerts-head h1 {
            font-size: 1.22rem;
            margin: 0;
        }
        .task-alerts-head p {
            font-size: 12px;
        }
        .task-alerts-emoji {
            font-size: 1.6rem !important;
        }
        .task-alerts-head .btn {
            width: 100%;
            border-radius: 12px;
        }
        .notification-container {
            padding: 0;
            margin: 0;
        }
        .notification-section {
            padding: 14px 12px;
            border-radius: 16px;
        }
        .section-header {
            align-items: flex-start;
            gap: 10px;
        }
        .section-icon {
            width: 40px;
            height: 40px;
            font-size: 1.1rem;
            flex: 0 0 auto;
        }
        .section-header h3 { font-size: 1rem; }
        .notification-item {
            flex-direction: column;
            align-items: stretch;
            padding: 12px;
            gap: 8px;
        }
        .notification-badge {
            align-self: flex-start;
            white-space: normal;
        }
        .notification-content { min-width: 0; }
        .notification-title { font-size: 1rem; }
        .notification-actions { align-self: flex-end; }
    }
</style>

@section('content')
<div class="task-alerts-page">
<div class="page-header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center task-alerts-head">
            <div class="d-flex align-items-center gap-3">
                <div class="task-alerts-emoji" style="font-size: 3rem;">🔔</div>
                <div>
                    <h1 class="mb-1">تنبيهات المهام</h1>
                    <p class="mb-0 opacity-75">متابعة المهام القادمة والمستحقة</p>
                </div>
            </div>
            <a href="{{ route('reminders.index') }}" class="btn btn-light">
                <i class="fas fa-arrow-left me-2"></i>العودة للتنبيهات
            </a>
        </div>
    </div>
</div>

<div class="container notification-container">
    <!-- التنبيهات المستحقة الآن -->
    @if($overdueReminders->count() > 0)
    <div class="notification-section">
        <div class="section-header">
            <div class="section-icon urgent-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <h3>مستحق الآن</h3>
                <p class="text-muted mb-0">مهام تجاوزت وقتها ولم تكتمل بعد</p>
            </div>
        </div>
        
        @foreach($overdueReminders as $reminder)
        <div class="notification-item urgent">
            <div class="notification-badge badge-urgent">
                <i class="fas fa-clock me-1"></i>مستحق الآن
            </div>
            <div class="notification-content">
                <div class="notification-title">{{ $reminder->title }}</div>
                @if($reminder->description)
                <div class="notification-description">{{ $reminder->description }}</div>
                @endif
                <div class="notification-time">
                    <i class="far fa-calendar"></i>
                    <span>كان من المفترض: {{ $reminder->remind_at->format('Y-m-d H:i') }}</span>
                </div>
            </div>
            <div class="notification-actions">
                <form action="{{ route('reminders.done', $reminder->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="action-btn btn-complete" title="تم الإنجاز">
                        <i class="fas fa-check"></i>
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <!-- التنبيهات القادمة خلال 24 ساعة -->
    @if($upcomingReminders->count() > 0)
    <div class="notification-section">
        <div class="section-header">
            <div class="section-icon upcoming-icon">
                <i class="fas fa-bell"></i>
            </div>
            <div>
                <h3>قادم قريباً</h3>
                <p class="text-muted mb-0">مهام خلال الـ 24 ساعة القادمة</p>
            </div>
        </div>
        
        @foreach($upcomingReminders as $reminder)
            @php
                $timeDiff = $reminder->remind_at->diff(now());
                $isSoon = $timeDiff->h < 2;
            @endphp
            
            <div class="notification-item {{ $isSoon ? 'soon' : 'upcoming' }}">
                <div class="notification-badge {{ $isSoon ? 'badge-soon' : 'badge-upcoming' }}">
                    <i class="fas fa-clock me-1"></i>
                    @if($isSoon)
                        خلال {{ $timeDiff->h > 0 ? $timeDiff->h . ' ساعة' : $timeDiff->i . ' دقيقة' }}
                    @else
                        غداً {{ $reminder->remind_at->format('H:i') }}
                    @endif
                </div>
                <div class="notification-content">
                    <div class="notification-title">{{ $reminder->title }}</div>
                    @if($reminder->description)
                    <div class="notification-description">{{ $reminder->description }}</div>
                    @endif
                    <div class="notification-time">
                        <i class="far fa-calendar"></i>
                        <span>{{ $reminder->remind_at->format('Y-m-d H:i') }}</span>
                    </div>
                </div>
                <div class="notification-actions">
                    <form action="{{ route('reminders.done', $reminder->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="action-btn btn-complete" title="تم الإنجاز">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
    @endif

    @if($overdueReminders->count() === 0 && $upcomingReminders->count() === 0)
    <div class="notification-section">
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-bell-slash"></i>
            </div>
            <h4 class="text-muted">لا توجد تنبيهات حالياً</h4>
            <p class="text-muted">جميع مهامك محدثة ولا توجد تنبيهات قادمة</p>
            <a href="{{ route('reminders.index') }}" class="btn btn-primary mt-3">
                <i class="fas fa-plus me-2"></i>إضافة تذكير جديد
            </a>
        </div>
    </div>
    @endif
</div>
</div>

@endsection