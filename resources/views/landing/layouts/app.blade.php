<!DOCTYPE html>
@php
    $requestedLocale = request()->query('lang');

    $arabicEnabled = ($settings['arabic_enabled'] ?? '0') === '1';

    $locale = in_array($requestedLocale, ['en', 'ar'], true)
        ? $requestedLocale
        : (($settings['default_locale'] ?? 'en') === 'ar' ? 'ar' : 'en');

    if ($locale === 'ar' && !$arabicEnabled) {
        $locale = 'en';
    }

    $direction = $locale === 'ar' ? 'rtl' : 'ltr';

    $primaryColor = $settings['brand_primary_color'] ?? '#2563EB';
    $secondaryColor = $settings['brand_secondary_color'] ?? '#111827';

    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $primaryColor)) {
        $primaryColor = '#2563EB';
    }

    if (!preg_match('/^#[0-9A-Fa-f]{6}$/', $secondaryColor)) {
        $secondaryColor = '#111827';
    }

    $siteName = $settings['site_name'] ?? 'SonicPro Electronics';
@endphp

<html lang="{{ $locale }}" dir="{{ $direction }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', $siteName)</title>

    <meta name="description"
          content="@yield('meta_description', 'Discover our premium electronic product and order with Cash on Delivery in Saudi Arabia.')">

    <meta name="theme-color" content="{{ $primaryColor }}">

    @if (!empty($settings['site_favicon']))
    <link
        rel="icon"
        href="{{ asset('storage/' . $settings['site_favicon']) }}"
    >
    @endif
    {{-- Bootstrap 5 CSS --}}
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    {{-- Google Fonts (Inter & Cairo) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&family=Inter:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --brand-primary: {{ $primaryColor }};
            --brand-secondary: {{ $secondaryColor }};
            --color-navy: #111827;
            --color-blue: #2563EB;
            --color-white: #FFFFFF;
            --color-cool-grey: #F1F5F9;
            --text-color: #1F2937;
            --muted-color: #64748B;
            --border-color: #E2E8F0;
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            margin: 0;
            background: #fff;
            color: var(--text-color);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            line-height: 1.6;
        }

        html[dir="rtl"] body {
            font-family: 'Cairo', 'IBM Plex Sans Arabic', sans-serif;
        }

        a {
            text-decoration: none;
        }

        img {
            max-width: 100%;
        }

        .brand-text {
            color: var(--brand-primary);
        }

        .btn-brand {
            background: var(--brand-primary);
            border: 1px solid var(--brand-primary);
            color: #fff;
            font-weight: 700;
            border-radius: 12px;
            padding: 10px 20px;
            transition: all 0.2s ease;
        }

        .btn-brand:hover,
        .btn-brand:focus {
            background: var(--brand-secondary);
            border-color: var(--brand-secondary);
            color: #fff;
            box-shadow: 0 4px 12px rgba(17, 24, 39, 0.15);
        }

        .section-padding {
            padding: 70px 0;
        }

        .section-heading {
            font-weight: 800;
            color: var(--color-navy);
            margin-bottom: 12px;
        }

        .section-subtitle {
            color: var(--muted-color);
            max-width: 650px;
            margin-inline: auto;
        }

        .site-header {
            position: sticky;
            top: 0;
            z-index: 1030;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border-color);
            box-shadow: 0 2px 10px rgba(17, 24, 39, 0.02);
        }

        .site-logo {
            max-height: 44px;
            max-width: 160px;
            object-fit: contain;
        }

        .site-footer {
            background: var(--brand-secondary);
            color: #fff;
            padding: 40px 0;
        }

        .announcement-bar {
            background: var(--brand-secondary);
            color: #fff;
            font-size: 0.9rem;
            font-weight: 500;
        }

        @media (max-width: 767.98px) {
            .section-padding {
                padding: 45px 0;
            }

            .site-logo {
                max-width: 130px;
                max-height: 36px;
            }
        }
    </style>

    @stack('styles')

    @if(config('services.meta.pixel_id'))
    <!-- Meta Pixel Code -->
    <script>
        !function(f,b,e,v,n,t,s)
        {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
        n.callMethod.apply(n,arguments):n.queue.push(arguments)};
        if(!f._fbq)f.fbq=n;
        n.push=n;n.loaded=true;n.version='2.0';
        n.queue=[];t=b.createElement(e);t.async=true;
        t.src=v;s=b.getElementsByTagName(e)[0];
        s.parentNode.insertBefore(t,s)}(window,document,'script',
        'https://connect.facebook.net/en_US/fbevents.js');

        fbq('init', @json(config('services.meta.pixel_id')));
        fbq('track', 'PageView');
    </script>
    <!-- End Meta Pixel Code -->
    @endif
