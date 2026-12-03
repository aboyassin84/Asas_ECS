<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Content-Language" content="{{ app()->getLocale() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>
    @include('layouts.meta-share')
    @include('partials.pwa-head')
    <link rel="icon" href="{{ asset('img/asas-logo.jpg') }}" type="image/jpeg">


    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700&display=swap" rel="stylesheet">

    <!-- CSS Libraries -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap{{ app()->getLocale() === 'ar' ? '.rtl' : '' }}.min.css"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">


    <link rel="stylesheet" href="{{ asset('/assets/css/rtl.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/app-theme.css') }}?v=dash2">
    <link rel="stylesheet" href="{{ asset('assets/css/app-mobile.css') }}?v=5">
    @include('layouts.prefs')
</head>

<body class="d-flex flex-column min-vh-100 app-shell {{ !empty($impersonating) ? 'is-impersonating' : '' }}">
    <script>window.ECS_IMPERSONATING = @json(!empty($impersonating));</script>
    @include('partials.pwa-splash')
    @include('partials.pwa-gate')
    <div class="flex-grow-1">
        @include('layouts.navigation')

        <main class="app-main" id="appMain">
            <div class="container-fluid px-0 px-md-2">
                @yield('content')
            </div>
        </main>
        @if (!request()->routeIs('dashboard'))
        <!-- زر التوجيه إلى الداشبورد - نسخة إبداعية -->
<button 
    onclick="window.location.href='{{ route('dashboard') }}';" 
    class="btn-dashboard-creative"
    title="العودة إلى لوحة التحكم">
    <div class="dashboard-icon-wrapper">
        <i class="fas fa-house"></i>
    </div>
</button>

@endif
<style>
.btn-dashboard-creative {
    position: fixed;
    bottom: 55px;
    left: 30px;
    width: 56px;
    height: 56px;
    z-index: 1030;
    background: linear-gradient(135deg, var(--asas-gold), var(--asas-gold-deep));
    border: none;
    border-radius: 50%;
    cursor: pointer;
    box-shadow: 
        0 4px 10px rgba(0,0,0,0.2),
        0 0 0 0 rgba(25, 135, 84, 0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: visible;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

/* تأثير توهج نابض (Pulse Glow) */
.btn-dashboard-creative::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    border-radius: 50%;
    background: inherit;
    z-index: -1;
    animation: glowPulse 3s infinite alternate;
    filter: blur(10px);
    opacity: 0.6;
}

/* تأثير دوران خفيف مستمر */
.btn-dashboard-creative {
    animation: gentleRotate 20s linear infinite;
}

/* عند التحويم: تكبير + دوران سريع + توهج أقوى */
.btn-dashboard-creative:hover {
    transform: scale(1.15) rotate(15deg);
    box-shadow: 
        0 6px 20px rgba(0,0,0,0.3),
        0 0 25px rgba(25, 135, 84, 0.9);
    animation: none;
}

/* الرمز الداخلي */
.dashboard-icon-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    height: 100%;
    color: white;
    font-size: 1.2rem;
    transition: transform 0.3s ease;
}

.btn-dashboard-creative:hover .dashboard-icon-wrapper {
    transform: rotate(-15deg);
}

/* الحركات */
@keyframes gentleRotate {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}

@keyframes glowPulse {
    0% {
        filter: blur(8px);
        opacity: 0.4;
        transform: scale(1);
    }
    100% {
        filter: blur(16px);
        opacity: 0.8;
        transform: scale(1.1);
    }
}

@media (max-width: 991.98px) {
    .btn-dashboard-creative {
        display: none !important;
    }
}
</style>
    </div>

    @include('layouts.footer')

   <!-- JS Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <!-- JSZip for Excel export -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>

        <!-- App Scripts -->
    <script  src="{{ asset('assets/js/app.js') }}?v=dt1"></script>
    <script>
    const companyName = "{{ config('app.company_name') }}";
    const logoUrl = "{{ asset('img/asas-logo.jpg') }}";
    const currentUserName = "{{ Auth::user()->name ?? 'مستخدم غير معروف' }}";
</script>

    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f4f1ea;
        }

        .card {
            border-radius: 14px;
            border: 1px solid rgba(18, 22, 27, 0.06);
            box-shadow: 0 10px 28px -20px rgba(18, 22, 27, 0.45);
            transition: box-shadow 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
        }

        .table {
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
        }

        .btn {
            border-radius: 8px;
            padding: 8px 16px;
        }

        .table th,
        .table td {
            vertical-align: middle;
        }

        .badge {
            font-size: 0.9rem;
            padding: 6px 12px;
        }

        .form-control,
        .form-select {
            border-radius: 8px;
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        @media (max-width: 991.98px) {
            #toast-container.toast-top-center {
                top: 50%;
                left: 50%;
                right: auto;
                transform: translate(-50%, -50%);
                width: min(380px, calc(100% - 32px));
                max-width: 380px;
            }
            #toast-container.toast-top-center > div {
                width: 100%;
                margin: 0;
            }
        }
    </style>
    <script>
        $(document).ready(function() {
            // إعدادات Toastr
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": window.matchMedia('(max-width: 991.98px)').matches ? 'toast-top-center' : 'toast-top-right',
                "showDuration": "300",
                "hideDuration": "1000",
                "timeOut": "5000",
                "extendedTimeOut": "1000",
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            };

            // التحقق من وجود رسائل Laravel وإظهارها باستخدام Toastr
            @if (session()->has('success'))
                toastr.success("{{ session('success') }}");
            @endif

            @if (session()->has('error'))
                toastr.error("{{ session('error') }}");
            @endif

            @if (session()->has('info'))
                toastr.info("{{ session('info') }}");
            @endif

            @if (session()->has('warning'))
                toastr.warning("{{ session('warning') }}");
            @endif

            @if ($errors->any())
                @foreach ($errors->all() as $error)
                    toastr.error("{{ $error }}");
                @endforeach
            @endif
        });

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        @if(!empty($impersonating))
        $(document).ajaxSend(function (event, xhr, settings) {
            var method = (settings.type || 'GET').toUpperCase();
            var url = settings.url || '';
            if (['POST', 'PUT', 'PATCH', 'DELETE'].indexOf(method) === -1) {
                return;
            }
            if (url.indexOf('/impersonation/stop') !== -1) {
                return;
            }
            if ((settings.data && String(settings.data).indexOf('draw=') !== -1)) {
                return;
            }
            xhr.abort();
            if (window.toastr) {
                toastr.warning('وضع التقمص للعرض فقط. لا يمكن تنفيذ هذا الإجراء.');
            }
        });
        @endif
    </script>
        @include('Notifications.Notifications')
        @include('reminders.popup')
        @include('partials.impersonation-banner')



</body>

</html>
