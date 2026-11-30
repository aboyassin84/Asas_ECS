@php
    $shareBase = rtrim(config('app.public_url'), '/');
    $shareTitle = config('app.company_name') . ' — ' . config('app.name');
    $shareDesc = 'منظومة المراسلات الإلكترونية — اتصال فعّال، تبادل آمن، ومتابعة دقيقة.';
    $shareUrl = $shareBase . '/';
    $shareImage = $shareBase . '/img/og-share.jpg';
@endphp
<meta name="description" content="{{ $shareDesc }}">
<meta name="theme-color" content="#12161b">
<link rel="canonical" href="{{ $shareUrl }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ config('app.company_name') }}">
<meta property="og:title" content="{{ $shareTitle }}">
<meta property="og:description" content="{{ $shareDesc }}">
<meta property="og:url" content="{{ $shareUrl }}">
<meta property="og:locale" content="ar_LY">
<meta property="og:image" content="{{ $shareImage }}">
<meta property="og:image:secure_url" content="{{ $shareImage }}">
<meta property="og:image:type" content="image/jpeg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:image:alt" content="{{ config('app.company_name') }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $shareTitle }}">
<meta name="twitter:description" content="{{ $shareDesc }}">
<meta name="twitter:image" content="{{ $shareImage }}">
<link rel="apple-touch-icon" href="{{ $shareBase }}/img/asas-logo.jpg">