</head>

<body>
    @if(config('services.meta.pixel_id'))
    <noscript>
        <img
            height="1"
            width="1"
            style="display:none"
            src="https://www.facebook.com/tr?id={{ urlencode(config('services.meta.pixel_id')) }}&ev=PageView&noscript=1"
            alt=""
        >
    </noscript>
    @endif

    @if(($settings['announcement_enabled'] ?? '0') === '1'
        && !empty($settings['announcement_text'] ?? null))
        <div class="text-center py-2 px-3 announcement-bar">
            {{ $settings['announcement_text'] }}
        </div>
    @endif

    <header class="site-header">
        <div class="container py-3">
            <div class="d-flex align-items-center justify-content-between gap-3">

                <a href="{{ route('landing.home', ['lang' => $locale]) }}"
                   class="d-flex align-items-center gap-2"
                   aria-label="{{ $siteName }} home">

                    @if(!empty($settings['site_logo']))
                        <img
                            src="{{ asset('storage/' . ltrim($settings['site_logo'], '/')) }}"
                            alt="{{ $siteName }} Logo"
                            class="site-logo"
                            onerror="this.style.display='none';"
                        >
                    @endif

                    <span class="fw-bold fs-5 brand-text m-0">
                        Sonic<span style="color: #F59E0B;">Pro</span>
                    </span>
                </a>

                <div class="d-flex align-items-center gap-2">
                    @if($arabicEnabled)
                        @if($locale === 'ar')
                            <a class="btn btn-sm btn-outline-secondary px-3 rounded-pill"
                               href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}">
                                English
                            </a>
                        @else
                            <a class="btn btn-sm btn-outline-secondary px-3 rounded-pill"
                               href="{{ request()->fullUrlWithQuery(['lang' => 'ar']) }}">
                                العربية
                            </a>
                        @endif
                    @endif

                    <a href="#reviews" class="btn btn-sm btn-light text-secondary d-none d-lg-inline-block">
                        {{ $locale === 'ar' ? 'التقييمات' : 'Reviews' }}
                    </a>
                    <a href="#faqs" class="btn btn-sm btn-light text-secondary d-none d-lg-inline-block">
                        {{ $locale === 'ar' ? 'الأسئلة الشائعة' : 'FAQs' }}
                    </a>
                    <a href="#order" class="btn btn-sm btn-brand d-none d-md-inline-block px-3">
                        {{ \App\Support\LandingTranslator::get(
                            'nav.order_now',
                            $locale,
                            $locale === 'ar' ? 'اطلب الآن' : 'Order Now'
                        ) }}
                    </a>

                </div>

            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container text-center">
            <p class="mb-1 fw-semibold">
                &copy; {{ date('Y') }} {{ $siteName }}.
            </p>
            <small class="text-white-50">
                {{ $locale === 'ar' ? 'جميع الحقوق محفوظة. توصيل سريع ودفع عند الاستلام في المملكة العربية السعودية.' : 'All rights reserved. Fast delivery & Cash on Delivery across Saudi Arabia.' }}
            </small>
        </div>
    </footer>

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    @stack('scripts')
</body>
</html>