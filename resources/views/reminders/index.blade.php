@extends('layouts.app')
@section('title', 'التنبيهات')
<style>
    :root {
        --primary-color: #4361ee;
        --secondary-color: #3f37c9;
        --success-color: #4cc9f0;
        --warning-color: #f72585;
        --light-bg: #f8f9fa;
        --card-shadow: 0 10px 20px rgba(0,0,0,0.08);
        --card-hover-shadow: 0 15px 30px rgba(0,0,0,0.12);
    }
    body {
        direction: rtl;
        text-align: right;
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
        min-height: 100vh;
    }
    .reminders-page {
        max-width: 100%;
        overflow-x: hidden;
        padding: 0;
    }
    .reminders-inner,
    .header-content {
        width: 100%;
        max-width: 100%;
        padding: 0 4px;
    }
    .page-header {
        background: linear-gradient(160deg, #12161b, #1b2129 70%);
        color: white;
        padding: 1.4rem 12px 1.2rem;
        border-radius: 0 0 22px 22px;
        margin-bottom: 1.25rem;
        box-shadow: 0 8px 24px rgba(18,22,27,.18);
        position: relative;
        overflow: hidden;
        border-bottom: 3px solid #d4a856;
        max-width: 100%;
    }
    .rem-hero {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
    }
    .rem-kicker {
        display: block;
        font-size: 11px;
        letter-spacing: .14em;
        color: #f0d39a;
        font-weight: 700;
        margin-bottom: 4px;
    }
    .rem-hero h1 {
        margin: 0;
        font-size: 1.65rem;
        font-weight: 800;
    }
    .rem-hero p {
        margin: 4px 0 0;
        color: rgba(255,255,255,.72);
        font-size: 14px;
    }
    .rem-hero__actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    .floating-alarm { display: none; }
    .page-header::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.1' fill-rule='evenodd'/%3E%3C/svg%3E");
        opacity: 0.3;
    }
    .header-content {
        position: relative;
        z-index: 1;
    }
    .floating-alarm {
        font-size: 3rem;
        animation: float 6s ease-in-out infinite, glow 2s ease-in-out infinite alternate;
        filter: drop-shadow(0 5px 15px rgba(255,255,255,0.5));
    }
    @keyframes float {
        0% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(5deg); }
        100% { transform: translateY(0px) rotate(0deg); }
    }
    @keyframes glow {
        from { filter: drop-shadow(0 5px 15px rgba(255,255,255,0.5)); }
        to { filter: drop-shadow(0 5px 25px rgba(255,255,255,0.8)); }
    }
    .enhanced-table-container {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: var(--card-shadow);
        margin-bottom: 2rem;
    }
    .table-header-enhanced {
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .table-header-enhanced h3 {
        margin: 0;
        font-weight: 700;
    }
    .table-responsive {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .table-enhanced {
        width: 100%;
        margin: 0;
        border-collapse: collapse;
        background: white;
    }
    .table-enhanced thead th {
        background: linear-gradient(45deg, #f8fafc, #e2e8f0);
        color: #2d3748;
        font-weight: 700;
        padding: 1.2rem 1rem;
        border-bottom: 2px solid #e2e8f0;
        text-align: right;
        position: sticky;
        top: 0;
        z-index: 10;
    }
    .table-enhanced tbody tr {
        transition: all 0.3s ease;
        border-bottom: 1px solid #f1f5f9;
        opacity: 1 !important;
        transform: none !important;
        animation: none !important;
    }
    .table-enhanced tbody tr:hover {
        background: linear-gradient(135deg, #f8fafc, #e2e8f0);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
    .table-enhanced tbody tr.urgent {
        background: linear-gradient(135deg, #fff5f5, #fed7d7);
        border-right: 4px solid var(--warning-color);
        animation: urgentGlow 2s infinite;
    }
    @keyframes urgentGlow {
        0%, 100% { border-right-color: var(--warning-color); }
        50% { border-right-color: #ff4da6; }
    }
    .table-enhanced tbody tr.completed {
        background: #f0f9ff;
        opacity: 0.9;
    }
    .table-enhanced tbody td {
        padding: 1.2rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        background: transparent !important;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
    }
    
    /* إصلاح مشكلة النص المتجاوز - النسخة المحسنة */
    .task-cell {
        min-width: 250px;
        max-width: 350px;
    }
    .task-title {
        font-weight: 700;
        color: #2d3748;
        margin-bottom: 0.3rem;
        display: flex;
        align-items: flex-start;
        gap: 0.5rem;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        line-height: 1.4;
    }
    .task-title-text {
        flex: 1;
        min-width: 0;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        line-height: 1.3;
        max-height: 2.6em;
    }
    .task-description {
        color: #718096;
        font-size: 0.85rem;
        line-height: 1.4;
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
        max-height: 3.6em;
        overflow: hidden;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
    }
    .time-cell {
        min-width: 120px;
    }
    .time-display {
        display: flex;
        flex-direction: column;
        gap: 0.2rem;
    }
    .date {
        font-weight: 600;
        color: #2d3748;
        font-size: 0.9rem;
    }
    .time {
        color: #718096;
        font-size: 0.8rem;
    }
    .status-cell {
        min-width: 120px;
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        white-space: nowrap;
    }
    .status-pending {
        background: linear-gradient(45deg, #fef3c7, #f59e0b);
        color: #92400e;
    }
    .status-completed {
        background: linear-gradient(45deg, #d1fae5, #10b981);
        color: #065f46;
    }
    .recurrence-cell {
        min-width: 100px;
    }
    .recurrence-badge {
        background: linear-gradient(45deg, #e0e7ff, #a5b4fc);
        color: #3730a3;
        padding: 0.5rem 0.8rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
        text-align: center;
        white-space: nowrap;
    }
    .actions-cell {
        min-width: 140px;
        text-align: center;
    }
    .action-buttons {
        display: flex;
        gap: 0.4rem;
        justify-content: center;
    }
    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: none;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    .action-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: left 0.5s;
    }
    .action-btn:hover::before {
        left: 100%;
    }
    .action-btn:hover {
        transform: translateY(-3px) scale(1.1);
    }
    .btn-complete {
        background: linear-gradient(45deg, #10b981, #059669);
        color: white;
    }
    .btn-edit {
        background: linear-gradient(45deg, #3b82f6, #1d4ed8);
        color: white;
    }
    .btn-delete {
        background: linear-gradient(45deg, #ef4444, #dc2626);
        color: white;
    }
    .progress-container {
        margin-bottom: 2rem;
        background: white;
        padding: 1.5rem;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
    }
    .progress-info {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
        font-weight: 600;
    }
    .progress {
        height: 12px;
        border-radius: 10px;
        background-color: #e2e8f0;
        overflow: hidden;
        position: relative;
    }
    .progress-bar {
        border-radius: 10px;
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        transition: width 1s ease-in-out;
        position: relative;
        overflow: hidden;
    }
    .progress-bar::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        animation: shimmer 2s infinite;
    }
    @keyframes shimmer {
        0% { left: -100%; }
        100% { left: 100%; }
    }
    .filter-section {
        background: white;
        padding: 1.5rem;
        border-radius: 16px;
        box-shadow: var(--card-shadow);
        margin-bottom: 2rem;
    }
    .filter-form {
        display: grid;
        grid-template-columns: 1fr 1fr auto auto;
        gap: 1rem;
        align-items: end;
        max-width: 100%;
    }
    .form-group {
        margin-bottom: 0;
        min-width: 0;
        max-width: 100%;
    }
    .filter-form input[type="date"] {
        width: 100%;
        min-width: 0;
        max-width: 100%;
        box-sizing: border-box;
    }
    .form-label {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }
    .btn-filter {
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-filter:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
    }
    .btn-reset {
        background: linear-gradient(45deg, #718096, #4a5568);
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-reset:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(113, 128, 150, 0.4);
    }
    .empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #718096;
    }
    .empty-icon {
        font-size: 4rem;
        margin-bottom: 1rem;
        opacity: 0.5;
        animation: bounce 2s infinite;
    }
    @keyframes bounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    .floating-alarm-container {
        position: fixed;
        bottom: 2rem;
        left: 2rem;
        z-index: 1000;
    }
    .floating-alarm-btn {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.8rem;
        box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4);
        cursor: pointer;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        animation: pulse-alarm 3s infinite;
        border: none;
    }
    .floating-alarm-btn:hover {
        transform: scale(1.2);
        box-shadow: 0 15px 30px rgba(67, 97, 238, 0.6);
    }
    @keyframes pulse-alarm {
        0% { box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4); }
        50% { box-shadow: 0 10px 25px rgba(67, 97, 238, 0.7); }
        100% { box-shadow: 0 10px 25px rgba(67, 97, 238, 0.4); }
    }
    .page-link {
        border: none;
        border-radius: 10px;
        margin: 0 3px;
        color: var(--primary-color);
        transition: all 0.3s ease;
    }
    .page-link:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-2px);
    }
    .page-item.active .page-link {
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        border: none;
    }
    .modal-enhanced {
        border-radius: 20px;
        border: none;
        overflow: hidden;
    }
    .modal-header-enhanced {
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        color: white;
        border: none;
        padding: 1.5rem;
        position: relative;
    }
    .modal-header-enhanced::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #4cc9f0, #f72585, #4361ee);
        animation: modalHeaderGlow 3s infinite;
    }
    @keyframes modalHeaderGlow {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    .modal-title-enhanced {
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .modal-body-enhanced {
        padding: 2rem;
    }
    .form-group-animated {
        position: relative;
        margin-bottom: 1.5rem;
    }
    .form-label-animated {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: white;
        padding: 0 0.5rem;
        color: #718096;
        transition: all 0.3s ease;
        pointer-events: none;
    }
    .form-control-animated {
        padding: 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.3s ease;
        background: transparent;
    }
    .form-control-animated:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
    }
    .form-control-animated:focus + .form-label-animated,
    .form-control-animated:not(:placeholder-shown) + .form-label-animated {
        top: 0;
        font-size: 0.8rem;
        color: var(--primary-color);
    }
    .btn-modal-primary {
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        border: none;
        border-radius: 12px;
        padding: 0.75rem 2rem;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-modal-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(67, 97, 238, 0.4);
    }
    .btn-add {
        background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
        border: none;
        border-radius: 50px;
        padding: 0.7rem 1.5rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        color: white;
    }
    .btn-add:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4);
        color: white;
    }
    .table-enhanced tbody tr {
        opacity: 1 !important;
        visibility: visible !important;
        display: table-row !important;
    }
    .table-enhanced tbody td {
        opacity: 1 !important;
        visibility: visible !important;
    }
    
    /* تحسين الاستجابة للشاشات الصغيرة */
    @media (max-width: 768px) {
        .reminders-page,
        .reminders-inner,
        .header-content,
        .page-header,
        .filter-section,
        .progress-container,
        .enhanced-table-container {
            max-width: 100%;
            overflow-x: hidden;
        }
        .header-content,
        .reminders-inner {
            padding: 0;
        }
        .page-header {
            padding: 16px 12px 18px;
            margin: 0 0 12px;
            border-radius: 18px;
        }
        .rem-hero {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 12px;
            width: 100%;
        }
        .rem-hero__text { width: 100%; min-width: 0; }
        .rem-kicker {
            letter-spacing: .28em;
            font-size: 10px;
        }
        .rem-hero h1 { font-size: 1.22rem; }
        .rem-hero p { font-size: 12px; margin-inline: auto; max-width: 240px; }
        .rem-hero__actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            width: 100%;
            gap: 8px;
        }
        .rem-hero__actions .btn {
            width: 100%;
            min-width: 0;
            justify-content: center;
            margin: 0 !important;
            padding: 10px 6px;
            font-size: 12px;
            border-radius: 12px;
            white-space: nowrap;
        }
        .page-header::before { display: none; }
        .filter-section {
            padding: 12px;
            border-radius: 14px;
            overflow: hidden;
        }
        .filter-form {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 8px 10px;
        }
        .filter-form .form-group {
            min-width: 0;
        }
        .filter-form input[type="date"] {
            height: 42px;
            font-size: 13px !important;
            padding: 4px 6px !important;
        }
        .filter-form input[type="date"]::-webkit-datetime-edit,
        .filter-form input[type="date"]::-webkit-datetime-edit-fields-wrapper {
            padding: 0;
            min-width: 0;
        }
        .progress-info {
            gap: 8px;
            flex-wrap: wrap;
        }
        .filter-form .btn-filter,
        .filter-form .btn-reset {
            padding: 10px 8px;
            font-size: 13px;
            white-space: nowrap;
        }
        .progress-container { padding: 12px; }
        .floating-alarm-container { display: none !important; }
        .table-header-enhanced {
            padding: 12px;
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
        }
        .table-header-enhanced h3 { font-size: 1rem; }
        .filter-form {
            grid-template-columns: 1fr 1fr;
            gap: 0.75rem;
        }
        .task-cell {
            min-width: 140px;
            max-width: 180px;
        }
        .task-title {
            font-size: 0.9rem;
            line-height: 1.3;
            flex-direction: column;
            align-items: flex-start;
            gap: 0.3rem;
        }
        .task-title-text {
            -webkit-line-clamp: 2;
            max-height: 2.6em;
        }
        .task-description {
            font-size: 0.8rem;
            -webkit-line-clamp: 2;
            max-height: 2.4em;
        }
        .table-enhanced {
            font-size: 0.85rem;
        }
        .table-enhanced thead th,
        .table-enhanced tbody td {
            padding: 0.7rem 0.5rem;
        }
        .time-display {
            gap: 0.1rem;
        }
        .date {
            font-size: 0.8rem;
        }
        .time {
            font-size: 0.75rem;
        }
        .action-buttons {
            flex-direction: column;
            gap: 0.3rem;
        }
        .action-btn {
            width: 32px;
            height: 32px;
            font-size: 0.8rem;
        }
    }

    @media (max-width: 576px) {
        .task-cell {
            min-width: 140px;
            max-width: 160px;
        }
        .task-title {
            font-size: 0.85rem;
            gap: 0.2rem;
        }
        .task-title-text {
            -webkit-line-clamp: 2;
            font-size: 0.85rem;
        }
        .task-description {
            font-size: 0.75rem;
            -webkit-line-clamp: 2;
            max-height: 2.4em;
        }
        .table-enhanced {
            font-size: 0.8rem;
        }
        .table-enhanced thead th,
        .table-enhanced tbody td {
            padding: 0.5rem 0.3rem;
        }
        .status-badge,
        .recurrence-badge {
            font-size: 0.75rem;
            padding: 0.4rem 0.6rem;
        }
        .action-buttons {
            flex-direction: column;
            gap: 0.2rem;
        }
        .action-btn {
            width: 28px;
            height: 28px;
            font-size: 0.7rem;
        }
    }
</style>

@section('content')
<div class="reminders-page" id="container">
    <div class="page-header">
        <div class="header-content">
            <div class="rem-hero">
                <div class="rem-hero__text">
                    <span class="rem-kicker">تذكيراتك</span>
                    <h1>التنبيهات الشخصية</h1>
                    <p>إدارة تذكيراتك ومهامك اليومية</p>
                </div>
                <div class="rem-hero__actions">
                    <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#reminderModal">
                        <i class="fas fa-plus me-1"></i> إضافة تذكير
                    </button>
                    <a href="{{ route('reminders.notifications') }}" class="btn btn-warning">
                        <i class="fas fa-bell me-1"></i> تنبيهات المهام
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="reminders-inner">
        <!-- فلتر التاريخ -->
        <div class="filter-section">
            <form method="GET" action="{{ route('reminders.index') }}" class="filter-form">
                <div class="form-group">
                    <label class="form-label">من تاريخ</label>
                    <input type="date" name="start_date" class="form-control" value="{{ $startDate ?? now()->startOfMonth()->format('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">إلى تاريخ</label>
                    <input type="date" name="end_date" class="form-control" value="{{ $endDate ?? now()->endOfMonth()->format('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <button type="submit" class="btn btn-filter w-100">
                        <i class="fas fa-filter me-1"></i> تصفية
                    </button>
                </div>
                <div class="form-group">
                    <a href="{{ route('reminders.index') }}" class="btn btn-reset w-100">
                        <i class="fas fa-redo me-1"></i> إعادة تعيين
                    </a>
                </div>
            </form>
        </div>

        <!-- Progress Bar -->
        <div class="progress-container">
            <div class="progress-info">
                <span>التقدم الشهري</span>
                <span>{{ $monthlyCompleted ?? 0 }}/{{ $monthlyTotal ?? 0 }} مكتمل</span>
            </div>
            <div class="progress">
                <div class="progress-bar" style="width: {{ ($monthlyTotal ?? 0) > 0 ? (($monthlyCompleted ?? 0) / ($monthlyTotal ?? 1)) * 100 : 0 }}%"></div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(($activeReminders->isEmpty() ?? true) && ($completedReminders->isEmpty() ?? true))
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-bell-slash"></i>
                </div>
                <h4 class="text-muted">لا توجد تنبيهات في الفترة المحددة</h4>
                <p class="text-muted">جرب تغيير تاريخ البداية والنهاية أو أضف تذكير جديد</p>
                <button class="btn btn-add mt-3" data-bs-toggle="modal" data-bs-target="#reminderModal">
                    <i class="fas fa-plus me-1"></i> إضافة تذكير جديد
                </button>
            </div>
        @else
            <!-- Active Reminders Table -->
            @if(!($activeReminders->isEmpty() ?? true))
                <div class="enhanced-table-container">
                    <div class="table-header-enhanced">
                        <h3><i class="fas fa-tasks me-2"></i>التنبيهات النشطة</h3>
                        <span class="badge bg-light text-dark">{{ $activeReminders->total() }} تنبيه</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-enhanced DataTable">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="35%" class="text-center">المهمة</th>
                                    <th width="15%" class="text-center">الوقت</th>
                                    <th width="15%" class="text-center">الحالة</th>
                                    <th width="15%" class="text-center">التكرار</th>
                                    <th width="15%" class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($activeReminders as $reminder)
                                    @php
                                        $isUrgent = $reminder->remind_at->diffInHours(now()) < 24;
                                    @endphp
                                    <tr class="{{ $isUrgent ? 'urgent' : '' }}" data-id="{{ $reminder->id }}">
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="task-cell">
                                            <div class="task-title">
                                                @if($isUrgent)
                                                    <i class="fas fa-exclamation-circle text-warning flex-shrink-0 mt-1"></i>
                                                @else
                                                    <i class="far fa-clock text-primary flex-shrink-0 mt-1"></i>
                                                @endif
                                                <span class="task-title-text" title="{{ $reminder->title }}">
                                                    {{ $reminder->title }}
                                                </span>
                                            </div>
                                            @if($reminder->description)
                                                <div class="task-description" title="{{ $reminder->description }}">
                                                    {{ $reminder->description }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="time-cell">
                                            <div class="time-display">
                                                <span class="date">{{ $reminder->remind_at->format('Y-m-d') }}</span>
                                                <span class="time">{{ $reminder->remind_at->format('H:i') }}</span>
                                            </div>
                                        </td>
                                        <td class="status-cell">
                                            <span class="status-badge status-pending">
                                                <i class="fas fa-clock"></i>
                                                قيد الانتظار
                                            </span>
                                        </td>
                                        <td class="recurrence-cell">
                                            @if($reminder->is_recurring)
                                                <span class="recurrence-badge">
                                                    <i class="fas fa-repeat"></i>
                                                    @if($reminder->recurrence_type == 'daily') يومي
                                                    @elseif($reminder->recurrence_type == 'weekly') أسبوعي
                                                    @elseif($reminder->recurrence_type == 'monthly') شهري
                                                    @endif
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="actions-cell">
                                            <div class="action-buttons">
                                                <form action="{{ route('reminders.done', $reminder->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="action-btn btn-complete" title="تم الإنجاز">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <button class="action-btn btn-edit edit-reminder"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#reminderModal"
                                                        data-id="{{ $reminder->id }}"
                                                        data-title="{{ $reminder->title }}"
                                                        data-description="{{ $reminder->description }}"
                                                        data-remind_date="{{ $reminder->remind_at->format('Y-m-d') }}"
                                                        data-remind_time="{{ $reminder->remind_at->format('H:i') }}"
                                                        data-is_recurring="{{ $reminder->is_recurring ? '1' : '0' }}"
                                                        data-recurrence_type="{{ $reminder->recurrence_type }}"
                                                        title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('reminders.destroy', $reminder->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action-btn btn-delete" onclick="return confirm('هل أنت متأكد؟')" title="حذف">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @else
                <div class="empty-state">
                    <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                    <h4 class="text-muted">لا توجد تنبيهات نشطة في الفترة المحددة</h4>
                </div>
            @endif

            <!-- Completed Reminders Table -->
            @if(!($completedReminders->isEmpty() ?? true))
                <div class="enhanced-table-container mt-4">
                    <div class="table-header-enhanced" style="background: linear-gradient(45deg, #10b981, #059669);">
                        <h3><i class="fas fa-check-circle me-2"></i>التنبيهات المكتملة</h3>
                        <span class="badge bg-light text-dark">{{ $completedReminders->count() }} تنبيه</span>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-enhanced DataTable">
                            <thead>
                                <tr>
                                    <th width="5%" class="text-center">#</th>
                                    <th width="35%" class="text-center">المهمة</th>
                                    <th width="15%" class="text-center">الوقت</th>
                                    <th width="15%" class="text-center">الحالة</th>
                                    <th width="15%" class="text-center">التكرار</th>
                                    <th width="20%" class="text-center">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($completedReminders as $reminder)
                                    <tr class="completed">
                                        <td>{{ $loop->iteration }}</td>
                                        <td class="task-cell">
                                            <div class="task-title">
                                                <i class="fas fa-check-circle text-success flex-shrink-0 mt-1"></i>
                                                <span class="task-title-text" title="{{ $reminder->title }}">
                                                    {{ $reminder->title }}
                                                </span>
                                            </div>
                                            @if($reminder->description)
                                                <div class="task-description" title="{{ $reminder->description }}">
                                                    {{ $reminder->description }}
                                                </div>
                                            @endif
                                        </td>
                                        <td class="time-cell">
                                            <div class="time-display">
                                                <span class="date">{{ $reminder->remind_at->format('Y-m-d') }}</span>
                                                <span class="time">{{ $reminder->remind_at->format('H:i') }}</span>
                                            </div>
                                        </td>
                                        <td class="status-cell">
                                            <span class="status-badge status-completed">
                                                <i class="fas fa-check"></i>
                                                مكتمل
                                            </span>
                                        </td>
                                        <td class="recurrence-cell">
                                            @if($reminder->is_recurring)
                                                <span class="recurrence-badge">
                                                    <i class="fas fa-repeat"></i>
                                                    @if($reminder->recurrence_type == 'daily') يومي
                                                    @elseif($reminder->recurrence_type == 'weekly') أسبوعي
                                                    @elseif($reminder->recurrence_type == 'monthly') شهري
                                                    @endif
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="actions-cell">
                                            <div class="action-buttons">
                                                <button class="action-btn btn-edit edit-reminder"
                                                        data-bs-toggle="modal"
                                                        data-bs-target="#reminderModal"
                                                        data-id="{{ $reminder->id }}"
                                                        data-title="{{ $reminder->title }}"
                                                        data-description="{{ $reminder->description }}"
                                                        data-remind_date="{{ $reminder->remind_at->format('Y-m-d') }}"
                                                        data-remind_time="{{ $reminder->remind_at->format('H:i') }}"
                                                        data-is_recurring="{{ $reminder->is_recurring ? '1' : '0' }}"
                                                        data-recurrence_type="{{ $reminder->recurrence_type }}"
                                                        title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('reminders.destroy', $reminder->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action-btn btn-delete" onclick="return confirm('هل أنت متأكد؟')" title="حذف">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        @endif
    </div>

    <!-- Floating Alarm Button -->
    <div class="floating-alarm-container">
        <button class="floating-alarm-btn" id="floatingAlarm" data-bs-toggle="modal" data-bs-target="#reminderModal">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Enhanced Modal -->
    <div class="modal fade" id="reminderModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content modal-enhanced">
                <div class="modal-header modal-header-enhanced">
                    <h5 class="modal-title modal-title-enhanced" id="modalTitle">
                        <i class="fas fa-bell"></i>
                        إضافة تذكير جديد
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <form id="reminderForm" method="POST">
                    @csrf
                    <div id="formMethod"></div>
                    <div class="modal-body modal-body-enhanced">
                        <div class="form-group-animated">
                            <input type="text" name="title" class="form-control form-control-animated" placeholder=" " required>
                            <label class="form-label-animated">
                                <i class="fas fa-heading me-1"></i>
                                العنوان
                            </label>
                        </div>
                        <div class="form-group-animated">
                            <textarea name="description" class="form-control form-control-animated" placeholder=" " rows="5"></textarea>
                            <label class="form-label-animated">
                                <i class="fas fa-align-left me-1"></i>
                                الوصف
                            </label>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group-animated">
                                    <input type="date" name="remind_date" class="form-control form-control-animated" placeholder=" " required>
                                    <label class="form-label-animated">
                                        <i class="far fa-calendar me-1"></i>
                                        التاريخ
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group-animated">
                                    <input type="time" name="remind_time" class="form-control form-control-animated" placeholder=" " required value="12:00">
                                    <label class="form-label-animated">
                                        <i class="far fa-clock me-1"></i>
                                        الوقت
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <div class="form-check form-switch">
                                <input type="checkbox" name="is_recurring" id="is_recurring" class="form-check-input">
                                <label class="form-check-label" for="is_recurring">
                                    <i class="fas fa-repeat me-1"></i>
                                    تكرار التنبيه
                                </label>
                            </div>
                        </div>
                        <div class="mb-3" id="recurrenceOptions" style="display: none;">
                            <div class="form-group-animated">
                                <select name="recurrence_type" class="form-control form-control-animated">
                                    <option value="daily">يومي</option>
                                    <option value="weekly">أسبوعي</option>
                                    <option value="monthly">شهري</option>
                                </select>
                                <label class="form-label-animated">
                                    <i class="fas fa-sync-alt me-1"></i>
                                    نوع التكرار
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-modal-primary">
                            <i class="fas fa-save me-1"></i>
                            حفظ
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Modal handling
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('reminderModal');
            const form = document.getElementById('reminderForm');
            const formMethod = document.getElementById('formMethod');
            const modalTitle = document.getElementById('modalTitle');
            const isRecurringCheckbox = document.getElementById('is_recurring');
            const recurrenceOptions = document.getElementById('recurrenceOptions');

            isRecurringCheckbox.addEventListener('change', () => {
                recurrenceOptions.style.display = isRecurringCheckbox.checked ? 'block' : 'none';
            });

            const today = new Date().toISOString().split('T')[0];
            form.querySelector('[name="remind_date"]').value = today;

            document.querySelectorAll('.edit-reminder').forEach(button => {
                button.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    modalTitle.innerHTML = '<i class="fas fa-edit"></i> تعديل التذكير';
                    form.action = "{{ url('reminders') }}/" + id;
                    formMethod.innerHTML = '@method("PUT")';
                    form.querySelector('[name="title"]').value = this.getAttribute('data-title') || '';
                    form.querySelector('[name="description"]').value = this.getAttribute('data-description') || '';
                    form.querySelector('[name="remind_date"]').value = this.getAttribute('data-remind_date') || today;
                    form.querySelector('[name="remind_time"]').value = this.getAttribute('data-remind_time') || '12:00';
                    const isRecurring = this.getAttribute('data-is_recurring') === '1';
                    isRecurringCheckbox.checked = isRecurring;
                    recurrenceOptions.style.display = isRecurring ? 'block' : 'none';
                    if (isRecurring) {
                        form.querySelector('[name="recurrence_type"]').value = this.getAttribute('data-recurrence_type');
                    }
                });
            });

            modal.addEventListener('show.bs.modal', function(e) {
                const button = e.relatedTarget;
                if (!button || !button.classList.contains('edit-reminder')) {
                    modalTitle.innerHTML = '<i class="fas fa-bell"></i> إضافة تذكير جديد';
                    form.action = "{{ route('reminders.store') }}";
                    formMethod.innerHTML = '';
                    form.reset();
                    form.querySelector('[name="remind_date"]').value = today;
                    form.querySelector('[name="remind_time"]').value = '12:00';
                    isRecurringCheckbox.checked = false;
                    recurrenceOptions.style.display = 'none';
                }
            });
        });
    </script>
</div>
@endsection