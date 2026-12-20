<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="description"
        content="اكتشف محافظات كوردستان وأجمل وجهاتها السياحية والطبيعية والتراثية.">

    <title>محافظات كوردستان | Safari Kurdistan</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Noto+Sans+Arabic:wght@400;500;600;700;800&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/governorates.css') }}">
</head>

<body class="governorates-page">

    <!-- Header -->
    @include('partials.header')


    <!-- Hero Section -->
    <section class="gov-hero">

        <div class="gov-hero-decoration gov-decoration-one"></div>
        <div class="gov-hero-decoration gov-decoration-two"></div>

        <div class="gov-hero-content">

            <span class="gov-eyebrow">
                DISCOVER KURDISTAN
            </span>

            <h1>
                اكتشف محافظات كوردستان
            </h1>

            <p>
                أربع محافظات، وتجارب سياحية وطبيعية وثقافية لا تُنسى.
            </p>

            <a href="#governorates" class="gov-hero-button">
                استكشف المحافظات
                <span>←</span>
            </a>

        </div>

    </section>


    <!-- Governorates Introduction -->
    <section class="gov-intro" id="governorates">

        <div class="gov-container">

            <span class="gov-section-label">
                DISCOVER THE REGION
            </span>

            <h2>
                اكتشف كوردستان حسب المحافظة
            </h2>

            <p>
                تعرّف على محافظات كوردستان واكتشف أبرز معالمها
                ووجهاتها السياحية والطبيعية.
            </p>

        </div>

    </section>


    <!-- Governorates Cards -->
    <section class="gov-cards-section">

        <div class="gov-container">

            <div class="governorates-grid">

                @foreach ($governorates as $governorate)

                    @php
                        $firstDestination = $governorate->destinations->first();
                    @endphp

                    <article class="governorate-card">

                        <div class="governorate-image-wrapper">

                            @if ($firstDestination && $firstDestination->image)

                                <img
                                    src="{{ asset($firstDestination->image) }}"
                                    alt="{{ $governorate->name }}"
                                    class="governorate-image"
                                    loading="lazy"
                                >

                            @else

                                <div class="governorate-image-placeholder">
                                    {{ $governorate->name }}
                                </div>

                            @endif

                        </div>

                        <div class="governorate-content">

                            <span class="governorate-label">
                                محافظة
                            </span>

                            <h3>
                                {{ $governorate->name }}
                            </h3>

                            <div class="governorate-divider"></div>

                            <p>
                                اكتشف الوجهات السياحية في
                                {{ $governorate->name }}.
                            </p>

                            <a
                                href="#governorate-{{ $governorate->id }}"
                                class="governorate-link"
                            >
                                استكشف الوجهات
                                <span>←</span>
                            </a>

                        </div>

                    </article>

                @endforeach

            </div>

        </div>

    </section>


    <!-- Destinations Section -->
    <section class="gov-destinations-section" id="all-destinations">

        <div class="gov-container">

            <div class="gov-destinations-heading">

                <span class="gov-section-label">
                    EXPLORE THE PLACES
                </span>

                <h2>
                    الوجهات السياحية
                </h2>

                <p>
                    اكتشف أجمل الأماكن السياحية والطبيعية
                    والتراثية في محافظات كوردستان.
                </p>

            </div>


            @foreach ($governorates as $governorate)

                <div
                    class="gov-destination-group"
                    id="governorate-{{ $governorate->id }}"
                >

                    <div class="gov-destination-group-heading">

                        <h3>
                            {{ $governorate->name }}
                        </h3>

                        <span>
                            {{ $governorate->destinations->count() }}
                            وجهة
                        </span>

                    </div>


                    @if ($governorate->destinations->isNotEmpty())

                        <div class="gov-destinations-grid">

                            @foreach ($governorate->destinations as $destination)

                                <article class="gov-destination-card">

                                    <a
                                        href="{{ route('destinations.show', $destination->id) }}"
                                        class="gov-destination-link"
                                    >

                                        <div class="gov-destination-image-wrapper">

                                            @if ($destination->image)

                                                <img
                                                    src="{{ asset($destination->image) }}"
                                                    alt="{{ $destination->name }}"
                                                    class="gov-destination-image"
                                                    loading="lazy"
                                                >

                                            @else

                                                <div class="gov-destination-placeholder">
                                                    {{ $destination->name }}
                                                </div>

                                            @endif

                                        </div>

                                        <div class="gov-destination-content">

                                            <h4>
                                                {{ $destination->name }}
                                            </h4>

                                            <p>
                                                {{ $destination->description }}
                                            </p>

                                            <span class="gov-details-button">
                                                عرض التفاصيل
                                                <span>←</span>
                                            </span>

                                        </div>

                                    </a>

                                </article>

                            @endforeach

                        </div>

                    @else

                        <p class="gov-no-destinations">
                            لا توجد وجهات مسجلة لهذه المحافظة حالياً.
                        </p>

                    @endif

                </div>

            @endforeach

        </div>

    </section>


    <!-- Footer -->
    @include('partials.footer')
    
</body>
</html>