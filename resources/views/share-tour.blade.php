<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>

    <!-- Standard Open Graph Metadata for WhatsApp, Facebook, LinkedIn, iMessage -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="منصة الجولات الافتراضية 360°">
    <meta property="og:title" content="{{ $title }}">
    <meta property="og:description" content="{{ $description }}">
    <meta property="og:image" content="{{ $image }}">
    <meta property="og:image:secure_url" content="{{ $image }}">
    <meta property="og:image:type" content="image/webp">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="{{ $title }}">
    <meta property="og:url" content="{{ $tourUrl }}">

    <!-- Twitter Card Metadata -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title }}">
    <meta name="twitter:description" content="{{ $description }}">
    <meta name="twitter:image" content="{{ $image }}">

    <!-- Automatic Redirection for Regular Browser Users -->
    <meta http-equiv="refresh" content="0; url={{ $tourUrl }}">
    <script>
        window.location.replace("{{ $tourUrl }}");
    </script>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #050811;
            color: #f8fafc;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            text-align: center;
        }
        .redirect-card {
            background: rgba(15, 23, 42, 0.9);
            border: 1px solid rgba(56, 189, 248, 0.25);
            border-radius: 20px;
            padding: 2.5rem;
            max-width: 440px;
            margin: 1rem;
            box-shadow: 0 20px 50px rgba(0,0,0,0.6);
        }
        .spinner {
            width: 48px;
            height: 48px;
            border: 3px solid rgba(56, 189, 248, 0.2);
            border-top-color: #38bdf8;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1.5rem;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        h2 { margin: 0 0 0.5rem; font-size: 1.3rem; color: #fff; }
        p { color: #94a3b8; font-size: 0.95rem; margin-bottom: 1.5rem; line-height: 1.6; }
        a {
            display: inline-block;
            background: linear-gradient(135deg, #38bdf8 0%, #6366f1 100%);
            color: #fff;
            padding: 0.75rem 1.75rem;
            border-radius: 9999px;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.95rem;
        }
    </style>
</head>
<body>
    <div class="redirect-card">
        <div class="spinner"></div>
        <h2>{{ $property->title }}</h2>
        <p>جاري تحويلك الآن إلى الجولة الافتراضية التفاعلية 360°...</p>
        <a href="{{ $tourUrl }}">اضغط هنا إذا لم يتم التحويل تلقائياً</a>
    </div>
</body>
</html>
